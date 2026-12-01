<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Topic;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Topic>
 */
final class TopicFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Get a random user's id to assign the contact to
        $randomUserId = User::inRandomOrder()->first()?->id;

        return [
            'user_id' => $randomUserId ?? User::factory(),
            'name' => fake()->unique()->word(),
            'description' => fake()->sentence(),
            'available' => fake()->boolean(0.5),
        ];
    }
}
