<?php

use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\AdminApiController;
use Illuminate\Support\Facades\Route;

Route::get('/article/{slug}/reviews', [ReviewController::class, 'index']);
Route::post('/article/{slug}/reviews', [ReviewController::class, 'store']);

Route::middleware('web')->prefix('admin')->group(function () {
    Route::get('/homepage',               [AdminApiController::class, 'homepage']);
    Route::post('/articles',              [AdminApiController::class, 'storeArticle']);
    Route::put('/articles/{id}',          [AdminApiController::class, 'updateArticle']);
    Route::delete('/articles/{id}',       [AdminApiController::class, 'deleteArticle']);
    Route::post('/hero-slides',           [AdminApiController::class, 'storeSlide']);
    Route::put('/hero-slides/{id}',       [AdminApiController::class, 'updateSlide']);
    Route::delete('/hero-slides/{id}',    [AdminApiController::class, 'deleteSlide']);
    Route::post('/youtube-videos',        [AdminApiController::class, 'storeVideo']);
    Route::put('/youtube-videos/{id}',    [AdminApiController::class, 'updateVideo']);
    Route::delete('/youtube-videos/{id}', [AdminApiController::class, 'deleteVideo']);
    Route::post('/editor-picks',          [AdminApiController::class, 'storePick']);
    Route::delete('/editor-picks/{id}',   [AdminApiController::class, 'deletePick']);
    Route::put('/social-media/{platform}',[AdminApiController::class, 'updateSocial']);
});