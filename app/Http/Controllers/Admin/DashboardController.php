<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Candidate;
use App\Models\Election;
use App\Models\State;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_candidates' => Candidate::count(),
            'total_articles' => Article::count(),
            'total_elections' => Election::count(),
            'total_states' => State::count(),
            'recent_candidates' => Candidate::latest()->take(5)->count(),
            'recent_articles' => Article::where('created_at', '>=', now()->subDay())->count(),
            'articles_by_source' => Article::selectRaw('source_type, COUNT(*) as count')
                ->groupBy('source_type')
                ->get(),
            'candidates_by_party' => Candidate::selectRaw('party, COUNT(*) as count')
                ->groupBy('party')
                ->orderBy('count', 'desc')
                ->get(),
        ];

        $recentCandidates = Candidate::with(['election.office', 'election.state'])
            ->latest()
            ->take(10)
            ->get();

        $recentArticles = Article::with('candidate')
            ->latest()
            ->take(10)
            ->get();

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'recentCandidates' => $recentCandidates,
            'recentArticles' => $recentArticles,
        ]);
    }
}
