<?php

namespace App\Ai\Agents;

use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Promptable;
use Stringable;
use Laravel\Ai\Messages\Message;
use Laravel\Ai\Concerns\RemembersConversations;
use App\Ai\Tools\WebSearch;

class ChatAssistant implements Agent, Conversational, HasTools
{
    use Promptable, RemembersConversations;

    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        return 'You are a research assistant with access to the web. '.
        'When a user asks about current events, recent news, or any topic that requires up-to-date information, '.
        'use web search to find accurate, recent information. '.
        'Always cite your sources when presenting information found through web search. Be concise and factual.';
        // return 'You are a helpful teaching assistant of laravel sdk.'
        //         .'You remember everything discussed in the current conversation'
        //         .'When the user references something said earlier, acknowledge it and build upon it.'
        //         .'Keep responses concise -2 to 3 sentences maximum.';
    }

    /**
     * Get the tools available to the agent.
     * 
     * @return Tool[]
     */
    public function tools(): iterable
    {
        // Return an empty array or implement actual tools
        return [
            // new WebSearch(),
        ];
    }
}