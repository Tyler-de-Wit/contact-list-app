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
    $this->user->assignRole('client');

    $this->contact = Contact::factory()->create([
        'user_id' => $this->user->id,
        'archived' => 0,
    ]);
});

describe('Unauthenticated Delete Action', function (): void {
    it(
        "denies unauthenticated users from delete contact confirmation via GET",
        function (): void {
            $response = $this->get(route("contacts.delete-confirm", 1));

            $response->assertRedirect(route("login"));
        },
    );

    it(
        'denies unauthenticated users from destroying a contact',
        function (): void {
            $response = $this->delete(route('contacts.destroy', 1));

            $response->assertRedirect(route('login'));
        },
    );
});

describe('Authenticated Delete Action', function (): void {
    it("shows delete confirmation for existing contact", function (): void {
        $response = $this->actingAs($this->user)->get(
            route("contacts.delete-confirm", $this->contact),
        );

        $response->assertStatus(200);
        $response->assertSee("Confirm Delete");
    });

    it('redirects when deleting missing contact', function (): void {
        $response = $this->actingAs($this->user)->delete(
            route('contacts.destroy', 999),
            ["confirmation_name" => "name"],
        );

        $response->assertRedirect(route('contacts.index'));
        $response->assertSessionHas('error');
    });

    it("fails destroy when contact missing", function (): void {
        $response = $this->actingAs($this->user)->delete(
            route("contacts.destroy", 999),
            ["confirmation_name" => "name"],
        );

        $response->assertRedirect(route("contacts.index"));
        $response->assertSessionHas("error");
    });

    it("requires confirmation before deleting", function (): void {
        $response = $this->actingAs($this->user)
            ->from(route("contacts.delete-confirm", $this->contact))
            ->delete(route("contacts.destroy", $this->contact), [
                "confirmation_name" => null,
            ]);

        $response->assertRedirect(
            route("contacts.delete-confirm", $this->contact),
        );
        $response->assertSessionHasErrors("confirmation_name");
    });

    it("deletes contact with valid confirmation", function (): void {
        $response = $this->actingAs($this->user)->delete(
            route("contacts.destroy", $this->contact),
            [
                "confirmation_name" =>
                    $this->contact->first_name . " " . $this->contact->last_name,
            ],
        );

        $response->assertRedirect(route("contacts.index"),);
        $this->assertDatabaseMissing("contacts", [
            "id" => $this->contact->id,
        ]);
    });

    it('archives contact when it is deleted', function (): void {
        $response = $this->actingAs($this->user)->delete(
            route('contacts.archive', $this->contact),
        );

        $response->assertRedirect(route("contacts.index"),);
        $this->assertDatabaseHas('contacts', [
            'id' => $this->contact->id,
            'archived' => 1,
        ]);
    });

    it("prevents users from deleting another user's contact", function (): void {
        $otherUser = User::factory()->create(['email_verified_at' => now()]);

        $otherContact = Contact::factory()->create([
            'user_id' => $otherUser->id,
        ]);

        $response = $this->actingAs($this->user)->delete(
            route('contacts.destroy', $otherContact),[
                "confirmation_name" => $otherContact->first_name . ' ' . $otherContact->last_name,
            ]
        );

        $response->assertRedirect(route('contacts.index'));

        $this->assertDatabaseHas('contacts', [
            'id' => $otherContact->id,
        ]);
    });
});
