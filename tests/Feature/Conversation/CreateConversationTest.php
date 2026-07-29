<?php

namespace Tests\Feature\Conversation;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(RefreshDatabase::class);

it('can create a private conversation', function () {
    $user = User::create([
        'name' => 'Creator',
        'email' => 'creator@example.com',
        'password' => bcrypt('password'),
    ]);

    $participant = User::create([
        'name' => 'Participant',
        'email' => 'participant@example.com',
        'password' => bcrypt('password'),
    ]);

    $response = $this->actingAs($user)->post('/conversations', [
        'type' => 'private',
        'participant_email' => 'participant@example.com',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('conversations', [
        'type' => 'private',
        'created_by' => $user->id,
    ]);
});

it('can list conversations', function () {
    $user = User::create([
        'name' => 'User',
        'email' => 'user@example.com',
        'password' => bcrypt('password'),
    ]);

    $response = $this->actingAs($user)->get('/conversations');

    $response->assertStatus(200);
});

it('can show a conversation', function () {
    $user = User::create([
        'name' => 'User',
        'email' => 'user@example.com',
        'password' => bcrypt('password'),
    ]);

    $conversation = \App\Models\Conversation::create([
        'type' => 'private',
        'created_by' => $user->id,
    ]);

    $conversation->users()->attach($user->id);

    $response = $this->actingAs($user)->get("/conversations/{$conversation->id}");

    $response->assertStatus(200);
});

it('cannot access conversation not participating in', function () {
    $user = User::create([
        'name' => 'User',
        'email' => 'user@example.com',
        'password' => bcrypt('password'),
    ]);

    $otherUser = User::create([
        'name' => 'Other',
        'email' => 'other@example.com',
        'password' => bcrypt('password'),
    ]);

    $conversation = \App\Models\Conversation::create([
        'type' => 'private',
        'created_by' => $otherUser->id,
    ]);

    $conversation->users()->attach($otherUser->id);

    $response = $this->actingAs($user)->get("/conversations/{$conversation->id}");

    $response->assertStatus(404);
});
