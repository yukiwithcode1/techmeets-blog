<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

// テスト用の仮の記事を作る工場
class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            'category' => '日記',
            'content' => fake()->paragraph(),
            'user_id' => User::factory(),
        ];
    }
}
