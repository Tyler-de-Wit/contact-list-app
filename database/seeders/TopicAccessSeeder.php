<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

final class TopicAccessSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'topics.view',
            'topics.view-any',
            'topics.create',
            'topics.update',
            'topics.update-any',
            'topics.delete',
            'topics.delete-any',
        ];

        foreach ($permissions as $name) {
            Permission::findOrCreate($name, 'web');
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $roles = [
            'client' => [
                'topics.view',
                'topics.create',
                'topics.update',
                'topics.delete',
            ],
            'staff' => [
                'topics.view',
                'topics.view-any',
                'topics.create',
                'topics.update',
                'topics.update-any',
            ],
            'admin' => $permissions,
        ];

        foreach ($roles as $name => $grants) {
            Role::findOrCreate($name, 'web')->givePermissionTo($grants);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
