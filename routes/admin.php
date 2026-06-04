<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('dashboard')
    ->name('panel.')
    ->middleware(['auth', 'verified'])
    ->group(function() {
        Route::get('/', [AdminController::class, 'index'])->name('admin');
        Route::resource('categories', CategoryController::class);
        Route::resource('articles', AdminArticleController::class);
        Route::resource('users', UserController::class);
        Route::get('logout', [AdminController::class, 'logout'])->name('logout');
    });
