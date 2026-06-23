<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Agent;
use App\Models\Presence;
use App\Models\Setting;
use App\Models\Holiday;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PresenceController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->input('date', now()->toDateString());

        $query = Presence::with('agent')
            ->whereDate('date', $date)
            ->orderBy('heure_arrivee');

        // Scoper par cabinet via la relation agent
        $user = auth()->user();
        if (! $user->isAdmin()) {
            $query->whereHas('agent', function ($q) use ($user) {
                if ($user->isRh()) {
                    $q->whereNull('cabinet');
                } elseif ($user->isCabinetAdmin() && $user->cabinet) {
                    $q->where('cabinet', $user->cabinet);
                }
            });
        }

        $presences = $query->get();
        return view('presences.index', compact('presences', 'date'));
    }

    // Endpoint AJAX appelé par la page /pointage après reconnaissance
    public function pointer(Request $request)
    {
        if (! $request->session()->get('pointage_kiosk_active')) {
            abort(403, 'Accès refusé.');
        }

        if ($request->user()?->isAdmin()) {
            return response()->json([
                'ok' => false,
                'code' => 'admin_not_allowed',
                'message' => "L'administrateur ne peut pas pointer une présence.",
            ], 403);
        }

        $data = $request->validate([
            'agent_id' => ['required', 'exists:agents,id'],
        ]);

        $agent = Agent::findOrFail($data['agent_id']);
        $today = Carbon::today()->toDateString();
        $now = Carbon::now()->format('H:i:s');

        // Si aujourd'hui est un jour férié et que la configuration le demande,
        // autoriser tout de même le pointage mais marquer la présence comme 'ferie'.
        $isHoliday = Holiday::whereDate('date', $today)->exists();
        $markHolidays = Setting::get('mark_holidays_as_ferie', '1') === '1';

        $presence = Presence::where([
            'agent_id' => $agent->id,
            'date' => $today,
        ])->first();

        if ($presence) {
            // Cas particulier : la commande planifiée a marqué l'agent "absent" (sans heure_arrivee).
            // Le pointage suivant doit être traité comme une ARRIVÉE, pas un départ.
            if (! $presence->heure_arrivee) {
                $presence->heure_arrivee = $now;
                if ($isHoliday && $markHolidays) {
                    $presence->statut = 'ferie';
                } else {
                    $sched = Setting::scheduleFor($agent);
                    try {
                        $limit = Carbon::createFromFormat('H:i', $sched['heure_limite']);
                        $presence->statut = Carbon::now()->greaterThan($limit) ? 'retard' : 'present';
                    } catch (\Throwable $e) {
                        $presence->statut = 'present';
                    }
                }
                $presence->save();

                ActivityLog::record('pointage.success', "Agent {$agent->nom} ({$agent->matricule}) - arrivee (post-absent) à {$now}");

                return response()->json([
                    'ok' => true,
                    'type' => 'arrivee',
                    'agent' => [
                        'id' => $agent->id,
                        'nom' => $agent->nom,
                        'matricule' => $agent->matricule,
                        'fonction' => $agent->fonction,
                    ],
                    'heure' => $now,
                    'timezone' => config('app.timezone'),
                ]);
            }

            if (! $presence->heure_depart) {
                $presence->heure_depart = $now;
                $presence->save();

                ActivityLog::record('pointage.depart', "Agent {$agent->nom} ({$agent->matricule}) - depart à {$now}");

                return response()->json([
                    'ok' => true,
                    'type' => 'depart',
                    'agent' => [
                        'id' => $agent->id,
                        'nom' => $agent->nom,
                        'matricule' => $agent->matricule,
                        'fonction' => $agent->fonction,
                    ],
                    'heure' => $now,
                    'timezone' => config('app.timezone'),
                ]);
            }

            ActivityLog::record('pointage.duplicate', "Agent {$agent->nom} ({$agent->matricule}) - tentative de pointage supplémentaire à {$now}");

            return response()->json([
                'ok' => false,
                'code' => 'already_checked_out',
                'message' => "Votre arrivée et votre départ sont déjà signés pour aujourd'hui.",
                'heure' => $presence->heure_depart,
            ], 409);
        }

        $presence = new Presence([
            'agent_id' => $agent->id,
            'date' => $today,
            'heure_arrivee' => $now,
        ]);

        if ($isHoliday && $markHolidays) {
            $presence->statut = 'ferie';
        } else {
            // Horaire effectif pour cet agent (cabinet-specific si défini)
            $sched = Setting::scheduleFor($agent);
            try {
                $limit = Carbon::createFromFormat('H:i', $sched['heure_limite']);
                $presence->statut = Carbon::now()->greaterThan($limit) ? 'retard' : 'present';
            } catch (\Throwable $e) {
                $presence->statut = 'present';
            }
        }
        $presence->save();

        ActivityLog::record('pointage.success', "Agent {$agent->nom} ({$agent->matricule}) - arrivee à {$now}");

        // Statistiques de la semaine en cours (lundi → dimanche) pour cet agent
        $startWeek = Carbon::now()->startOfWeek(); // lundi
        $endWeek = Carbon::now()->startOfWeek()->addDays(4); // vendredi
        $weekPresences = Presence::where('agent_id', $agent->id)
            ->whereBetween('date', [$startWeek->toDateString(), $endWeek->toDateString()])
            ->orderBy('date')
            ->get();

        $totalJours = $weekPresences->count();
        $retards = $weekPresences->where('statut', 'retard')->count();
        $presents = $totalJours - $retards;
        $joursOuvrables = 5;
        $taux = $joursOuvrables > 0 ? round(($totalJours / $joursOuvrables) * 100) : 0;

        $jours = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven'];
        $timeline = [];
        for ($i = 0; $i < 5; $i++) {
            $d = $startWeek->copy()->addDays($i);
            $p = $weekPresences->firstWhere('date', $d->format('Y-m-d'));
            $statut = 'absent';
            if ($p) {
                $statut = $p->statut;
            } elseif ($d->isFuture()) {
                $statut = 'futur';
            }
            $timeline[] = [
                'jour' => $jours[$i],
                'date' => $d->format('d/m'),
                'statut' => $statut,
                'heure' => $p?->heure_arrivee,
                'is_today' => $d->isToday(),
            ];
        }

        return response()->json([
            'ok' => true,
            'type' => 'arrivee',
            'agent' => [
                'id' => $agent->id,
                'nom' => $agent->nom,
                'matricule' => $agent->matricule,
                'fonction' => $agent->fonction,
            ],
            'heure' => $now,
            'timezone' => config('app.timezone'),
            'stats' => [
                'periode' => 'Semaine du '.$startWeek->format('d/m').' au '.$endWeek->format('d/m/Y'),
                'total_jours' => $totalJours,
                'presents' => $presents,
                'retards' => $retards,
                'taux_presence' => $taux,
                'timeline' => $timeline,
            ],
        ]);
    }

    // Endpoint AJAX en cas d'échec/fraude
    public function logEchec(Request $request)
    {
        if (! $request->session()->get('pointage_kiosk_active')) {
            abort(403, 'Accès refusé.');
        }

        $data = $request->validate([
            'raison' => ['required', 'string', 'max:255'],
        ]);
        ActivityLog::record('pointage.fail', $data['raison']);
        return response()->json(['ok' => true]);
    }
}
