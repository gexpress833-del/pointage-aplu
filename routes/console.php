<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\Agent;
use App\Models\Presence;
use Carbon\Carbon;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Commande : marquer les absences automatiques à la fin de journée
Artisan::command('presences:marquer-absents {date?}', function ($date = null) {
    $targetDate = $date ? Carbon::parse($date) : Carbon::today();
    $count = 0;
    $skipped = 0;

    // Récupérer les agents qui n'ont pas de pointage pour cette date
    $agentsSansPointage = Agent::whereDoesntHave('presences', function ($q) use ($targetDate) {
        $q->whereDate('date', $targetDate);
    })->get();

    foreach ($agentsSansPointage as $agent) {
        // Vérifier qu'il n'y a pas déjà une entrée "absent" pour éviter les doublons
        $exists = Presence::where('agent_id', $agent->id)
            ->whereDate('date', $targetDate)
            ->exists();

        if ($exists) {
            $skipped++;
            continue;
        }

        Presence::create([
            'agent_id' => $agent->id,
            'date' => $targetDate,
            'statut' => 'absent',
            'heure_arrivee' => null,
            'heure_depart' => null,
        ]);
        $count++;
    }

    $this->info("{$count} agent(s) marqué(s) absent(s) pour le {$targetDate->format('d/m/Y')}.");
    if ($skipped > 0) {
        $this->comment("{$skipped} agent(s) déjà enregistré(s).");
    }
})->purpose('Marquer automatiquement les agents non pointés comme absents (date optionnelle: YYYY-MM-DD)');

// La planification est définie dans bootstrap/app.php via withSchedule()
