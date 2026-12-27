<?php

use App\Http\Controllers\PostController;
use Illuminate\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

route::middleware('auth:sanctum')->prefix('/post')->group(function () {

    Route::post('/create', [PostController::class, 'create']);
    Route::get('/edit/{postId}', [PostController::class, 'edit']);
    Route::patch('/update/{postId}', [PostController::class, 'update']);
    Route::delete('/delete/{postId}', [PostController::class, 'delete']);

    Route::match(['get', 'post'], '/update-status/{postId}-{statusPost}', [
        PostController::class, 'updateStatusPost']);

    Route::put('/pop-like/{postId}-{userId}', [
        PostController::class,
        'postPopLike'
    ]);



});
