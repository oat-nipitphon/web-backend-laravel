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
<<<<<<< HEAD
<<<<<<< HEAD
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
=======
=======

>>>>>>> contact
            $user_profile = UserProfile::where('user_key', $user_key)->first();

            if (!$user_profile) {
                return response()->json([
                    'message' => 'User profile not found.',
                    'result' => null
                ], 404);
            }

            // Create Result
            $result = [

                // User
                'user' => $user_profile->user ? [
                    'id' => $user_profile->user->id,
                    'email' => $user_profile->user->email,
                    'username' => $user_profile->user->username,
                    'user_key' => $user_profile->user->user_key,
                ] : null,

                // Profile
                'profile' => [
                    'id' => $user_profile->id,
                    'full_name' => $user_profile->full_name,
                    'birth_day' => $user_profile->birth_day,
                    'status' => $user_profile->status,
                    'user_key' => $user_profile->user_key,
                ],

                // Wallet
                'wallet' => $user_profile->wallet ? [
                    'id' => $user_profile->wallet->id,
                    'point' => $user_profile->wallet->point,
                    'status' => $user_profile->wallet->status,
                    'wallet_key' => $user_profile->wallet->wallet_key,
                    'user_key' => $user_profile->wallet->user_key,
                ] : null,

                // Posts
                'posts' => $user_profile->user?->posts?->map(function ($post) {

                    return [
                        'id' => $post->id,
                        'title' => $post->title,
                        'content' => $post->content,
                        'status' => $post->status,
                        'type_id' => $post->type_id,
                        'user_id' => $post->user_id,

                        // Post Images
                        'image' => $post->postImages?->map(function ($postImage) {

                            return [
                                'id' => $postImage->id,
                                'post_id' => $postImage->post_id,
                                'image_path' => $postImage->image_path,
                                'image_name' => $postImage->image_name,
                                'image_url' => $postImage->image_url,
                                'image_binary' => $postImage->image_binary,
                            ];
                        })->values() ?? [],

                    ];
                })->values() ?? [],

            ];

            return response()->json([
                'message' => 'success',
                'result' => $result,
>>>>>>> contact
            ], 200);
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update (Request $request, string $profile_id) {

        $validated = $request->validate([
            'full_name' => 'required|string|min:5|max:255',
            'birth_day' => 'nullable|date|before_or_equal:today'
        ]);

        if (!$validated) {
            return response()->json([
                'message' => 'false',
                'profile' => $validated
            ], 401);
        }

        try {

            $profile = UserProfile::firstOrFail($profile_id);
            $user_key = $profile->user()->user_key;
            $result = DB::transaction(function () use ($validated, $user_key) {
                 $user_profile = UserProfile::updateOrCreate(
                    [
                        'user_key' => $user_key
                    ],
                    [
                        'full_name' => $validated['full_name'],
                        'birth_day' => $validated['birth_day'],
                    ]
                );
                return $user_profile;
            });

            return response()->json([
                'message' => 'success',
                'profile' => $result
            ], 201);

        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'error' => 'function update profile error' , $e->getMessage()
            ], 500);
        }
    }

}
