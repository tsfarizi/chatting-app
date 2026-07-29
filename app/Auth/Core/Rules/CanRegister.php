<?php

namespace App\Auth\Core\Rules;

use App\Auth\Port\UserRepositoryInterface;

final class CanRegister
{
    public function validate(
        string $name,
        string $email,
        string $password,
        UserRepositoryInterface $repository,
    ): RuleResult {
        if (empty(trim($name))) {
            return RuleResult::fail('Name is required');
        }

        if (strlen($name) < 2) {
            return RuleResult::fail('Name must be at least 2 characters');
        }

        if (empty(trim($email))) {
            return RuleResult::fail('Email is required');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return RuleResult::fail('Email format is invalid');
        }

        if ($repository->emailExists($email)) {
            return RuleResult::fail('Email is already registered');
        }

        if (strlen($password) < 8) {
            return RuleResult::fail('Password must be at least 8 characters');
        }

        if (!preg_match('/[A-Z]/', $password)) {
            return RuleResult::fail('Password must contain at least one uppercase letter');
        }

        if (!preg_match('/[a-z]/', $password)) {
            return RuleResult::fail('Password must contain at least one lowercase letter');
        }

        if (!preg_match('/[0-9]/', $password)) {
            return RuleResult::fail('Password must contain at least one number');
        }

        return RuleResult::pass();
    }
}
