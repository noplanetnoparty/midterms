<?php

namespace Database\Factories;

use App\Models\Candidate; // (1) reference the model this factory builds
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Candidate>
 */
class CandidateFactory extends Factory
{
    protected $model = Candidate::class;

    public function definition(): array
    {
        return [
            'fec_candidate_id' => null,
            'name' => $this->faker->name(),
            'office' => $this->faker->randomElement(['H','S']),
            'state' => $this->faker->stateAbbr(),
            'district' => str_pad((string) $this->faker->numberBetween(1, 20), 2, '0', STR_PAD_LEFT),
            'party' => $this->faker->randomElement(['DEM','REP','IND']),
            'incumbent' => $this->faker->boolean(30),
            'website' => $this->faker->url(),
            'twitter' => null,
            'photo_url' => null,
        ];
    }
}
