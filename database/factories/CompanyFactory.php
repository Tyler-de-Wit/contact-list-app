<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Company>
 */
final class CompanyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Get a random user's id to assign the company to
        $randomUserId = User::inRandomOrder()->first()?->id;

        return [
            'user_id' => $randomUserId ?? User::factory(),
            'name' => fake()->company(),
            'city' => fake()->randomElement([
                'Perth',
                'Adelaide',
                'Brisbane',
                'Melbourne',
                'Sydney',
                'Hobart',
            ]),
        ];
    }
}
