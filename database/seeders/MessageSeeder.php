<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Message;
use Illuminate\Database\Seeder;

final class MessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a message seeder with
        // THREE messages
        // 1) General message
        // 2) A website oopsie message (unavailable topic)
        // 3) A message for another available topic

        Message::factory()->count(12)->create();
    }
}
