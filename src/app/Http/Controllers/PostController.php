<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::paginate(2);
        return view('posts.index', ['posts' => $posts]);
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'category' => 'required|max:50',
            'content' => 'required',
        ], [
            'title.required' => 'タイトルを入れてください',
            'category.required' => 'カテゴリーを入れてください',
            'content.required' => '本文を入れてください',
        ]);
        $post = new Post();
        $post->title = $request->input('title');
        $post->category = $request->input('category');
        $post->content = $request->input('content');
        $post->user_id = auth()->id();
        $post->save();
        return redirect('/posts');
    }

    public function show($id)
    {
        $post = Post::findOrFail($id);
        $comments = Comment::where('post_id', $post->id)->latest()->get();
        return view('posts.show', ['post' => $post, 'comments' => $comments]);
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);
        if ($post->user_id !== auth()->id()) {
            abort(403, 'この操作は許可されていません');
        }
        return view('posts.edit', ['post' => $post]);
    }

    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);
        if ($post->user_id !== auth()->id()) {
            abort(403, 'この操作は許可されていません');
        }
        $request->validate([
            'title' => 'required|max:255',
            'category' => 'required|max:50',
            'content' => 'required',
        ], [
            'title.required' => 'タイトルを入れてください',
            'category.required' => 'カテゴリーを入れてください',
            'content.required' => '本文を入れてください',
        ]);
        $post->title = $request->input('title');
        $post->category = $request->input('category');
        $post->content = $request->input('content');
        $post->save();
        return redirect('/posts/' . $post->id);
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        if ($post->user_id !== auth()->id()) {
            abort(403, 'この操作は許可されていません');
        }
        $post->delete();
        return redirect('/posts');
    }
}