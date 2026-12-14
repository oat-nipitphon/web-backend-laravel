<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Throwable;

use App\Models\User;
use App\Models\Wallet;
use App\Models\UserProfile;
use App\Models\ProfileImage;

use App\Models\Post;
use Pest\Plugins\Profile;

class UserProfileController extends Controller
{
    //
    public function dashboard(string $user_key)
    {
        try {
<<<<<<< HEAD
=======

>>>>>>> dashboard/profile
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
            ], 200);
<<<<<<< HEAD

=======
>>>>>>> dashboard/profile
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, string $profile_id)
    {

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
                return UserProfile::updateOrCreate(
                    [
                        'user_key' => $user_key
                    ],
                    [
                        'full_name' => $validated['full_name'],
                        'birth_day' => $validated['birth_day'],
                    ]
                );
            });

            return response()->json([
                'message' => 'success',
                'profile' => $result
            ], 201);
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'error' => 'function update profile error',
                $e->getMessage()
            ], 500);
        }
    }



    public function uploadImage(Request $request, string $type_upload_image, string $profile_id)
    {
        $validated = $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120'
        ]);

        $profile = UserProfile::FailOrFaii($profile_id)->first();

        if (!$validated || !$profile) {
            return response()->json([
                'message' => "upload image profile false",
                'imageUpload' => $validated
            ], 400);
        }

        try {

            switch ($type_upload_image) {

                case 'file':
                    return $this->uploadImageFile(
                        $validated['image'],
                        $profile
                    );

                case 'binary':
                    return $this->uploadImageBinary(
                        $validated['image'],
                        $profile
                    );

                case 'url':
                    return $this->uploadImageUrl(
                        $validated['image'],
                        $profile
                    );

                default:
                    return response()->json([
                        'message' => 'Invalid upload image type',
                        'result' => $type_upload_image,
                    ], 400);
            }
        } catch (\Throwable $e) {
            report($e);
            return response()->json($e->getMessage());
        }
    }

    public function uploadImageFile(string $image, UserProfile $profile)
    {
        $validatedImage = validator(
            ['image' => $image],
            [
                'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120'
            ]
        )->validate();

        $file = $validatedImage['image'];

        // Generate filename
        $fileName = Str::uuid() . '.' . $file->extension();

        // Store image
        $path = $file->storeAs(
            'images/profiles',
            $fileName,
            'public'
        );

        // Update profile
        $profile->update([
            'image_name' => $fileName,
            'image_path' => $path,
            'image_type' => $file->getMimeType(),
        ]);

        return response()->json([
            'message' => 'Upload image file successfully',
            'data' => [
                'image_name' => $fileName,
                'image_path' => $path,
                'image_type' => $file->getMimeType(),
            ]
        ], 200);
    }

    public function uploadImageBinary(string $image, UserProfile $profile)
    {
        if (!is_string($image)) {
            return response()->json([
                'message' => 'Invalid image binary',
            ], 400);
        }

        // Remove Base64 prefix
        $base64 = preg_replace(
            '/^data:image\/(jpeg|jpg|png|webp);base64,/',
            '',
            $image
        );

        $binary = base64_decode($base64, true);

        if ($binary === false || strlen($binary) > 5 * 1024 * 1024) {
            return response()->json([
                'message' => 'Invalid or oversized image',
            ], 400);
        }

        $imageInfo = @getimagesizefromstring($binary);

        if (!$imageInfo || !in_array($imageInfo['mime'], [
            'image/jpeg',
            'image/png',
            'image/webp',
        ])) {
            return response()->json([
                'message' => 'Invalid image format',
            ], 400);
        }

        $profile->update([
            'image_binary' => $binary,
            'image_type' => $imageInfo['mime'],
            'image_name' => null,
            'image_path' => null,
            'image_url' => null,
        ]);

        return response()->json([
            'message' => 'Upload image binary successfully',
            'image_type' => $imageInfo['mime'],
        ], 200);
    }

    public function uploadImageUrl(string $image, UserProfile $profile)
    {
        $validated = validator(
            ['image' => $image],
            ['image' => 'required|url|max:2048']
        )->validate();

        $profile->update([
            'image_url' => $validated['image'],
            'image_name' => null,
            'image_path' => null,
            'image_binary' => null,
        ]);

        return response()->json([
            'message' => 'Upload image URL successfully',
            'image_url' => $validated['image'],
        ], 200);
    }

}
