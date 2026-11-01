<?php

declare(strict_types=1);

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe("Unauthenticated Update Action", function (): void {
    it(
        "denies unauthenticated users from editing a company",
        function (): void {
            $response = $this->get(route("admin.companies.edit", 0));

            $response->assertRedirect(route("login"));
        },
    );

    it(
        "denies unauthenticated users from updating a company via PUT",
        function (): void {
            $response = $this->put(route("admin.companies.update", 0));

            $response->assertRedirect(route("login"));
        },
    );

    it(
        "denies unauthenticated users from updating a company via PATCH",
        function (): void {
            $response = $this->patch(route("admin.companies.update", 0));

            $response->assertRedirect(route("login"));
        },
    );
});

describe("Authenticated Update Action", function (): void {
    it("shows edit page for existing company", function (): void {
        $company = Company::factory()->create(["name" => "unique name"]);
        $user = User::factory()->create(["email" => "admin@example.com"]);

        $response = $this->actingAs($user)->get(
            route("admin.companies.edit", $company),
        );

        $response->assertStatus(200);
        $response->assertSee($company->name);
    });

    it("redirects when company is missing", function (): void {
        $user = User::factory()->create(["email" => "admin@example.com"]);

        $response = $this->actingAs($user)->get(
            route("admin.companies.edit", 0),
        );

        $response->assertRedirect(route("admin.companies.index"));
        $response->assertSessionHas("error");
    });

    it("fails update when name is missing", function (): void {
        $company = Company::factory()->create(["name" => "unique name"]);
        $user = User::factory()->create(["email" => "admin@example.com"]);

        $response = $this->actingAs($user)->put(
            route("admin.companies.update", $company),
            [
                "name" => "",
                "city" => "Perth",
            ],
        );

        $response->assertSessionHasErrors("name");
    });

    it("updates company when valid", function (): void {
        $company = Company::factory()->create(["name" => "unique name"]);
        $user = User::factory()->create(["email" => "admin@example.com"]);

        $response = $this->actingAs($user)->put(
            route("admin.companies.update", $company),
            [
                "name" => "test name",
                "city" => "Perth",
            ],
        );

        $this->assertDatabaseHas("companies", [
            "name" => "test name",
        ]);
    });

    it("fails update when company name already exists", function (): void {
        Company::factory()->create(["name" => "existing name"]);

        $company = Company::factory()->create(["name" => "original name"]);
        $user = User::factory()->create(["email" => "admin@example.com"]);

        $response = $this->actingAs($user)->put(
            route("admin.companies.update", $company),
            [
                "name" => "existing name",
            ],
        );

        $response->assertSessionHasErrors("name");
    });
});
