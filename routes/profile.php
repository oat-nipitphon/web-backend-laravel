<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\facades\Auth;
use App\Models\UserProfile;

use App\Http\Controllers\UserProfileController;

route::middleware('auth:sanctum')->group(function () {

    route::prefix('/profile')->group(function () {

        route::get('/dashboard', [UserProfileController::class, 'dashboard']);
        route::post('/update-email', [UserProfileController::class, 'updateEmail']);
        route::post('/update-username', [UserProfileController::class, 'updateUsername']);
        route::post('/upload-image', [UserProfileController::class, 'uploadImage']);



    });
});
