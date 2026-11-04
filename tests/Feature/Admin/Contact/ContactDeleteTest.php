<?php

declare(strict_types=1);

use App\Models\Contact;
use App\Models\User;
use Database\Seeders\ContactAccessSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(ContactAccessSeeder::class);

    $this->user = User::factory()->create(['email_verified_at' => now()]);
    $this->user->assignRole('admin');

    $this->contact = Contact::factory()->create([
        'user_id' => $this->user->id,
        'archived' => 0,
    ]);
});

describe('Unauthenticated Delete Action', function (): void {
    it(
        'denies unauthenticated users from destroying a contact',
        function (): void {
            $response = $this->delete(route('admin.contacts.destroy', 1));

            $response->assertRedirect(route('login'));
        },
    );
});

describe('Authenticated Delete Action', function (): void {
    it('redirects when deleting missing contact', function (): void {
        $response = $this->actingAs($this->user)->delete(
            route('admin.contacts.destroy', 999),
        );

        $response->assertRedirect(route('admin.contacts.index'));
        $response->assertSessionHas('error');
    });

    it('archives contact when it is deleted', function (): void {
        $response = $this->actingAs($this->user)->delete(
            route('admin.contacts.destroy', $this->contact),
        );

        $this->assertDatabaseHas('contacts', [
            'id' => $this->contact->id,
            'archived' => 1,
        ]);
    });
});
