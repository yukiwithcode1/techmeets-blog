<?php

namespace Tests\Feature;

use App\Models\Post;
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
        $top = app(\App\Repositories\PostRepository::class)->getTopPosts();
        $this->assertSame('一番の記事', $top[0]['title']);
        $this->assertCount(0, DB::getQueryLog());
    }
}
