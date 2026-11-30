<?php

declare(strict_types=1);

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows the welcome page', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSeeText('Welcome');
});

it('shows admin dashboard to admins', function (): void {
    $this->seed(UserSeeder::class);
    $user = User::where('name', 'Super Admin')->firstOrFail();

    $this->actingAs($user)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSeeText('Administration Dashboard');
});

it('prevents non-admin users from accessing the admin dashboard', function (): void {
    $this->seed(UserSeeder::class);
    $user = User::where('name', 'Client User')->firstOrFail();

    $this->actingAs($user)
        ->get(route('admin.dashboard'))
        ->assertForbidden();
});

