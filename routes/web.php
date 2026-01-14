<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\VideoPostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('api')->group(function (): void {
    Route::apiResource('news', NewsController::class);
    Route::post('news/{news}/comments', [NewsController::class, 'storeComment']);

    Route::apiResource('video-posts', VideoPostController::class);
    Route::post('video-posts/{videoPost}/comments', [VideoPostController::class, 'storeComment']);

    Route::post('comments', [CommentController::class, 'store']);
    Route::get('comments/{comment}', [CommentController::class, 'show']);
    Route::put('comments/{comment}', [CommentController::class, 'update']);
    Route::delete('comments/{comment}', [CommentController::class, 'destroy']);
});
