<?php

namespace App\Message\Flow;

use App\Models\Message;

final readonly class FlowResult
{
    private function __construct(
        private bool $success,
        private ?Message $message = null,
        private ?array $messages = null,
        private ?string $error = null,
    ) {}

    public static function okMessage(Message $message): self
    {
        return new self(success: true, message: $message);
    }

    public static function okList(array $messages): self
    {
        return new self(success: true, messages: $messages);
    }

    public static function ok(): self
    {
        return new self(success: true);
    }

    public static function fail(string $error): self
    {
        return new self(success: false, error: $error);
    }

    public function success(): bool
    {
        return $this->success;
    }

    public function message(): ?Message
    {
        return $this->message;
    }

    public function messages(): ?array
    {
        return $this->messages;
    }

    public function error(): ?string
    {
        return $this->error;
    }
}
