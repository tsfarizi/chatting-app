<?php

namespace Tests\Unit\Auth\Flow;

use App\Auth\Flow\LoginUser;
use App\Auth\Port\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    $this->flow = new LoginUser();
});

it('logs in a user with valid credentials', function () {
    $user = new User([
        'id' => 1,
        'email' => 'test@example.com',
        'password' => Hash::make('Password123!'),
    ]);

    $repo = $this->createMock(UserRepositoryInterface::class);
    $repo->method('findByEmail')->willReturn($user);

    $result = $this->flow->execute(
        email: 'test@example.com',
        password: 'Password123!',
        repository: $repo,
    );

    expect($result->success())->toBeTrue();
    expect($result->user())->toBeInstanceOf(User::class);
});

it('fails with invalid credentials', function () {
    $repo = $this->createMock(UserRepositoryInterface::class);
    $repo->method('findByEmail')->willReturn(null);

    $result = $this->flow->execute(
        email: 'wrong@example.com',
        password: 'WrongPassword',
        repository: $repo,
    );

    expect($result->success())->toBeFalse();
    expect($result->error())->toContain('Invalid');
});
