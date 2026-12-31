<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// ===== ここから Week 7 で作った行き先 =====

Route::get('/hello', function () {
    return 'こんにちは!ゆうきです';
});

Route::get('/count', function () {
    $count = \Illuminate\Support\Facades\DB::table('migrations')->count();
    return '倉庫の migrations の棚には ' . $count . ' 件入っています';
});

// ===== ブログ(記事係へ) =====

// 見るのは誰でもOK
Route::get('/posts', [PostController::class, 'index']);

// 書く・直す・消すはログインした人だけ(関所 auth)
Route::middleware('auth')->group(function () {
    Route::get('/posts/create', [PostController::class, 'create']);
    Route::post('/posts', [PostController::class, 'store']);
    Route::get('/posts/{id}/edit', [PostController::class, 'edit']);
    Route::post('/posts/{id}/update', [PostController::class, 'update']);
    Route::post('/posts/{id}/delete', [PostController::class, 'destroy']);

    // コメントを書く・消す(コメント係へ)
    Route::post('/posts/{id}/comments', [CommentController::class, 'store']);
    Route::post('/comments/{id}/delete', [CommentController::class, 'destroy']);

    // いいね(いいね係へ)
    Route::post("/posts/{post}/like", [LikeController::class, "toggle"]);

    // 投げ銭(応援係へ)
    Route::post('/posts/{post}/support', [SupportController::class, 'create'])->name('supports.create');
    Route::get('/supports/success', [SupportController::class, 'success'])->name('supports.success');

    // タスク管理(タスク受付へ)
    Route::resource('tasks', TaskController::class)->only(['index', 'store', 'update', 'destroy']);
});

Route::get('/posts/{id}', [PostController::class, 'show'])->name('posts.show');

// ===== 商品管理(商品係へ) =====

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/create', [ProductController::class, 'create'])->middleware('auth');
Route::post('/products', [ProductController::class, 'store'])->middleware('auth');
Route::get('/products/{id}', [ProductController::class, 'show']);
Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->middleware('auth');
Route::post('/products/{id}/update', [ProductController::class, 'update'])->middleware('auth');
Route::post('/products/{id}/delete', [ProductController::class, 'destroy'])->middleware('auth');

// ===== イベント(イベント係へ) =====

Route::get('/events', [EventController::class, 'index']);
Route::get('/events/{id}', [EventController::class, 'show']);
Route::post('/events/{id}/reserve', [EventController::class, 'reserve']);

// ===== 予約(予約係へ) =====

Route::get('/reservations', [ReservationController::class, 'index'])->middleware('auth');
Route::post('/reservations/{id}/cancel', [ReservationController::class, 'cancel'])->middleware('auth');
