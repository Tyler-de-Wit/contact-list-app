<?php

declare(strict_types=1);

use App\Models\Contact;
use App\Models\Topic;
use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(UserSeeder::class);

    $this->adminUser = User::where("name", "Super Admin")->firstOrFail();
    $this->clientUser = User::where("name", "Client User")->firstOrFail();

    $this->adminContact = Contact::factory()->create([
        'user_id' => $this->adminUser->id,
        'archived' => false,
    ]);
    $this->adminTopic = Topic::factory()->create([
        'user_id' => $this->adminUser->id,
    ]);
});

describe("Admin Success Action", function (): void {
    it("shows admin dashboard to admins", function (): void {
        $this->actingAs($this->adminUser)
            ->get(route("admin.dashboard"))
            ->assertOk()
            ->assertSeeText("Administration Dashboard");
    });

    // Contacts
    it("shows admin contacts list to admins", function (): void {
        $this->actingAs($this->adminUser)
            ->get(route("admin.contacts.index"))
            ->assertOk();
    });

    it("shows admin archived contacts to admins", function (): void {
        $this->actingAs($this->adminUser)
            ->get(route("admin.contacts.archived"))
            ->assertOk();
    });

    it("shows admin create a contact form to admins", function (): void {
        $this->actingAs($this->adminUser)
            ->get(route("admin.contacts.create"))
            ->assertOk();
    });

    it("shows admin single contact view to admins", function (): void {
        $this->actingAs($this->adminUser)
            ->get(route("admin.contacts.show", $this->adminContact->id))
            ->assertOk();
    });

    it("shows admin contact delete confirm to admins", function (): void {
        $this->actingAs($this->adminUser)
            ->get(route("admin.contacts.delete-confirm", $this->adminContact->id))
            ->assertOk();
    });

    it("shows admin contact edit form to admins", function (): void {
        $this->actingAs($this->adminUser)
            ->get(route("admin.contacts.edit", $this->adminContact->id))
            ->assertOk();
    });

    // Topics
    it("shows admin topics list to admins", function (): void {
        $this->actingAs($this->adminUser)
            ->get(route("admin.topics.index"))
            ->assertOk();
    });

    it("shows admin create a topic form to admins", function (): void {
        $this->actingAs($this->adminUser)
            ->get(route("admin.topics.create"))
            ->assertOk();
    });

    it("shows admin single topic view to admins", function (): void {
        $this->actingAs($this->adminUser)
            ->get(route("admin.topics.show", $this->adminTopic->id))
            ->assertOk();
    });

    it("shows admin topic delete confirm to admins", function (): void {
        $this->actingAs($this->adminUser)
            ->get(route("admin.topics.delete-confirm", $this->adminTopic->id))
            ->assertOk();
    });

    it("shows admin topic edit form to admins", function (): void {
        $this->actingAs($this->adminUser)
            ->get(route("admin.topics.edit", $this->adminTopic->id))
            ->assertOk();
    });
});

describe("Admin Failure Action", function (): void {
    it(
        "prevents non-admin users from accessing the admin dashboard",
        function (): void {
            $this->actingAs($this->clientUser)
                ->get(route("admin.dashboard"))
                ->assertForbidden();
        },
    );

    // Contacts
    it(
        "prevents non-admin users from accessing the admin contacts list",
        function (): void {
            $this->actingAs($this->clientUser)
                ->get(route("admin.contacts.index"))
                ->assertForbidden();
        },
    );

    it(
        "prevents non-admin users from accessing the admin archived contacts",
        function (): void {
            $this->actingAs($this->clientUser)
                ->get(route("admin.contacts.archived"))
                ->assertForbidden();
        },
    );

    it(
        "prevents non-admin users from accessing the admin create a contact form",
        function (): void {
            $this->actingAs($this->clientUser)
                ->get(route("admin.contacts.create"))
                ->assertForbidden();
        },
    );

    it(
        "prevents non-admin users from accessing the admin single contact view",
        function (): void {
            $this->actingAs($this->clientUser)
                ->get(route("admin.contacts.show", $this->adminContact->id))
                ->assertForbidden();
        },
    );

    it(
        "prevents non-admin users from accessing the admin contact delete confirm",
        function (): void {
            $this->actingAs($this->clientUser)
                ->get(route("admin.contacts.delete-confirm", $this->adminContact->id))
                ->assertForbidden();
        },
    );

    it(
        "prevents non-admin users from accessing the admin contact edit form",
        function (): void {
            $this->actingAs($this->clientUser)
                ->get(route("admin.contacts.edit", $this->adminContact->id))
                ->assertForbidden();
        },
    );

    // Topics
    it(
        "prevents non-admin users from accessing the admin topics list",
        function (): void {
            $this->actingAs($this->clientUser)
                ->get(route("admin.topics.index"))
                ->assertForbidden();
        },
    );

    it(
        "prevents non-admin users from accessing the admin create a topic form",
        function (): void {
            $this->actingAs($this->clientUser)
                ->get(route("admin.topics.create"))
                ->assertForbidden();
        },
    );

    it(
        "prevents non-admin users from accessing the admin single topic view",
        function (): void {
            $this->actingAs($this->clientUser)
                ->get(route("admin.topics.show", $this->adminTopic->id))
                ->assertForbidden();
        },
    );

    it(
        "prevents non-admin users from accessing the admin topic delete confirm",
        function (): void {
            $this->actingAs($this->clientUser)
                ->get(route("admin.topics.delete-confirm", $this->adminTopic->id))
                ->assertForbidden();
        },
    );

    it(
        "prevents non-admin users from accessing the admin topic edit form",
        function (): void {
            $this->actingAs($this->clientUser)
                ->get(route("admin.topics.edit", $this->adminTopic->id))
                ->assertForbidden();
        },
    );
});
