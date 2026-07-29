<?php

namespace App\Message\Flow;

use App\Message\Port\MessageRepositoryInterface;

final class ListMessages
{
    public function execute(
        string $conversationId,
        int $limit = 50,
        int $offset = 0,
        MessageRepositoryInterface $repository,
    ): FlowResult {
        $messages = $repository->findByConversation($conversationId, $limit, $offset);

        return FlowResult::okList($messages);
    }
}
