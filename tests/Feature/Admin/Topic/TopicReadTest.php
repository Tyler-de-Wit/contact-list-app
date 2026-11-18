<?php

declare(strict_types=1);

use App\Models\Topic;
use App\Models\User;
use Database\Seeders\TopicAccessSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(TopicAccessSeeder::class);

    $this->user = User::factory()->create(['email_verified_at' => now()]);
    $this->user->assignRole('admin');
});

describe('Unauthenticated Read Action', function (): void {
    it('denies unauthenticated users from browsing topics', function (): void {
        $response = $this->get(route('admin.topics.index'));

        $response->assertRedirect(route('login'));
    });

    it('denies unauthenticated users from reading a topic', function (): void {
        $response = $this->get(route('admin.topics.show', 1));

        $response->assertRedirect(route('login'));
    });
});

describe('Authenticated Read Action', function (): void {
    it('shows topics when seeded', function (): void {
        Topic::factory()->count(3)->create([
            'user_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(
            route('admin.topics.index'),
        );

        $response->assertStatus(200);
        $response->assertSee(Topic::first()->name);
    });

    it('shows no topics message when none exist', function (): void {
        $response = $this->actingAs($this->user)->get(
            route('admin.topics.index'),
        );

        $response->assertStatus(200);
        $response->assertSee('No topics available');
    });

    it('shows topic when topic exists', function (): void {
        $topic = Topic::factory()->create();

        $response = $this->actingAs($this->user)->get(
            route('admin.topics.show', $topic->id),
        );

        $response->assertStatus(200);
        $response->assertSee(Topic::first()->name);
    });

    it('shows 404 when topic does not exist', function (): void {
        $response = $this->actingAs($this->user)->get(
            route('admin.topics.show', 0),
        );

        $response->assertStatus(404);
    });
});
