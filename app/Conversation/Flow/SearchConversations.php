<?php

namespace App\Conversation\Flow;

use App\Conversation\Port\ConversationRepositoryInterface;

final class SearchConversations
{
    public function execute(
        string $query,
        string $userId,
        ConversationRepositoryInterface $repository,
    ): FlowResult {
        $conversations = $repository->search($query, $userId);

        return FlowResult::okList($conversations);
    }
}
