<?php

namespace App\Services;

use App\Models\Post;
use App\Repositories\PostRepository;
use Illuminate\Support\Facades\Log;

class PostService
{
    // 「倉庫番(PostRepository)をください」と書くだけで、Laravel が用意してくれる(DI)
    public function __construct(
        private PostRepository $postRepository
    ) {}

    // 記事を投稿する段取り
    public function createPost(array $data)
    {
        $post = $this->postRepository->create($data);
        Log::info('記事を投稿しました', ['post_id' => $post->id]);
        return $post;
    }

    // 記事を直す段取り
    public function updatePost(Post $post, array $data)
    {
        $post = $this->postRepository->update($post, $data);
        Log::info('記事を更新しました', ['post_id' => $post->id]);
        return $post;
    }

    // 記事を消す段取り
    public function deletePost(Post $post)
    {
        $postId = $post->id;
        $this->postRepository->delete($post);
        Log::info('記事を削除しました', ['post_id' => $postId]);
    }
}