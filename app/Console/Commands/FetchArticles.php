<?php

namespace App\Console\Commands;

use App\Services\ArticleAggregator;
use Illuminate\Console\Command;

class FetchArticles extends Command
{
    protected $signature = 'articles:fetch {--candidate= : Fetch articles for a specific candidate ID}';

    protected $description = 'Fetch articles for candidates from news sources and social media';

    public function handle(ArticleAggregator $aggregator)
    {
        $candidateId = $this->option('candidate');

        $this->info('Starting article fetch...');

        if ($candidateId) {
            $candidate = \App\Models\Candidate::findOrFail($candidateId);
            $this->info("Fetching articles for: {$candidate->name}");

            $articlesAdded = $aggregator->fetchArticlesForCandidate($candidate);

            $this->info("Added {$articlesAdded} new articles for {$candidate->name}");
        } else {
            $this->info('Fetching articles for all candidates...');

            $stats = $aggregator->fetchArticlesForAllCandidates();

            $this->table(
                ['Metric', 'Value'],
                [
                    ['Total Candidates', $stats['total_candidates']],
                    ['Total New Articles', $stats['total_articles']],
                    ['Errors', $stats['errors']],
                ]
            );

            $this->info('Article fetch completed!');
        }

        return Command::SUCCESS;
    }
}
