<?php

namespace App\Conversation\Core\Rules;

use App\Auth\Port\UserRepositoryInterface;

final class CanCreateConversation
{
    public function validate(
        string $creatorId,
        string $type,
        array $participantIds,
        UserRepositoryInterface $repository,
    ): RuleResult {
        $validTypes = ['private', 'group'];

        if (!in_array($type, $validTypes)) {
            return RuleResult::fail('Invalid conversation type');
        }

        if ($type === 'private') {
            if (empty($participantIds)) {
                return RuleResult::fail('Private conversation requires at least one participant');
            }

            if (in_array($creatorId, $participantIds)) {
                return RuleResult::fail('Cannot create private conversation with yourself');
            }

            $participant = $repository->findById($participantIds[0]);
            if ($participant === null) {
                return RuleResult::fail('Participant not found');
            }
        }

        if ($type === 'group' && empty($participantIds)) {
            return RuleResult::fail('Group conversation requires at least one participant');
        }

        return RuleResult::pass();
    }
}
