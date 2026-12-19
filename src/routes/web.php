<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return 'こんにちは!ゆうきです';
});

Route::get('/count', function () {
    $count = \Illuminate\Support\Facades\DB::table('migrations')->count();
    return '倉庫の migrations の棚には ' . $count . ' 件入っています';
});

Route::get('/posts', function () {
    $posts = \App\Models\Post::all();
    $html = '<h1>ゆうきのブログ</h1>';
    foreach ($posts as $post) {
        $html .= '<h2><a href="/posts/' . $post->id . '">' . e($post->title) . '</a></h2><p>' . e($post->content) . '</p>';
    }
    return $html;
});

Route::get('/posts/create', function () {
    return view('posts.create');
});

Route::post('/posts', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'title' => 'required|max:255',
        'content' => 'required',
    ], [
        'title.required' => 'タイトルを入れてください',
        'content.required' => '本文を入れてください',
    ]);
    $post = new \App\Models\Post();
    $post->title = $request->input('title');
    $post->content = $request->input('content');
    $post->save();
    return redirect('/posts');
});

Route::get('/posts/{id}', function ($id) {
    $post = \App\Models\Post::findOrFail($id);
    return '<h1>' . e($post->title) . '</h1><p>' . e($post->content) . '</p>'
        . '<form method="POST" action="/posts/' . $post->id . '/delete">' . csrf_field()
        . '<button type="submit">削除する</button></form>'
        . '<a href="/posts">一覧にもどる</a>';
});

Route::post('/posts/{id}/delete', function ($id) {
    $post = \App\Models\Post::findOrFail($id);
    $post->delete();
    return redirect('/posts');
});