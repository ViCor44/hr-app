<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Leave>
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
    return [
        'employee_id' => \App\Models\Employee::factory(),
        'start_date' => fake()->dateTimeBetween('-2 months', 'now'),
        'end_date' => fake()->dateTimeBetween('now', '+1 month'),
        'type' => fake()->randomElement(['ferias', 'doenca', 'pessoal']),
        'reason' => fake()->sentence(),
        'status' => fake()->randomElement(['pendente', 'aprovado', 'rejeitado']),
    ];
}
}
