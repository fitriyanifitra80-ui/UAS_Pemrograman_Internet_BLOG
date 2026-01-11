<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginProcess']);
Route::get('/logout', [AuthController::class, 'logout']);

// HALAMAN PUBLIK
Route::get('/', [PublicController::class, 'home']);
Route::get('/post/{id}', [PublicController::class, 'show']);

Route::middleware('auth')->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    });

    Route::get('/admin/post', [PostController::class, 'index']);
    Route::get('/admin/post/create', [PostController::class, 'create']);
    Route::post('/admin/post', [PostController::class, 'store']);
    Route::get('/admin/post/{id}', [PostController::class, 'show']);
    Route::get('/admin/post/{id}/edit', [PostController::class, 'edit']);
    Route::put('/admin/post/{id}', [PostController::class, 'update']);
    Route::delete('/admin/post/{id}', [PostController::class, 'destroy']);

});
