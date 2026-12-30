<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryColorTest extends TestCase
{
    use RefreshDatabase;

    // 未分類は灰色のまま
    public function test_uncategorized_is_gray(): void
    {
        Post::factory()->create(['category' => '未分類']);

        $this->get('/posts')->assertSee('background-color: #6c757d');
    }

    // 分類した記事は、灰色ではない色になる
    public function test_category_has_color(): void
    {
        Post::factory()->create(['category' => '日記']);

        $this->get('/posts')
            ->assertSee('日記')
            ->assertDontSee('background-color: #6c757d');
    }
}
