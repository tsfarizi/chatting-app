<?php

namespace App\Conversation\Port;

use App\Models\Conversation;

interface ConversationRepositoryInterface
{
    public function findById(string $id): ?Conversation;

    public function findByUser(string $userId): array;

    public function save(Conversation $conversation): void;

    public function userInConversation(string $userId, string $conversationId): bool;

    public function addParticipant(string $conversationId, string $userId): void;

    public function search(string $query, string $userId): array;
}
