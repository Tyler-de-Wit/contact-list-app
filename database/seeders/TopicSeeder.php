<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Topic;
use Illuminate\Database\Seeder;

final class TopicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $seedTopics = [
            [
                "name" => "General",
                "description" => "General Query / Unknown Topic",
                "available" => true,
            ],
            [
                "name" => "Website Errors",
                "description" => "Website errors",
                "available" => true,
            ],
            [
                "name" => "Contact",
                "description" => "Message about a contact",
                "available" => true,
            ],
            [
                "name" => "Feedback",
                "description" => "Client feedback (positive and negative)",
                "available" => true,
            ],
        ];

        // Seed the constant topics into the database
        foreach ($seedTopics as $seedTopic) {
            if (!Topic::find($seedTopic["name"])) {
                Topic::create($seedTopic);
            }
        }

        // Seed random topics into the database
        // Topic::factory()->count(2)->create();
    }
}
