<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe("Unauthenticated Delete Action", function (): void {
    it(
        "denies unauthenticated users from destroying a contact",
        function (): void {
            $response = $this->delete(route("admin.contacts.destroy", 1));

            $response->assertRedirect(route("login"));
        },
    );
});
