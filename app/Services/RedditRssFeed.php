<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class RedditRssFeed implements ArticleSourceInterface
{
    protected array $subreddits = [
        'politics',
        'conservative',
        'Libertarian',
        'Democrats',
        'Republican',
    ];

    public function getName(): string
    {
        return 'Reddit RSS';
    }

    public function fetchArticles(string $query): array
    {
        $articles = [];

        foreach ($this->subreddits as $subreddit) {
            try {
                $subredditArticles = $this->fetchFromSubreddit($subreddit, $query);
                $articles = array_merge($articles, $subredditArticles);
            } catch (\Exception $e) {
                // Continue with other subreddits if one fails
                continue;
            }
        }

        return $articles;
    }

    protected function fetchFromSubreddit(string $subreddit, string $query): array
    {
        $url = "https://www.reddit.com/r/{$subreddit}/search.rss";

        $response = Http::timeout(30)
            ->withHeaders([
                'User-Agent' => 'Laravel Election Tracker Bot 1.0',
            ])
            ->get($url, [
                'q' => $query,
                'sort' => 'new',
                'restrict_sr' => 'on',
                't' => 'week', // Last week
                'limit' => 10,
            ]);

        if (!$response->successful()) {
            throw new \Exception("Failed to fetch Reddit RSS for r/{$subreddit}: {$response->status()}");
        }

        return $this->parseRssFeed($response->body(), $subreddit);
    }

    protected function parseRssFeed(string $xml, string $subreddit): array
    {
        $articles = [];

        try {
            $feed = simplexml_load_string($xml);

            if (!$feed || !isset($feed->entry)) {
                return [];
            }

            foreach ($feed->entry as $entry) {
                $pubDate = null;
                if (isset($entry->updated)) {
                    try {
                        $pubDate = Carbon::parse((string)$entry->updated);
                    } catch (\Exception $e) {
                        // Skip invalid dates
                    }
                }

                $author = null;
                if (isset($entry->author->name)) {
                    $author = (string)$entry->author->name;
                }

                // Extract content/summary
                $content = null;
                if (isset($entry->content)) {
                    $content = strip_tags((string)$entry->content);
                }

                $articles[] = [
                    'source' => "Reddit - r/{$subreddit}",
                    'source_type' => 'social_media',
                    'title' => (string)$entry->title,
                    'url' => (string)$entry->link['href'],
                    'published_at' => $pubDate,
                    'summary' => $content ? substr($content, 0, 500) : null,
                    'content' => $content,
                    'author' => $author,
                ];
            }
        } catch (\Exception $e) {
            throw new \Exception("Failed to parse Reddit RSS: {$e->getMessage()}");
        }

        return $articles;
    }
}
