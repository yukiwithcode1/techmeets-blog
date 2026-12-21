<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProductController;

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

// ===== ブログ(記事係へ) =====

Route::get('/posts', [PostController::class, 'index']);
Route::get('/posts/create', [PostController::class, 'create']);
Route::post('/posts', [PostController::class, 'store']);
Route::get('/posts/{id}', [PostController::class, 'show']);
Route::get('/posts/{id}/edit', [PostController::class, 'edit']);
Route::post('/posts/{id}/update', [PostController::class, 'update']);
Route::post('/posts/{id}/delete', [PostController::class, 'destroy']);

// ===== 商品管理(商品係へ) =====

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/create', [ProductController::class, 'create']);
Route::post('/products', [ProductController::class, 'store']);
Route::get('/products/{id}', [ProductController::class, 'show']);
Route::get('/products/{id}/edit', [ProductController::class, 'edit']);
Route::post('/products/{id}/update', [ProductController::class, 'update']);
Route::post('/products/{id}/delete', [ProductController::class, 'destroy']);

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