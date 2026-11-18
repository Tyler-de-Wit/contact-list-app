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
});

describe('Unauthenticated Read Action', function (): void {
    it(
        'denies unauthenticated users from browsing messages',
        function (): void {
            $response = $this->get(route('admin.messages.index'));

            $response->assertRedirect(route('login'));
        },
    );

    it(
        'denies unauthenticated users from reading a message',
        function (): void {
            $message = Message::factory()->create([
                'name' => 'unique name',
                'email' => 'admin@example.com',
            ]);

            $response = $this->get(route('admin.messages.show', $message->id));

            $response->assertRedirect(route('login'));
        },
    );
});

describe('Authenticated Read Action', function (): void {
    it('shows messages when seeded', function (): void {
        Message::factory()
            ->count(3)
            ->create([
                'user_id' => $this->user->id,
                'name' => 'unique name',
                'email' => 'admin@example.com',
            ]);

        $response = $this->actingAs($this->user)->get(
            route('admin.messages.index'),
        );

        $response->assertStatus(200);
        $response->assertSee(Message::first()->name);
    });

    it('shows no messages message when none exist', function (): void {
        $response = $this->actingAs($this->user)->get(
            route('admin.messages.index'),
        );

        $response->assertStatus(200);
        $response->assertSee('No messages available');
    });

    it('shows message when message exists', function (): void {
        $message = Message::factory()->create([
            'name' => 'unique name',
            'email' => 'admin@example.com',
        ]);

        $response = $this->actingAs($this->user)->get(
            route('admin.messages.show', $message->id),
        );

        $response->assertStatus(200);
        $response->assertSee(Message::first()->name);
    });

    it('shows 404 when message does not exist', function (): void {
        $response = $this->actingAs($this->user)->get(
            route('admin.messages.show', 0),
        );

        $response->assertStatus(404);
    });
});
