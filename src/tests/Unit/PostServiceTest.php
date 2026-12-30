<?php

namespace Tests\Unit;

use App\Models\Post;
use App\Models\User;
use App\Services\PostService;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostServiceTest extends TestCase
{
    use RefreshDatabase;

    private PostService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(PostService::class); // 段取り係を呼ぶ
    }

    // 正常系: 記事を作ると、保存される
    public function test_create_post(): void
    {
        $user = User::factory()->create();

        $post = $this->service->createPost([
            'title' => '題名', 'category' => '日記', 'content' => '本文', 'user_id' => $user->id,
        ]);

        $this->assertDatabaseHas('posts', ['id' => $post->id, 'title' => '題名']);
    }

    // 正常系: 記事を直すと、中身が変わる
    public function test_update_post(): void
    {
        $post = Post::factory()->create();

        $this->service->updatePost($post, ['title' => '新しい題名', 'category' => '日記', 'content' => '本文']);

        $this->assertDatabaseHas('posts', ['id' => $post->id, 'title' => '新しい題名']);
    }

    // 正常系: 記事を消すと、なくなる
    public function test_delete_post(): void
    {
        $post = Post::factory()->create();

        $this->service->deletePost($post);

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    // 異常系: いない人の記事は、保存できない
    public function test_unknown_user_is_rejected(): void
    {
        $this->expectException(QueryException::class);

        $this->service->createPost([
            'title' => '題名', 'category' => '日記', 'content' => '本文', 'user_id' => 9999,
        ]);
    }

    // 境界値: 題名255文字でも、最後まで保存される
    public function test_title_255_characters_is_saved(): void
    {
        $title = str_repeat('あ', 255);

        $post = $this->service->createPost([
            'title' => $title, 'category' => '日記', 'content' => '本文', 'user_id' => User::factory()->create()->id,
        ]);

        $this->assertSame($title, $post->fresh()->title);
    }
}
