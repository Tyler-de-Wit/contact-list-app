<?php

declare(strict_types=1);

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
});

describe("Authenticated Update Action", function (): void {});
