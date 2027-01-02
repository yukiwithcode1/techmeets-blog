<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PostListQueryTest extends TestCase
{
    use RefreshDatabase;

    // 記事がふえても、データベースへ行く回数はふえない
    public function test_query_count_does_not_grow_with_posts(): void
    {
        $this->makePosts(2);
        $this->get('/posts'); // 人気の記事を、先にキャッシュに入れておく
        $few = $this->countQueries();

        $this->makePosts(7);
        $many = $this->countQueries();

        $this->assertSame($few, $many);
    }

    private function makePosts(int $count): void
    {
        for ($i = 0; $i < $count; $i++) {
            Post::factory()->create(["user_id" => User::factory()->create()->id]);
        }
    }

    private function countQueries(): int
    {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->get("/posts")->assertOk();

        return count(DB::getQueryLog());
    }
}
