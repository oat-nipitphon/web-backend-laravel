<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

use App\Models\User;
use App\Models\UserStatus;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserProfileController;

route::post('/register', [AuthController::class, 'register']);
route::post('/login', [AuthController::class, 'login']);
route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
route::get('/test-config', function () {
    return response()->json([
        'message' => 'success',
        'data' => 'status test'
    ], 200);
});
route::get('/user-status', function (Request $request) {
    try {
        $user_status = UserStatus::all();
        if ($user_status !== null) {
            return response()->json([
                'message' => 'successfully get user status',
                'userStatus' => $user_status
            ], 200);
        }
    } catch (Throwable $e) {
        report($e);
        return response()->json([
            'message' => 'Failed to get user status',
            'error' => $e->getMessage()
        ], 500);
    };
});
route::post('/register/check-email', function (Request $request) {
    $validated = $request->validate([
        'email' => 'required|string|min:5|max:100'
    ]);
    try {
        if (User::where('email', $validated['email'])->exists()) {
            return response()->json([
                'message' => "email already exists."
            ], 409);
        }
        return response()->json([
            'message' => "email success.",
            'data' => $validated['email']
        ], 200);
    } catch (\Throwable $e) {
        report($e);
        return response()->json([
            'error' => $e->getMessage(),
            'data' => $validated['email']
        ], 500);
    }
});
Route::post('/register/check-username', function (Request $request) {
    $validated = $request->validate([
        'username' => 'required|string|min:5|max:100'
    ]);
    try {
        if (User::where('username', $validated['username'])->exists()) {
            return response()->json([
                'message' => "username already username."
            ], 409);
        }
        return response()->json([
            'message' => "username success",
            'data' => $validated['username']
        ], 200);
    } catch (\Throwable $e) {
        report($e);
        return response()->json([
            'error' => $e->getMessage(),
            'data' => $validated['username']
        ], 500);
    }
});

route::prefix('/user-profile')->group(function () {
    route::get('/dashboard/{user_key}', [UserProfileController::class, 'dashboard']);
})->middleware('auth:sanctum');
