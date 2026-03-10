<?php

namespace App\Services\Chat;

use App\Ai\Agents\ChatAssistant;
use Illuminate\Support\Facades\DB;

class ChatService implements ChatServiceInterface
{
    public function getConversation($user)
    {
        $conversation = DB::table('agent_conversations')
            ->where('user_id', $user->id)
            ->where('status', 'open')
            ->first();

        if (!$conversation) {
            return null;
        }

        $messages = DB::table('agent_conversation_messages')
            ->where('conversation_id', $conversation->id)
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($message) {
                return [
                    'id' => $message->id,
                    'role' => $message->role,
                    'content' => $message->content,
                    'created_at' => $message->created_at,
                    'updated_at' => $message->updated_at
                ];
            });

        return [
            'conversation' => [
                'id' => $conversation->id,
                'title' => $conversation->title,
                'created_at' => $conversation->created_at,
                'updated_at' => $conversation->updated_at
            ],
            'messages' => $messages,
            'message_count' => $messages->count()
        ];
    }

    public function startOrContinueConversation($user, string $message): array
    {
        $existingConversation = DB::table('agent_conversations')
            ->where('user_id', $user->id)
            ->where('status', 'open')
            ->first();

        if ($existingConversation) {
            return $this->continueConversation($user, $existingConversation->id, $message);
        }

        $response = (new ChatAssistant())
            ->forUser($user)
            ->prompt($message);

        return [
            'demo' => 'Start New Conversation (RemembersConversations)',
            'conversation_id' => $response->conversationId,
            'user_message' => $message,
            'assistant_message' => (string) $response->text,
            'is_new_conversation' => true,
            'hint' => 'New conversation started with ID: ' . $response->conversationId,
        ];
    }

    public function continueConversation($user, string $conversationId, string $message): array
    {
        $response = (new ChatAssistant)
            ->continue($conversationId, as: $user)
            ->prompt($message);

        return [
            'demo' => 'Continue Conversation (RemembersConversations)',
            'conversation_id' => $response->conversationId,
            'user_message' => $message != '' ? $message : 'Sorry, No result found',
            'assistant_message' => (string) $response->text,
        ];
    }

    public function closeConversation($user): bool
    {
        DB::table('agent_conversations')
            ->where('user_id', $user->id)
            ->where('status', 'open')
            ->update(['status' => 'closed']);

        return true;
    }
}
