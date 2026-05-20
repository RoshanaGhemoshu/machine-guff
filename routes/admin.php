<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\SlideController;
use App\Http\Controllers\Admin\EditorPickController;
use App\Http\Controllers\Admin\YoutubeVideoController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\ReviewController;
use Illuminate\Support\Facades\Route;

// Public admin routes (no auth)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login',  [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

// Protected admin routes
Route::prefix('admin')->name('admin.')->middleware(['admin'])->group(function () {

    // Dashboard
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Resources
    Route::resource('articles',     ArticleController::class);
    Route::resource('slides',       SlideController::class);
    Route::resource('editor-picks', EditorPickController::class);
    Route::resource('youtube',      YoutubeVideoController::class);

    // Reviews
    Route::get('reviews',                   [ReviewController::class, 'index'])->name('reviews.index');
    Route::patch('reviews/{review}/toggle', [ReviewController::class, 'toggleVisibility'])->name('reviews.toggle');
    Route::delete('reviews/{review}',       [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Social Media
    Route::get('/social-media',              [AdminController::class, 'socialMedia'])->name('social-media');
    Route::put('/social-media/{platform}',   [AdminController::class, 'updateSocialMedia'])->name('social-media.update');
});