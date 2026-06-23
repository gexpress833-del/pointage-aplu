<?php

namespace Database\Factories;

use App\Models\Agent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Agent>
 */
class AgentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => fake()->lastName(),
            'postnom' => fake()->lastName(),
            'prenom' => fake()->firstName(),
            'sexe' => fake()->randomElement(['M', 'F']),
            'matricule' => 'MAT' . fake()->unique()->numberBetween(1000, 9999),
            'fonction' => fake()->jobTitle(),
            'division' => fake()->optional()->word(),
            'bureau' => fake()->optional()->word(),
            'cabinet' => fake()->optional()->randomElement(array_keys(Agent::CABINETS)),
            'photo' => null,
            'descriptor' => array_fill(0, 128, 0.5),
            'annual_leave_balance' => 20,
        ];
    }
}
