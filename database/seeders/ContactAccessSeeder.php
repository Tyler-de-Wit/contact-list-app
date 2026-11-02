<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

final class ContactAccessSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            "contacts.view",
            "contacts.view-any",
            "contacts.create",
            "contacts.update",
            "contacts.update-any",
            "contacts.delete",
            "contacts.delete-any",
        ];

        foreach ($permissions as $name) {
            Permission::findOrCreate($name, "web");
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $roles = [
            "client" => [
                "contacts.view",
                "contacts.create",
                "contacts.update",
                "contacts.delete",
            ],
            "staff" => [
                "contacts.view",
                "contacts.view-any",
                "contacts.create",
                "contacts.update",
                "contacts.update-any",
            ],
            "admin" => $permissions,
        ];

        foreach ($roles as $name => $grants) {
            Role::findOrCreate($name, "web")->givePermissionTo($grants);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
