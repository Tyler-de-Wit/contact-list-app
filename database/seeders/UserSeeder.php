<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

final class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $seedUsers = [
            [
                "id" => 99,
                "name" => "Super Admin",
                "email" => env(
                    "SEEDER_SUPERADMIN_EMAIL",
                    "supervisor@example.com",
                ),
                "password" => env("SEEDER_SUPERADMIN_PASSWORD", "Password1"),
                "email_verified_at" => now(),
                "roles" => ["super-user", "admin"],
                "permissions" => [],
            ],
            [
                "id" => 100,
                "name" => "Admin I Strator",
                "email" => env("SEEDER_ADMIN_EMAIL", "admin@example.com"),
                "password" => env("SEEDER_ADMIN_PASSWORD", "Password1"),
                "email_verified_at" => now(),
                "roles" => ["admin"],
                "permissions" => [],
            ],
            [
                "id" => 200,
                "name" => "Staff User",
                "email" => env("SEEDER_STAFF_EMAIL", "staff@example.com"),
                "password" => env("SEEDER_STAFF_PASSWORD", "Password1"),
                "email_verified_at" => now(),
                "roles" => ["staff"],
                "permissions" => [],
            ],
            [
                "id" => 300,
                "name" => "Client User",
                "email" => env("SEEDER_CLIENT_EMAIL", "client@example.com"),
                "password" => env("SEEDER_CLIENT_PASSWORD", "Password1"),
                "email_verified_at" => now(),
                "roles" => ["client"],
                "permissions" => [],
            ],
            [
                "id" => 301,
                "name" => "Client User II",
                "email" => env("SEEDER_CLIENT2_EMAIL", "client2@example.com"),
                "password" => env("SEEDER_CLIENT2_PASSWORD", "Password1"),
                "email_verified_at" => null,
                "roles" => ["client"],
                "permissions" => [],
            ],
            [
                "id" => 302,
                "name" => "Client User III",
                "email" => env("SEEDER_CLIENT3_EMAIL", "client3@example.com"),
                "password" => env("SEEDER_CLIENT3_PASSWORD", "Password3"),
                "email_verified_at" => null,
                "roles" => ["client"],
                "permissions" => [],
            ],
            [
                "id" => 303,
                "name" => "Client User IV",
                "email" => env("SEEDER_CLIENT4_EMAIL", "client4@example.com"),
                "password" => env("SEEDER_CLIENT4_PASSWORD", "Password1"),
                "email_verified_at" => null,
                "suspended_at" => now(),
                "roles" => ["client"],
                "permissions" => [],
            ],
        ];

        foreach ($seedUsers as $newUser) {
            // Get the roles and additional permissions from the seed users
            $roles = $newUser["roles"];
            unset($newUser["roles"]);

            $permissions = $newUser["permissions"];
            unset($newUser["permissions"]);

            // Create or update the seed users in the database
            $user = User::updateOrCreate(["id" => $newUser["id"]], $newUser);

            $user->syncRoles(
                array_values(
                    array_intersect($roles, ["client", "staff", "admin"]),
                ),
            );
        }
    }
}
