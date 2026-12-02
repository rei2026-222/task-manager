<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// 認証が必要なルート
Route::middleware('auth')->group(function () {
    // カテゴリーのCRUDルート
    Route::resource('categories', CategoryController::class);

    // タスクのCRUDルート（仮ルートから置き換え）
    Route::resource('tasks', TaskController::class);
});

use App\Http\Controllers\TaskController;


// ログインしているユーザーだけがアクセスできるようにする
Route::middleware(['auth'])->group(function () {
    Route::resource('tasks', TaskController::class);
});