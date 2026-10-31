<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Company;
use App\Models\Contact;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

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

        // Get a random message's id to assign the contact to
        $randomMessageId = Message::inRandomOrder()->first()?->id;

        return [
            "user_id" => $randomUserId ?? User::factory(),
            "companies_id" => $randomCompanyId ?? Company::factory(),
            "message_id" => $randomMessageId ?? Message::factory(),
            "first_name" => fake()->firstName(),
            "last_name" => fake()->lastName(),
            "email" => "contact-" . Str::uuid() . "@example.com",
            "phone_number" => fake()->boolean(70)
                ? fake()->numerify("04########")
                : null,
            "notes" => fake()->optional(0.7)->text(),
            "archived" => fake()->boolean(20),
        ];
    }
}
