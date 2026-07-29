<?php

namespace App\Message\Core\Rules;

use App\Message\Port\MessageRepositoryInterface;

final class CanEditMessage
{
    public function validate(
        string $userId,
        string $messageId,
        MessageRepositoryInterface $messageRepository,
    ): RuleResult {
        $message = $messageRepository->findById($messageId);

        if ($message === null) {
            return RuleResult::fail('Message not found');
        }

        if ($message->user_id !== (int) $userId) {
            return RuleResult::fail('You can only edit your own messages');
        }

        if ($message->deleted_at !== null) {
            return RuleResult::fail('Cannot edit a deleted message');
        }

        return RuleResult::pass();
    }
}
