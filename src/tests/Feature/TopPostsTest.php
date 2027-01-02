<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use App\Repositories\PostRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TopPostsTest extends TestCase
{
    use RefreshDatabase;

    public function test_人気の記事は、2回目からデータベースをしらべない(): void
    {
        Post::factory()->create(['title' => '一番の記事']);
        $this->get('/posts')->assertOk()->assertSee('人気の記事')->assertSee('一番の記事');

        DB::enableQueryLog();
        $top = app(PostRepository::class)->getTopPosts();
        $this->assertSame('一番の記事', $top[0]['title']);
        $this->assertCount(0, DB::getQueryLog());
    }

    public function test_いいねや記事の変更は、人気の記事にすぐ出る(): void
    {
        $user = User::factory()->create();
        $old = Post::factory()->create(['title' => '古い題名', 'user_id' => $user->id]);
        Post::factory()->create(['title' => '新しい記事']);
        $top = fn () => app(PostRepository::class)->getTopPosts();
        $this->assertSame('新しい記事', $top()[0]['title']);

        // いいねを押すと、1番が入れかわる
        $this->actingAs($user)->post('/posts/' . $old->id . '/like');
        $this->assertSame('古い題名', $top()[0]['title']);

        // 題名を直すと、新しい題名になる
        $this->post('/posts/' . $old->id . '/update', ['title' => '直した題名', 'category' => 'b', 'content' => 'c']);
        $this->assertSame('直した題名', $top()[0]['title']);

        // 記事を消すと、なくなる
        $this->post('/posts/' . $old->id . '/delete');
        $this->assertSame('新しい記事', $top()[0]['title']);
        $this->assertCount(1, $top());
    }
}
