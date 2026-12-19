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
        $html .= '<h2>' . e($post->title) . '</h2><p>' . e($post->content) . '</p>';
    }
    return $html;
});