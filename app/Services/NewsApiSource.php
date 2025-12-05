<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class NewsApiSource implements ArticleSourceInterface
{
    public function getName(): string
    {
        return 'NewsAPI.org';
    }

    public function fetchArticles(string $query): array
    {
        $apiKey = config('services.newsapi.key');

        if (!$apiKey) {
            throw new \Exception('NewsAPI key not configured');
        }

        $url = 'https://newsapi.org/v2/everything';

        $response = Http::timeout(30)->get($url, [
            'q' => $query,
            'apiKey' => $apiKey,
            'language' => 'en',
            'sortBy' => 'publishedAt',
            'pageSize' => 20,
        ]);

        if (!$response->successful()) {
            throw new \Exception("Failed to fetch from NewsAPI: {$response->status()}");
        }

        $data = $response->json();

        if (!isset($data['articles']) || $data['status'] !== 'ok') {
            throw new \Exception('Invalid NewsAPI response');
        }

        return $this->parseArticles($data['articles']);
    }

    protected function parseArticles(array $articles): array
    {
        $parsed = [];

        foreach ($articles as $article) {
            $pubDate = null;
            if (isset($article['publishedAt'])) {
                try {
                    $pubDate = Carbon::parse($article['publishedAt']);
                } catch (\Exception $e) {
                    // Skip invalid dates
                }
            }

            // Skip articles without URL
            if (empty($article['url'])) {
                continue;
            }

            $parsed[] = [
                'source' => $article['source']['name'] ?? 'NewsAPI',
                'source_type' => 'news',
                'title' => $article['title'] ?? 'Untitled',
                'url' => $article['url'],
                'published_at' => $pubDate,
                'summary' => $article['description'] ?? null,
                'content' => $article['content'] ?? null,
                'author' => $article['author'] ?? null,
                'image_url' => $article['urlToImage'] ?? null,
                'raw' => $article,
            ];
        }

        return $parsed;
    }
}
