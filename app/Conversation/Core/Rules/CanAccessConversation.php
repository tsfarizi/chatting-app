<?php

namespace App\Conversation\Core\Rules;

use App\Conversation\Port\ConversationRepositoryInterface;

final class CanAccessConversation
{
    public function validate(
        string $userId,
        string $conversationId,
        ConversationRepositoryInterface $repository,
    ): RuleResult {
        $conversation = $repository->findById($conversationId);

        if ($conversation === null) {
            return RuleResult::fail('Conversation not found');
        }

        if (!$repository->userInConversation($userId, $conversationId)) {
            return RuleResult::fail('You are not a participant in this conversation');
        }

        return RuleResult::pass();
    }
}
