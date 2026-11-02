<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

final class MessageAccessSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            "messages.view",
            "messages.view-any",
            "messages.create",
            "messages.update",
            "messages.update-any",
            "messages.delete",
            "messages.delete-any",
        ];

        foreach ($permissions as $name) {
            Permission::findOrCreate($name, "web");
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $roles = [
            "client" => [
                "messages.view",
                "messages.create",
                "messages.update",
                "messages.delete",
            ],
            "staff" => [
                "messages.view",
                "messages.view-any",
                "messages.create",
                "messages.update",
                "messages.update-any",
            ],
            "admin" => $permissions,
        ];

        foreach ($roles as $name => $grants) {
            Role::findOrCreate($name, "web")->givePermissionTo($grants);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
