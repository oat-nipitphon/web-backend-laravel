<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Models\UserProfile;

use App\Http\Controllers\UserProfileController;

route::middleware('auth:sanctum')->group(function () {

    route::prefix('/dashboard')->group(function () {
        route::get('/{user_key}', [UserProfileController::class, 'dashboard']);
        // route:: update and create
    });

    route::prefix('/contact')->group(function () {
    // route::get(); Get Contacts all
    // route::get(); Get Contact Sigre
    // route::post(); add, edit Sigre
    // route::delete(); delete Sigre
    });

});
