<?php

namespace App\Services;

use App\Models\Candidate;
use App\Models\Election;
use App\Models\Office;
use App\Models\State;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class FecDataImporter
{
    protected string $baseUrl = 'https://cg-519a459a-0ea3-42c2-b7bc-fa1143481f74.s3-us-gov-west-1.amazonaws.com/bulk-downloads';
    protected int $currentCycle;

    public function __construct()
    {
        // FEC uses 2-year cycles, e.g., 2024 cycle covers 2023-2024 elections
        $this->currentCycle = $this->getCurrentElectionCycle();
    }

    protected function getCurrentElectionCycle(): int
    {
        $year = date('Y');
        // FEC cycles are even years
        return $year % 2 === 0 ? $year : $year + 1;
    }

    public function importCandidates(int $cycle = null): array
    {
        $cycle = $cycle ?? $this->currentCycle;

        $stats = [
            'downloaded' => 0,
            'processed' => 0,
            'created' => 0,
            'updated' => 0,
            'errors' => 0,
        ];

        try {
            // Download candidate master file
            $filePath = $this->downloadCandidateFile($cycle);
            $stats['downloaded'] = 1;

            // Parse and import candidates
            $result = $this->parseCandidateFile($filePath);
            $stats['processed'] = $result['processed'];
            $stats['created'] = $result['created'];
            $stats['updated'] = $result['updated'];
            $stats['errors'] = $result['errors'];

            // Clean up downloaded file
            Storage::delete($filePath);
        } catch (\Exception $e) {
            Log::error("FEC import failed: {$e->getMessage()}");
            $stats['errors']++;
            throw $e;
        }

        return $stats;
    }

    protected function downloadCandidateFile(int $cycle): string
    {
        $url = "{$this->baseUrl}/{$cycle}/cn.txt";

        Log::info("Downloading FEC candidate file from: {$url}");

        $response = Http::timeout(120)->get($url);

        if (!$response->successful()) {
            throw new \Exception("Failed to download FEC candidate file: {$response->status()}");
        }

        // Store in temporary storage
        $filename = "fec_candidates_{$cycle}.txt";
        Storage::put($filename, $response->body());

        return $filename;
    }

    protected function parseCandidateFile(string $filePath): array
    {
        $stats = [
            'processed' => 0,
            'created' => 0,
            'updated' => 0,
            'errors' => 0,
        ];

        $content = Storage::get($filePath);
        $lines = explode("\n", $content);

        foreach ($lines as $line) {
            if (empty(trim($line))) {
                continue;
            }

            try {
                $result = $this->importCandidateRow($line);
                $stats['processed']++;
                if ($result === 'created') {
                    $stats['created']++;
                } elseif ($result === 'updated') {
                    $stats['updated']++;
                }
            } catch (\Exception $e) {
                $stats['errors']++;
                Log::warning("Failed to import candidate row: {$e->getMessage()}");
            }
        }

        return $stats;
    }

    protected function importCandidateRow(string $line): ?string
    {
        // FEC candidate file is pipe-delimited
        $fields = str_getcsv($line, '|');

        // FEC Candidate Master File format (as of 2024):
        // 0: CAND_ID (e.g., "H0CA37131")
        // 1: CAND_NAME (e.g., "PELOSI, NANCY")
        // 2: CAND_PTY_AFFILIATION (e.g., "DEM")
        // 3: CAND_ELECTION_YR (e.g., "2024")
        // 4: CAND_OFFICE_ST (e.g., "CA")
        // 5: CAND_OFFICE (e.g., "H" for House, "S" for Senate, "P" for President)
        // 6: CAND_OFFICE_DISTRICT (e.g., "11")
        // 7: CAND_ICI (I=Incumbent, C=Challenger, O=Open)
        // 8: CAND_STATUS (e.g., "C" for current candidate)
        // 9: CAND_PCC (Principal Campaign Committee ID)
        // 10: CAND_ST1 (Street address)
        // 11: CAND_ST2
        // 12: CAND_CITY
        // 13: CAND_ST (State)
        // 14: CAND_ZIP

        if (count($fields) < 15) {
            throw new \Exception('Invalid FEC candidate row format');
        }

        $fecId = trim($fields[0]);
        $name = $this->formatCandidateName(trim($fields[1]));
        $party = $this->normalizeParty(trim($fields[2]));
        $electionYear = (int) trim($fields[3]);
        $stateCode = trim($fields[4]);
        $officeCode = trim($fields[5]);
        $district = trim($fields[6]);
        $ici = trim($fields[7]); // Incumbent/Challenger/Open
        $status = trim($fields[8]);

        // Skip non-active candidates
        if (!in_array($status, ['C', 'F', 'N'])) { // C=Current, F=Future, N=Not yet
            return null;
        }

        // Skip presidential candidates for now (focus on state/local)
        if ($officeCode === 'P') {
            return null;
        }

        // Find or create the state
        $state = State::where('code', $stateCode)->first();
        if (!$state) {
            Log::warning("State not found: {$stateCode}");
            return null;
        }

        // Find or create the office
        $office = $this->getOrCreateOffice($officeCode);

        // Find or create the election
        $election = $this->getOrCreateElection($office, $state, $district, $electionYear);

        // Create or update candidate
        $candidateData = [
            'election_id' => $election->id,
            'fec_candidate_id' => $fecId,
            'name' => $name,
            'party' => $party,
            'incumbent' => $ici === 'I',
        ];

        $candidate = Candidate::updateOrCreate(
            ['fec_candidate_id' => $fecId],
            $candidateData
        );

        return $candidate->wasRecentlyCreated ? 'created' : 'updated';
    }

    protected function formatCandidateName(string $name): string
    {
        // FEC format is "LAST, FIRST MIDDLE"
        // Convert to "First Middle Last"
        if (strpos($name, ',') !== false) {
            [$last, $first] = explode(',', $name, 2);
            $name = trim($first) . ' ' . trim($last);
        }

        // Title case
        return ucwords(strtolower($name));
    }

    protected function normalizeParty(string $party): string
    {
        $partyMap = [
            'DEM' => 'Democratic',
            'REP' => 'Republican',
            'LIB' => 'Libertarian',
            'GRE' => 'Green',
            'IND' => 'Independent',
        ];

        return $partyMap[$party] ?? $party;
    }

    protected function getOrCreateOffice(string $officeCode): Office
    {
        $officeMap = [
            'H' => [
                'name' => 'U.S. House of Representatives',
                'level' => 'federal',
                'branch' => 'legislative',
                'chamber' => 'house',
            ],
            'S' => [
                'name' => 'U.S. Senate',
                'level' => 'federal',
                'branch' => 'legislative',
                'chamber' => 'senate',
            ],
        ];

        $officeData = $officeMap[$officeCode] ?? null;

        if (!$officeData) {
            throw new \Exception("Unknown office code: {$officeCode}");
        }

        return Office::firstOrCreate(
            ['name' => $officeData['name']],
            $officeData
        );
    }

    protected function getOrCreateElection(Office $office, State $state, ?string $district, int $year): Election
    {
        // Determine election date (general election is first Tuesday after first Monday in November)
        $electionDate = $this->calculateElectionDate($year);

        $electionData = [
            'office_id' => $office->id,
            'state_id' => $state->id,
            'district' => $district ?: null,
            'election_date' => $electionDate,
            'election_type' => 'general',
            'year' => $year,
            'is_active' => true,
        ];

        return Election::firstOrCreate(
            [
                'office_id' => $office->id,
                'state_id' => $state->id,
                'district' => $district ?: null,
                'year' => $year,
                'election_type' => 'general',
            ],
            $electionData
        );
    }

    protected function calculateElectionDate(int $year): string
    {
        // First Tuesday after first Monday in November
        $november = new \DateTime("{$year}-11-01");

        // Find first Monday
        while ($november->format('N') !== '1') {
            $november->modify('+1 day');
        }

        // Next Tuesday
        $november->modify('+1 day');

        return $november->format('Y-m-d');
    }
}
