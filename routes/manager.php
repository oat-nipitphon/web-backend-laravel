<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Models\RewardManager;

use App\Http\Controllers\RewardManagerController;
use App\Http\Controllers\PostManagerController;
use App\Http\Controllers\AccountManagerController;


// ==================== REWARD ====================

route::prefix('/reward')->group(function () {

    route::post('/add', [RewardManagerController::class, 'add']);

    route::get('/edit/{rewardId}', [RewardManagerController::class, 'edit']);

    route::patch('/update', [RewardManagerController::class, 'update']);

    route::delete('/delete/{rewardId}', [RewardManagerController::class, 'delete']);

    route::match(['get', 'post'], '/search', [RewardManagerController::class, 'searchReport']);

});

// ==================== POST ====================

Route::prefix('/post')->group(function () {

    Route::post('/add', [PostManagerController::class, 'add']);

    Route::get('/edit/{postId}', [PostManagerController::class, 'edit']);

    Route::patch('/update/{postId}', [PostManagerController::class, 'update']);

    Route::delete('/delete/{postId}', [PostManagerController::class, 'delete']);

    Route::match(['get', 'post'], '/search', [PostManagerController::class, 'searchReport']);
});


// ==================== ACCOUNT ====================

Route::prefix('/account')->group(function () {

    Route::post('/add', [AccountManagerController::class, 'add']);

    Route::get('/edit/{accountId}', [AccountManagerController::class, 'edit']);

    Route::patch('/update/{accountId}', [AccountManagerController::class, 'update']);

    Route::delete('/delete/{accountId}', [AccountManagerController::class, 'delete']);

    Route::match(['get', 'post'], '/search', [AccountManagerController::class, 'searchReport']);
});
