<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Post;
use App\Repositories\PostRepository;

class LikeController extends Controller
{
    // いいねを付ける。もう付いていたら取り消す
    public function toggle(Post $post, PostRepository $postRepository)
    {
        $like = Like::where('post_id', $post->id)->where('user_id', auth()->id())->first();

        if ($like) {
            $like->delete();
        } else {
            Like::create(['post_id' => $post->id, 'user_id' => auth()->id()]);
        }

        // いいねの数が変わったので、「人気の記事」の古い答えを消す
        $postRepository->forgetTopPosts();

        // 画面の JavaScript から来たときは、結果だけを返す
        if (request()->wantsJson()) {
            return response()->json([
                "liked" => $like === null,
                "count" => $post->likes()->count(),
            ]);
        }

        return redirect('/posts/' . $post->id);
    }
}
