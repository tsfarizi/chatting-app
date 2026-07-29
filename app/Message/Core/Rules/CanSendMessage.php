<?php

namespace App\Message\Core\Rules;

use App\Conversation\Port\ConversationRepositoryInterface;

final class CanSendMessage
{
    public function validate(
        string $userId,
        string $conversationId,
        string $content,
        ConversationRepositoryInterface $conversationRepository,
    ): RuleResult {
        if (empty(trim($content))) {
            return RuleResult::fail('Message content cannot be empty');
        }

        if (strlen($content) > 5000) {
            return RuleResult::fail('Message content is too long');
        }

        if (!$conversationRepository->userInConversation($userId, $conversationId)) {
            return RuleResult::fail('You are not a participant in this conversation');
        }

        return RuleResult::pass();
    }
}
