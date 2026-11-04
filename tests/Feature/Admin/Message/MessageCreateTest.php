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

    $this->user = User::factory()->create(['email_verified_at' => now()]);
    $this->user->assignRole('admin');

    $this->topic = Topic::factory()->create();
    $this->contact = Contact::factory()->create();
});

describe('Unauthenticated Create Action', function (): void {
    it(
        'denies unauthenticated users from creating a message',
        function (): void {
            $response = $this->get(route('admin.messages.create', 1));

            $response->assertRedirect(route('login'));
        },
    );

    it(
        'denies unauthenticated users from storing a new message',
        function (): void {
            $response = $this->post(route('admin.messages.store', 1));

            $response->assertRedirect(route('login'));
        },
    );
});

describe('Authenticated Create Action', function (): void {
    it('shows add message page', function (): void {
        $response = $this->actingAs($this->user)->get(
            route('admin.messages.create'),
        );

        $response->assertStatus(200);
    });

    it('fails when message name is missing', function (): void {
        $response = $this->actingAs($this->user)->post(
            route('admin.messages.store'),
            [
                'topic_id' => $this->topic->id,
                'contact_id' => $this->contact->id,
                'name' => '',
                'email' => 'admin@example.com',
                'subject' => 'test subject',
                'message' => 'test message',
            ],
        );

        $response->assertSessionHasErrors('name');
        $response->assertSessionHasInput('topic_id', $this->topic->id);
        $response->assertSessionHasInput('contact_id', $this->contact->id);
        $response->assertSessionHasInput('email', 'admin@example.com');
        $response->assertSessionHasInput('subject', 'test subject');
        $response->assertSessionHasInput('message', 'test message');
    });

    it('creates message when fields are valid and unique', function (): void {
        $response = $this->actingAs($this->user)->post(
            route('admin.messages.store'),
            [
                'contact_id' => $this->contact->id,
                'topic_id' => $this->topic->id,
                'name' => 'test name',
                'email' => $this->user->email,
                'subject' => 'test subject',
                'message' => 'test message',
            ],
        );

        $response->assertRedirect(route('admin.messages.index'));

        $this->assertDatabaseHas('messages', [
            'name' => 'test name',
        ]);
    });

    it('fails when message already exists', function (): void {
        Message::factory()->create([
            'name' => 'unique name',
            'email' => 'admin@example.com',
        ]);

        $response = $this->actingAs($this->user)->post(
            route('admin.messages.store'),
            [
                'topic_id' => $this->topic->id,
                'contact_id' => $this->contact->id,
                'name' => 'unique name',
                'email' => 'admin@example.com',
                'subject' => 'test subject',
                'message' => 'test message',
            ],
        );

        $response->assertSessionHasErrors('name');
    });
});
