<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Contact;
use App\Models\User;
use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Contact>
 */
final class ContactFactory extends Factory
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

        // Get a random company's id to assign the contact to
        $randomCompanyId = Company::inRandomOrder()->first()?->id;

        return [
            "user_id" => $randomUserId ?? User::factory(),
            "companies_id" => $randomCompanyId ?? Company::factory(),
            "first_name" => fake()->firstName(),
            "last_name" => fake()->lastName(),
            "email" => fake()->unique()->safeEmail(),
            "phone_number" => fake()
                ->unique()
                ->optional(0.7)
                ->numerify("04########"),
            "notes" => fake()->optional(0.7)->text(),
            "archived" => fake()->boolean(20),
        ];
    }
}
