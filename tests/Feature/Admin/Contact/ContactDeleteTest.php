<?php

declare(strict_types=1);

use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe("Unauthenticated Delete Action", function (): void {
    it(
        "denies unauthenticated users from destroying a contact",
        function (): void {
            $response = $this->delete(route("admin.contacts.destroy", 1));

            $response->assertRedirect(route("login"));
        },
    );
});

describe("Authenticated Delete Action", function (): void {
    it("redirects when deleting missing contact", function (): void {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->delete(
            route("admin.contacts.destroy", 999),
        );

        $response->assertRedirect(route("admin.contacts.index"));
        $response->assertSessionHas("error");
    });

    it("archives contact when it is deleted", function (): void {
        $user = User::factory()->create();
        $contact = Contact::factory()->create([
            "user_id" => $user->id,
            "archived" => 0,
        ]);

        $response = $this->actingAs($user)->delete(
            route("admin.contacts.destroy", $contact),
        );

        $this->assertDatabaseHas("contacts", [
            "id" => $contact->id,
            "archived" => 1,
        ]);
    });
});
