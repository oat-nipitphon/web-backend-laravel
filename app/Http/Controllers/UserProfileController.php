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
            $user_profile = UserProfile::where('user_key', $user_key)->first();

            if (!$user_profile) {
                return response()->json([
                    'message' => 'dashboard not success',
                    'data' => null
                ], 404);
                }
                return response()->json([
                    'message' => 'success.',
                    'data' => $user_profile->profileImage,
                ], 200);
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'message' => 'Failed to get user profile dashboard',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
