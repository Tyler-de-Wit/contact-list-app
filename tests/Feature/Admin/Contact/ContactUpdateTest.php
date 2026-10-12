<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe("Unauthenticated Update Action", function (): void {
    it(
        "denies unauthenticated users from editing a contact",
        function (): void {
            $response = $this->get(route("admin.contacts.edit", 1));

            $response->assertRedirect(route("login"));
        },
    );

    it(
        "denies unauthenticated users from updating a contact via PUT",
        function (): void {
            $response = $this->put(route("admin.contacts.update", 1));

            $response->assertRedirect(route("login"));
        },
    );

    it(
        "denies unauthenticated users from updating a contact via PATCH",
        function (): void {
            $response = $this->patch(route("admin.contacts.update", 1));

            $response->assertStatus(405);
        },
    );
});

describe("Authenticated Update Action", function (): void {
    it("redirects when contact is missing", function (): void {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(
            route("admin.contacts.edit", 999),
        );

        $response->assertRedirect(route("admin.contacts.index"));
        $response->assertSessionHas("error");
    });
});
