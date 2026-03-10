<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Ai\Agents\PersonalAssistantBoy;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Laravel\Ai\Exceptions\RateLimitedException;
use Exception;

class AgentPromptController extends Controller
{
    public function helloWorld()
    {
        try {
            $agent = PersonalAssistantBoy::make();
            $response = $agent->prompt("Hello, Define yourself as a personal assistant.");

            return response()->json([
                'demo' => 'Basic prompt hello world',
                'response' => $response->text
            ]);
        } catch (RateLimitedException $e) {
            Log::error($e->getMessage());
            Log::error($e->getTraceAsString());
            Log::error($e->response ?? 'No response');
        } catch (Exception $e) {
            return response()->json([
                'error' => 'AI service unavailable',
                'message' => 'The AI service is currently unavailable. Please try again later.',
                'details' => $e->getMessage()
            ], 503);
        }
    }

    public function promptWithInput(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string|max:1000',
        ]);
        $prompt = $request->input('prompt');
        try {
            $agent = PersonalAssistantBoy::make();
            $response = $agent->prompt($prompt);

            return response()->json([
                'demo' => $prompt,
                'response' => json_decode($response->text, true)['feedback'] ?? ''
            ]);
        } catch (RateLimitedException $e) {
            Log::error($e->getMessage());
            Log::error($e->getTraceAsString());
            Log::error($e->response ?? 'No response');
        } catch (Exception $e) {
            return response()->json([
                'error' => 'AI service unavailable',
                'message' => 'The AI service is currently unavailable. Please try again later.',
                'details' => $e->getMessage()
            ], 503);
        }
    }
}