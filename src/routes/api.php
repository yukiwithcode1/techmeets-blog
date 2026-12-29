<?php

use App\Http\Controllers\Api\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/posts', [PostController::class, 'index']);
if (app()->environment('local')) {
    Route::post('/posts', [PostController::class, 'store']);
}
Route::get('/posts/{id}', [PostController::class, 'show']);