<?php

namespace App\Message\Flow;

use App\Message\Core\Rules\CanDeleteMessage;
use App\Message\Port\MessageRepositoryInterface;

final class DeleteMessage
{
    public function __construct(
        private ?CanDeleteMessage $rule = null,
    ) {
        $this->rule ??= new CanDeleteMessage();
    }

    public function execute(
        string $userId,
        string $messageId,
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

        $messageRepository->softDelete($messageId);

        return FlowResult::ok();
    }
}
