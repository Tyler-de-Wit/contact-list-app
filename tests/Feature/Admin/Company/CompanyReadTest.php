<?php

declare(strict_types=1);

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe("Unauthenticated Read Action", function (): void {
    it(
        "denies unauthenticated users from browsing companies",
        function (): void {
            $response = $this->get(route("admin.companies.index"));

            $response->assertRedirect(route("login"));
        },
    );

    it(
        "denies unauthenticated users from reading a company",
        function (): void {
            $company = Company::factory()->create(["name" => "unique name"]);

            $response = $this->get(route("admin.companies.show", $company->id));

            $response->assertRedirect(route("login"));
        },
    );
});

describe("Authenticated Read Action", function (): void {
    it("shows companies when seeded", function () {
        Company::factory()->count(3)->create();
        $user = User::factory()->create(["email" => "admin@example.com"]);

        $response = $this->actingAs($user)->get(route("admin.companies.index"));

        $response->assertStatus(200);
        $response->assertSee(Company::first()->name);
    });

    it("shows no companies message when none exist", function () {
        $user = User::factory()->create(["email" => "admin@example.com"]);

        $response = $this->actingAs($user)->get(route("admin.companies.index"));

        $response->assertStatus(200);
        $response->assertSee("No companies available");
    });

    it("shows company when company exists", function () {
        $company = Company::factory()->create(["name" => "unique name"]);
        $user = User::factory()->create(["email" => "admin@example.com"]);

        $response = $this->actingAs($user)->get(
            route("admin.companies.show", $company->id),
        );

        $response->assertStatus(200);
        $response->assertSee(Company::first()->name);
    });

    it("shows 404 when company does not exist", function () {
        $user = User::factory()->create(["email" => "admin@example.com"]);

        $response = $this->actingAs($user)->get(
            route("admin.companies.show", 0),
        );

        $response->assertStatus(404);
    });
});
