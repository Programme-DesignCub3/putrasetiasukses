<?php

namespace Database\Factories;

use App\Models\ArticleCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ArticleCategory>
 */
class ArticleCategoryFactory extends Factory
{
    protected $model = ArticleCategory::class;

    public function definition(): array
    {
        return [
            'name' => [
                'id' => $this->faker->words(2, true),
                'en' => $this->faker->words(2, true),
                'zh' => $this->faker->words(2, true),
            ],
            'description' => [
                'id' => $this->faker->paragraph(),
                'en' => $this->faker->paragraph(),
                'zh' => $this->faker->paragraph(),
            ],
            'is_active' => true,
        ];
    }
}
