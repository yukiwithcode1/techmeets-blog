<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginButtonTest extends TestCase
{
    use RefreshDatabase;

    // ログインしていない人:「ログインしていません」とボタンが見える
    public function test_guest_sees_login_button(): void
    {
        $this->get('/posts')
            ->assertSee('ログインしていません')
            ->assertSee('/login?from=blog')
            ->assertDontSee('ログアウト');
    }

    // ログイン中の人:名前とログアウトが見える
    public function test_logged_in_user_sees_name(): void
    {
        $this->actingAs(User::factory()->create(['name' => 'テスト太郎']));

        $this->get('/posts')
            ->assertSee('テスト太郎さん ログイン中')
            ->assertSee('ログアウト')
            ->assertDontSee('/login?from=blog');
    }

    // ログインすると、記事一覧に戻る
    public function test_user_returns_to_posts_after_login(): void
    {
        $this->withoutVite();
        $user = User::factory()->create();

        $this->get('/login?from=blog');

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/posts');
    }

    // ログアウトしても、記事一覧に戻る
    public function test_user_returns_to_posts_after_logout(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/logout', ['from' => 'blog'])->assertRedirect('/posts');
        $this->assertGuest();
    }
}
