<?php

namespace App\Message\Adapter;

use App\Conversation\Port\ConversationRepositoryInterface;
use App\Message\Flow\DeleteMessage;
use App\Message\Flow\EditMessage;
use App\Message\Flow\ListMessages;
use App\Message\Flow\SendMessage;
use App\Message\Port\MessageRepositoryInterface;
use App\Shared\Events\EventBusInterface;
use Illuminate\Http\Request;

final class MessageController
{
    public function __construct(
        private SendMessage $sendMessage,
        private EditMessage $editMessage,
        private DeleteMessage $deleteMessage,
        private ListMessages $listMessages,
        private MessageRepositoryInterface $messageRepository,
        private ConversationRepositoryInterface $conversationRepository,
        private EventBusInterface $eventBus,
    ) {}

    public function index(string $conversationId, Request $request)
    {
        $result = $this->listMessages->execute(
            conversationId: $conversationId,
            limit: 50,
            offset: 0,
            repository: $this->messageRepository,
        );

        return response()->json([
            'messages' => $result->messages(),
        ]);
    }

    public function store(Request $request, string $conversationId)
    {
        $request->validate([
            'content' => 'required|string|max:5000',
        ]);

        $result = $this->sendMessage->execute(
            userId: (string) $request->user()->id,
            conversationId: $conversationId,
            content: $request->input('content'),
            messageRepository: $this->messageRepository,
            conversationRepository: $this->conversationRepository,
            eventBus: $this->eventBus,
        );

        if (!$result->success()) {
            return response()->json(['error' => $result->error()], 422);
        }

        return response()->json([
            'message' => $result->message(),
        ], 201);
    }

    public function update(Request $request, string $conversationId, string $id)
    {
        $request->validate([
            'content' => 'required|string|max:5000',
        ]);

        $result = $this->editMessage->execute(
            userId: (string) $request->user()->id,
            messageId: $id,
            content: $request->input('content'),
            messageRepository: $this->messageRepository,
        );

        if (!$result->success()) {
            return response()->json(['error' => $result->error()], 422);
        }

        return response()->json([
            'message' => $result->message(),
        ]);
    }

    public function destroy(string $conversationId, string $id, Request $request)
    {
        $result = $this->deleteMessage->execute(
            userId: (string) $request->user()->id,
            messageId: $id,
            messageRepository: $this->messageRepository,
        );

        if (!$result->success()) {
            return response()->json(['error' => $result->error()], 422);
        }

        return response()->json(['message' => 'Message deleted']);
    }
}
