<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LikeCountTest extends TestCase
{
    use RefreshDatabase;

    // 記事一覧に、いいねの数が出る
    public function test_post_list_shows_like_count(): void
    {
        $post = Post::factory()->create();

        foreach (User::factory()->count(3)->create() as $user) {
            $post->likes()->create(['user_id' => $user->id]);
        }

        $this->get('/posts')->assertSee('♥ 3');
    }
}
