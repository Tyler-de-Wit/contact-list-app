<?php

declare(strict_types=1);

use App\Models\Company;
use App\Models\Contact;
use App\Models\User;
use Database\Seeders\ContactAccessSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(ContactAccessSeeder::class);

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

    $this->contact = Contact::factory()->create([
        'user_id' => $this->client->id,
        'archived' => false,
    ]);
});

describe('Authorised Read Action', function (): void {
    test(
        'client can view own contact but not another clients contact',
        function (): void {
            $this->actingAs($this->client)
                ->get(route('contacts.show', $this->contact))
                ->assertOk();
            $this->actingAs($this->otherClient)
                ->get(route('contacts.show', $this->contact))
                ->assertForbidden();
        },
    );

    test('staff can view and edit another clients contact', function (): void {
        $this->actingAs($this->staff)
            ->get(route('contacts.show', $this->contact))
            ->assertOk();
        $this->actingAs($this->staff)
            ->get(route('contacts.edit', $this->contact))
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
    test('client cannot update another clients contact', function (): void {
        $originalName = $this->contact->name;
        $this->actingAs($this->otherClient)
            ->put(route('contacts.update', $this->contact), [
                'companies_id' => $this->company->id,
                'first_name' => 'Client',
                'last_name' => 'Update',
                'email' => 'email@example.com',
                'phone_number' => '0123456789',
                'notes' => 'Changed Notes',
            ])
            ->assertForbidden();
        expect($this->contact->fresh()->name)->toBe($originalName);
    });

    test('staff can update another clients contact', function (): void {
        $this->actingAs($this->staff)
            ->put(route('contacts.update', $this->contact), [
                'companies_id' => $this->company->id,
                'first_name' => 'Staff',
                'last_name' => 'Update',
                'email' => 'email@example.com',
                'phone_number' => '0123456789',
                'notes' => 'Changed Notes',
            ])
            ->assertRedirect(route('contacts.index'));
        expect($this->contact->fresh()->first_name)->toBe('Staff');
    });
});

describe('Authorised Delete Action', function (): void {
    test('staff cannot delete any contact', function (): void {
        $this->actingAs($this->staff)
            ->delete(
                route('contacts.destroy', $this->contact),
                    ["confirmation_name" => $this->contact->first_name . ' ' . $this->contact->last_name],
                )
            ->assertForbidden();
        $this->assertDatabaseHas('contacts', ['id' => $this->contact->id]);
    });

    test('admin can delete another clients contact', function (): void {
        $this->actingAs($this->admin)
            ->delete(
                route('contacts.destroy', $this->contact),
                    ["confirmation_name" => $this->contact->first_name . ' ' . $this->contact->last_name],
                )
            ->assertRedirect(route('contacts.index'));
        $this->assertDatabaseMissing('contacts', [
            'id' => $this->contact->id,
            'archived' => true,
        ]);
    });
});
