<?php

namespace App\Services;

use App\Models\Post;
use App\Repositories\PostRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class PostService
{
    // 「倉庫番(PostRepository)をください」と書くだけで、Laravel が用意してくれる(DI)
    public function __construct(
        private PostRepository $postRepository,
        private WebpConverter $webpConverter
    ) {
    }

    // 記事を投稿する段取り
    public function createPost(array $data, ?UploadedFile $image = null)
    {
        // 画像があれば先に保存し、置いた場所の名前だけを記事に書く
        if ($image) {
            // 軽い WebP に変えて保存する(変えられない写真は、そのまま保存)
            $webp = $this->webpConverter->convert($image);
            $path = $webp ? 'posts/' . Str::uuid() . '.webp' : $image->store('posts');
            if (! $path || ($webp && ! Storage::put($path, $webp))) {
                throw new RuntimeException('画像を保存できませんでした');
            }
            $data['image_path'] = $path;
        }
        $post = $this->postRepository->create($data);
        $this->postRepository->forgetTopPosts();
        Log::info('記事を投稿しました', ['post_id' => $post->id]);
        return $post;
    }

    // 記事を直す段取り
    public function updatePost(Post $post, array $data)
    {
        $post = $this->postRepository->update($post, $data);
        $this->postRepository->forgetTopPosts();
        Log::info('記事を更新しました', ['post_id' => $post->id]);
        return $post;
    }

    // 記事を消す段取り
    public function deletePost(Post $post)
    {
        $postId = $post->id;
        $imagePath = $post->image_path;
        $this->postRepository->delete($post);
        $this->postRepository->forgetTopPosts();
        // 記事を消したら、画像も消す
        if ($imagePath) {
            Storage::delete($imagePath);
        }
        Log::info('記事を削除しました', ['post_id' => $postId]);
    }
}
