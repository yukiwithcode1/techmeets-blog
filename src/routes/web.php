<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return 'こんにちは!ゆうきです';
});
Route::get('/count', function () {
    $count = \Illuminate\Support\Facades\DB::table('users')->count();
    return '倉庫の users の棚には ' . $count . ' 件入っています';
});