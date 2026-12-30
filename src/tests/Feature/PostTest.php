<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostTest extends TestCase
{
    // テストのたびに、練習用のデータベースをまっさらに戻す
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite(); // 見た目の部品(CSS)は、このテストでは使わない
    }

    // フォームに入れる内容。変えたい所だけ渡す
    private function input(array $change = []): array
    {
        return array_merge([
            'title' => 'テストの記事',
            'category' => '日記',
            'content' => '本文です',
        ], $change);
    }

    // ===== 見る =====

    public function test_anyone_can_view_posts(): void
    {
        $post = Post::factory()->create();

        $this->get('/posts')->assertStatus(200)->assertSee($post->title);
    }

    public function test_anyone_can_view_one_post(): void
    {
        $post = Post::factory()->create();

        $this->get('/posts/' . $post->id)->assertStatus(200)->assertSee($post->title);
    }

    // ===== 書く =====

    public function test_login_user_can_create_post(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/posts', $this->input())->assertRedirect('/posts');

        $this->assertDatabaseHas('posts', ['title' => 'テストの記事', 'user_id' => $user->id]);
    }

    public function test_guest_cannot_create_post(): void
    {
        $this->post('/posts', $this->input())->assertRedirect('/login');

        $this->assertDatabaseCount('posts', 0);
    }

    // ===== 入力チェック =====

    public function test_empty_title_is_rejected(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/posts', $this->input(['title' => '']))
            ->assertSessionHasErrors('title');
    }

    // 境界値: タイトル255文字はOK
    public function test_title_255_characters_is_ok(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/posts', $this->input(['title' => str_repeat('あ', 255)]))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('posts', 1);
    }

    // 境界値: タイトル256文字は断る
    public function test_title_256_characters_is_rejected(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/posts', $this->input(['title' => str_repeat('あ', 256)]))
            ->assertSessionHasErrors('title');
    }

    // ===== 直す =====

    public function test_owner_can_update_post(): void
    {
        $post = Post::factory()->create();

        $this->actingAs($post->user)
            ->post('/posts/' . $post->id . '/update', $this->input(['title' => '直した題名']))
            ->assertRedirect('/posts/' . $post->id);

        $this->assertDatabaseHas('posts', ['id' => $post->id, 'title' => '直した題名']);
    }

    public function test_other_user_cannot_update_post(): void
    {
        $post = Post::factory()->create();

        $this->actingAs(User::factory()->create())
            ->post('/posts/' . $post->id . '/update', $this->input(['title' => '直した題名']))
            ->assertStatus(403);

        $this->assertDatabaseHas('posts', ['id' => $post->id, 'title' => $post->title]);
    }

    // ===== 消す(ログイン × 自分の記事 の表) =====

    public function test_owner_can_delete_post(): void
    {
        $post = Post::factory()->create();

        $this->actingAs($post->user)->post('/posts/' . $post->id . '/delete')->assertRedirect('/posts');

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_other_user_cannot_delete_post(): void
    {
        $post = Post::factory()->create();

        $this->actingAs(User::factory()->create())->post('/posts/' . $post->id . '/delete')->assertStatus(403);

        $this->assertDatabaseHas('posts', ['id' => $post->id]);
    }

    public function test_guest_cannot_delete_post(): void
    {
        $post = Post::factory()->create();

        $this->post('/posts/' . $post->id . '/delete')->assertRedirect('/login');

        $this->assertDatabaseHas('posts', ['id' => $post->id]);
    }
}
