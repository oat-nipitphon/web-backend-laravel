<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Models\RewardManager;

use App\Http\Controllers\RewardManagerController;

route::prefix('/reward')->group(function () {
    route::post('/add', [RewardManagerController::class, 'add']);
    route::get('/edit/{rewardId}', [RewardManagerController::class, 'edit']);
    route::patch('/update', [RewardManagerController::class, 'update']);
    route::delete('/delete/{rewardId}', [RewardManagerController::class, 'delete']);
    route::match(['get', 'post'], '/search', [RewardManagerController::class, 'searchReport']);
    // searchReport
    });
