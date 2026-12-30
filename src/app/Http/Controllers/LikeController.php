<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Post;

class LikeController extends Controller
{
    // いいねを付ける。もう付いていたら取り消す
    public function toggle(Post $post)
    {
        $like = Like::where('post_id', $post->id)->where('user_id', auth()->id())->first();

        if ($like) {
            $like->delete();
        } else {
            Like::create(['post_id' => $post->id, 'user_id' => auth()->id()]);
        }

        return redirect('/posts/' . $post->id);
    }
}
