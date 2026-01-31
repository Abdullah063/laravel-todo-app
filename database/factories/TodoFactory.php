<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Todo>
 */
class TodoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title'=> fake()->sentence(6),
            'description'=> fake()->paragraph(),
            'user_id'=> fake()->randomNumber(1,30),
            'category_id'=> fake()->randomNumber(1,30),
            'status'=> fake()->randomElement(['pending', 'in_progress', 'completed']),
            'priority'=> fake()->randomElement(['low', 'medium', 'high']),
            'due_date'=> fake()->dateTimeBetween('now', '+1 month'),
            'completed_at'=> fake()->optional()->dateTimeBetween('now', '+1 month'),
            'is_stared'=> fake()->boolean(),
        ];
    }
}
