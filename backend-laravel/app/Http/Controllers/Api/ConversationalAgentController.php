<?php

namespace App\Http\Controllers\Api;

use App\Ai\Agents\ChatAssistant;
use App\Ai\Agents\GeminiAgetn;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ConversationalAgentController extends Controller
{
    /**
     * Get the identifier for the current user/guest.
     */
    private function getIdentifier(Request $request)
    {
        $user = auth('sanctum')->user();
        if ($user) {
            return ['user_id' => $user->id];
        }

        $guestId = $request->header('X-Guest-ID');

        if ($guestId) {
            return ['guest_id' => $guestId];
        }

        return null;
    }

    public function showConversation(Request $request)
    {
        $idObj = $this->getIdentifier($request);
        
        if (!$idObj) {
            return response()->json([
                'error' => 'Unauthorized',
                'message' => 'Identification required to view conversations.'
            ], 401);
        }
        
        $query = DB::table('agent_conversations')->where('status', 'open');
        
        if (isset($idObj['user_id'])) {
            $query->where('user_id', $idObj['user_id']);
        } else {
            $query->where('guest_id', $idObj['guest_id']);
        }

        $conversation = $query->first();

        if (!$conversation) {
            return response()->json([
                // 'error' => 'Conversation not found',
                'message' => 'The conversation does not exist.'
            ], 200);
        }
        
        $messagesQuery = DB::table('agent_conversation_messages')
            ->where('conversation_id', $conversation->id);

        if (isset($idObj['user_id'])) {
            $messagesQuery->where('user_id', $idObj['user_id']);
        } else {
            $messagesQuery->where('guest_id', $idObj['guest_id']);
        }

        $messages = $messagesQuery->orderBy('created_at', 'asc')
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
        
        return response()->json([
            'conversation' => [
                'id' => $conversation->id,
                'title' => $conversation->title,
                'created_at' => $conversation->created_at,
                'updated_at' => $conversation->updated_at
            ],
            'messages' => $messages,
            'message_count' => $messages->count()
        ]);
    }

    public function startConversation(Request $request): JsonResponse
    {
        // $textResponse = Gemini::text()
        //     ->model('gemini-2.5-flash')
        //     ->system('You are a helpful assistant.')
        //     ->prompt('Write a conversation between human and Ai')
        //     ->history([
        //         ['role' => 'user', 'parts' => [['text' => 'Hello AI']]],
        //         ['role' => 'model', 'parts' => [['text' => 'Hello human!']]]
        //     ])
        //     ->temperature(0.7)
        //     ->maxTokens(1024)
        //     ->generate();
        
        // return response()->json([
        //     'demo' => 'Basic prompt hello world',
        //     'response' => $textResponse->content()
        // ]);

        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $idObj = $this->getIdentifier($request);

        $message = $request->input('message');
        
        // If guest_id is provided, try to find an existing open conversation
        if ($idObj) {
            $query = DB::table('agent_conversations')
                ->where('status', 'open');

            if (isset($idObj['user_id'])) {
                $query->where('user_id', $idObj['user_id']);
            } else {
                $query->where('guest_id', $idObj['guest_id']);
            }

            $existingConversation = $query->first();

            if ($existingConversation) {
                $userId = $existingConversation->user_id ? auth('sanctum')->user() : $existingConversation->guest_id;
                $response = (new ChatAssistant)
                    ->continue($existingConversation->id, $userId) // true to skip ownership check since we already verified it
                    ->prompt($message);

                return response()->json([
                    'demo' => 'Continuing Existing Conversation',
                    'conversation_id' => $response->conversationId,
                    'user_message' => $message,
                    'assistant_message' => (string) $response->text,
                    'hint' => 'Conversation continued with ID: ' . $response->conversationId,
                ]);
            }
        }
        // Handle case where we have a guest ID but no conversation yet
        // The ChatAssistant package might need to handle the guest ID association
        // We'll manually associate it after the prompt call if needed or use the 'forGuest' pattern if supported.

        $agent = new GeminiAgetn();
        if (isset($idObj['user_id'])) {
            $agent->forUser(auth('sanctum')->user());
        } else {
            $dataArray = $this->getGuestData($idObj['guest_id']);
            $dataObject = (object) $dataArray;
            $agent->forUser($dataObject);
        }
        
        $response = $agent->prompt($message);

        // If it's a guest, we need to ensure the guest_id is stored in the conversation record
        if (isset($idObj['guest_id'])) {
            DB::table('agent_conversations')
                ->where('id', $response->conversationId)
                ->update(['user_id' => null, 'guest_id' => $idObj['guest_id'] ]);
            
            // Also update messages created in this prompt
            DB::table('agent_conversation_messages')
                ->where('conversation_id', $response->conversationId)
                ->update(['user_id' => null, 'guest_id' => $idObj['guest_id'] ]);
        }
            
        return response()->json([
            'demo' => 'Start New Conversation',
            'conversation_id' => $response->conversationId,
            'user_message' => $message,
            'assistant_message' => (string) $response->text,
            'is_new_conversation' => true,
            'hint' => 'New conversation started with ID: ' . $response->conversationId,
        ]);
    }

    public function continueConversation (Request $request): JsonResponse
    {
        $request->validate([
            'conversation_id' => 'required|string',
            'message' => 'required|string|max:1000',
        ]);

        $userMessage = $request->input('message');
        $conversation_id = $request->input('conversation_id');
        $idObj = $this->getIdentifier($request);

        // Verify ownership/identification before continuing
        $conversation = DB::table('agent_conversations')
            ->where('id', $conversation_id)
            ->first();

        if (!$conversation) {
            return response()->json(['error' => 'Conversation not found'], 404);
        }

        if (isset($idObj['user_id']) && $conversation->user_id != $idObj['user_id']) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if (isset($idObj['guest_id']) && $conversation->guest_id != $idObj['guest_id']) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $userObject = $conversation->user_id ? auth('sanctum')->user() : (object) $this->getGuestData($idObj['guest_id']);
        $response = (new ChatAssistant)
            ->continue($conversation_id, $userObject) // true to skip ownership check since we already verified it
            ->prompt($userMessage);
        Log::warning(" Continuing conversation with ID: {$conversation_id} for user/guest ID: " . $response);
        // Ensure guest_id is propagated to new messages
        if (isset($idObj['guest_id'])) {
             DB::table('agent_conversation_messages')
                ->where('conversation_id', $conversation_id)
                ->whereNull('user_id')
                ->whereNull('guest_id')
                ->update(['guest_id' => $idObj['guest_id']]);
        }

        return response()->json([
            'demo' => 'Continue Conversation',
            'conversation_id' => $response->conversationId,
            'user_message' => $userMessage,
            'assistant_message' => (string) $response->text,
        ]);
    }

    public function destroyConversation(Request $request): JsonResponse
    {
        $idObj = $this->getIdentifier($request);
        
        if (!$idObj) {
            return response()->json([
                'error' => 'Unauthorized',
                'message' => 'Identification required to delete conversations.'
            ], 401);
        }

        $query = DB::table('agent_conversations')->where('status', 'open');
        
        if (isset($idObj['user_id'])) {
            $query->where('user_id', $idObj['user_id']);
        } else {
            $query->where('guest_id', $idObj['guest_id']);
        }

        $query->update(['status' => 'closed']);

        return response()->json([
            'message' => 'Conversation deleted successfully.'
        ]);
    }

    private function getGuestData($guestId)
    {
        return [
            "id" => 0,
            "name" => "guest",
            "email" => "guest_" . $guestId . "@example.com",
            "email_verified_at" => null,
            "created_at" => now(),
            "updated_at" => now(),
        ];
    }
}
