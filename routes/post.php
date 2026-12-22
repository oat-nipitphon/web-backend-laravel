<?php

use App\Http\Controllers\PostController;
use Illuminate\Request;
use Illuminate\Support\Facades\Route;

Route::post('/create', [PostController::class, 'create']);
Route::get('/edit/{postId}', [PostController::class, 'edit']);
Route::patch('/update', [PostController::class, 'update']);
Route::delete('/delete/{postId}', [PostController::class, 'delete']);
Route::match(['get', 'post'], '/update-status/store/{postId}', [PostController::class, 'storeRecover']);
Route::put('/{postId}/like', [
    PostController::class,
    'popLikePost'
]);
