<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::controller(PostController::class)->group(function () {
    Route::get('/create-post', 'create')->name('post.create');
    Route::post('/store', 'store')->name('post.store');
});
