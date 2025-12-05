<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Candidate; // (1) import the model from App\Models
use App\Models\Article;   // (2) import the model from App\Models

class DemoSeed extends Seeder
{
    public function run(): void
    {
        // (3) Use class-based factories now that HasFactory is enabled
        Candidate::factory()
            ->count(6)
            ->has(Article::factory()->count(12))
            ->create();

        // (4) A deterministic record to make your UI demo predictable
        $c = Candidate::firstOrCreate(['name' => 'Jane Demo'], [
            'office' => 'H', 'state' => 'TX', 'district' => '07', 'party' => 'DEM'
        ]);

        Article::factory()->count(8)->create(['candidate_id' => $c->id]);
    }
}
