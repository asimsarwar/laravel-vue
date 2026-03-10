<?php

namespace App\Services\Chat;

interface ChatServiceInterface
{
    public function getConversation($user);

    public function startOrContinueConversation($user, string $message): array;

    public function continueConversation($user, string $conversationId, string $message): array;

    public function closeConversation($user): bool;
}
