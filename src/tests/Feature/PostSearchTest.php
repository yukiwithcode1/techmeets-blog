<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostSearchTest extends TestCase
{
    use RefreshDatabase;

    // タイトルか本文に合う記事だけが出る
    public function test_search_finds_title_and_content(): void
    {
        Post::factory()->create(['title' => '駅前のラーメン', 'content' => 'おいしい']);
        Post::factory()->create(['title' => '昼ごはん', 'content' => 'またラーメンを食べた']);
        Post::factory()->create(['title' => '筋トレの記録', 'content' => 'ベンチプレス']);

        $this->get('/posts?q=ラーメン')
            ->assertSee('駅前のラーメン')
            ->assertSee('昼ごはん')
            ->assertDontSee('筋トレの記録');
    }

    // 合う記事がないとき
    public function test_search_with_no_match(): void
    {
        Post::factory()->create(['title' => '筋トレの記録', 'content' => 'ベンチプレス']);

        $this->get('/posts?q=ラーメン')->assertSee('記事が見つかりませんでした');
    }

    // 人気順:いいねの多い記事が上に来る
    public function test_popular_order(): void
    {
        $popular = Post::factory()->create(['title' => '人気の記事']);
        Post::factory()->create(['title' => '新しい記事']);
        $popular->likes()->create(['user_id' => User::factory()->create()->id]);

        $this->get('/posts')->assertSeeInOrder(['新しい記事', '人気の記事']);
        $this->get('/posts?sort=popular')->assertSeeInOrder(['人気の記事', '新しい記事']);
    }

    // 次のページへ行っても、さがした言葉と並び順が残る
    public function test_search_is_kept_on_next_page(): void
    {
        Post::factory()->count(11)->create(['title' => 'abc']);

        $this->get('/posts?q=abc&sort=popular')
            ->assertSee('q=abc&sort=popular&page=2');
    }
}
