<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;

use App\Http\Controllers\ManagerRewardController;
use App\Http\Controllers\ManagerPostController;
use App\Http\Controllers\ManagerAccountController;
use App\Http\Controllers\ManagerController;

Route::middleware('auth:sanctum')->get('/user', [AuthController::class, 'authSanctum']);


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

Route::post('/register/check-email', [AuthController::class, 'checkEmail']);
Route::post('/register/check-username', [AuthController::class, 'checkUsername']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);
Route::get('/user-status', [AuthController::class, 'getUserStatus']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/posts', [PostController::class, 'listPosts']);
});

Route::middleware('auth:sanctum')->prefix('/manager')->group(function () {
    Route::patch('/account-profile/{profileId}/update-status/{status}', [ManagerController::class, 'updateStatusAccountProfile']);
    Route::apiResource('/reward', ManagerRewardController::class);
    Route::apiResource('/post', ManagerPostController::class);
    Route::apiResource('/account', ManagerAccountController::class);
});
