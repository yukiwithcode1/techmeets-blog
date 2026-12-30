<?php

namespace App\Repositories;

use App\Models\Comment;
use App\Models\Post;

class PostRepository
{
    // 一覧用:2件ずつページ分け
    public function getAll()
    {
        return Post::with('user')->withCount('likes')->latest('id')->paginate(2);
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