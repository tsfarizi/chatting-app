<?php

namespace Tests\Unit\Shared;

use App\Models\Conversation;
use App\Models\ConversationUser;
use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

it('can create a user with chat fields', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password'),
        'is_online' => true,
        'last_seen_at' => now(),
    ]);

    expect($user)->toBeInstanceOf(User::class);
    expect($user->name)->toBe('Test User');
    expect($user->is_online)->toBeTrue();
    expect($user->last_seen_at)->not->toBeNull();
});

it('can create a private conversation', function () {
    $user = User::create([
        'name' => 'Creator',
        'email' => 'creator@example.com',
        'password' => bcrypt('password'),
    ]);

    $conversation = Conversation::create([
        'type' => 'private',
        'created_by' => $user->id,
    ]);

    expect($conversation)->toBeInstanceOf(Conversation::class);
    expect($conversation->type)->toBe('private');
    expect($conversation->created_by)->toBe($user->id);
});

it('can create a group conversation', function () {
    $user = User::create([
        'name' => 'Creator',
        'email' => 'creator@example.com',
        'password' => bcrypt('password'),
    ]);

    $conversation = Conversation::create([
        'type' => 'group',
        'name' => 'Test Group',
        'created_by' => $user->id,
    ]);

    expect($conversation->type)->toBe('group');
    expect($conversation->name)->toBe('Test Group');
});

it('can add users to conversation', function () {
    $user1 = User::create(['name' => 'User 1', 'email' => 'u1@example.com', 'password' => bcrypt('password')]);
    $user2 = User::create(['name' => 'User 2', 'email' => 'u2@example.com', 'password' => bcrypt('password')]);

    $conversation = Conversation::create([
        'type' => 'private',
        'created_by' => $user1->id,
    ]);

    $conversation->users()->attach($user1->id);
    $conversation->users()->attach($user2->id);

    expect($conversation->users)->toHaveCount(2);
});

it('can send a message to a conversation', function () {
    $user = User::create(['name' => 'Sender', 'email' => 'sender@example.com', 'password' => bcrypt('password')]);
    $conversation = Conversation::create(['type' => 'private', 'created_by' => $user->id]);

    $message = Message::create([
        'conversation_id' => $conversation->id,
        'user_id' => $user->id,
        'content' => 'Hello world',
        'type' => 'text',
    ]);

    expect($message)->toBeInstanceOf(Message::class);
    expect($message->content)->toBe('Hello world');
    expect($message->type)->toBe('text');
});

it('can soft delete a message', function () {
    $user = User::create(['name' => 'Sender', 'email' => 'sender@example.com', 'password' => bcrypt('password')]);
    $conversation = Conversation::create(['type' => 'private', 'created_by' => $user->id]);

    $message = Message::create([
        'conversation_id' => $conversation->id,
        'user_id' => $user->id,
        'content' => 'Delete me',
        'type' => 'text',
    ]);

    $message->update(['deleted_at' => now()]);

    expect($message->fresh()->deleted_at)->not->toBeNull();
});

it('Conversation model has correct relationships', function () {
    $user = User::create(['name' => 'User', 'email' => 'user@example.com', 'password' => bcrypt('password')]);
    $conversation = Conversation::create(['type' => 'group', 'name' => 'Group', 'created_by' => $user->id]);

    expect(method_exists($conversation, 'users'))->toBeTrue();
    expect(method_exists($conversation, 'messages'))->toBeTrue();
    expect(method_exists($conversation, 'creator'))->toBeTrue();
});

it('Message model has correct relationships', function () {
    $user = User::create(['name' => 'User', 'email' => 'user@example.com', 'password' => bcrypt('password')]);
    $conversation = Conversation::create(['type' => 'private', 'created_by' => $user->id]);
    $message = Message::create([
        'conversation_id' => $conversation->id,
        'user_id' => $user->id,
        'content' => 'Test',
        'type' => 'text',
    ]);

    expect(method_exists($message, 'conversation'))->toBeTrue();
    expect(method_exists($message, 'sender'))->toBeTrue();
});
