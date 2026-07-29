<?php

namespace Tests\Unit\Auth\Flow;

use App\Auth\Flow\RegisterUser;
use App\Auth\Port\UserRepositoryInterface;
use App\Models\User;
use Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    $this->flow = new RegisterUser();
});

it('registers a new user successfully', function () {
    $repo = $this->createMock(UserRepositoryInterface::class);
    $repo->method('emailExists')->willReturn(false);
    $repo->expects($this->once())->method('save')->willReturnCallback(function (User $user) {
        $user->id = 1;
    });

    $result = $this->flow->execute(
        name: 'Test User',
        email: 'test@example.com',
        password: 'Password123!',
        repository: $repo,
    );

    expect($result->success())->toBeTrue();
    expect($result->user())->toBeInstanceOf(User::class);
});

it('fails when validation fails', function () {
    $repo = $this->createMock(UserRepositoryInterface::class);
    $repo->method('emailExists')->willReturn(true);

    $result = $this->flow->execute(
        name: 'Test User',
        email: 'existing@example.com',
        password: 'Password123!',
        repository: $repo,
    );

    expect($result->success())->toBeFalse();
    expect($result->error())->toContain('already');
});
