<?php

namespace App\Conversation\Flow;

use App\Auth\Port\UserRepositoryInterface;
use App\Conversation\Core\Rules\CanCreateConversation;
use App\Conversation\Port\ConversationRepositoryInterface;
use App\Models\Conversation;
use App\Shared\Events\ConversationCreated;
use App\Shared\Events\EventBusInterface;

final class CreateConversation
{
    public function __construct(
        private ?CanCreateConversation $rule = null,
    ) {
        $this->rule ??= new CanCreateConversation();
    }

    public function execute(
        string $creatorId,
        string $type,
        string $name,
        array $participantIds,
        ConversationRepositoryInterface $conversationRepository,
        UserRepositoryInterface $userRepository,
        EventBusInterface $eventBus,
    ): FlowResult {
        $validation = $this->rule->validate(
            creatorId: $creatorId,
            type: $type,
            participantIds: $participantIds,
            repository: $userRepository,
        );

        if (!$validation->passed()) {
            return FlowResult::fail($validation->reason());
        }

        $conversation = new Conversation();
        $conversation->type = $type;
        $conversation->name = $name;
        $conversation->created_by = $creatorId;
        $conversationRepository->save($conversation);

        $conversationRepository->addParticipant($conversation->id, $creatorId);

        foreach ($participantIds as $participantId) {
            $conversationRepository->addParticipant($conversation->id, $participantId);
        }

        $allParticipants = array_merge([$creatorId], $participantIds);
        $eventBus->dispatch(new ConversationCreated(
            conversationId: $conversation->id,
            type: $type,
            createdBy: $creatorId,
            participantIds: $allParticipants,
            createdAt: $conversation->created_at->toIso8601String(),
        ));

        return FlowResult::okConversation($conversation);
    }
}
