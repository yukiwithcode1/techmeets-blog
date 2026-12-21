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
    $posts = \App\Models\Post::paginate(2);
    return view('posts.index', ['posts' => $posts]);
});

Route::get('/posts/create', function () {
    return view('posts.create');
});

Route::post('/posts', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'title' => 'required|max:255',
        'category' => 'required|max:50',
        'content' => 'required',
    ], [
        'title.required' => 'タイトルを入れてください',
        'category.required' => 'カテゴリーを入れてください',
        'content.required' => '本文を入れてください',
    ]);
    $post = new \App\Models\Post();
    $post->title = $request->input('title');
    $post->category = $request->input('category');
    $post->content = $request->input('content');
    $post->save();
    return redirect('/posts');
});

Route::get('/posts/{id}', function ($id) {
    $post = \App\Models\Post::findOrFail($id);
    return view('posts.show', ['post' => $post]);
});

Route::post('/posts/{id}/delete', function ($id) {
    $post = \App\Models\Post::findOrFail($id);
    $post->delete();
    return redirect('/posts');
});

Route::get('/posts/{id}/edit', function ($id) {
    $post = \App\Models\Post::findOrFail($id);
    return view('posts.edit', ['post' => $post]);
});

Route::post('/posts/{id}/update', function (\Illuminate\Http\Request $request, $id) {
    $request->validate([
        'title' => 'required|max:255',
        'category' => 'required|max:50',
        'content' => 'required',
    ], [
        'title.required' => 'タイトルを入れてください',
        'category.required' => 'カテゴリーを入れてください',
        'content.required' => '本文を入れてください',
    ]);
    $post = \App\Models\Post::findOrFail($id);
    $post->title = $request->input('title');
    $post->category = $request->input('category');
    $post->content = $request->input('content');
    $post->save();
    return redirect('/posts/' . $post->id);
});

// ===== 商品管理 =====

Route::get('/products', function () {
    $products = \App\Models\Product::all();
    return view('products.index', ['products' => $products]);
});

Route::get('/products/create', function () {
    return view('products.create');
});

Route::post('/products', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'name' => 'required|max:255',
        'price' => 'required',
        'description' => 'required',
        'stock' => 'required',
        'category' => 'required|max:255',
    ], [
        'name.required' => '商品名を入れてください',
        'price.required' => '値段を入れてください',
        'description.required' => '説明を入れてください',
        'stock.required' => '在庫数を入れてください',
        'category.required' => 'カテゴリを入れてください',
    ]);
    $product = new \App\Models\Product();
    $product->name = $request->input('name');
    $product->price = $request->input('price');
    $product->description = $request->input('description');
    $product->stock = $request->input('stock');
    $product->category = $request->input('category');
    $product->save();
    return redirect('/products');
});

Route::get('/products/{id}', function ($id) {
    $product = \App\Models\Product::findOrFail($id);
    return view('products.show', ['product' => $product]);
});

Route::post('/products/{id}/delete', function ($id) {
    $product = \App\Models\Product::findOrFail($id);
    $product->delete();
    return redirect('/products');
});

Route::get('/products/{id}/edit', function ($id) {
    $product = \App\Models\Product::findOrFail($id);
    return view('products.edit', ['product' => $product]);
});

Route::post('/products/{id}/update', function (\Illuminate\Http\Request $request, $id) {
    $request->validate([
        'name' => 'required|max:255',
        'price' => 'required',
        'description' => 'required',
        'stock' => 'required',
        'category' => 'required|max:255',
    ], [
        'name.required' => '商品名を入れてください',
        'price.required' => '値段を入れてください',
        'description.required' => '説明を入れてください',
        'stock.required' => '在庫数を入れてください',
        'category.required' => 'カテゴリを入れてください',
    ]);
    $product = \App\Models\Product::findOrFail($id);
    $product->name = $request->input('name');
    $product->price = $request->input('price');
    $product->description = $request->input('description');
    $product->stock = $request->input('stock');
    $product->category = $request->input('category');
    $product->save();
    return redirect('/products/' . $product->id);
});

// ===== イベント予約 =====

Route::get('/events', function () {
    $events = \App\Models\Event::all();
    return view('events.index', ['events' => $events]);
});

Route::get('/events/{id}', function ($id) {
    $event = \App\Models\Event::findOrFail($id);
    return view('events.show', ['event' => $event]);
});

Route::post('/events/{id}/reserve', function (\Illuminate\Http\Request $request, $id) {
    $request->validate([
        'name' => 'required|max:255',
        'email' => 'required|email',
        'people' => 'required|integer|min:1',
        'reserved_at' => 'required',
    ], [
        'name.required' => '名前を入れてください',
        'email.required' => 'メールを入れてください',
        'email.email' => 'メールの形が正しくありません',
        'people.required' => '人数を入れてください',
        'people.min' => '人数は1人以上にしてください',
        'reserved_at.required' => '日時を入れてください',
    ]);
    $event = \App\Models\Event::findOrFail($id);
    $reservation = new \App\Models\Reservation();
    $reservation->event_id = $event->id;
    $reservation->name = $request->input('name');
    $reservation->email = $request->input('email');
    $reservation->people = $request->input('people');
    $reservation->reserved_at = $request->input('reserved_at');
    $reservation->save();
    return redirect('/reservations');
});

Route::get('/reservations', function () {
    $reservations = \App\Models\Reservation::all();
    return view('reservations.index', ['reservations' => $reservations]);
});

Route::post('/reservations/{id}/cancel', function ($id) {
    $reservation = \App\Models\Reservation::findOrFail($id);
    $reservation->delete();
    return redirect('/reservations');
});