<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryFilterTest extends TestCase
{
    use RefreshDatabase;

    // カテゴリーを選ぶと、その種類の記事だけが出る
    public function test_only_chosen_category_is_shown(): void
    {
        Post::factory()->create(["title" => "京都に行った", "category" => "旅行"]);
        Post::factory()->create(["title" => "今日のごはん", "category" => "日記"]);

        $this->get("/posts?category=" . urlencode("旅行"))
            ->assertOk()
            ->assertSee("京都に行った")
            ->assertDontSee("今日のごはん");
    }
}
