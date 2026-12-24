<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Throwable;
use Illuminate\Http\JsonResponse;

use App\Models\User;
use App\Models\UserProfile;
use App\Models\UserWallet;

class AuthController extends Controller
{

    public function register(Request $request)
    {

        $validated = $request->validate([
            'email' => 'required|string|min:5|max:100|email|unique:users,email',
            'username' => 'required|string|min:5|max:100|unique:users,username',
            'password' => 'required|string|min:6|max:100',
            'confirm_password' => 'required|string|min:6|max:100',
            'status_id' => 'required|integer|max:3',
        ]);

        try {

            $user_key = $validated['username'] . now()->format('YmdHis');

            $array = str_split(str_replace('-', '', $user_key));

            shuffle($array);

            $wallet_key = implode('', $array);

            $user = DB::transaction(function () use ($validated, $user_key, $wallet_key) {

                $user = User::create([
                    'email' => $validated['email'],
                    'username' => $validated['username'],
                    'password' => Hash::make($validated['password']),
                    'status_id' => $validated['status_id'],
                    'user_key' => $user_key,
                ]);

                UserProfile::create([
                    'user_key' => $user_key
                ]);

                UserWallet::create([
                    'user_key' => $user_key,
                    'wallet_key' => $wallet_key
                ]);

                return $user;
            });

            return response()->json([
                'success' => true,
                'message' => 'User registered successfully.',
                'user' => [
                    'id' => $user->id,
                    'username' => $user->username,
                    'email' => $user->email,
                    'status_id' => $user->status_id,
                    'user_key' => $user->user_key,
                ],
            ], 201);
        } catch (\Throwable $error) {
            report($error);
            return response()->json([
                'error' => $error->getMessage()
            ], 500);
        }
    }

    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|',
            'password' => 'required|string|min:3|max:50',
        ]);

        try {
            $result = DB::transaction(function () use ($validated) {
                $user = User::findOrFail($validated['user_id']);
                $user->update([
                    'password' => Hash::make($validated['password'])
                ]);
                return $user;
            });
            return response()->json([
                'message' => 'success',
                'user' => $result,
                'password' => $validated['password']
            ], 200);
        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'message' => 'function error' . $error->getMessage()
            ], 500);
        }
    }

    public function login(Request $request)
    {

        $validated = $request->validate([
            'emailUsername' => 'required|string|min:5|max:100',
            'password' => 'required|string|min:5|max:255',
        ]);

        try {

            $user = User::where(function ($query) use ($validated) {
                $query->where('email', $validated['emailUsername'])
                    ->orWhere('username', $validated['emailUsername']);
            })->first();

            if (!$user) {
                return response()->json([
                    'message' => 'login false user false',
                    'data' => $validated['emailUsername']
                ]);
            }

            if (!Hash::check($validated['password'], $user->password)) {
                return response()->json([
                    'message' => 'login false check password',
                    'data' => $validated['password']
                ], 401);
            }

            if ($user->userWallet->userProfile->status !== 'enable') {
                return response()->json([
                    'message' => "login false userProfile status not enable",
                    'data' => $user->userProfile->status
                ], 403);
            }

            $token = $user->createToken('auth_token');

            return response()->json([
                'message' => 'User logged in successfully',
                'token' => $token->plainTextToken,
                'user' => $user->load([
                    'userProfile',
                    'userWallet'
                ])
            ], 200);
        } catch (\Throwable $error) {
            report($error);
            return response()->json([
                'error' => $error->getMessage()
            ], 500);
        }
    }

    public function logout(Request $request): JsonResponse
    {
        try {

            $request->user()->currentAccessToken()->delete();

            return response()->json([
                'message' => 'Logout successfully',
            ], 200);
        } catch (\Throwable $error) {

            return response()->json([
                'message' => 'Logout failed',
                'error' => $error->getMessage(),
            ], 500);
        }
    }

    public function checkEmail(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|string|min:5|max:100'
        ]);
        try {
            if (User::where('email', $validated['email'])->exists()) {
                return response()->json([
                    'message' => "email already exists."
                ], 409);
            }
            return response()->json([
                'message' => "email success.",
                'data' => $validated['email']
            ], 200);
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'error' => $e->getMessage(),
                'data' => $validated['email']
            ], 500);
        }
    }

    public function checkUsername(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|min:5|max:100'
        ]);
        try {
            if (User::where('username', $validated['username'])->exists()) {
                return response()->json([
                    'message' => "username already username."
                ], 409);
            }
            return response()->json([
                'message' => "username success",
                'data' => $validated['username']
            ], 200);
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'error' => $e->getMessage(),
                'data' => $validated['username']
            ], 500);
        }
    }

    public function authSanctum(Request $request)
    {
        try {
            $user = User::findOrFail($request->user()->id);
            if (!$user) {
                return response()->json([
                    'message' => 'auth sanctum false',
                    'user' => $request->all(),
                ], 401);
            }
            $token = $user->createToken($user->username);
            return response()->json([
                'message' => 'auth sanctum success',
                'user' => $user->load([
                    'userProfile',
                    'userWallet'
                ]),
                'token' => $token->plainTextToken
            ], 200);
        } catch (Throwable $error) {
            report($error);
            return response()->json($error->getMessage(), 500);
        }
    }
}
