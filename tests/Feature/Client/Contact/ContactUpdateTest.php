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

    $this->user = User::factory()->create(['email_verified_at' => now()]);
    $this->user->assignRole('client');
});

describe('Unauthenticated Update Action', function (): void {
    it(
        'denies unauthenticated users from editing a contact',
        function (): void {
            $response = $this->get(route('contacts.edit', 1));

            $response->assertRedirect(route('login'));
        },
    );

    it(
        'denies unauthenticated users from updating a contact via PUT',
        function (): void {
            $response = $this->put(route('contacts.update', 1));

            $response->assertRedirect(route('login'));
        },
    );

    it(
        'denies unauthenticated users from updating a contact via PATCH',
        function (): void {
            $response = $this->patch(route('contacts.update', 1));

            $response->assertStatus(405);
        },
    );

    it(
        'denies unauthenticated users from restoring a contact',
        function (): void {
            $response = $this->put(route('contacts.restore', 1));

            $response->assertRedirect(route('login'));
        },
    );
});

describe('Authenticated Update Action', function (): void {
    it('shows contact edit form when contact exists', function (): void {
        $contact = Contact::factory()->create([
            'user_id' => $this->user->id,
            'archived' => 0,
        ]);

        $response = $this->actingAs($this->user)->get(
            route('contacts.edit', $contact->id),
        );

        $response->assertStatus(200);
        $response->assertSee($contact->first_name);
    });

    it('redirects when contact is missing', function (): void {
        $response = $this->actingAs($this->user)->get(
            route('contacts.edit', 999),
        );

        $response->assertRedirect(route('contacts.index'));
        $response->assertSessionHas('error');
    });

    it('fails update when fields are missing', function (): void {
        $contact = Contact::factory()->create();

        $response = $this->actingAs($this->user)->put(
            route('contacts.update', $contact),
            [
                'companies_id' => null,
                'first_name' => '',
                'last_name' => '',
                'email' => '',
            ],
        );

        $response->assertSessionHasErrors(['companies_id', 'first_name', 'last_name', 'email']);
    });

    it('updates contact when fields are valid', function (): void {
        $company = Company::factory()->create();
        $contact = Contact::factory()->create([
            'user_id' => $this->user->id,
            'archived' => 0,
        ]);

        $response = $this->actingAs($this->user)->put(
            route('contacts.update', $contact),
            [
                'companies_id' => $company->id,
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'test@email.com',
            ],
        );

        $this->assertDatabaseHas('contacts', [
            'companies_id' => $company->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'test@email.com',
        ]);
    });

    it('fails update when contact already exists', function (): void {
        Contact::factory()->create(['email' => 'test@email.com']);

        $contact = Contact::factory()->create(['email' => 'test2@email.com']);

        $response = $this->actingAs($this->user)->put(
            route('contacts.update', $contact),
            [
                'email' => 'test@email.com',
            ],
        );

        $response->assertSessionHasErrors('email');
    });

    it('fails when contact email is invalid', function (): void {
        $company = Company::factory()->create();
        $contact = Contact::factory()->create();

        $response = $this->actingAs($this->user)->put(
            route('contacts.update', $contact),
            [
                'companies_id' => $company->id,
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'invalid-email',
            ],
        );

        $response->assertSessionHasErrors('email');
    });

    it("prevents users from editing another user's contact", function (): void {
        $otherUser = User::factory()->create(['email_verified_at' => now()]);

        $otherContact = Contact::factory()->create([
            'user_id' => $otherUser->id,
        ]);

        $response = $this->actingAs($this->user)->get(
            route('contacts.edit', $otherContact),
        );

        $response->assertRedirect(route('contacts.index'));
    });

    it("prevents users from updating another user's contact", function (): void {
        $otherUser = User::factory()->create(['email_verified_at' => now()]);

        $otherContact = Contact::factory()->create([
            'user_id' => $otherUser->id,
            'first_name' => 'Other',
            'email' => 'other@email.com',
        ]);

        $response = $this->actingAs($this->user)->put(
            route('contacts.update', $otherContact),
            [
                'companies_id' => $otherContact->companies_id,
                'first_name' => 'Updated',
                'last_name' => 'Updated',
                'email' => 'updated@email.com',
            ],
        );

        $response->assertForbidden();

        $this->assertDatabaseHas('contacts', [
            'id' => $otherContact->id,
            'first_name' => 'Other',
            'email' => 'other@email.com',
        ]);
    });
});
