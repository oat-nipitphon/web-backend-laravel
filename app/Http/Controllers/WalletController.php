<?php

namespace App\Http\Controllers;

use Throwable;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use App\Models\User;
use App\Models\UserWallet;

class WalletController extends Controller
{
    //
    public function pointTransfer (Request $request) : JsonResponse {

    $validated = $request([
        'user_'
    ]);

    try {
            return response()->json([
                'message' => 'point transfer success'
            ], 201);
        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'error' => $error->getMessage()
            ], 500);
        }
    }
}
