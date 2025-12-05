<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Candidate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ArticleAggregator
{
    protected array $sources = [];

    public function __construct()
    {
        $this->sources = [
            new GoogleNewsRssFeed(),
            new RedditRssFeed(),
        ];

        // Add NewsAPI if key is configured
        if (config('services.newsapi.key')) {
            $this->sources[] = new NewsApiSource();
        }
    }

    public function fetchArticlesForCandidate(Candidate $candidate): int
    {
        $articlesAdded = 0;
        $candidateName = $candidate->name;

        foreach ($this->sources as $source) {
            try {
                $articles = $source->fetchArticles($candidateName);

                foreach ($articles as $articleData) {
                    // Skip if article already exists (unique URL constraint)
                    if (Article::where('url', $articleData['url'])->exists()) {
                        continue;
                    }

                    Article::create([
                        'candidate_id' => $candidate->id,
                        'source' => $articleData['source'],
                        'source_type' => $articleData['source_type'],
                        'title' => $articleData['title'],
                        'url' => $articleData['url'],
                        'published_at' => $articleData['published_at'],
                        'summary' => $articleData['summary'] ?? null,
                        'content' => $articleData['content'] ?? null,
                        'author' => $articleData['author'] ?? null,
                        'image_url' => $articleData['image_url'] ?? null,
                        'raw' => $articleData['raw'] ?? null,
                    ]);

                    $articlesAdded++;
                }
            } catch (\Exception $e) {
                Log::error("Failed to fetch articles from {$source->getName()} for candidate {$candidateName}: {$e->getMessage()}");
            }
        }

        return $articlesAdded;
    }

    public function fetchArticlesForAllCandidates(): array
    {
        $stats = [
            'total_candidates' => 0,
            'total_articles' => 0,
            'errors' => 0,
        ];

        $candidates = Candidate::all();
        $stats['total_candidates'] = $candidates->count();

        foreach ($candidates as $candidate) {
            try {
                $articlesAdded = $this->fetchArticlesForCandidate($candidate);
                $stats['total_articles'] += $articlesAdded;
            } catch (\Exception $e) {
                $stats['errors']++;
                Log::error("Failed to process candidate {$candidate->id}: {$e->getMessage()}");
            }
        }

        return $stats;
    }
}
