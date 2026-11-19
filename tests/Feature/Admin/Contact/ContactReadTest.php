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
});

describe('Unauthenticated Read Action', function (): void {
    it(
        'denies unauthenticated users from browsing contacts',
        function (): void {
            $response = $this->get(route('admin.contacts.index'));

            $response->assertRedirect(route('login'));
        },
    );

    it(
        'denies unauthenticated users from reading a contact',
        function (): void {
            $response = $this->get(route('admin.contacts.show', 1));

            $response->assertRedirect(route('login'));
        },
    );

    it(
        'denies unauthenticated users from browsing archived contacts',
        function (): void {
            $response = $this->get(route('admin.contacts.archived'));

            $response->assertRedirect(route('login'));
        },
    );
});

describe('Authenticated Read Action', function (): void {
    it('shows contacts when seeded', function (): void {
        $contacts = Contact::factory()->count(3)->create([
            'user_id' => $this->user->id,
            'archived' => false,
        ]);

        $response = $this->actingAs($this->user)->get(
            route('admin.contacts.index'),
        );

        $response->assertStatus(200);
        $response->assertSee($contacts->first()->first_name);
    });

    it('shows no contacts message when none exist', function (): void {
        $response = $this->actingAs($this->user)->get(
            route('admin.contacts.index'),
        );

        $response->assertStatus(200);
        $response->assertSee('No contacts available');
    });

    it('shows contact when contact exists and belongs to user', function (): void {
        $contact = Contact::factory()->create([
            'user_id' => $this->user->id,
            'archived' => 0,
        ]);

        $response = $this->actingAs($this->user)->get(
            route('admin.contacts.show', $contact->id),
        );

        $response->assertStatus(200);
        $response->assertSee($contact->first_name);
    });

    it('shows 404 when contact does not exist', function (): void {
        $response = $this->actingAs($this->user)->get(
            route('admin.contacts.show', 0),
        );

        $response->assertStatus(404);
    });
});
