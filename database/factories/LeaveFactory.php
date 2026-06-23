<?php

namespace Database\Factories;

use App\Models\Agent;
use App\Models\Leave;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Leave>
 */
class LeaveFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = Carbon::tomorrow();
        $endDate = $startDate->copy()->addDays(fake()->numberBetween(1, 5));

        return [
            'agent_id' => Agent::factory(),
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'type' => fake()->randomElement(['Annuel', 'Maladie', 'Maternité']),
            'status' => 'pending',
            'reason' => fake()->optional()->sentence(),
        ];
    }
}
