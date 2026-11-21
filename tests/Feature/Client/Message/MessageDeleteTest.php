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
    $this->user->assignRole('client');

    $this->message = Message::factory()->create([
        'name' => 'unique name',
        'email' => 'client@example.com',
    ]);
});

describe('Unauthenticated Delete Action', function (): void {
    it(
        'denies unauthenticated users from delete message confirmation',
        function (): void {
            $response = $this->get(route('messages.delete-confirm', 1));

            $response->assertRedirect(route('login'));
        },
    );

    it(
        'denies unauthenticated users from destroying a message',
        function (): void {
            $response = $this->delete(route('messages.destroy', 1));

            $response->assertRedirect(route('login'));
        },
    );
});

describe('Authenticated Delete Action', function (): void {
    it('shows delete confirmation for existing message', function (): void {
        $response = $this->actingAs($this->user)->get(
            route('messages.delete-confirm', $this->message),
        );

        $response->assertStatus(200);
        $response->assertSee('Confirm Delete');
    });

    it('redirects when deleting missing message', function (): void {
        $response = $this->actingAs($this->user)->get(
            route('messages.delete-confirm', 0),
        );

        $response->assertRedirect(route('messages.index'));
        $response->assertSessionHas('error');
    });

    it('fails destroy when message missing', function (): void {
        $response = $this->actingAs($this->user)->delete(
            route('messages.destroy', 0),
            ['confirmation_name' => 'name'],
        );

        $response->assertRedirect(route('messages.index'));
        $response->assertSessionHas('error');
    });

    it('requires confirmation before deleting', function (): void {
        $response = $this->actingAs($this->user)
            ->from(route('messages.delete-confirm', $this->message))
            ->delete(
                route('messages.destroy', $this->message),
                [
                    'confirmation_name' => null,
                ],
            );

        $response->assertRedirect(
            route('messages.delete-confirm', $this->message),
        );
        $response->assertSessionHasErrors('confirmation_name');
    });

    it('deletes message with valid confirmation', function (): void {
        $response = $this->actingAs($this->user)->delete(
            route('messages.destroy', $this->message),
            [
                'confirmation_name' => $this->message->name,
            ],
        );

        $response->assertRedirect(route('messages.index'));
        $this->assertDatabaseMissing('messages', [
            'id' => $this->message->id,
        ]);
    });
});
