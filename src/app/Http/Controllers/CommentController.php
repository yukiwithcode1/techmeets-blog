<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, $id)
    {
        $post = Post::findOrFail($id);
        $request->validate([
            'body' => 'required|max:1000',
        ], [
            'body.required' => 'コメントを入れてください',
            'body.max' => 'コメントは1000文字までです',
        ]);
        $comment = new Comment();
        $comment->post_id = $post->id;
        $comment->user_id = auth()->id();
        $comment->body = $request->input('body');
        $comment->save();
        return redirect('/posts/' . $post->id);
    }

    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);
        if ($comment->user_id !== auth()->id()) {
            abort(403, 'この操作は許可されていません');
        }
        $postId = $comment->post_id;
        $comment->delete();
        return redirect('/posts/' . $postId);
    }
}
