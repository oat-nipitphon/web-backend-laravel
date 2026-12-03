<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/test-api', function () {
    $data = [
        'id' => 1,
        'name' => "test"
    ];
    return response()->json([
        'status' => true,
        'data' => $data
    ]);
});
