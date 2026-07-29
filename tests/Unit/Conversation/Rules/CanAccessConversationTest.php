<?php

namespace Tests\Unit\Conversation\Rules;

use App\Conversation\Core\Rules\CanAccessConversation;
use App\Conversation\Port\ConversationRepositoryInterface;
use App\Models\Conversation;
use App\Models\User;
use Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    $this->rule = new CanAccessConversation();
});

it('allows access for conversation participant', function () {
    $conversation = new Conversation(['id' => '1', 'created_by' => '1']);
    $user = new User(['id' => '2']);

    $repo = $this->createMock(ConversationRepositoryInterface::class);
    $repo->method('findById')->willReturn($conversation);
    $repo->method('userInConversation')->willReturn(true);

    $result = $this->rule->validate(
        userId: '2',
        conversationId: '1',
        repository: $repo,
    );

    expect($result->passed())->toBeTrue();
});

it('denies access for non-participant', function () {
    $conversation = new Conversation(['id' => '1', 'created_by' => '1']);
    $user = new User(['id' => '3']);

    $repo = $this->createMock(ConversationRepositoryInterface::class);
    $repo->method('findById')->willReturn($conversation);
    $repo->method('userInConversation')->willReturn(false);

    $result = $this->rule->validate(
        userId: '3',
        conversationId: '1',
        repository: $repo,
    );

    expect($result->passed())->toBeFalse();
});

it('denies access for non-existent conversation', function () {
    $repo = $this->createMock(ConversationRepositoryInterface::class);
    $repo->method('findById')->willReturn(null);

    $result = $this->rule->validate(
        userId: '1',
        conversationId: '999',
        repository: $repo,
    );

    expect($result->passed())->toBeFalse();
});
