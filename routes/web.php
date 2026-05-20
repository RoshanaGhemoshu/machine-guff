<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecentLaunchController;
use App\Http\Controllers\TrendingController;
use App\Http\Controllers\PopularController;
use App\Http\Controllers\ReviewsController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\SearchController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/recent-launch', [RecentLaunchController::class, 'index'])->name('recent-launch');
Route::get('/trending',      [TrendingController::class,      'index'])->name('trending');
Route::get('/popular',       [PopularController::class,       'index'])->name('popular');
Route::get('/reviews',       [ReviewsController::class,       'index'])->name('reviews');
Route::get('/article/{slug}', [ArticleController::class, 'show'])->name('article.show');
Route::get('/search', [App\Http\Controllers\SearchController::class, 'index'])->name('search');
Route::get('/search/suggestions', [App\Http\Controllers\SearchController::class, 'suggestions'])->name('search.suggestions');

require __DIR__ . '/admin.php';