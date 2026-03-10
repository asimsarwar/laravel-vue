<?php

namespace App\Ai\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * WebSearch Tool for Laravel AI Agent
 *
 * This tool allows the agent to search the web for up-to-date information.
 * It uses Exa AI API if configured, otherwise falls back to a Google search link.
 */
class WebSearch implements Tool
{
    /**
     * Description of the tool for the agent.
     */
    public function description(): Stringable|string
    {
        return 'Search the web for up-to-date information on any topic. Use this when user asks about current events, latest news, or information that may have changed after the knowledge cutoff date.';
    }

    /**
     * Handle the tool request and return formatted search results.
     */
    public function handle(Request $request): Stringable|string
    {
        $query = $request['value'] ?? null;
        Log::info('WebSearch tool query', ['query' => $query]);

        if (empty($query)) {
            return 'No search query provided.';
        }

        try {
            $results = $this->searchWithExa($query);
            Log::info('WebSearch tool results', ['results' => $results]);
            return $this->formatResults($results);
        } catch (\Exception $e) {
            Log::error('WebSearch tool error', ['error' => $e->getMessage()]);
            return 'Search failed: ' . $e->getMessage();
        }
    }

    /**
     * Define the schema for the tool input.
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'value' => $schema->string()->required()->description('The search query to find information on the web'),
        ];
    }

    /**
     * Search using Exa AI API if available, otherwise fallback.
     */
    private function searchWithExa(string $query): array
    {
        $apiKey = config('services.exa.key');

        if (!$apiKey) {
            return $this->searchWithFallback($query);
        }

        $response = Http::withHeaders([
            'x-api-key' => $apiKey,
            'Content-Type' => 'application/json',
        ])->post('https://api.exa.ai/search', [
            'query' => $query,
            'num_results' => 4,
        ]);

        if ($response->successful()) {
            return $response->json('results') ?? [];
        }

        return $this->searchWithFallback($query);
    }

    /**
     * Fallback to a Google search link if Exa AI is not configured.
     */
    private function searchWithFallback(string $query): array
    {
        return [
            [
                'title' => 'Search result for: ' . $query,
                'url' => 'https://www.google.com/search?q=' . urlencode($query),
                'snippet' => 'Please configure Exa AI API key in config/services.php for full web search functionality.',
            ]
        ];
    }

    /**
     * Format the search results for display to the user.
     */
    private function formatResults(array $results): string
    {
        if (empty($results)) {
            return 'No results found.';
        }

        $formatted = "Search Results:\n\n";
        foreach ($results as $result) {
            $title = $result['title'] ?? 'No title';
            $url = $result['url'] ?? '';
            $snippet = $result['snippet'] ?? $result['text'] ?? '';
            $formatted .= "📌 {$title}\n   {$url}\n   {$snippet}\n\n";
        }
        
        return $formatted;
    }
}
