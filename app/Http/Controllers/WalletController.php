<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserWallet;
use App\Models\WalletLogTransfer;

use Throwable;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class WalletController extends Controller
{
    // ====================== POINT TRANSFER ======================== //

    public function pointTransfer(Request $request): JsonResponse
    {

        $validated = $request->validate([
            'walletKeyIn' => [
                'required',
                'string',
                'exists:user_wallets,wallet_key',
                'different:walletKeyOut',
            ],

            'walletKeyOut' => [
                'required',
                'string',
                'exists:user_wallets,wallet_key',
            ],

            'point' => [
                'required',
                'integer',
                'min:1',
            ],

            'description' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        try {

            $pointTransfer = DB::transaction(function () use (
                $validated,
            ) {

                $point = (int) $validated['point'];

                $wallets = UserWallet::whereIn('wallet_key', [
                    $validated['walletKeyIn'],
                    $validated['walletKeyOut'],
                ])
                    ->orderBy('wallet_key')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('wallet_key');

                $userWalletIn = $wallets->get(
                    $validated['walletKeyIn']
                );

                $userWalletOut = $wallets->get(
                    $validated['walletKeyOut']
                );

                if (!$userWalletIn || !$userWalletOut) {
                    throw new ModelNotFoundException(
                        'Wallet not found.'
                    );
                }

                if ($userWalletOut->point < $point) {
                    throw ValidationException::withMessages([
                        'point' => [
                            'Insufficient  point balance.'
                        ]
                    ]);
                }

                $userWalletIn->point += $point;
                $userWalletOut->point -= $point;

                $userWalletIn->save();
                $userWalletOut->save();

                $transferKey = 'TRX-'
                    . substr($userWalletIn->wallet_key, 0, 5)
                    . '-'
                    . substr($userWalletOut->wallet_key, 0, 5)
                    . '-'
                    . Str::random(8);

                $logIn = WalletLogTransfer::create([
                    'transfer_key' => $transferKey,
                    'wallet_key' => $userWalletIn->wallet_key,
                    'point' => $point,
                    'type' => 'in',
                    'description' => $validated['description'] ?? null
                ]);

                $logOut = WalletLogTransfer::create([
                    'transfer_key' => $transferKey,
                    'wallet_key' => $userWalletOut->wallet_key,
                    'point' => $point,
                    'type' => 'out',
                    'description' => $validated['description'] ?? null
                ]);

                return [
                    'walletIn' => [
                        'log' => $logIn,
                        'wallet' => $userWalletIn->fresh()
                    ],
                    'walletOut' => [
                        'log' => $logOut,
                        'wallet' => $userWalletOut->fresh()
                    ]
                ];
            });

            // ->fresh(); จะเป็น Model Instance New
            // ->refresh(); จะถูกโหลดข้อมูลล่าสุดจาก Database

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
