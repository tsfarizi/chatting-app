<?php

namespace App\Conversation\Adapter;

use App\Conversation\Port\ConversationRepositoryInterface;
use App\Models\Conversation;

final class EloquentConversationRepository implements ConversationRepositoryInterface
{
    public function findById(string $id): ?Conversation
    {
        return Conversation::find($id);
    }

    public function findByUser(string $userId): array
    {
        return Conversation::whereHas('users', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->with('users')->get()->toArray();
    }

    public function save(Conversation $conversation): void
    {
        $conversation->save();
    }

    public function userInConversation(string $userId, string $conversationId): bool
    {
        return Conversation::find($conversationId)
            ->users()
            ->where('user_id', $userId)
            ->exists();
    }

    public function addParticipant(string $conversationId, string $userId): void
    {
        $conversation = Conversation::find($conversationId);
        if ($conversation) {
            $conversation->users()->attach($userId);
        }
    }

    public function search(string $query, string $userId): array
    {
        return Conversation::whereHas('users', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })
        ->where(function ($q) use ($query) {
            $q->where('name', 'like', "%{$query}%")
              ->orWhere('type', 'like', "%{$query}%");
        })
        ->with('users')
        ->get()
        ->toArray();
    }
}
