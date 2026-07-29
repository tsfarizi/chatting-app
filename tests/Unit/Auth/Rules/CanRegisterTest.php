<?php

namespace Tests\Unit\Auth\Rules;

use App\Auth\Core\Rules\CanRegister;
use App\Auth\Port\UserRepositoryInterface;
use Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    $this->rule = new CanRegister();
});

it('allows registration with valid data', function () {
    $repo = $this->createMock(UserRepositoryInterface::class);
    $repo->method('emailExists')->willReturn(false);

    $result = $this->rule->validate(
        name: 'Test User',
        email: 'test@example.com',
        password: 'Password123!',
        repository: $repo,
    );

    expect($result->passed())->toBeTrue();
});

it('rejects empty name', function () {
    $repo = $this->createMock(UserRepositoryInterface::class);

    $result = $this->rule->validate(
        name: '',
        email: 'test@example.com',
        password: 'Password123!',
        repository: $repo,
    );

    expect($result->passed())->toBeFalse();
    expect(strtolower($result->reason()))->toContain('name');
});

it('rejects invalid email', function () {
    $repo = $this->createMock(UserRepositoryInterface::class);

    $result = $this->rule->validate(
        name: 'Test User',
        email: 'not-an-email',
        password: 'Password123!',
        repository: $repo,
    );

    expect($result->passed())->toBeFalse();
    expect(strtolower($result->reason()))->toContain('email');
});

it('rejects duplicate email', function () {
    $repo = $this->createMock(UserRepositoryInterface::class);
    $repo->method('emailExists')->willReturn(true);

    $result = $this->rule->validate(
        name: 'Test User',
        email: 'existing@example.com',
        password: 'Password123!',
        repository: $repo,
    );

    expect($result->passed())->toBeFalse();
    expect(strtolower($result->reason()))->toContain('already');
});

it('rejects short password', function () {
    $repo = $this->createMock(UserRepositoryInterface::class);
    $repo->method('emailExists')->willReturn(false);

    $result = $this->rule->validate(
        name: 'Test User',
        email: 'test@example.com',
        password: '123',
        repository: $repo,
    );

    expect($result->passed())->toBeFalse();
    expect(strtolower($result->reason()))->toContain('password');
});
