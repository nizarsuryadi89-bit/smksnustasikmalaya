<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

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
        $title = fake()->sentence(6);

        return [
            'user_id' => User::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 9999),
            'category' => fake()->randomElement(array_keys(Article::CATEGORIES)),
            'excerpt' => fake()->paragraph(2),
            'content' => implode("\n\n", fake()->paragraphs(4)),
            'image_path' => null,
            'is_published' => true,
            'published_at' => now()->subDays(fake()->numberBetween(1, 30)),
            'views' => fake()->numberBetween(5, 200),
        ];
    }

    /**
     * Indicate that the article is an unpublished draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_published' => false,
            'published_at' => null,
        ]);
    }
}
