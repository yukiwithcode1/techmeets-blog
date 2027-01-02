<?php

namespace App\Repositories;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Support\Facades\Cache;

class PostRepository
{
    // 一覧用:さがして、並べて、10件ずつページ分け
    public function getAll(string $search = "", string $sort = "new", string $category = "")
    {
        $query = Post::with("user")->withCount(["likes", "comments"]);

        // 押したカテゴリーの記事だけ
        if ($category !== "") {
            $query->where("category", $category);
        }

        // タイトルか本文に、その言葉が入っている記事
        if ($search !== "") {
            $query->where(function ($q) use ($search) {
                $q->where("title", "like", "%{$search}%")
                    ->orWhere("content", "like", "%{$search}%");
            });
        }

        // 人気順なら、いいねの多い順
        if ($sort === "popular") {
            $query->orderByDesc("likes_count");
        }

        return $query->latest("id")->paginate(10)->withQueryString();
    }

    // 人気の記事5件:一度しらべたら、答えを1時間取っておく(キャッシュ)
    public function getTopPosts(): array
    {
        return Cache::remember("top_posts", now()->addHour(), function () {
            return Post::withCount("likes")->orderByDesc("likes_count")->latest("id")->limit(5)->get()
                ->map(fn (Post $post) => $post->only(["id", "title", "likes_count"]))->all();
        });
    }

    // 取っておいた「人気の記事」の答えを消す(次に見る人のときに、しらべ直す)
    public function forgetTopPosts(): void
    {
        Cache::forget("top_posts");
    }

    // IDで1件(なければ404)
    public function findById(int $id)
    {
        return Post::findOrFail($id);
    }

    // 記事に付いたコメントを新しい順に
    public function getComments(int $postId)
    {
        return Comment::with('user')->where('post_id', $postId)->latest()->get();
    }

    // 新しい記事をしまう
    public function create(array $data)
    {
        $post = new Post();
        $post->title = $data['title'];
        $post->category = $data['category'];
        $post->content = $data['content'];
        $post->user_id = $data['user_id'];
        $post->image_path = $data['image_path'] ?? null;
        $post->save();
        return $post;
    }

    // 記事を書き換える
    public function update(Post $post, array $data)
    {
        $post->title = $data['title'];
        $post->category = $data['category'];
        $post->content = $data['content'];
        $post->save();
        return $post;
    }

    // 記事を消す
    public function delete(Post $post)
    {
        return $post->delete();
    }
}
