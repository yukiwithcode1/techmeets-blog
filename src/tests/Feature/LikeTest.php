<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LikeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    // いいねを押すと、1件になる
    public function test_user_can_like_post(): void
    {
        $page = '/posts/' . Post::factory()->create()->id;
        $this->actingAs(User::factory()->create());

        $this->post($page . '/like')->assertRedirect($page);

        $this->assertDatabaseCount('likes', 1);
        $this->get($page)->assertSee('いいね 1');
    }

    // もう一度押すと、取り消しになる
    public function test_second_like_cancels_it(): void
    {
        $page = '/posts/' . Post::factory()->create()->id;
        $this->actingAs(User::factory()->create());

        $this->post($page . '/like');
        $this->post($page . '/like');

        $this->assertDatabaseCount('likes', 0);
        $this->get($page)->assertSee('いいね 0');
    }

    // ログインしていない人は、押せない
    public function test_guest_cannot_like_post(): void
    {
        $page = '/posts/' . Post::factory()->create()->id;

        $this->post($page . '/like')->assertRedirect('/login');
    }

    // ページを開き直さないとき:結果だけが返る
    public function test_like_returns_json(): void
    {
        $page = "/posts/" . Post::factory()->create()->id;
        $this->actingAs(User::factory()->create());

        $this->postJson($page . "/like")->assertExactJson(["liked" => true, "count" => 1]);
        $this->postJson($page . "/like")->assertExactJson(["liked" => false, "count" => 0]);
    }
}
