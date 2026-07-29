<?php

namespace Tests\Unit\Conversation\Rules;

use App\Auth\Port\UserRepositoryInterface;
use App\Conversation\Core\Rules\CanCreateConversation;
use App\Models\User;
use Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    $this->rule = new CanCreateConversation();
});

it('allows private conversation with valid participant', function () {
    $user = new User(['id' => '1', 'name' => 'User 1']);
    $participant = new User(['id' => '2', 'name' => 'User 2']);

    $repo = $this->createMock(UserRepositoryInterface::class);
    $repo->method('findById')->willReturnMap([
        ['1', $user],
        ['2', $participant],
    ]);

    $result = $this->rule->validate(
        creatorId: '1',
        type: 'private',
        participantIds: ['2'],
        repository: $repo,
    );

    expect($result->passed())->toBeTrue();
});

it('rejects private conversation with self', function () {
    $user = new User(['id' => '1', 'name' => 'User 1']);

    $repo = $this->createMock(UserRepositoryInterface::class);
    $repo->method('findById')->willReturn($user);

    $result = $this->rule->validate(
        creatorId: '1',
        type: 'private',
        participantIds: ['1'],
        repository: $repo,
    );

    expect($result->passed())->toBeFalse();
});

it('rejects invalid conversation type', function () {
    $repo = $this->createMock(UserRepositoryInterface::class);

    $result = $this->rule->validate(
        creatorId: '1',
        type: 'invalid',
        participantIds: [],
        repository: $repo,
    );

    expect($result->passed())->toBeFalse();
});

it('allows group conversation with multiple participants', function () {
    $repo = $this->createMock(UserRepositoryInterface::class);
    $repo->method('findById')->willReturn(new User(['id' => '1']));

    $result = $this->rule->validate(
        creatorId: '1',
        type: 'group',
        participantIds: ['2', '3'],
        repository: $repo,
    );

    expect($result->passed())->toBeTrue();
});
