<?php

namespace App\Conversation\Flow;

use App\Conversation\Port\ConversationRepositoryInterface;

final class ListConversations
{
    public function execute(
        string $userId,
        ConversationRepositoryInterface $repository,
    ): FlowResult {
        $conversations = $repository->findByUser($userId);

        return FlowResult::okList($conversations);
    }
}
