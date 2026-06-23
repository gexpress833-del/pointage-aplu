<?php

namespace Database\Factories;

use App\Models\Agent;
use App\Models\Presence;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Presence>
 */
class PresenceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'agent_id' => Agent::factory(),
            'date' => fake()->date(),
            'heure_arrivee' => fake()->time('H:i:s'),
            'heure_depart' => fake()->optional()->time('H:i:s'),
            'statut' => fake()->randomElement(['present', 'retard', 'absent', 'ferie']),
        ];
    }
}
