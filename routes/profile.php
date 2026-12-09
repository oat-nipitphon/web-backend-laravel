<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Models\UserProfile;

use App\Http\Controllers\UserProfileController;

route::middleware('auth:sanctum')->prefix('/dashboard-profile')->group(function () {

    route::get('/{user_key}', [UserProfileController::class, 'dashboard']);

    route::prefix('/{profile_id}/contact')->group(function () {
        route::get('/list', function () {
            return true;
        });
        // route::get(); Get Contacts all
        // route::get(); Get Contact Sigre
        // route::post(); add, edit Sigre
        // route::delete(); delete Sigre
    });
});
