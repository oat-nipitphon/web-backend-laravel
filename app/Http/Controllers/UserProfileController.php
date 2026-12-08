<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\User;
use App\Models\Wallet;
use App\Models\UserProfile;
use App\Models\ProfileImage;

use App\Models\Post;

class UserProfileController extends Controller
{
    //
    public function dashboard(string $user_key)
    {
        try {
            // $user_profile = userProfile::where()->$_COOKIE('user_key', $user_key)->first();
            $profile = UserProfile::with('user', 'userWallet', 'profileImage')
                ->where('user_key', $user_key)->first();
            if (!$profile) {
                return response()->json([
                    'message' => 'dashboard profile false',
                    'data' => null
                ], 404);
            }
            return response()->json([
                'message' => 'dashboard profile success.',
                'data' => $profile,
            ], 200);
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
