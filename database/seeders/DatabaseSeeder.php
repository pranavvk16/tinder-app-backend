<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserImage;
use App\Models\UserInteraction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create 20 users
        User::factory(20)->create()->each(function ($user) {
            // Each user gets 1-3 images
            UserImage::factory(rand(1, 3))->create(['user_id' => $user->id]);

            // Create some interactions for each user
            $otherUsers = User::where('id', '!=', $user->id)->inRandomOrder()->take(rand(0, 10))->get();
            foreach ($otherUsers as $otherUser) {
                UserInteraction::factory()->create([
                    'swiper_id' => $user->id,
                    'swiped_id' => $otherUser->id,
                    'type' => fake()->randomElement(['like', 'dislike']),
                ]);
            }
        });

        // Create a specific user for easier testing
        User::factory()->create([
            'name' => 'Test User',
            'age' => 25,
            'location' => 'London',
            'email' => 'test@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
        ])->each(function ($user) {
            UserImage::factory(2)->create(['user_id' => $user->id]);
        });
    }
}
