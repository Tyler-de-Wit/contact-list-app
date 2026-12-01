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
