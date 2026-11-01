<?php

declare(strict_types=1);

use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe("Unauthenticated Delete Action", function (): void {
    it(
        "denies unauthenticated users from delete message confirmation",
        function (): void {
            $response = $this->get(route("admin.messages.delete-confirm", 1));

            $response->assertRedirect(route("login"));
        },
    );

    it(
        "denies unauthenticated users from destroying a message",
        function (): void {
            $response = $this->delete(route("admin.messages.destroy", 1));

            $response->assertRedirect(route("login"));
        },
    );
});

describe("Authenticated Delete Action", function (): void {
    it("shows delete confirmation for existing message", function (): void {
        $message = Message::factory()->create([
            "name" => "unique name",
            "email" => "admin@example.com",
        ]);
        $user = User::factory()->create(["email" => "admin@example.com"]);

        $response = $this->actingAs($user)->get(
            route("admin.messages.delete-confirm", $message),
        );

        $response->assertStatus(200);
        $response->assertSee("Confirm Delete");
    });

    it("redirects when deleting missing message", function (): void {
        $user = User::factory()->create(["email" => "admin@example.com"]);

        $response = $this->actingAs($user)->get(
            route("admin.messages.delete-confirm", 0),
        );

        $response->assertRedirect(route("admin.messages.index"));
        $response->assertSessionHas("error");
    });

    it("fails destroy when message missing", function (): void {
        $user = User::factory()->create(["email" => "admin@example.com"]);

        $response = $this->actingAs($user)->delete(
            route("admin.messages.destroy", 0),
        );

        $response->assertRedirect(route("admin.messages.index"));
        $response->assertSessionHas("error");
    });

    it("requires confirmation before deleting", function (): void {
        $message = Message::factory()->create([
            "name" => "unique name",
            "email" => "admin@example.com",
        ]);
        $user = User::factory()->create(["email" => "admin@example.com"]);

        $response = $this->actingAs($user)->delete(
            route("admin.messages.destroy", $message),
            [
                "confirmation_name" => null,
            ],
        );

        $response->assertRedirect(
            route("admin.messages.delete-confirm", $message),
        );
        $response->assertSessionHas("error");
    });

    it("deletes message with valid confirmation", function (): void {
        $message = Message::factory()->create([
            "name" => "unique name",
            "email" => "admin@example.com",
        ]);
        $user = User::factory()->create(["email" => "admin@example.com"]);

        $response = $this->actingAs($user)->delete(
            route("admin.messages.destroy", $message),
            [
                "confirmation_name" => $message->name,
            ],
        );

        $this->assertDatabaseMissing("messages", [
            "id" => $message->id,
        ]);
    });
});
