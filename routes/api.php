<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;


use App\Models\User;
use App\Models\UserProfile;
use App\Models\UserStatus;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserProfileController;

Route::middleware('auth:sanctum')->get('/user', [AuthController::class, 'authSanctum']);


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

Route::post('/register/check-email', [AuthController::class, 'checkEmail']);
Route::post('/register/check-username', [AuthController::class, 'checkUsername']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);
Route::get('/user-status', function (Request $request) {
    try {
        return response()->json([
            'userStatus' => UserStatus::all()
        ], 200);
    } catch (Throwable $error) {
        report($error);
        return response()->json([
            'message' => 'Function error' .$error->getMessage()
        ], 500);
    };
});

Route::middleware('auth:sanctum')->prefix('/member')->group(function () {
    Route::get('/posts', [PostController::class, 'listPosts']);
});

