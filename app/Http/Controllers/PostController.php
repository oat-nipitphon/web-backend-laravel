<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostImage;
use App\Models\PostPop;
use App\Models\PostType;
use App\Models\UserProfile;
use App\Models\UserWallet;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;
use Throwable;

class PostController extends Controller
{
    // ==================== CREATE ====================

    public function create(Request $request)
    {
        // Validate Request
        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],
            'content' => [
                'required',
                'string',
                'min:5',
            ],
            'typeId' => [
                'required',
                'integer',
                'exists:post_types,id',
            ],
            'userId' => [
                'required',
                'integer',
                'exists:users,id',
            ],
            'image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:2048',
            ],
        ]);

        try {

            $result = DB::transaction(function () use (
                $validated,
                $request
            ) {

                // Find Post Type
                $postType = PostType::findOrFail(
                    $validated['typeId']
                );

                // Create Post
                $post = Post::create([
                    'title' => $validated['title'],
                    'content' => $validated['content'],
                    'status' => 'public',
                    'type_id' => $postType->id,
                    'user_id' => $validated['userId'],
                ]);

                // Upload Image
                if ($request->hasFile('image')) {

                    $imageFile = $request->file('image');

                    // Read Image Binary
                    $imageData = file_get_contents(
                        $imageFile->getRealPath()
                    );

                    // Convert Binary To Base64
                    $imageDataBase64 = base64_encode($imageData);

                    // Create Post Image
                    $postImage = PostImage::create([
                        'post_id' => $post->id,
                        'image_name' => $imageFile->getClientOriginalName(),
                        'image_data' => $imageDataBase64,
                    ]);
                }

                // Return Post With Relationships
                return $post->load([
                    'postType',
                    'postImage',
                ]);
            });

            return response()->json([
                'success' => true,
                'message' => 'Post created successfully.',
                'post' => $result,
            ], 201);
        } catch (Throwable $error) {

            report($error);

            return response()->json([
                'success' => false,
                'message' => 'Unable to create post.',
                'error' => config('app.debug')
                    ? $error->getMessage()
                    : null,
            ], 500);
        }
    }

    // ==================== EDIT ====================

    // public function edit(string $postId)
    // {
    //     try {

    //         $post = Post::with('postImage')->findOrFail($postId);
    //         if (!$post) {
    //             return response()->json([
    //                 'message' => 'post id false',
    //                 'req' => $postId
    //             ], 400);
    //         }

    //         return response()->json([
    //             'message' => 'success',
    //             'post' => $post
    //         ], 200);
    //     } catch (Throwable $error) {
    //         report($error);
    //         return response()->json([
    //             'error' => '' . $error->getMessage
    //         ], 500);
    //     }
    // }

    public function edit(int $postId): JsonResponse
    {
        try {

            $post = Post::with('postImage')->findOrFail($postId);

            return response()->json([
                'message' => 'success',
                'post' => $post
            ], 200);
        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'success' => false,
                'message' => 'Unable to retrieve post',
                'error' => config('app.debug')
                    ? $error->getMessage()
                    : null
            ], 500);
        }
    }

    // ==================== UPDATE ====================

    public function update(Request $request, string $postId)
    {
        $validated = $request->validate([

            // Post information
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'min:5'],

            // Post Type
            'typeId' => [
                'nullable',
                'required_without:newType',
                'prohibited_with:newType',
                'integer',
                'exists:post_types,id',
            ],

            'newType' => [
                'nullable',
                'required_without:typeId',
                'prohibited_with:typeId',
                'string',
                'max:20',
                'unique:post_types,name',
            ],

            // User
            'userId' => [
                'required',
                'integer',
                'exists:users,id',
            ],

            // Image
            'image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:2048',
            ],

        ]);

        try {

            // Find Post
            $post = Post::findOrFail($postId);

            $result = DB::transaction(function () use (
                $validated,
                $request,
                $post
            ) {

                // =========================
                // POST TYPE
                // =========================

                if (!empty($validated['newType'])) {

                    // Create New Post Type
                    $postType = PostType::create([
                        'name' => $validated['newType'],
                    ]);
                } else {

                    // Get Existing Post Type
                    $postType = PostType::findOrFail(
                        $validated['typeId']
                    );
                }


                // =========================
                // UPDATE POST
                // =========================

                $post->update([
                    'title' => $validated['title'],
                    'content' => $validated['content'],
                    'type_id' => $postType->id,
                    'user_id' => $validated['userId'],
                ]);


                // =========================
                // UPDATE POST IMAGE
                // =========================

                if ($request->hasFile('image')) {

                    $imageFile = $request->file('image');

                    $imageData = file_get_contents(
                        $imageFile->getRealPath()
                    );

                    $imageDataBase64 = base64_encode($imageData);

                    $imageValues = [
                        'image_name' => $imageFile->getClientOriginalName(),
                        'image_data' => $imageDataBase64,
                    ];

                    // Update or Create Image
                    $post->postImage()->updateOrCreate(
                        [],
                        $imageValues
                    );
                }


                // Return Updated Post
                return $post->load([
                    'postImage',
                    'postType',
                ]);
            });


            return response()->json([
                'message' => 'Post updated successfully.',
                'post' => $result,
            ], 200);
        } catch (Throwable $error) {

            report($error);

            return response()->json([
                'message' => 'Unable to update post.',
                'error' => $error->getMessage(),
            ], 500);
        }
    }

    // ==================== DELETE ====================

    public function delete(string $postId)
    {
        try {
            $post = Post::findOrFail($postId);
            $post->delete();
            if (!Post::findOrFail($post->id)) {
                return response()->json([
                    'message' => 'success'
                ], 200);
            }
        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'message' => 'function error' . $error->getMessage()
            ], 500);
        }
    }

    // ==================== STORE RECOVER ====================

    public function updatePostStatus(
        string $postId,
        string $status
    ): JsonResponse {

        try {

            // ตรวจสอบสถานะที่อนุญาต
            if (!in_array($status, ['public', 'store', 'banned'], true)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid post status',
                    'allowedStatus' => ['public', 'store', 'banned'],
                ], 422);
            }

            $post = DB::transaction(function () use ($postId, $status) {

                $post = Post::lockForUpdate()->findOrFail($postId);

                // ไม่ต้อง Update หากสถานะเหมือนเดิม
                if ($post->status === $status) {
                    return $post;
                }

                $post->update([
                    'status' => $status,
                ]);

                return $post->fresh();
            });

            return response()->json([
                'success' => true,
                'message' => 'Post status updated successfully',
                'data' => [
                    'postId' => $post->id,
                    'oldStatus' => $post->getOriginal('status'),
                    'postStatus' => $post->status,
                ],
            ], 200);
        } catch (Throwable $error) {

            report($error);

            return response()->json([
                'success' => false,
                'message' => 'Unable to update post status',
                'error' => config('app.debug')
                    ? $error->getMessage()
                    : null,
            ], 500);
        }
    }

    // ==================== POP LIKE ====================

    public function popLikePost(Request $request, string $postId)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:like,dislike',
        ]);

        try {

            // Get authenticated user
            $userId = $request->user()->id;

            // Find Post
            $post = Post::findOrFail($postId);

            $dateTime = Carbon::now();

            $result = DB::transaction(function () use (
                $post,
                $userId,
                $validated,
                $dateTime
            ) {

                $postPop = PostPop::updateOrCreate(
                    [
                        'post_id' => $post->id,
                        'user_id' => $userId,
                    ],
                    [
                        'status' => $validated['status'],
                        'updated_at' => $dateTime,
                    ]
                );

                return $postPop;
            });

            return response()->json([
                'message' => 'Post reaction successfully.',
                'postPop' => $result,
            ], 200);
        } catch (Throwable $error) {

            report($error);

            return response()->json([
                'message' => 'Post reaction failed.',
                'error' => $error->getMessage(),
            ], 500);
        }
    }
}
