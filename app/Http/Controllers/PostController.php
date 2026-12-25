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
use Illuminate\Support\Facades\Auth;
use Throwable;

class PostController extends Controller
{
    // ==================== CREATE ====================

    public function create(Request $request)
    {
        $validated = $request->validate([

            'title' => [
                'required',
                'string'
            ],

            'content' => [
                'required',
                'string'
            ],

            'typeId' => [
                'nullable',
                'required',
                'string'
            ],

            'newType' => [
                'nullable',
                'required',
                'string'
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:2048'
            ],
        ]);
        try {
            $result = DB::transaction(function () use (
                $validated,
                $request
            ) {

                if (!empty($validated['newType'])) {
                    $postType = PostType::create([
                        'name' => $validated['newType'],
                    ]);
                } else {
                    $postType = PostType::findOrFail(
                        $validated['typeId']
                    );
                }

                $post = Post::create([
                    'title' => $validated['title'],
                    'content' => $validated['content'],
                    'type_id' => $postType->id,
                    'status' => 'public',
                    'user_id' => $request->user()->id,
                ]);

                if ($request->hasFile('image')) {

                    $imageFile = $request->file('image');

                    $imageData = file_get_contents(
                        $imageFile->getRealPath()
                    );

                    $imageDataBase64 = base64_encode($imageData);

                    $postImage = PostImage::create([
                        'post_id' => $post->id,
                        'image_name' => $imageFile->getClientOriginalName(),
                        'image_data' => $imageDataBase64,
                        'created_at' => Carbon::now()
                    ]);
                }

                return [
                    'post' => $post,
                    'postImage' => $postImage,
                    'user' => $post->user
                ];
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

    public function edit(int $postId): JsonResponse
    {
        try {

            return response()->json([
                'message' => 'success',
                'post' => Post::findOrFail($postId)->load([
                    'postImage',
                    'user'
                ])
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

    public function update(Request $request, int $postId)
    {
        $validated = $request->validate([

            'title' => [
                'required',
                'string'
            ],

            'content' => [
                'required',
                'string'
            ],

            'typeId' => [
                'nullable',
                'required',
                'string'
            ],

            'newType' => [
                'nullable',
                'required',
                'string'
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:2048'
            ],
        ]);

        try {

            $post = Post::findOrFail($postId);

            $result = DB::transaction(function () use (
                $validated,
                $request,
                $post
            ) {

                if (!empty($validated['newType'])) {

                    $postType = PostType::create([
                        'name' => $validated['newType'],
                    ]);
                } else {

                    $postType = PostType::findOrFail(
                        $validated['typeId']
                    );
                }

                $post->update([
                    'title' => $validated['title'],
                    'content' => $validated['content'],
                    'type_id' => $postType->id,
                    'user_id' => $request->user()->id,
                ]);

                if ($request->hasFile('image')) {

                    $imageFile = $request->file('image');

                    $imageData = file_get_contents(
                        $imageFile->getRealPath()
                    );

                    $imageDataBase64 = base64_encode($imageData);

                    $post->postImage()->updateOrCreate(
                        ['post_id' => $post->id],
                        [
                            'image_data' => $imageDataBase64,
                            'updated_at' => Carbon::now()
                        ]

                    );
                }

                return $post;
            });


            return response()->json([
                'message' => 'Post updated successfully.',
                'post' => $result,
            ], 201);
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
