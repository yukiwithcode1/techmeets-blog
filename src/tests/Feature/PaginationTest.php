<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaginationTest extends TestCase
{
    use RefreshDatabase;

    // 記事が多いとき、ページの案内が日本語で出る
    public function test_pagination_is_japanese(): void
    {
        Post::factory()->count(25)->create();

        $this->get('/posts')
            ->assertSee('全25件中 1〜')
            ->assertSee('次へ')
            ->assertDontSee('Showing');

        $this->get('/posts?page=2')->assertSee('前へ');
    }
}
