<?php

declare(strict_types=1);

use App\Models\Topic;
use App\Models\User;
use Database\Seeders\TopicAccessSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(TopicAccessSeeder::class);

    $this->user = User::factory()->create(["email_verified_at" => now()]);
    $this->user->assignRole("admin");
});

describe("Unauthenticated Create Action", function (): void {
    it("denies unauthenticated users from creating a topic", function (): void {
        $response = $this->get(route("admin.topics.create", 1));

        $response->assertRedirect(route("login"));
    });

    it(
        "denies unauthenticated users from storing a new topic",
        function (): void {
            $response = $this->post(route("admin.topics.store", 1));

            $response->assertRedirect(route("login"));
        },
    );
});

describe("Authenticated Create Action", function (): void {
    it("shows add topic page", function (): void {
        $response = $this->actingAs($this->user)->get(
            route("admin.topics.create"),
        );

        $response->assertStatus(200);
    });

    it("fails when topic name is missing", function (): void {
        $response = $this->actingAs($this->user)->post(
            route("admin.topics.store"),
            [
                "name" => "",
                "description" => "Test description",
                "available" => true,
            ],
        );

        $response->assertSessionHasErrors("name");
        $response->assertSessionHasInput("description", "Test description");
        $response->assertSessionHasInput("available", true);
    });

    it("creates topic when valid and unique", function (): void {
        $response = $this->actingAs($this->user)->post(
            route("admin.topics.store"),
            [
                "name" => "Laravel",
                "description" => "Framework",
                "available" => true,
            ],
        );

        $response->assertRedirect(route("admin.topics.index"));

        $this->assertDatabaseHas("topics", [
            "user_id" => $this->user->id,
            "name" => "Laravel",
        ]);
    });

    it("fails when topic already exists", function (): void {
        Topic::factory()->create(["name" => "Laravel"]);

        $response = $this->actingAs($this->user)->post(
            route("admin.topics.store"),
            [
                "name" => "Laravel",
                "description" => "Duplicate",
                "available" => true,
            ],
        );

        $response->assertSessionHasErrors("name");
    });
});
