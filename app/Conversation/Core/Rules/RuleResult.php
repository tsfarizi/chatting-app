<?php

namespace App\Conversation\Core\Rules;

final readonly class RuleResult
{
    private function __construct(
        private bool $passed,
        private ?string $reason = null,
    ) {}

    public static function pass(): self
    {
        return new self(passed: true);
    }

    public static function fail(string $reason): self
    {
        return new self(passed: false, reason: $reason);
    }

    public function passed(): bool
    {
        return $this->passed;
    }

    public function reason(): ?string
    {
        return $this->reason;
    }
}
