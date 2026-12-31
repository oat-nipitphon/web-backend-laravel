<?php

use Illuminate\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Models\Post;
use App\Models\PostType;
use App\Models\PostPop;

use App\Http\Controllers\PostController;

route::middleware('auth:sanctum')->prefix('/post')->group(function () {

    Route::get('/types', [PostController::class, 'postTypes']);
    Route::post('/create', [PostController::class, 'create']);
    Route::get('/edit/{id}', [PostController::class, 'edit']);
    Route::patch('/update/{postId}', [PostController::class, 'update']);
    Route::delete('/delete/{postId}', [PostController::class, 'delete']);

    Route::match(['get', 'post'], '/update-status/{postId}-{statusPost}', [
        PostController::class,
        'updateStatusPost'
    ]);

    Route::put('/pop-like/{postId}-{userId}', [
        PostController::class,
        'postPopLike'
    ]);
});
