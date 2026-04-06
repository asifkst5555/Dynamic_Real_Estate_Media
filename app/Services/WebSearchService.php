<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

class WebSearchService
{
    public function enabled(): bool
    {
        return filter_var(config('web_search.enabled', false), FILTER_VALIDATE_BOOLEAN)
            && trim((string) config('web_search.api_key', '')) !== '';
    }

    public function shouldSearch(string $query): bool
    {
        $query = trim($query);
        if ($query === '' || !$this->enabled()) {
            return false;
        }

        $lower = mb_strtolower($query);

        if (preg_match('/https?:\/\//i', $query) === 1) {
            return true;
        }

        $keywords = [
            'latest', 'current', 'today', 'now', 'recent', 'news', 'search the web', 'search web',
            'web search', 'google', 'online', 'market', 'trends', 'trend', 'mortgage', 'interest rate',
            'interest rates', 'regulation', 'regulations', 'law', 'laws', 'update', 'updated', 'compare',
            'best', 'top', 'who is', 'what is happening', 'breaking', '2026', '2025',
        ];

        foreach ($keywords as $keyword) {
            if (str_contains($lower, $keyword)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return array{performed:bool,provider:string,query:string,error:?string,answer:?string,results:array<int,array{title:string,url:string,content:string,score:float,published_at:?string}>}
     */
    public function search(string $query): array
    {
        $provider = strtolower(trim((string) config('web_search.provider', 'tavily')));
        $query = trim($query);

        if (!$this->enabled()) {
            return [
                'performed' => false,
                'provider' => $provider,
                'query' => $query,
                'error' => 'Web search is disabled or missing an API key.',
                'answer' => null,
                'results' => [],
            ];
        }

        if ($provider !== 'tavily') {
            return [
                'performed' => false,
                'provider' => $provider,
                'query' => $query,
                'error' => 'Unsupported web search provider configured.',
                'answer' => null,
                'results' => [],
            ];
        }

        try {
            $response = Http::timeout(max(5, (int) config('web_search.timeout', 12)))
                ->acceptJson()
                ->post((string) config('web_search.base_url', 'https://api.tavily.com/search'), [
                    'api_key' => (string) config('web_search.api_key', ''),
                    'query' => $query,
                    'search_depth' => 'advanced',
                    'include_answer' => true,
                    'include_raw_content' => false,
                    'max_results' => max(1, min(8, (int) config('web_search.max_results', 5))),
                ]);

            if (!$response->successful()) {
                return [
                    'performed' => false,
                    'provider' => $provider,
                    'query' => $query,
                    'error' => 'Web search request failed with HTTP ' . $response->status() . '.',
                    'answer' => null,
                    'results' => [],
                ];
            }

            $payload = $response->json();
            $results = [];

            foreach ((array) data_get($payload, 'results', []) as $item) {
                $results[] = [
                    'title' => trim((string) ($item['title'] ?? 'Untitled result')),
                    'url' => trim((string) ($item['url'] ?? '')),
                    'content' => trim((string) ($item['content'] ?? '')),
                    'score' => (float) ($item['score'] ?? 0),
                    'published_at' => isset($item['published_date']) ? trim((string) $item['published_date']) : null,
                ];
            }

            return [
                'performed' => $results !== [] || trim((string) data_get($payload, 'answer', '')) !== '',
                'provider' => $provider,
                'query' => $query,
                'error' => null,
                'answer' => trim((string) data_get($payload, 'answer', '')) ?: null,
                'results' => $results,
            ];
        } catch (Throwable $exception) {
            report($exception);

            return [
                'performed' => false,
                'provider' => $provider,
                'query' => $query,
                'error' => 'Web search request could not be completed.',
                'answer' => null,
                'results' => [],
            ];
        }
    }

    public function buildContext(string $query): ?string
    {
        if (!$this->shouldSearch($query)) {
            return null;
        }

        $search = $this->search($query);
        if (!$search['performed']) {
            return null;
        }

        $lines = [
            'Live web search was performed for this user question because it appears current or web-dependent.',
            'Search query: ' . $search['query'],
        ];

        if (!empty($search['answer'])) {
            $lines[] = 'Search summary: ' . $search['answer'];
        }

        foreach (array_slice($search['results'], 0, max(1, min(5, (int) config('web_search.max_results', 5)))) as $index => $result) {
            $snippet = preg_replace('/\s+/', ' ', $result['content']);
            $snippet = trim((string) $snippet);
            if (mb_strlen($snippet) > 280) {
                $snippet = mb_substr($snippet, 0, 277) . '...';
            }

            $sourceLine = sprintf(
                '%d. %s | %s%s',
                $index + 1,
                $result['title'] !== '' ? $result['title'] : 'Untitled result',
                $result['url'] !== '' ? $result['url'] : 'No URL',
                !empty($result['published_at']) ? ' | Published: ' . $result['published_at'] : ''
            );

            $lines[] = $sourceLine;
            if ($snippet !== '') {
                $lines[] = 'Snippet: ' . $snippet;
            }
        }

        return implode("\n", $lines);
    }
}
