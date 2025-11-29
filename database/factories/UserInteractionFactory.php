<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserInteraction>
 */
class UserInteractionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'swiper_id' => \App\Models\User::factory(),
            'swiped_id' => \App\Models\User::factory(),
            'type' => fake()->randomElement(['like', 'dislike']),
        ];
    }
}
