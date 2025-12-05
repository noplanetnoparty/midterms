<?php

namespace Database\Factories;

use App\Models\Article;   // (1) reference Article model
use App\Models\Candidate; // (2) used to create/link a Candidate
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    // (3) explicitly bind the factory to the Article model
    protected $model = Article::class;

    public function definition(): array
    {
        return [
            'candidate_id' => Candidate::factory(), // creates a candidate if not provided
            'source' => $this->faker->randomElement(['GDELT','Guardian']),
            'title' => $this->faker->sentence(8),
            'url' => $this->faker->unique()->url(),
            'published_at' => $this->faker->dateTimeBetween('-10 days', 'now'),
            'summary' => $this->faker->paragraph(),
            'image_url' => null,
            'raw' => null,
        ];
    }
}
