<?php

namespace App\Shared\Events;

final readonly class MessageSent
{
    public function __construct(
        public string $messageId,
        public string $conversationId,
        public string $senderId,
        public string $content,
        public string $createdAt,
    ) {}
}
