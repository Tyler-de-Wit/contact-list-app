<?php

declare(strict_types=1);

use App\Models\Topic;
use App\Models\User;
use Database\Seeders\TopicAccessSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(TopicAccessSeeder::class);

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

    $this->topic = Topic::factory()->create(['user_id' => $this->client->id]);
});

describe('Authorised Read Action', function (): void {
    test(
        'client can view own topic but not another clients topic',
        function (): void {
            $this->actingAs($this->client)
                ->get(route('topics.show', $this->topic))
                ->assertOk();
            $this->actingAs($this->otherClient)
                ->get(route('topics.show', $this->topic))
                ->assertForbidden();
        },
    );

    test('staff can view and edit another clients topic', function (): void {
        $this->actingAs($this->staff)
            ->get(route('topics.show', $this->topic))
            ->assertOk();
        $this->actingAs($this->staff)
            ->get(route('topics.edit', $this->topic))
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
    test('client cannot update another clients topic', function (): void {
        $originalName = $this->topic->name;
        $this->actingAs($this->otherClient)
            ->put(route('topics.update', $this->topic), [
                'name' => 'Changed Name',
                'description' => 'Unauthorised edit',
                'available' => 1,
            ])
            ->assertForbidden();
        expect($this->topic->fresh()->name)->toBe($originalName);
    });

    test('staff can update another clients topic', function (): void {
        $this->actingAs($this->staff)
            ->put(route('topics.update', $this->topic), [
                'name' => 'Staff Update',
                'description' => 'Authorised edit',
                'available' => 1,
            ])
            ->assertRedirect(route('topics.index'));
        expect($this->topic->fresh()->name)->toBe('Staff Update');
    });
});

describe('Authorised Delete Action', function (): void {
    test('staff cannot delete any topic', function (): void {
        $this->actingAs($this->staff)
            ->get(route('topics.delete-confirm', $this->topic))
            ->assertForbidden();
        $this->actingAs($this->staff)
            ->delete(route('topics.destroy', $this->topic), [
                'confirmation_name' => $this->topic->name,
            ])
            ->assertForbidden();
        $this->assertDatabaseHas('topics', ['id' => $this->topic->id]);
    });

    test('admin can delete another clients topic', function (): void {
        $this->actingAs($this->admin)
            ->get(route('topics.delete-confirm', $this->topic))
            ->assertOk();
        $this->actingAs($this->admin)
            ->delete(route('topics.destroy', $this->topic), [
                'confirmation_name' => $this->topic->name,
            ])
            ->assertRedirect(route('topics.index'));
        $this->assertDatabaseMissing('topics', ['id' => $this->topic->id]);
    });
});
