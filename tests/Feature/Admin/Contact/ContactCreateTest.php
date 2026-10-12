<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe("Unauthenticated Create Action", function (): void {

    it("denies unauthenticated users from creating a contact", function (): void {
        $response = $this->get(route("admin.contacts.create", 1));

        $response->assertRedirect(route("login"));
    });
});

describe("Authenticated Create Action", function (): void {});
