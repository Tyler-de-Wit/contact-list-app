<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

final class CompanyAccessSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            "companies.view",
            "companies.view-any",
            "companies.create",
            "companies.update",
            "companies.update-any",
            "companies.delete",
            "companies.delete-any",
        ];

        foreach ($permissions as $name) {
            Permission::findOrCreate($name, "web");
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $roles = [
            "client" => [
                "companies.view",
                "companies.create",
                "companies.update",
                "companies.delete",
            ],
            "staff" => [
                "companies.view",
                "companies.view-any",
                "companies.create",
                "companies.update",
                "companies.update-any",
            ],
            "admin" => $permissions,
        ];

        foreach ($roles as $name => $grants) {
            Role::findOrCreate($name, "web")->givePermissionTo($grants);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
