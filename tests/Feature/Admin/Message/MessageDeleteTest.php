<?php

declare(strict_types=1);

use App\Models\Message;
use App\Models\User;
use Database\Seeders\MessageAccessSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(MessageAccessSeeder::class);

    $this->user = User::factory()->create(['email_verified_at' => now()]);
    $this->user->assignRole('admin');

    $this->message = Message::factory()->create([
        'name' => 'unique name',
        'email' => 'admin@example.com',
    ]);
});

describe('Unauthenticated Delete Action', function (): void {
    it(
        'denies unauthenticated users from delete message confirmation',
        function (): void {
            $response = $this->get(route('admin.messages.delete-confirm', 1));

            $response->assertRedirect(route('login'));
        },
    );

    it(
        'denies unauthenticated users from destroying a message',
        function (): void {
            $response = $this->delete(route('admin.messages.destroy', 1));

            $response->assertRedirect(route('login'));
        },
    );
});

describe('Authenticated Delete Action', function (): void {
    it('shows delete confirmation for existing message', function (): void {
        $response = $this->actingAs($this->user)->get(
            route('admin.messages.delete-confirm', $this->message),
        );

        $response->assertStatus(200);
        $response->assertSee('Confirm Delete');
    });

    it('redirects when deleting missing message', function (): void {
        $response = $this->actingAs($this->user)->get(
            route('admin.messages.delete-confirm', 0),
        );

        $response->assertRedirect(route('admin.messages.index'));
        $response->assertSessionHas('error');
    });

    it('fails destroy when message missing', function (): void {
        $response = $this->actingAs($this->user)->delete(
            route('admin.messages.destroy', 0),
            ['confirmation_name' => 'name'],
        );

        $response->assertRedirect(route('admin.messages.index'));
        $response->assertSessionHas('error');
    });

    it('requires confirmation before deleting', function (): void {
        $response = $this->actingAs($this->user)
            ->from(route('admin.messages.delete-confirm', $this->message))
            ->delete(
                route('admin.messages.destroy', $this->message),
                [
                    'confirmation_name' => null,
                ],
            );

        $response->assertRedirect(
            route('admin.messages.delete-confirm', $this->message),
        );
        $response->assertSessionHasErrors('confirmation_name');
    });

    it('deletes message with valid confirmation', function (): void {
        $response = $this->actingAs($this->user)->delete(
            route('admin.messages.destroy', $this->message),
            [
                'confirmation_name' => $this->message->name,
            ],
        );

        $response->assertRedirect(route('admin.messages.index'));
        $this->assertDatabaseMissing('messages', [
            'id' => $this->message->id,
        ]);
    });
});
