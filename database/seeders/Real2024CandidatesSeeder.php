<?php

namespace Database\Seeders;

use App\Models\Candidate;
use App\Models\Election;
use App\Models\Office;
use App\Models\State;
use Illuminate\Database\Seeder;

class Real2024CandidatesSeeder extends Seeder
{
    public function run(): void
    {
        // Real 2024 Senate and House candidates from actual elections
        $this->seedSenateCandidates();
        $this->seedHouseCandidates();
    }

    protected function seedSenateCandidates(): void
    {
        $senate = Office::firstOrCreate(
            ['name' => 'U.S. Senate'],
            [
                'level' => 'federal',
                'branch' => 'legislative',
                'chamber' => 'senate',
            ]
        );

        // 2024 Senate Races
        $senateRaces = [
            // California
            ['state' => 'CA', 'candidates' => [
                ['name' => 'Adam Schiff', 'party' => 'Democratic', 'incumbent' => false],
                ['name' => 'Steve Garvey', 'party' => 'Republican', 'incumbent' => false],
            ]],
            // Texas
            ['state' => 'TX', 'candidates' => [
                ['name' => 'Ted Cruz', 'party' => 'Republican', 'incumbent' => true],
                ['name' => 'Colin Allred', 'party' => 'Democratic', 'incumbent' => false],
            ]],
            // Arizona
            ['state' => 'AZ', 'candidates' => [
                ['name' => 'Ruben Gallego', 'party' => 'Democratic', 'incumbent' => false],
                ['name' => 'Kari Lake', 'party' => 'Republican', 'incumbent' => false],
            ]],
            // Florida
            ['state' => 'FL', 'candidates' => [
                ['name' => 'Rick Scott', 'party' => 'Republican', 'incumbent' => true],
                ['name' => 'Debbie Mucarsel-Powell', 'party' => 'Democratic', 'incumbent' => false],
            ]],
            // Ohio
            ['state' => 'OH', 'candidates' => [
                ['name' => 'Sherrod Brown', 'party' => 'Democratic', 'incumbent' => true],
                ['name' => 'Bernie Moreno', 'party' => 'Republican', 'incumbent' => false],
            ]],
            // Pennsylvania
            ['state' => 'PA', 'candidates' => [
                ['name' => 'Bob Casey', 'party' => 'Democratic', 'incumbent' => true],
                ['name' => 'Dave McCormick', 'party' => 'Republican', 'incumbent' => false],
            ]],
            // Michigan
            ['state' => 'MI', 'candidates' => [
                ['name' => 'Elissa Slotkin', 'party' => 'Democratic', 'incumbent' => false],
                ['name' => 'Mike Rogers', 'party' => 'Republican', 'incumbent' => false],
            ]],
            // Nevada
            ['state' => 'NV', 'candidates' => [
                ['name' => 'Jacky Rosen', 'party' => 'Democratic', 'incumbent' => true],
                ['name' => 'Sam Brown', 'party' => 'Republican', 'incumbent' => false],
            ]],
            // Wisconsin
            ['state' => 'WI', 'candidates' => [
                ['name' => 'Tammy Baldwin', 'party' => 'Democratic', 'incumbent' => true],
                ['name' => 'Eric Hovde', 'party' => 'Republican', 'incumbent' => false],
            ]],
            // Maryland
            ['state' => 'MD', 'candidates' => [
                ['name' => 'Angela Alsobrooks', 'party' => 'Democratic', 'incumbent' => false],
                ['name' => 'Larry Hogan', 'party' => 'Republican', 'incumbent' => false],
            ]],
        ];

        foreach ($senateRaces as $race) {
            $state = State::where('code', $race['state'])->first();
            if (!$state) continue;

            $election = Election::firstOrCreate([
                'office_id' => $senate->id,
                'state_id' => $state->id,
                'year' => 2024,
                'election_type' => 'general',
            ], [
                'election_date' => '2024-11-05',
                'is_active' => false, // Past election
                'district' => null,
            ]);

            foreach ($race['candidates'] as $candidateData) {
                Candidate::firstOrCreate([
                    'election_id' => $election->id,
                    'name' => $candidateData['name'],
                ], [
                    'party' => $candidateData['party'],
                    'incumbent' => $candidateData['incumbent'],
                ]);
            }
        }
    }

    protected function seedHouseCandidates(): void
    {
        $house = Office::firstOrCreate(
            ['name' => 'U.S. House of Representatives'],
            [
                'level' => 'federal',
                'branch' => 'legislative',
                'chamber' => 'house',
            ]
        );

        // Notable 2024 House Races
        $houseRaces = [
            // California Districts
            ['state' => 'CA', 'district' => '11', 'candidates' => [
                ['name' => 'Nancy Pelosi', 'party' => 'Democratic', 'incumbent' => true],
            ]],
            ['state' => 'CA', 'district' => '20', 'candidates' => [
                ['name' => 'Kevin McCarthy', 'party' => 'Republican', 'incumbent' => true],
            ]],
            ['state' => 'CA', 'district' => '47', 'candidates' => [
                ['name' => 'Katie Porter', 'party' => 'Democratic', 'incumbent' => false],
            ]],
            // New York
            ['state' => 'NY', 'district' => '14', 'candidates' => [
                ['name' => 'Alexandria Ocasio-Cortez', 'party' => 'Democratic', 'incumbent' => true],
            ]],
            ['state' => 'NY', 'district' => '3', 'candidates' => [
                ['name' => 'George Santos', 'party' => 'Republican', 'incumbent' => true],
            ]],
            // Texas
            ['state' => 'TX', 'district' => '23', 'candidates' => [
                ['name' => 'Tony Gonzales', 'party' => 'Republican', 'incumbent' => true],
            ]],
            ['state' => 'TX', 'district' => '28', 'candidates' => [
                ['name' => 'Henry Cuellar', 'party' => 'Democratic', 'incumbent' => true],
            ]],
            // Florida
            ['state' => 'FL', 'district' => '1', 'candidates' => [
                ['name' => 'Matt Gaetz', 'party' => 'Republican', 'incumbent' => true],
            ]],
            ['state' => 'FL', 'district' => '27', 'candidates' => [
                ['name' => 'Maria Elvira Salazar', 'party' => 'Republican', 'incumbent' => true],
            ]],
            // Georgia
            ['state' => 'GA', 'district' => '14', 'candidates' => [
                ['name' => 'Marjorie Taylor Greene', 'party' => 'Republican', 'incumbent' => true],
            ]],
            // Colorado
            ['state' => 'CO', 'district' => '3', 'candidates' => [
                ['name' => 'Lauren Boebert', 'party' => 'Republican', 'incumbent' => true],
            ]],
            // Pennsylvania
            ['state' => 'PA', 'district' => '8', 'candidates' => [
                ['name' => 'Matt Cartwright', 'party' => 'Democratic', 'incumbent' => true],
            ]],
            // Michigan
            ['state' => 'MI', 'district' => '13', 'candidates' => [
                ['name' => 'Rashida Tlaib', 'party' => 'Democratic', 'incumbent' => true],
            ]],
            // Minnesota
            ['state' => 'MN', 'district' => '5', 'candidates' => [
                ['name' => 'Ilhan Omar', 'party' => 'Democratic', 'incumbent' => true],
            ]],
            // Massachusetts
            ['state' => 'MA', 'district' => '7', 'candidates' => [
                ['name' => 'Ayanna Pressley', 'party' => 'Democratic', 'incumbent' => true],
            ]],
        ];

        foreach ($houseRaces as $race) {
            $state = State::where('code', $race['state'])->first();
            if (!$state) continue;

            $election = Election::firstOrCreate([
                'office_id' => $house->id,
                'state_id' => $state->id,
                'district' => $race['district'],
                'year' => 2024,
                'election_type' => 'general',
            ], [
                'election_date' => '2024-11-05',
                'is_active' => false, // Past election
            ]);

            foreach ($race['candidates'] as $candidateData) {
                Candidate::firstOrCreate([
                    'election_id' => $election->id,
                    'name' => $candidateData['name'],
                ], [
                    'party' => $candidateData['party'],
                    'incumbent' => $candidateData['incumbent'],
                ]);
            }
        }
    }
}
