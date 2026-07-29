<?php

namespace App\Auth\Flow;

use App\Auth\Core\Rules\CanRegister;
use App\Auth\Port\UserRepositoryInterface;
use App\Models\User;

final class RegisterUser
{
    public function __construct(
        private ?CanRegister $rule = null,
    ) {
        $this->rule ??= new CanRegister();
    }

    public function execute(
        string $name,
        string $email,
        string $password,
        UserRepositoryInterface $repository,
    ): FlowResult {
        $validation = $this->rule->validate(
            name: $name,
            email: $email,
            password: $password,
            repository: $repository,
        );

        if (!$validation->passed()) {
            return FlowResult::fail($validation->reason());
        }

        $user = new User();
        $user->name = $name;
        $user->email = $email;
        $user->password = $password;
        $repository->save($user);

        return FlowResult::ok($user);
    }
}
