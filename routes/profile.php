<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Models\UserProfile;

use App\Http\Controllers\UserProfileController;

route::middleware('auth:sanctum')->group(function () {
    route::get('/dashboard/{user_key}', [UserProfileController::class, 'dashboard']);
});
