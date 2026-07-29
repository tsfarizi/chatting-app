<?php

namespace App\Message\Flow;

use App\Conversation\Port\ConversationRepositoryInterface;
use App\Message\Core\Rules\CanSendMessage;
use App\Message\Port\MessageRepositoryInterface;
use App\Models\Message;
use App\Shared\Events\EventBusInterface;
use App\Shared\Events\MessageSent;

final class SendMessage
{
    public function __construct(
        private ?CanSendMessage $rule = null,
    ) {
        $this->rule ??= new CanSendMessage();
    }

    public function execute(
        string $userId,
        string $conversationId,
        string $content,
        MessageRepositoryInterface $messageRepository,
        ConversationRepositoryInterface $conversationRepository,
        EventBusInterface $eventBus,
    ): FlowResult {
        $validation = $this->rule->validate(
            userId: $userId,
            conversationId: $conversationId,
            content: $content,
            conversationRepository: $conversationRepository,
        );

        if (!$validation->passed()) {
            return FlowResult::fail($validation->reason());
        }

        $message = new Message();
        $message->conversation_id = $conversationId;
        $message->user_id = $userId;
        $message->content = $content;
        $message->type = 'text';
        $messageRepository->save($message);

        $eventBus->dispatch(new MessageSent(
            messageId: $message->id,
            conversationId: $conversationId,
            senderId: $userId,
            content: $content,
            createdAt: $message->created_at->toIso8601String(),
        ));

        return FlowResult::okMessage($message);
    }
}
