<?php

namespace App\Message\Flow;

use App\Message\Core\Rules\CanEditMessage;
use App\Message\Port\MessageRepositoryInterface;

final class EditMessage
{
    public function __construct(
        private ?CanEditMessage $rule = null,
    ) {
        $this->rule ??= new CanEditMessage();
    }

    public function execute(
        string $userId,
        string $messageId,
        string $content,
        MessageRepositoryInterface $messageRepository,
    ): FlowResult {
        $validation = $this->rule->validate(
            userId: $userId,
            messageId: $messageId,
            messageRepository: $messageRepository,
        );

        if (!$validation->passed()) {
            return FlowResult::fail($validation->reason());
        }

        $messageRepository->updateContent($messageId, $content);

        $message = $messageRepository->findById($messageId);

        return FlowResult::okMessage($message);
    }
}
