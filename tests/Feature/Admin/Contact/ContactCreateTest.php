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
    $this->user->assignRole('admin');

    $this->company = Company::factory()->create();
});

describe('Unauthenticated Create Action', function (): void {
    it(
        'denies unauthenticated users from creating a contact',
        function (): void {
            $response = $this->get(route('admin.contacts.create', 1));

            $response->assertRedirect(route('login'));
        },
    );

    it(
        'denies unauthenticated users from storing a new contact',
        function (): void {
            $response = $this->post(route('admin.contacts.store', 1));

            $response->assertRedirect(route('login'));
        },
    );
});

describe('Authenticated Create Action', function (): void {
    it('shows add contact page', function (): void {
        $response = $this->actingAs($this->user)->get(
            route('admin.contacts.create'),
        );

        $response->assertStatus(200);
    });

    it('fails when contact first name is missing', function (): void {
        $response = $this->actingAs($this->user)->post(
            route('admin.contacts.store'),
            [
                'companies_id' => $this->company->id,
                'first_name' => '',
                'last_name' => 'Doe',
                'email' => 'test@email.com',
            ],
        );

        $response->assertSessionHasErrors('first_name');
        $response->assertSessionHasInput('companies_id', $this->company->id);
        $response->assertSessionHasInput('last_name', 'Doe');
        $response->assertSessionHasInput('email', 'test@email.com');
    });

    it('creates contact when fields are valid and unique', function (): void {
        $response = $this->actingAs($this->user)->post(
            route('admin.contacts.store'),
            [
                'companies_id' => $this->company->id,
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'test@email.com',
            ],
        );

        $response->assertRedirect(route('admin.contacts.index'));

        $this->assertDatabaseHas('contacts', [
            'first_name' => 'John',
        ]);
    });

    it('fails when contact already exists', function (): void {
        Contact::factory()->create(['email' => 'test@email.com']);

        $response = $this->actingAs($this->user)->post(
            route('admin.contacts.store'),
            [
                'companies_id' => $this->company->id,
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'test@email.com',
            ],
        );

        $response->assertSessionHasErrors('email');
    });

    it('fails when contact email is invalid', function (): void {
        $response = $this->actingAs($this->user)->post(
            route('admin.contacts.store'),
            [
                'companies_id' => $this->company->id,
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'invalid-email',
            ],
        );

        $response->assertSessionHasErrors('email');
    });
});
