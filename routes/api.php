<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

use App\Models\UserStatus;


use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserProfileController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

route::post('/register', [AuthController::class, 'register']);
route::post('/login', [AuthController::class, 'login']);
route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
route::get('/user-status', function (Request $request) {
    try {
        return response()->json([
            'message' => 'successfully get user status',
            'data' => UserStatus::all()->only(['id', 'name'])
        ], 200);
    } catch (Throwable $e) {
        report($e);
        return response()->json([
            'message' => 'Failed to get user status',
            'error' => $e->getMessage()
        ], 500);
    };
});

route::prefix('/user-profile')->group(function () {
    route::get('/dashboard/{user_key}', [UserProfileController::class, 'dashboard']);
})->middleware('auth:sanctum');
