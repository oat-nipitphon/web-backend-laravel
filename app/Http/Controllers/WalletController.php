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
use App\Models\WalletLogTransfer;

class WalletController extends Controller
{
    // ====================== POINT TRANSFER ======================== //

    public function pointTransfer(Request $request): JsonResponse
    {

        $validated = $request([
            'walletKeyIn',
            'walletKeyOut',
            'point',
            'description'
        ]);

        try {

            $userWalletIn = UserWallet::where('wallet_key', $validated['walletKeyIn'])
                ->select('point', 'user_key', 'wallet_key')->first();

            $userWalletOut = UserWallet::where('wallet_key', $validated['walletKeyOut'])
                ->select('point')->first();

            $pointTransfer = DB::transaction(function () use (
                $userWalletIn,
                $userWalletOut,
                $validated,
            ) {
                $userWalletIn->increment('point', $validated['point']);
                $userWalletOut->decrement('point', $validated['point']);

                $logTransfer = [];
                $counterLogs = [
                    $userWalletIn,
                    $userWalletOut,
                ];
                foreach ($counterLogs as $log) {
                    if ($log->userWalletIn) {
                        $logTransfer[] = WalletLogTransfer::updateOrCreate(
                            [
                                'wallet_key' => $log->userWalletIn->wallet_key
                            ],
                            [
                                'point' => $validated['point'],
                                'type' => 'in',
                                'description' => $validated['description']
                            ]
                        );
                    } else if ($log->userWalletOut) {
                        $logTransfer[] = WalletLogTransfer::updateOrCreate(
                            [
                                'wallet_key' => $log->userWalletOut->wallet_key
                            ],
                            [
                                'point' => $validated['point'],
                                'type' => 'out',
                                'description' => $validated['description']
                            ]
                        );
                    } else {
                        $logTransfer[] = null;
                    }
                };

                return $logTransfer;
            });

            return response()->json([
                'message' => 'point transfer success',
                'pointTransfer' => $pointTransfer
            ], 201);
        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'error' => $error->getMessage()
            ], 500);
        }
    }

    // ========================= Wallet Detail ============================= //
    public function walletDetail(string $walletKey): JsonResponse|string|array
    {
        try {

            $userWallet = UserWallet::where('wallet_key', $walletKey)->first();

            $wallet = $userWallet->with(
                'user',
                'logTransaction'
            )->get();

            return response()->json([
                'message' => 'get wallet detail success',
                'walletDetail' => $wallet
            ], 200);
        } catch (Throwable $error) {
            return response()->json([
                'error' => 'function error' . $error->getMessage()
            ], 500);
        }
    }
}
