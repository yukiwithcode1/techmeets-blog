<?php

use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\StripeWebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/posts', [PostController::class, 'index']);
if (app()->environment('local')) {
    Route::post('/posts', [PostController::class, 'store']);
}
Route::get('/posts/{id}', [PostController::class, 'show']);

// Stripe からのお知らせ(Webhook)を受け取る
Route::post('/webhook/stripe', [StripeWebhookController::class, 'handle']);
