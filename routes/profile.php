<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Models\UserProfile;

use App\Http\Controllers\UserProfileController;

route::middleware('auth:sanctum')->prefix('/profile-{user_key}')->group(function () {

    route::get('/dashboard', [UserProfileController::class, 'dashboard']);
    route::post('/update-email', [UserProfileController::class, 'updateEmail']);
    route::post('/update-username', [UserProfileController::class, 'updateUsername']);
    route::post('/upload-image', [UserProfileController::class, 'uploadImage']);

    // route::prefix('/{profile_id}/contact')->group(function () {
    //     route::get('/list', function () {
    //         return true;
    //     });
    //     // route::get(); Get Contacts all
    //     // route::get(); Get Contact Sigre
    //     // route::post(); add, edit Sigre
    //     // route::delete(); delete Sigre
    // });
});
