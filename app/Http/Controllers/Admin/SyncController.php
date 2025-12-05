<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ArticleAggregator;
use App\Services\FecDataImporter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class SyncController extends Controller
{
    public function syncFec(Request $request, FecDataImporter $importer)
    {
        try {
            $cycle = $request->input('cycle');
            $stats = $importer->importCandidates($cycle ? (int) $cycle : null);

            return back()->with('success', "FEC sync completed! Processed {$stats['processed']} rows, created {$stats['created']} candidates, updated {$stats['updated']} candidates.");
        } catch (\Exception $e) {
            return back()->with('error', "FEC sync failed: {$e->getMessage()}");
        }
    }

    public function fetchArticles(Request $request, ArticleAggregator $aggregator)
    {
        try {
            $candidateId = $request->input('candidate_id');

            if ($candidateId) {
                $candidate = \App\Models\Candidate::findOrFail($candidateId);
                $articlesAdded = $aggregator->fetchArticlesForCandidate($candidate);
                return back()->with('success', "Fetched {$articlesAdded} new articles for {$candidate->name}");
            } else {
                $stats = $aggregator->fetchArticlesForAllCandidates();
                return back()->with('success', "Fetched {$stats['total_articles']} new articles for {$stats['total_candidates']} candidates");
            }
        } catch (\Exception $e) {
            return back()->with('error', "Article fetch failed: {$e->getMessage()}");
        }
    }

    public function seedStates()
    {
        try {
            Artisan::call('db:seed', ['--class' => 'StateSeeder']);
            return back()->with('success', 'States seeded successfully!');
        } catch (\Exception $e) {
            return back()->with('error', "State seeding failed: {$e->getMessage()}");
        }
    }
}
