<?php

declare(strict_types=1);

use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe("Unauthenticated Delete Action", function (): void {
    it(
        "denies unauthenticated users from delete contact confirmation via GET",
        function (): void {
            $response = $this->get(route("admin.contacts.delete-confirm", 1));

            $response->assertRedirect(route("login"));
        },
    );

    it(
        "denies unauthenticated users from destroying a contact",
        function (): void {
            $response = $this->delete(route("admin.contacts.destroy", 1));

            $response->assertRedirect(route("login"));
        },
    );
});

describe("Authenticated Delete Action", function (): void {
    it("shows delete confirmation for existing contact", function (): void {
        $contact = Contact::factory()->create();
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(
            route("admin.contacts.delete-confirm", $contact),
        );

        $response->assertStatus(200);
        $response->assertSee("Confirm Delete");
    });

    it("redirects when deleting missing contact", function (): void {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->delete(
            route("admin.contacts.destroy", 999),
            ["confirmation_name" => "name"],
        );

        $response->assertRedirect(route("admin.contacts.index"));
        $response->assertSessionHas("error");
    });

    it("fails destroy when contact missing", function (): void {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->delete(
            route("admin.contacts.destroy", 999),
            ["confirmation_name" => "name"],
        );

        $response->assertRedirect(route("admin.contacts.index"));
        $response->assertSessionHas("error");
    });

    it("requires confirmation before deleting", function (): void {
        $contact = Contact::factory()->create();
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from(route("admin.contacts.delete-confirm", $contact))
            ->delete(route("admin.contacts.destroy", $contact), [
                "confirmation_name" => null,
            ]);

        $response->assertRedirect(
            route("admin.contacts.delete-confirm", $contact),
        );
        $response->assertSessionHasErrors("confirmation_name");
    });

    it("deletes contact with valid confirmation", function (): void {
        $contact = Contact::factory()->create();
        $user = User::factory()->create();

        $response = $this->actingAs($user)->delete(
            route("admin.contacts.destroy", $contact),
            [
                "confirmation_name" =>
                    $contact->first_name . " " . $contact->last_name,
            ],
        );

        $this->assertDatabaseMissing("contacts", [
            "id" => $contact->id,
        ]);
    });

    it("archives contact when it is archived", function (): void {
        $user = User::factory()->create();
        $contact = Contact::factory()->create([
            "user_id" => $user->id,
            "archived" => 0,
        ]);

        $response = $this->actingAs($user)->delete(
            route("admin.contacts.archive", $contact),
        );

        $this->assertDatabaseHas("contacts", [
            "id" => $contact->id,
            "archived" => 1,
        ]);
    });
});
