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

    $this->client = User::factory()->create(['email_verified_at' => now()]);
    $this->client->assignRole('client');

    $this->otherClient = User::factory()->create([
        'email_verified_at' => now(),
    ]);
    $this->otherClient->assignRole('client');

    $this->staff = User::factory()->create(['email_verified_at' => now()]);
    $this->staff->assignRole('staff');

    $this->admin = User::factory()->create(['email_verified_at' => now()]);
    $this->admin->assignRole('admin');

    $this->contact = Contact::factory()->create([
        'user_id' => $this->client->id,
    ]);

    $this->topic = Topic::factory()->create([
        'user_id' => $this->client->id,
    ]);

    $this->message = Message::factory()->create([
        'user_id' => $this->client->id,
    ]);
});

describe('Authorised Read Action', function (): void {
    test(
        'client can view own message but not another clients message',
        function (): void {
            $this->actingAs($this->client)
                ->get(route('messages.show', $this->message))
                ->assertOk();
            $this->actingAs($this->otherClient)
                ->get(route('messages.show', $this->message))
                ->assertForbidden();
        },
    );

    test('staff can view and edit another clients message', function (): void {
        $this->actingAs($this->staff)
            ->get(route('messages.show', $this->message))
            ->assertOk();
        $this->actingAs($this->staff)
            ->get(route('messages.edit', $this->message))
            ->assertOk();
    });

    test('client and staff cannot enter admin routes', function (): void {
        $this->actingAs($this->client)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
        $this->actingAs($this->staff)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk();
    });
});

describe('Authorised Update Action', function (): void {
    test('client cannot update another clients message', function (): void {
        $originalName = $this->message->name;
        $this->actingAs($this->otherClient)
            ->put(route('messages.update', $this->message), [
                'contact_id' => $this->contact->id,
                'topic_id' => $this->topic->id,
                'name' => 'Client Update',
                'email' => $this->client->email,
                'subject' => 'Chanaged Subject',
                'message' => 'Changed Message',
            ])
            ->assertForbidden();
        expect($this->message->fresh()->name)->toBe($originalName);
    });

    test('staff can update another clients message', function (): void {
        $this->actingAs($this->staff)
            ->put(route('messages.update', $this->message), [
                'contact_id' => $this->contact->id,
                'topic_id' => $this->topic->id,
                'name' => 'Staff Update',
                'email' => $this->staff->email,
                'subject' => 'Chanaged Subject',
                'message' => 'Changed Message',
            ])
            ->assertRedirect(route('messages.index'));
        expect($this->message->fresh()->name)->toBe('Staff Update');
    });
});

describe('Authorised Delete Action', function (): void {
    test('staff cannot delete any message', function (): void {
        $this->actingAs($this->staff)
            ->get(route('messages.delete-confirm', $this->message))
            ->assertForbidden();
        $this->actingAs($this->staff)
            ->delete(route('messages.destroy', $this->message), [
                'confirmation_name' => $this->message->name,
            ])
            ->assertForbidden();
        $this->assertDatabaseHas('messages', ['id' => $this->message->id]);
    });

    test('admin can delete another clients message', function (): void {
        $this->actingAs($this->admin)
            ->get(route('messages.delete-confirm', $this->message))
            ->assertOk();
        $this->actingAs($this->admin)
            ->delete(route('messages.destroy', $this->message), [
                'confirmation_name' => $this->message->name,
            ])
            ->assertRedirect(route('messages.index'));
        $this->assertDatabaseMissing('messages', ['id' => $this->message->id]);
    });
});
