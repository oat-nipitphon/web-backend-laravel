<?php
use Illuminate\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use APp\Models\Wallet;

use App\Http\Controllers\WalletController;


Route::middleware('auth:sanctum')->prefix('/wallet')->group(function () {
    Route::post('/point-transfer', [WalletController::class, 'pointTransfer']);
});

?>
