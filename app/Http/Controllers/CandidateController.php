<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\State;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CandidateController extends Controller
{
    public function index(Request $request)
    {
        $query = Candidate::with(['election.office', 'election.state']);

        // Search by name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter by state
        if ($request->filled('state')) {
            $query->whereHas('election.state', function ($q) use ($request) {
                $q->where('code', $request->state);
            });
        }

        // Filter by party
        if ($request->filled('party')) {
            $query->where('party', $request->party);
        }

        // Filter by office level
        if ($request->filled('office')) {
            $query->whereHas('election.office', function ($q) use ($request) {
                $q->where('name', $request->office);
            });
        }

        $candidates = $query->paginate(20)->withQueryString();

        $states = State::orderBy('name')->get(['code', 'name']);

        $parties = Candidate::select('party')
            ->distinct()
            ->orderBy('party')
            ->pluck('party');

        return Inertia::render('Candidates/Index', [
            'candidates' => $candidates,
            'states' => $states,
            'parties' => $parties,
            'filters' => $request->only(['search', 'state', 'party', 'office']),
        ]);
    }

    public function show(Candidate $candidate)
    {
        $candidate->load([
            'election.office',
            'election.state',
            'election.county',
            'articles' => function ($query) {
                $query->orderBy('published_at', 'desc')->limit(50);
            },
        ]);

        // Get article statistics
        $articleStats = [
            'total' => $candidate->articles()->count(),
            'news' => $candidate->articles()->where('source_type', 'news')->count(),
            'social_media' => $candidate->articles()->where('source_type', 'social_media')->count(),
            'recent_24h' => $candidate->articles()
                ->where('published_at', '>=', now()->subHours(24))
                ->count(),
        ];

        return Inertia::render('Candidates/Show', [
            'candidate' => $candidate,
            'articleStats' => $articleStats,
        ]);
    }
}
