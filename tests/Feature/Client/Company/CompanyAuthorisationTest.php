<?php

declare(strict_types=1);

use App\Models\Company;
use App\Models\User;
use Database\Seeders\CompanyAccessSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(CompanyAccessSeeder::class);

    $this->client = User::factory()->create(['email_verified_at' => now()]);
    $this->client->assignRole('client');

    $this->otherClient = User::factory()->create([
        'email_verified_at' => now(),
    ]);
    $this->otherClient->assignRole('client');

    $this->staff = User::factory()->create(['email_verified_at' => now()]);
    $this->staff->assignRole('staff');

    $this->admin = User::factory()->create(['email_verified_at' => now()]);
    $this->admin->assignRole('admin');

    $this->company = Company::factory()->create([
        'user_id' => $this->client->id,
    ]);
});

describe('Authorised Read Action', function (): void {
    test(
        'client can view own company but not another clients company',
        function (): void {
            $this->actingAs($this->client)
                ->get(route('companies.show', $this->company))
                ->assertOk();
            $this->actingAs($this->otherClient)
                ->get(route('companies.show', $this->company))
                ->assertForbidden();
        },
    );

    test('staff can view and edit another clients company', function (): void {
        $this->actingAs($this->staff)
            ->get(route('companies.show', $this->company))
            ->assertOk();
        $this->actingAs($this->staff)
            ->get(route('companies.edit', $this->company))
            ->assertOk();
    });

    test('client and staff cannot enter admin routes', function (): void {
        $this->actingAs($this->client)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
        $this->actingAs($this->staff)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk();
    });
});

describe('Authorised Update Action', function (): void {
    test('client cannot update another clients company', function (): void {
        $originalName = $this->company->name;
        $this->actingAs($this->otherClient)
            ->put(route('companies.update', $this->company), [
                'name' => 'Client Update',
                'city' => 'Perth',
            ])
            ->assertForbidden();
        expect($this->company->fresh()->name)->toBe($originalName);
    });

    test('staff can update another clients company', function (): void {
        $this->actingAs($this->staff)
            ->put(route('companies.update', $this->company), [
                'name' => 'Staff Update',
                'city' => 'Perth',
            ])
            ->assertRedirect(route('companies.index'));
        expect($this->company->fresh()->name)->toBe('Staff Update');
    });
});

describe('Authorised Delete Action', function (): void {
    test('staff cannot delete any company', function (): void {
        $this->actingAs($this->staff)
            ->get(route('companies.delete-confirm', $this->company))
            ->assertForbidden();
        $this->actingAs($this->staff)
            ->delete(route('companies.destroy', $this->company), [
                'confirmation_name' => $this->company->name,
            ])
            ->assertForbidden();
        $this->assertDatabaseHas('companies', ['id' => $this->company->id]);
    });

    test('admin can delete another clients company', function (): void {
        $this->actingAs($this->admin)
            ->get(route('companies.delete-confirm', $this->company))
            ->assertOk();
        $this->actingAs($this->admin)
            ->delete(route('companies.destroy', $this->company), [
                'confirmation_name' => $this->company->name,
            ])
            ->assertRedirect(route('companies.index'));
        $this->assertDatabaseMissing('companies', ['id' => $this->company->id]);
    });
});
