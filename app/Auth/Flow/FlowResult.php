<?php

namespace App\Auth\Flow;

use App\Models\User;

final readonly class FlowResult
{
    private function __construct(
        private bool $success,
        private ?User $user = null,
        private ?string $error = null,
    ) {}

    public static function ok(?User $user = null): self
    {
        return new self(success: true, user: $user);
    }

    public static function fail(string $error): self
    {
        return new self(success: false, error: $error);
    }

    public function success(): bool
    {
        return $this->success;
    }

    public function user(): ?User
    {
        return $this->user;
    }

    public function error(): ?string
    {
        return $this->error;
    }
}
