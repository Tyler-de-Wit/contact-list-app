<?php

declare(strict_types=1);

use App\Models\Contact;
use App\Models\Message;
use App\Models\Topic;
use App\Models\User;
use Database\Seeders\MessageAccessSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(MessageAccessSeeder::class);

    $this->user = User::factory()->create(["email_verified_at" => now()]);
    $this->user->assignRole("client");
});

describe("Unauthenticated Update Action", function (): void {
    it(
        "denies unauthenticated users from editing a message",
        function (): void {
            $response = $this->get(route("messages.edit", 0));

            $response->assertRedirect(route("login"));
        },
    );

    it(
        "denies unauthenticated users from updating a message via PUT",
        function (): void {
            $response = $this->put(route("messages.update", 0));

            $response->assertRedirect(route("login"));
        },
    );

    it(
        "denies unauthenticated users from updating a message via PATCH",
        function (): void {
            $response = $this->patch(route("messages.update", 0));

            $response->assertRedirect(route("login"));
        },
    );
});

describe("Authenticated Update Action", function (): void {
    it("shows edit page for existing message", function (): void {
        $message = Message::factory()->create([
            "name" => "unique name",
            "email" => "client@example.com",
        ]);

        $response = $this->actingAs($this->user)->get(
            route("messages.edit", $message),
        );

        $response->assertStatus(200);
        $response->assertSee($message->name);
    });

    it("redirects when message is missing", function (): void {
        $response = $this->actingAs($this->user)->get(
            route("messages.edit", 0),
        );

        $response->assertRedirect(route("messages.index"));
        $response->assertSessionHas("error");
    });

    it("fails update when name is missing", function (): void {
        $message = Message::factory()->create([
            "name" => "unique name",
            "email" => "client@example.com",
        ]);
        $topic = Topic::factory()->create();
        $contact = Contact::factory()->create();

        $response = $this->actingAs($this->user)->put(
            route("messages.update", $message),
            [
                "topic_id" => $topic->id,
                "contact_id" => $contact->id,
                "name" => "",
                "email" => "client@example.com",
                "subject" => "test subject",
                "message" => "test message",
            ],
        );

        $response->assertSessionHasErrors("name");
    });

    it("updates message when valid", function (): void {
        $message = Message::factory()->create([
            "name" => "unique name",
            "email" => "client@example.com",
        ]);
        $topic = Topic::factory()->create();
        $contact = Contact::factory()->create();

        $response = $this->actingAs($this->user)->put(
            route("messages.update", $message),
            [
                "topic_id" => $topic->id,
                "contact_id" => $contact->id,
                "name" => "test name",
                "email" => $this->user->email,
                "subject" => "test subject",
                "message" => "test message",
            ],
        );

        $this->assertDatabaseHas("messages", [
            "name" => "test name",
        ]);
    });

    it("fails update when message name already exists", function (): void {
        Message::factory()->create([
            "name" => "existing name",
            "email" => "client@example.com",
        ]);

        $message = Message::factory()->create(["name" => "original name"]);

        $response = $this->actingAs($this->user)->put(
            route("messages.update", $message),
            [
                "name" => "existing name",
            ],
        );

        $response->assertSessionHasErrors("name");
    });
});
