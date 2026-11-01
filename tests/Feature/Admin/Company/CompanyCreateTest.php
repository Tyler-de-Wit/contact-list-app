<?php

declare(strict_types=1);

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe("Unauthenticated Create Action", function (): void {
    it(
        "denies unauthenticated users from creating a company",
        function (): void {
            $response = $this->get(route("admin.companies.create", 1));

            $response->assertRedirect(route("login"));
        },
    );

    it(
        "denies unauthenticated users from storing a new company",
        function (): void {
            $response = $this->post(route("admin.companies.store", 1));

            $response->assertRedirect(route("login"));
        },
    );
});

describe("Authenticated Create Action", function (): void {
    it("shows add company page", function (): void {
        $user = User::factory()->create(["email" => "admin@example.com"]);

        $response = $this->actingAs($user)->get(
            route("admin.companies.create"),
        );

        $response->assertStatus(200);
    });

    it("fails when company name is missing", function (): void {
        $user = User::factory()->create(["email" => "admin@example.com"]);

        $response = $this->actingAs($user)->post(
            route("admin.companies.store"),
            [
                "name" => "",
                "city" => "Perth",
            ],
        );

        $response->assertSessionHasErrors("name");
        $response->assertSessionHasInput("city", "Perth");
    });

    it("creates company when fields are valid and unique", function (): void {
        $user = User::factory()->create(["email" => "admin@example.com"]);

        $response = $this->actingAs($user)->post(
            route("admin.companies.store"),
            [
                "name" => "test name",
                "city" => "Perth",
            ],
        );

        $response->assertRedirect(route("admin.companies.index"));

        $this->assertDatabaseHas("companies", [
            "name" => "test name",
        ]);
    });

    it("fails when company already exists", function (): void {
        Company::factory()->create(["name" => "unique name"]);

        $user = User::factory()->create(["email" => "admin@example.com"]);

        $response = $this->actingAs($user)->post(
            route("admin.companies.store"),
            [
                "name" => "unique name",
                "city" => "Perth",
            ],
        );

        $response->assertSessionHasErrors("name");
    });
});
