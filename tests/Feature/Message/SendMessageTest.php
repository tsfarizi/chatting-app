<?php

namespace Tests\Feature\Message;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(RefreshDatabase::class);

it('can send a message to a conversation', function () {
    $user = User::create([
        'name' => 'Sender',
        'email' => 'sender@example.com',
        'password' => bcrypt('password'),
    ]);

    $conversation = Conversation::create([
        'type' => 'private',
        'created_by' => $user->id,
    ]);

    $conversation->users()->attach($user->id);

    $response = $this->actingAs($user)->post("/conversations/{$conversation->id}/messages", [
        'content' => 'Hello world!',
    ]);

    $response->assertStatus(201);
    $this->assertDatabaseHas('messages', [
        'conversation_id' => $conversation->id,
        'user_id' => $user->id,
        'content' => 'Hello world!',
    ]);
});

it('can list messages in a conversation', function () {
    $user = User::create([
        'name' => 'User',
        'email' => 'user@example.com',
        'password' => bcrypt('password'),
    ]);

    $conversation = Conversation::create([
        'type' => 'private',
        'created_by' => $user->id,
    ]);

    $conversation->users()->attach($user->id);

    $response = $this->actingAs($user)->get("/conversations/{$conversation->id}/messages");

    $response->assertStatus(200);
});

it('can edit own message', function () {
    $user = User::create([
        'name' => 'Sender',
        'email' => 'sender@example.com',
        'password' => bcrypt('password'),
    ]);

    $conversation = Conversation::create([
        'type' => 'private',
        'created_by' => $user->id,
    ]);

    $conversation->users()->attach($user->id);

    $message = \App\Models\Message::create([
        'conversation_id' => $conversation->id,
        'user_id' => $user->id,
        'content' => 'Original message',
        'type' => 'text',
    ]);

    $response = $this->actingAs($user)->put("/conversations/{$conversation->id}/messages/{$message->id}", [
        'content' => 'Edited message',
    ]);

    $response->assertStatus(200);
    $this->assertDatabaseHas('messages', [
        'id' => $message->id,
        'content' => 'Edited message',
    ]);
});

it('can delete own message', function () {
    $user = User::create([
        'name' => 'Sender',
        'email' => 'sender@example.com',
        'password' => bcrypt('password'),
    ]);

    $conversation = Conversation::create([
        'type' => 'private',
        'created_by' => $user->id,
    ]);

    $conversation->users()->attach($user->id);

    $message = \App\Models\Message::create([
        'conversation_id' => $conversation->id,
        'user_id' => $user->id,
        'content' => 'Delete me',
        'type' => 'text',
    ]);

    $response = $this->actingAs($user)->delete("/conversations/{$conversation->id}/messages/{$message->id}");

    $response->assertStatus(200);
    $this->assertSoftDeleted('messages', ['id' => $message->id]);
});
