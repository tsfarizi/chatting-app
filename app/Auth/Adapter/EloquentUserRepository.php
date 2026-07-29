<?php

namespace App\Auth\Adapter;

use App\Auth\Port\UserRepositoryInterface;
use App\Models\User;

final class EloquentUserRepository implements UserRepositoryInterface
{
    public function findById(string $id): ?User
    {
        return User::find($id);
    }

    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    public function save(User $user): void
    {
        $user->save();
    }

    public function emailExists(string $email): bool
    {
        return User::where('email', $email)->exists();
    }
}
