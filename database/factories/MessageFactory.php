<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Contact;
use App\Models\Message;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Message>
 */
final class MessageFactory extends Factory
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

        // Get a random topic's id to assign the message to
        $randomTopicId = Topic::inRandomOrder()->first()?->id;

        // Get a random contact's id to assign the message to
        $randomContactId = Contact::inRandomOrder()->first()?->id;

        // Get a random user's email to assign the message to
        $randomUserEmail = User::inRandomOrder()->first()?->email;

        return [
            'user_id' => $randomUserId ?? User::factory(),
            'topic_id' => $randomTopicId ?? Topic::factory(),
            'contact_id' => $randomContactId ?? Contact::factory(),
            'name' => fake()->word(),
            'email' => $randomUserEmail,
            'subject' => fake()->sentence(3),
            'message' => fake()->paragraph(),
            'read_at' => fake()->dateTime(),
        ];
    }
}
