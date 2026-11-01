<?php

declare(strict_types=1);

use App\Models\Contact;
use App\Models\Message;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe("Unauthenticated Create Action", function (): void {
    it(
        "denies unauthenticated users from creating a message",
        function (): void {
            $response = $this->get(route("admin.messages.create", 1));

            $response->assertRedirect(route("login"));
        },
    );

    it(
        "denies unauthenticated users from storing a new message",
        function (): void {
            $response = $this->post(route("admin.messages.store", 1));

            $response->assertRedirect(route("login"));
        },
    );
});

describe("Authenticated Create Action", function (): void {
    it("shows add message page", function (): void {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route("admin.messages.create"));

        $response->assertStatus(200);
    });

    it("fails when message name is missing", function (): void {
        $user = User::factory()->create(["email" => "admin@example.com"]);
        $topic = Topic::factory()->create();
        $contact = Contact::factory()->create();

        $response = $this->actingAs($user)->post(
            route("admin.messages.store"),
            [
                "topic_id" => $topic->id,
                "contact_id" => $contact->id,
                "name" => "",
                "email" => "admin@example.com",
                "subject" => "test subject",
                "message" => "test message",
            ],
        );

        $response->assertSessionHasErrors("name");
        $response->assertSessionHasInput("topic_id", $topic->id);
        $response->assertSessionHasInput("contact_id", $contact->id);
        $response->assertSessionHasInput("email", "admin@example.com");
        $response->assertSessionHasInput("subject", "test subject");
        $response->assertSessionHasInput("message", "test message");
    });

    it("creates message when fields are valid and unique", function (): void {
        $user = User::factory()->create(["email" => "admin@example.com"]);
        $topic = Topic::factory()->create();
        $contact = Contact::factory()->create();

        $response = $this->actingAs($user)->post(
            route("admin.messages.store"),
            [
                "contact_id" => $contact->id,
                "topic_id" => $topic->id,
                "name" => "test name",
                "email" => "admin@example.com",
                "subject" => "test subject",
                "message" => "test message",
            ],
        );

        $response->assertRedirect(route("admin.messages.index"));

        $this->assertDatabaseHas("messages", [
            "name" => "test name",
        ]);
    });

    it("fails when message already exists", function (): void {
        Message::factory()->create([
            "name" => "unique name",
            "email" => "admin@example.com",
        ]);

        $user = User::factory()->create(["email" => "admin@example.com"]);
        $topic = Topic::factory()->create();
        $contact = Contact::factory()->create();

        $response = $this->actingAs($user)->post(
            route("admin.messages.store"),
            [
                "topic_id" => $topic->id,
                "contact_id" => $contact->id,
                "name" => "unique name",
                "email" => "admin@example.com",
                "subject" => "test subject",
                "message" => "test message",
            ],
        );

        $response->assertSessionHasErrors("name");
    });
});
