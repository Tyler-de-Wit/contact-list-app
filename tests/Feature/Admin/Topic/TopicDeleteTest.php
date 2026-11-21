<?php

declare(strict_types=1);

use App\Models\User;
use Database\Seeders\TopicAccessSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(TopicAccessSeeder::class);

    $this->user = User::factory()->create(['email_verified_at' => now()]);
    $this->user->assignRole('admin');

    $this->topic = $this->user->topics()->create([
        'name' => 'Sales, Support',
        'available' => true,
    ]);
});

describe('Unauthenticated Delete Action', function (): void {
    it(
        'denies unauthenticated users from delete topic confirmation via GET',
        function (): void {
            $response = $this->get(route('admin.topics.delete-confirm', 1));

            $response->assertRedirect(route('login'));
        },
    );

    it(
        'denies unauthenticated users from destroying a topic',
        function (): void {
            $response = $this->delete(route('admin.topics.destroy', 1));

            $response->assertRedirect(route('login'));
        },
    );
});

describe('Authenticated Delete Action', function (): void {
    it('shows delete confirmation for existing topic', function (): void {
        $response = $this->actingAs($this->user)->get(
            route('admin.topics.delete-confirm', $this->topic),
        );

        $response->assertStatus(200);
        $response->assertSee('Confirm Delete');
    });

    it('redirects when deleting missing topic', function (): void {
        $response = $this->actingAs($this->user)->get(
            route('admin.topics.delete-confirm', 999),
        );

        $response->assertRedirect(route('admin.topics.index'));
        $response->assertSessionHas('error');
    });

    it('fails destroy when topic missing', function (): void {
        $response = $this->actingAs($this->user)->delete(
            route('admin.topics.destroy', 999),
            ['confirmation_name' => 'name'],
        );

        $response->assertRedirect(route('admin.topics.index'));
        $response->assertSessionHas('error');
    });

    it('requires confirmation before deleting', function (): void {
        $response = $this->actingAs($this->user)
            ->from(route('admin.topics.delete-confirm', $this->topic))
            ->delete(
                route('admin.topics.destroy', $this->topic),
                [
                    'confirmation_name' => null,
                ],
            );

        $response->assertRedirect(
            route('admin.topics.delete-confirm', $this->topic),
        );
        $response->assertSessionHasErrors('confirmation_name');
    });

    it('deletes topic with valid confirmation', function (): void {
        $response = $this->actingAs($this->user)->delete(
            route('admin.topics.destroy', $this->topic),
            [
                'confirmation_name' => $this->topic->name,
            ],
        );

        $response->assertRedirect(route('admin.topics.index'));
        $this->assertDatabaseMissing('topics', [
            'id' => $this->topic->id,
        ]);
    });
});
