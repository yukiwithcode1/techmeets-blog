<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    // 書く → 見る → 消す
    public function test_user_can_write_and_delete_comment(): void
    {
        $page = '/posts/' . Post::factory()->create()->id;
        $this->actingAs(User::factory()->create());

        $this->post($page . '/comments', ['body' => 'いい記事ですね'])->assertRedirect($page);
        $this->get($page)->assertSee('いい記事ですね');

        $this->post('/comments/' . Comment::firstOrFail()->id . '/delete')->assertRedirect($page);
        $this->assertDatabaseCount('comments', 0);
    }

    // 他人のコメントは消せない
    public function test_other_user_cannot_delete_comment(): void
    {
        $page = '/posts/' . Post::factory()->create()->id;
        $this->actingAs(User::factory()->create())->post($page . '/comments', ['body' => 'いい記事ですね']);

        $this->actingAs(User::factory()->create())
            ->post('/comments/' . Comment::firstOrFail()->id . '/delete')
            ->assertStatus(403);

        $this->assertDatabaseCount('comments', 1);
    }

    // 境界値: 1001文字は断る
    public function test_comment_1001_characters_is_rejected(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/posts/' . Post::factory()->create()->id . '/comments', ['body' => str_repeat('あ', 1001)])
            ->assertSessionHasErrors('body');
    }
}
