<?php

declare(strict_types=1);

use App\Models\Company;
use App\Models\Contact;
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

    it("fails update when first name is missing", function (): void {
        $company = Company::factory()->create();
        $contact = Contact::factory()->create();
        $user = User::factory()->create();

        $response = $this->actingAs($user)->put(
            route("admin.contacts.update", $contact),
            [
                "companies_id" => $company->id,
                "first_name" => "",
                "last_name" => "Doe",
                "email" => "test@email.com",
            ],
        );

        $response->assertSessionHasErrors("first_name");
    });

    it("updates contact when fields are valid", function (): void {
        $user = User::factory()->create();
        $company = Company::factory()->create();
        $contact = Contact::factory()->create([
            "user_id" => $user->id,
            "archived" => 0,
        ]);

        $response = $this->actingAs($user)->put(
            route("admin.contacts.update", $contact),
            [
                "companies_id" => $company->id,
                "first_name" => "John",
                "last_name" => "Doe",
                "email" => "test@email.com",
            ],
        );

        $this->assertDatabaseHas("contacts", [
            "first_name" => "John",
        ]);
    });

    it("fails update when contact already exists", function (): void {
        Contact::factory()->create(["email" => "test@email.com"]);

        $contact = Contact::factory()->create(["email" => "test2@email.com"]);
        $user = User::factory()->create();

        $response = $this->actingAs($user)->put(
            route("admin.contacts.update", $contact),
            [
                "email" => "test@email.com",
            ],
        );

        $response->assertSessionHasErrors("email");
    });
});
