<?php

namespace App\Conversation\Adapter;

use App\Auth\Port\UserRepositoryInterface;
use App\Conversation\Flow\CreateConversation;
use App\Conversation\Flow\ListConversations;
use App\Conversation\Flow\SearchConversations;
use App\Conversation\Port\ConversationRepositoryInterface;
use App\Shared\Events\EventBusInterface;
use Illuminate\Http\Request;

final class ConversationController
{
    public function __construct(
        private CreateConversation $createConversation,
        private ListConversations $listConversations,
        private SearchConversations $searchConversations,
        private ConversationRepositoryInterface $conversationRepository,
        private UserRepositoryInterface $userRepository,
        private EventBusInterface $eventBus,
    ) {}

    public function index(Request $request)
    {
        $result = $this->listConversations->execute(
            userId: (string) $request->user()->id,
            repository: $this->conversationRepository,
        );

        return view('conversations.index', [
            'conversations' => $result->conversations(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:private,group',
            'name' => 'nullable|string|max:255',
            'participant_email' => 'required|email',
        ]);

        $participant = $this->userRepository->findByEmail($request->input('participant_email'));

        if (!$participant) {
            return back()->withErrors(['participant_email' => 'User not found'])->withInput();
        }

        $result = $this->createConversation->execute(
            creatorId: (string) $request->user()->id,
            type: $request->input('type'),
            name: $request->input('name', ''),
            participantIds: [(string) $participant->id],
            conversationRepository: $this->conversationRepository,
            userRepository: $this->userRepository,
            eventBus: $this->eventBus,
        );

        if (!$result->success()) {
            return back()->withErrors(['type' => $result->error()])->withInput();
        }

        return redirect()->route('conversations.show', $result->conversation()->id);
    }

    public function show(string $id, Request $request)
    {
        $conversation = $this->conversationRepository->findById($id);

        if (!$conversation || !$this->conversationRepository->userInConversation((string) $request->user()->id, $id)) {
            abort(404);
        }

        return view('conversations.show', [
            'conversation' => $conversation,
        ]);
    }

    public function search(Request $request)
    {
        $query = $request->input('q', '');

        $result = $this->searchConversations->execute(
            query: $query,
            userId: (string) $request->user()->id,
            repository: $this->conversationRepository,
        );

        return view('conversations.index', [
            'conversations' => $result->conversations(),
        ]);
    }
}
