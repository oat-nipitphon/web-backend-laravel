<?php

use App\Http\Controllers\PostController;
use Illuminate\Request;
use Illuminate\Support\Facades\Route;

Route::post('/create', [PostController::class, 'create']);
Route::post('/test-create', [PostController::class, 'testCreate']);

?>
