<?php

namespace App\Shared\Events;

final readonly class ConversationCreated
{
    public function __construct(
        public string $conversationId,
        public string $type,
        public string $createdBy,
        public array $participantIds,
        public string $createdAt,
    ) {}
}
