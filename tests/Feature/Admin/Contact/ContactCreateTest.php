<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe("Unauthenticated Create Action", function (): void {
    it(
        "denies unauthenticated users from creating a contact",
        function (): void {
            $response = $this->get(route("admin.contacts.create", 1));

            $response->assertRedirect(route("login"));
        },
    );

    it(
        "denies unauthenticated users from storing a new contact",
        function (): void {
            $response = $this->post(route("admin.contacts.store", 1));

            $response->assertRedirect(route("login"));
        },
    );
});

describe("Authenticated Create Action", function (): void {
    it("shows add contact page", function (): void {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route("admin.contacts.create"));

        $response->assertStatus(200);
    });
});
