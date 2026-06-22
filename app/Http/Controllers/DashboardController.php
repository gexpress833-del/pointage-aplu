<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Presence;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $startMonth = $today->copy()->startOfMonth();
        $endMonth = $today->copy()->endOfMonth();
        $user = auth()->user();

        // Base queries scopés par cabinet
        $agentQuery = $user->scopeAgents(Agent::query());
        $presenceQuery = Presence::query();
        if (! $user->isAdmin()) {
            $presenceQuery->whereHas('agent', function ($q) use ($user) {
                if ($user->isRh()) {
                    $q->whereNull('cabinet');
                } elseif ($user->isCabinetAdmin() && $user->cabinet) {
                    $q->where('cabinet', $user->cabinet);
                }
            });
        }

        // Stats globales
        $totalAgents = $agentQuery->count();
        $presentsJour = (clone $presenceQuery)->whereDate('date', $today)->count();
        $retardsJour = (clone $presenceQuery)->whereDate('date', $today)->where('statut', 'retard')->count();
        $presentsMois = (clone $presenceQuery)->whereBetween('date', [$startMonth, $endMonth])->count();
        $retardsMois = (clone $presenceQuery)->whereBetween('date', [$startMonth, $endMonth])->where('statut', 'retard')->count();

        $tauxPresence = $totalAgents > 0 ? round(($presentsJour / $totalAgents) * 100) : 0;
        $tauxPonctualite = $presentsMois > 0 ? round((($presentsMois - $retardsMois) / $presentsMois) * 100) : 100;

        $stats = [
            'agents' => $totalAgents,
            'presents_jour' => $presentsJour,
            'retards_jour' => $retardsJour,
            'presents_mois' => $presentsMois,
            'retards_mois' => $retardsMois,
            'taux_presence' => $tauxPresence,
            'taux_ponctualite' => $tauxPonctualite,
        ];

        // Série 14 derniers jours : présents vs retards
        $start14 = $today->copy()->subDays(13);
        $chartQuery = Presence::selectRaw('date, SUM(statut = "present") as presents, SUM(statut = "retard") as retards')
            ->whereBetween('date', [$start14, $today]);

        if (! $user->isAdmin()) {
            $chartQuery->whereHas('agent', function ($q) use ($user) {
                if ($user->isRh()) {
                    $q->whereNull('cabinet');
                } elseif ($user->isCabinetAdmin() && $user->cabinet) {
                    $q->where('cabinet', $user->cabinet);
                }
            });
        }

        $rows = $chartQuery->groupBy('date')
            ->get()
            ->keyBy(fn($r) => Carbon::parse($r->date)->toDateString());

        $chartLabels = [];
        $chartPresents = [];
        $chartRetards = [];
        for ($i = 0; $i < 14; $i++) {
            $d = $start14->copy()->addDays($i);
            $key = $d->toDateString();
            $chartLabels[] = $d->format('d/m');
            $chartPresents[] = (int) ($rows[$key]->presents ?? 0);
            $chartRetards[] = (int) ($rows[$key]->retards ?? 0);
        }

        // Répartition par cabinet (ce mois) - seuls les admins voient tous les cabinets
        $cabQuery = Presence::join('agents', 'agents.id', '=', 'presences.agent_id')
            ->whereBetween('presences.date', [$startMonth, $endMonth]);

        if (! $user->isAdmin()) {
            $cabQuery->where(function ($q) use ($user) {
                if ($user->isRh()) {
                    $q->whereNull('agents.cabinet');
                } elseif ($user->isCabinetAdmin() && $user->cabinet) {
                    $q->where('agents.cabinet', $user->cabinet);
                }
            });
        }

        $cabinetRows = $cabQuery->selectRaw('COALESCE(agents.cabinet, "admin") as cab, COUNT(*) as n')
            ->groupBy('cab')
            ->get();

        $cabinetLabels = [];
        $cabinetData = [];
        foreach ($cabinetRows as $r) {
            $cabinetLabels[] = $r->cab === 'admin' ? 'Administratif' : (Agent::CABINETS[$r->cab] ?? $r->cab);
            $cabinetData[] = (int) $r->n;
        }

        // Top 5 retardataires (mois)
        $retardQuery = Presence::join('agents', 'agents.id', '=', 'presences.agent_id')
            ->whereBetween('presences.date', [$startMonth, $endMonth])
            ->where('presences.statut', 'retard')
            ->selectRaw('agents.id, agents.nom, agents.matricule, agents.photo, COUNT(*) as nb');

        if (! $user->isAdmin()) {
            $retardQuery->where(function ($q) use ($user) {
                if ($user->isRh()) {
                    $q->whereNull('agents.cabinet');
                } elseif ($user->isCabinetAdmin() && $user->cabinet) {
                    $q->where('agents.cabinet', $user->cabinet);
                }
            });
        }

        $topRetards = $retardQuery->groupBy('agents.id', 'agents.nom', 'agents.matricule', 'agents.photo')
            ->orderByDesc('nb')
            ->limit(5)
            ->get();

        // Pointages récents scopés
        $recentQuery = Presence::with('agent')->latest('id');
        if (! $user->isAdmin()) {
            $recentQuery->whereHas('agent', function ($q) use ($user) {
                if ($user->isRh()) {
                    $q->whereNull('cabinet');
                } elseif ($user->isCabinetAdmin() && $user->cabinet) {
                    $q->where('cabinet', $user->cabinet);
                }
            });
        }
        $recent = $recentQuery->limit(8)->get();

        return view('dashboard', compact(
            'stats', 'recent',
            'chartLabels', 'chartPresents', 'chartRetards',
            'cabinetLabels', 'cabinetData',
            'topRetards'
        ));
    }
}
