<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class GoogleNewsRssFeed implements ArticleSourceInterface
{
    public function getName(): string
    {
        return 'Google News RSS';
    }

    public function fetchArticles(string $query): array
    {
        $url = 'https://news.google.com/rss/search';

        $response = Http::timeout(30)->get($url, [
            'q' => $query,
            'hl' => 'en-US',
            'gl' => 'US',
            'ceid' => 'US:en',
        ]);

        if (!$response->successful()) {
            throw new \Exception("Failed to fetch Google News RSS: {$response->status()}");
        }

        return $this->parseRssFeed($response->body());
    }

    protected function parseRssFeed(string $xml): array
    {
        $articles = [];

        try {
            $feed = simplexml_load_string($xml);

            if (!$feed || !isset($feed->channel->item)) {
                return [];
            }

            foreach ($feed->channel->item as $item) {
                $pubDate = null;
                if (isset($item->pubDate)) {
                    try {
                        $pubDate = Carbon::parse((string)$item->pubDate);
                    } catch (\Exception $e) {
                        // Skip invalid dates
                    }
                }

                // Extract source from title (Google News format: "Title - Source")
                $title = (string)$item->title;
                $source = 'Google News';
                if (preg_match('/^(.+?)\s*-\s*([^-]+)$/', $title, $matches)) {
                    $title = trim($matches[1]);
                    $source = trim($matches[2]);
                }

                $articles[] = [
                    'source' => $source,
                    'source_type' => 'news',
                    'title' => $title,
                    'url' => (string)$item->link,
                    'published_at' => $pubDate,
                    'summary' => isset($item->description) ? strip_tags((string)$item->description) : null,
                    'raw' => [
                        'original_title' => (string)$item->title,
                    ],
                ];
            }
        } catch (\Exception $e) {
            throw new \Exception("Failed to parse Google News RSS: {$e->getMessage()}");
        }

        return $articles;
    }
}
