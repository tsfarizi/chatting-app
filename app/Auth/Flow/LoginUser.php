<?php

namespace App\Auth\Flow;

use App\Auth\Core\Rules\CanLogin;
use App\Auth\Port\UserRepositoryInterface;

final class LoginUser
{
    public function __construct(
        private ?CanLogin $rule = null,
    ) {
        $this->rule ??= new CanLogin();
    }

    public function execute(
        string $email,
        string $password,
        UserRepositoryInterface $repository,
    ): FlowResult {
        $validation = $this->rule->validate(
            email: $email,
            password: $password,
            repository: $repository,
        );

        if (!$validation->passed()) {
            return FlowResult::fail($validation->reason());
        }

        $user = $repository->findByEmail($email);

        return FlowResult::ok($user);
    }
}
