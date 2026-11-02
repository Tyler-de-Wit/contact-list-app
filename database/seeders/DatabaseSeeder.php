<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // Resource roles and permissions
            TopicAccessSeeder::class,
            CompanyAccessSeeder::class,
            ContactAccessSeeder::class,
            MessageAccessSeeder::class,

            // Resources
            UserSeeder::class,
            TopicSeeder::class,
            CompanySeeder::class,
            ContactSeeder::class,
            MessageSeeder::class,
        ]);
    }
}
