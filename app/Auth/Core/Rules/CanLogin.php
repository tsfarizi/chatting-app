<?php

namespace App\Auth\Core\Rules;

use App\Auth\Port\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;

final class CanLogin
{
    public function validate(
        string $email,
        string $password,
        UserRepositoryInterface $repository,
    ): RuleResult {
        if (empty(trim($email))) {
            return RuleResult::fail('Email is required');
        }

        if (empty($password)) {
            return RuleResult::fail('Password is required');
        }

        $user = $repository->findByEmail($email);

        if ($user === null) {
            return RuleResult::fail('Invalid email or password');
        }

        if (!Hash::check($password, $user->password)) {
            return RuleResult::fail('Invalid email or password');
        }

        return RuleResult::pass();
    }
}
