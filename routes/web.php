<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PostController::class, 'index']);

Route::get('/users/login', [UserController::class, 'login'])->middleware('guest')->name('login');
Route::post('/users/logout', [UserController::class, 'logout'])->middleware('auth');
Route::post('/users/authenticate', [UserController::class, 'authenticate'])->middleware('guest');
Route::get('/users/register', [UserController::class, 'create'])->middleware('guest');
Route::get('/users/edit/{id}', [UserController::class, 'edit'])->middleware('auth');
Route::put('/users/store', [UserController::class, 'store'])->middleware('guest');
Route::put('/users/update', [UserController::class, 'update'])->middleware('auth');

Route::get('/posts/create', [PostController::class, 'create'])->middleware('auth');
Route::put('/posts/store', [PostController::class, 'store'])->middleware('auth');
Route::get('/posts/search',  [PostController::class, 'search']);
Route::get('/posts/{id}', [PostController::class, 'show'])->where('id', '[0-9]+');
Route::post('/posts/like', [PostController::class, 'like'])->middleware('auth');
Route::get('/posts/{id}/edit', [PostController::class, 'edit'])->middleware('auth');
Route::patch('/posts/update', [PostController::class, 'update'])->middleware('auth');
Route::delete('/posts/delete', [PostController::class, 'destroy'])->middleware('auth');

Route::put('/comments/store', [CommentController::class, 'store'])->middleware('auth');
Route::delete('/comments/delete', [CommentController::class, 'destroy'])->middleware('auth');

Route::fallback(function () {
    return response()->view('404', [], 404);
});
