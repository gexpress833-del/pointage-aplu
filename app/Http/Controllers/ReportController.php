<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Presence;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->input('period', 'day');
        [$start, $end, $label] = $this->range($period, $request->input('date'));

        $query = Presence::with('agent')
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->orderBy('date');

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

        // Filtre par agent individuel
        $agentId = $request->input('agent_id');
        if ($agentId !== null && $agentId !== '' && $agentId !== '0') {
            $query->where('agent_id', (int)$agentId);
        }

        $presences = $query->get();

        // Liste des agents pour le filtre (scopés)
        $agentsList = $user->scopeAgents(Agent::query())->orderBy('nom')->get(['id','nom','matricule']);

        return view('reports.index', [
            'presences' => $presences,
            'period' => $period,
            'start' => $start,
            'end' => $end,
            'label' => $label,
            'agentsList' => $agentsList,
            'selectedAgent' => $request->get('agent_id'),
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $period = $request->input('period', 'day');
        [$start, $end, $label] = $this->range($period, $request->input('date'));

        $query = Presence::with('agent')
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->orderBy('date');

        // Scoper par cabinet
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

        // Filtre par agent individuel
        $selectedAgent = null;
        $agentId = $request->input('agent_id');
        if ($agentId !== null && $agentId !== '' && $agentId !== '0') {
            $query->where('agent_id', (int)$agentId);
            $selectedAgent = Agent::find((int)$agentId);
        }

        $presences = $query->get();
        $agentSuffix = $selectedAgent ? '_agent_' . $selectedAgent->id : '';

        $filename = "rapport_{$period}{$agentSuffix}_{$start->toDateString()}_{$end->toDateString()}.csv";

        return response()->streamDownload(function () use ($presences) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM UTF-8
            fputcsv($out, ['Date', 'Matricule', 'Nom complet', 'Fonction', 'Division', 'Bureau', 'Cabinet', 'Arrivée', 'Départ', 'Statut'], ';');
            foreach ($presences as $p) {
                fputcsv($out, [
                    $p->date->format('Y-m-d'),
                    $p->agent->matricule ?? '',
                    $p->agent->nom ?? '',
                    $p->agent->fonction ?? '',
                    $p->agent->division ?? '',
                    $p->agent->bureau ?? '',
                    $p->agent->cabinet_label ?? '',
                    $p->heure_arrivee,
                    $p->heure_depart,
                    $p->statut,
                ], ';');
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportPdf(Request $request)
    {
        $period = $request->input('period', 'day');
        [$start, $end, $label] = $this->range($period, $request->input('date'));

        $query = Presence::with('agent')
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->orderBy('date');

        // Scoper par cabinet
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

        // Filtre par agent individuel
        $selectedAgent = null;
        $agentId = $request->input('agent_id');
        if ($agentId !== null && $agentId !== '' && $agentId !== '0') {
            $query->where('agent_id', (int)$agentId);
            $selectedAgent = Agent::find((int)$agentId);
        }

        $presences = $query->get();

        // Contexte du générateur du rapport
        $scope = [
            'role' => $user->role,
            'generated_by' => $user->nom,
            'generated_by_function' => null,
            'title' => null,
            'subtitle' => null,
            'scope_label' => null,
            'cabinet_key' => null,
            'visa_function' => null,  // Fonction du signataire hiérarchique
            'visa_name' => null,       // Nom du signataire hiérarchique (si trouvé en base)
        ];

        if ($user->isAdmin()) {
            $scope['title'] = 'Rapport général de présence';
            $scope['subtitle'] = 'Administration centrale';
            $scope['scope_label'] = 'Ensemble des agents (cabinets + services administratifs)';
            $scope['generated_by_function'] = 'Administrateur du système';
            $scope['visa_function'] = "Directeur de l'Administration de l'Assemblée Provinciale du Lualaba";
            $directeurAdministration = Agent::where(function ($q) {
                    $q->where('fonction', 'LIKE', "%Directeur de l'Administration%")
                      ->orWhere('fonction', 'LIKE', "%Directeur de l’Administration%");
                })
                ->first();
            if ($directeurAdministration) {
                $scope['visa_name'] = $directeurAdministration->nom_complet;
            }
        } elseif ($user->isRh()) {
            $scope['title'] = 'Rapport de présence — Personnel administratif';
            $scope['subtitle'] = 'Direction des Ressources Humaines';
            $scope['scope_label'] = 'Agents administratifs (hors cabinets)';
            $scope['generated_by_function'] = 'Responsable des Ressources Humaines';
            $scope['visa_function'] = 'Secrétaire Général';
        } elseif ($user->isCabinetAdmin()) {
            $cabinetKey = $user->cabinet;
            $cabinetLabelFull = \App\Models\Setting::cabinetLabelWithHon($cabinetKey);
            $cabinetLabelBase = \App\Models\Agent::CABINETS[$cabinetKey] ?? $cabinetKey;
            $scope['title'] = 'Rapport de présence — Cabinet';
            $scope['subtitle'] = $cabinetLabelBase; // Sans le nom complet
            $scope['scope_label'] = 'Agents rattachés au '.$cabinetLabelFull;
            $scope['cabinet_key'] = $cabinetKey;
            // "Cabinet de l'Hon. Rapporteur" -> "de l'Hon. Rapporteur" (évite la redondance "Cabinet du Cabinet")
            $honSuffix = preg_replace('/^Cabinet\s+/i', '', $cabinetLabelFull);
            $scope['generated_by_function'] = "Secrétaire Administratif du Cabinet {$honSuffix}";

            // Fonction du signataire hiérarchique : Directeur de Cabinet pour le Président, Chef de Cabinet sinon
            $visaTitle = \App\Models\Setting::chefCabTitle($cabinetKey);
            $scope['visa_function'] = "{$visaTitle} {$honSuffix}";

            // 1) Priorité : nom configuré par le cabinet_admin dans la page Mon cabinet
            $configuredChef = trim((string) \App\Models\Setting::get('chef_cab_name_'.$cabinetKey));
            if ($configuredChef !== '') {
                $scope['visa_name'] = $configuredChef;
            } else {
                // 2) Fallback : recherche dans la base parmi les agents du cabinet
                $signataire = Agent::where('cabinet', $cabinetKey)
                    ->where('fonction', 'LIKE', '%'.$visaTitle.'%')
                    ->first();
                if ($signataire) {
                    $scope['visa_name'] = $signataire->nom_complet;
                }
            }
        }

        $pdf = Pdf::loadView('reports.pdf', compact('presences', 'period', 'start', 'end', 'label', 'selectedAgent', 'scope'))
            ->setPaper('a4', 'landscape');
        $agentSuffix = $selectedAgent ? '_agent_' . $selectedAgent->id : '';
        $filename = "rapport_{$period}{$agentSuffix}_{$start->toDateString()}_{$end->toDateString()}.pdf";
        return $pdf->download($filename);
    }

    private function range(string $period, ?string $dateStr): array
    {
        $base = $dateStr ? Carbon::parse($dateStr) : Carbon::today();
        // Pour traduire les mois en français
        Carbon::setLocale('fr');
        return match ($period) {
            'week' => [
                $base->copy()->startOfWeek(),
                $base->copy()->endOfWeek(),
                'Semaine du '.$base->copy()->startOfWeek()->format('d/m/Y').' au '.$base->copy()->endOfWeek()->format('d/m/Y')
            ],
            'month' => [
                $base->copy()->startOfMonth(),
                $base->copy()->endOfMonth(),
                'Mois de '.$base->translatedFormat('F Y')
            ],
            'year' => [
                $base->copy()->startOfYear(),
                $base->copy()->endOfYear(),
                'Année '.$base->format('Y')
            ],
            default => [$base->copy()->startOfDay(), $base->copy()->endOfDay(), $base->format('d/m/Y')],
        };
    }
}
