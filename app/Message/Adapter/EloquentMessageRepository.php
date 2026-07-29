<?php

namespace App\Message\Adapter;

use App\Message\Port\MessageRepositoryInterface;
use App\Models\Message;

final class EloquentMessageRepository implements MessageRepositoryInterface
{
    public function findById(string $id): ?Message
    {
        return Message::find($id);
    }

    public function findByConversation(string $conversationId, int $limit = 50, int $offset = 0): array
    {
        return Message::where('conversation_id', $conversationId)
            ->whereNull('deleted_at')
            ->orderBy('created_at', 'asc')
            ->skip($offset)
            ->take($limit)
            ->get()
            ->toArray();
    }

    public function save(Message $message): void
    {
        $message->save();
    }

    public function softDelete(string $messageId): void
    {
        Message::where('id', $messageId)->update(['deleted_at' => now()]);
    }

    public function updateContent(string $messageId, string $content): void
    {
        Message::where('id', $messageId)->update([
            'content' => $content,
            'edited_at' => now(),
        ]);
    }
}
