<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'project_id' => \App\Models\Project::factory(),
            'created_by' => \App\Models\User::factory(),
            'assignee_id' => \App\Models\User::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'completion_criteria' => fake()->sentence(),
            'priority' => 'medium',
            'status' => 'not_started',
            'start_date' => now()->toDateString(),
            'due_date' => now()->addDays(7)->toDateString(),
        ];
    }
}
