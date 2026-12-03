<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = fake('ru_RU');

        return [
            'title' => $faker->realText(80),
            'body' => $faker->realText(480),
            'published_at' => $faker->dateTimeBetween('-2 months', 'now'),
        ];
    }
}
