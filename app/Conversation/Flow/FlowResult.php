<?php

namespace App\Conversation\Flow;

use App\Models\Conversation;

final readonly class FlowResult
{
    private function __construct(
        private bool $success,
        private ?Conversation $conversation = null,
        private ?array $conversations = null,
        private ?string $error = null,
    ) {}

    public static function okConversation(Conversation $conversation): self
    {
        return new self(success: true, conversation: $conversation);
    }

    public static function okList(array $conversations): self
    {
        return new self(success: true, conversations: $conversations);
    }

    public static function fail(string $error): self
    {
        return new self(success: false, error: $error);
    }

    public function success(): bool
    {
        return $this->success;
    }

    public function conversation(): ?Conversation
    {
        return $this->conversation;
    }

    public function conversations(): ?array
    {
        return $this->conversations;
    }

    public function error(): ?string
    {
        return $this->error;
    }
}
