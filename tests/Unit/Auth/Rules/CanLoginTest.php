<?php

namespace Tests\Unit\Auth\Rules;

use App\Auth\Core\Rules\CanLogin;
use App\Auth\Port\UserRepositoryInterface;
use App\Models\User;
use Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    $this->rule = new CanLogin();
});

it('allows login with valid credentials', function () {
    $user = new User([
        'id' => 1,
        'email' => 'test@example.com',
        'password' => bcrypt('Password123!'),
    ]);

    $repo = $this->createMock(UserRepositoryInterface::class);
    $repo->method('findByEmail')->willReturn($user);

    $result = $this->rule->validate(
        email: 'test@example.com',
        password: 'Password123!',
        repository: $repo,
    );

    expect($result->passed())->toBeTrue();
});

it('rejects non-existent email', function () {
    $repo = $this->createMock(UserRepositoryInterface::class);
    $repo->method('findByEmail')->willReturn(null);

    $result = $this->rule->validate(
        email: 'nonexistent@example.com',
        password: 'Password123!',
        repository: $repo,
    );

    expect($result->passed())->toBeFalse();
    expect(strtolower($result->reason()))->toContain('invalid');
});

it('rejects wrong password', function () {
    $user = new User([
        'id' => 1,
        'email' => 'test@example.com',
        'password' => bcrypt('Password123!'),
    ]);

    $repo = $this->createMock(UserRepositoryInterface::class);
    $repo->method('findByEmail')->willReturn($user);

    $result = $this->rule->validate(
        email: 'test@example.com',
        password: 'WrongPassword',
        repository: $repo,
    );

    expect($result->passed())->toBeFalse();
    expect(strtolower($result->reason()))->toContain('invalid');
});

it('rejects empty email', function () {
    $repo = $this->createMock(UserRepositoryInterface::class);

    $result = $this->rule->validate(
        email: '',
        password: 'Password123!',
        repository: $repo,
    );

    expect($result->passed())->toBeFalse();
});

it('rejects empty password', function () {
    $repo = $this->createMock(UserRepositoryInterface::class);

    $result = $this->rule->validate(
        email: 'test@example.com',
        password: '',
        repository: $repo,
    );

    expect($result->passed())->toBeFalse();
});
