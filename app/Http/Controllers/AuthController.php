<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

use App\Models\User;
use App\Models\UserProfile;
use App\Models\UserWallet;

class AuthController extends Controller
{
    //
    public function register(Request $request)
    {

        $validated = $request->validate([
            'email' => 'required|string|min:10|max:100|email|unique:users,email',
            'username' => 'required|string|min:5|max:100|unique:users,username',
            'password' => 'required|string|min:6|max:100',
            'full_name' => 'required|string|max:255',
            'birth_day' => 'required|date',
            'status_id' => 'required|integer|max:3',
        ]);

        try {

            $user_key = $validated['username'] . now()->format('YmdHis');

            $array = str_split(str_replace('-', '', $user_key));

            shuffle($array);

            $wallet_key = implode('', $array);

            $result = DB::transaction(function () use ($validated, $user_key, $wallet_key) {

                $user = User::create([
                    'email' => $validated['email'],
                    'username' => $validated['username'],
                    'password' => Hash::make($validated['password']),
                    'status_id' => $validated['status_id'],
                    'user_key' => $user_key,
                ]);

                $user_profile = UserProfile::create([
                    'user_key' => $user_key
                ]);

                $wallet = UserWallet::create([
                    'user_key' => $user_key,
                    'wallet_key' => $wallet_key
                ]);

                return [
                    'user' => $user,
                    'user_profile' => $user_profile,
                    'wallet' => $wallet
                ];
            });

            return response()->json([
                'message' => 'User registered successfully',
                'data' => $result,
            ], 201);

        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function checkEmailRegister (string $email) {

    }

    public function cehckUsernameRegister () {}

    public function login(Request $request)
    {

        $validated = $request->validate([
            'email' => 'required|email',
            'username' => 'required|string|max:255',
            'password' => 'required|string|min:6',
        ]);

        try {

            $user = User::where('email', $validated['email'])
                ->where('username', $validated['username'])
                ->first();

            if (!$user || !Hash::check($validated['password'], $user->password)) {
                return response()->json([
                    'message' => 'Invalid credentials',
                    'data' => $validated
                ], 400);
            }

            $data = [
                'user' => $user,
                'user_profile' => $user->userProfile,
                'wallet' => $user->wallet,
            ];

            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'message' => 'User logged in successfully',
                'access_token' => $token,
                'user' => $data
            ], 200);
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function logout(Request $request)
    {
        try {
            $check = $request->user()->tokens()->delete();
            if ($check == null) {
                return response()->json([
                    'message' => 'User logged out successfully',
                    'data' => $check
                ], 200);
            }
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'message' => 'Failed to logout user',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
