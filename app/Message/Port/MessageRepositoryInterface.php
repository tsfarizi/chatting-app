<?php

namespace App\Message\Port;

use App\Models\Message;

interface MessageRepositoryInterface
{
    public function findById(string $id): ?Message;

    public function findByConversation(string $conversationId, int $limit = 50, int $offset = 0): array;

    public function save(Message $message): void;

    public function softDelete(string $messageId): void;

    public function updateContent(string $messageId, string $content): void;
}
