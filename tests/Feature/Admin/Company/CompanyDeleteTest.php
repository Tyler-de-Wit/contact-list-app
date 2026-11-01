<?php

declare(strict_types=1);

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe("Unauthenticated Delete Action", function (): void {
    it(
        "denies unauthenticated users from delete company confirmation",
        function (): void {
            $response = $this->get(route("admin.companies.delete-confirm", 1));

            $response->assertRedirect(route("login"));
        },
    );

    it(
        "denies unauthenticated users from destroying a company",
        function (): void {
            $response = $this->delete(route("admin.companies.destroy", 1));

            $response->assertRedirect(route("login"));
        },
    );
});

describe("Authenticated Delete Action", function (): void {
    it("shows delete confirmation for existing company", function (): void {
        $company = Company::factory()->create(["name" => "unique name"]);
        $user = User::factory()->create(["email" => "admin@example.com"]);

        $response = $this->actingAs($user)->get(
            route("admin.companies.delete-confirm", $company),
        );

        $response->assertStatus(200);
        $response->assertSee("Confirm Delete");
    });

    it("redirects when deleting missing company", function (): void {
        $user = User::factory()->create(["email" => "admin@example.com"]);

        $response = $this->actingAs($user)->get(
            route("admin.companies.delete-confirm", 0),
        );

        $response->assertRedirect(route("admin.companies.index"));
        $response->assertSessionHas("error");
    });

    it("fails destroy when company missing", function (): void {
        $user = User::factory()->create(["email" => "admin@example.com"]);

        $response = $this->actingAs($user)->delete(
            route("admin.companies.destroy", 0),
        );

        $response->assertRedirect(route("admin.companies.index"));
        $response->assertSessionHas("error");
    });

    it("requires confirmation before deleting", function (): void {
        $company = Company::factory()->create(["name" => "unique name"]);
        $user = User::factory()->create(["email" => "admin@example.com"]);

        $response = $this->actingAs($user)->delete(
            route("admin.companies.destroy", $company),
            [
                "confirmation_name" => null,
            ],
        );

        $response->assertRedirect(
            route("admin.companies.delete-confirm", $company),
        );
        $response->assertSessionHas("error");
    });

    it("deletes company with valid confirmation", function (): void {
        $company = Company::factory()->create(["name" => "unique name"]);
        $user = User::factory()->create(["email" => "admin@example.com"]);

        $response = $this->actingAs($user)->delete(
            route("admin.companies.destroy", $company),
            [
                "confirmation_name" => $company->name,
            ],
        );

        $this->assertDatabaseMissing("companies", [
            "id" => $company->id,
        ]);
    });
});
