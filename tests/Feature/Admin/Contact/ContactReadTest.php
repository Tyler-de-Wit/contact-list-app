<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe("Unauthenticated Read Action", function (): void {
    it(
        "denies unauthenticated users from browsing contacts",
        function (): void {
            $response = $this->get(route("admin.contacts.index"));

            $response->assertRedirect(route("login"));
        },
    );
});

describe("Authenticated Read Action", function (): void {});
