<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Post;
use App\Models\PostImage;
use App\Models\PostPop;
use App\Models\PostType;
use App\Models\UserProfile;
use App\Models\UserWallet;
use Carbon\Carbon;
use Throwable;

class PostController extends Controller
{
    // ==================== CREATE ====================

    public function create(Request $request)
    {

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],

            'content' => ['required', 'string', 'min:5'],
            'typeId' => ['required', 'integer'],
            'userId' => ['required', 'integer'],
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
                $request,
            ) {
                $postType = PostType::findOrFail($validated['typeId']);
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

                    $imageData = file_get_contents(
                        $imageFile->getRealPath()
                    );

                    $imageDataBase64 = base64_encode($imageData);

                    PostImage::create([
                        'post_id' => $post->id,
                        'image_name' => $imageFile->getClientOriginalName(),
                        'image_data' => $imageDataBase64,
                    ]);
                }

                return $post;
            });

            return response()->json([
                'message' => 'Post created successfully.',
                'post' => $result,
            ], 201);
        } catch (Throwable $error) {

            report($error);

            return response()->json([
                'message' => 'Unable to create post.' . $error->getMessage()
            ], 500);
        }
    }

    // ==================== EDIT ====================

    public function edit(string $postId)
    {
        try {

            $post = Post::findOrFail($postId);
            if (!$post) {
                return response()->json([
                    'message' => 'post id false',
                    'req' => $postId
                ], 400);
            }

            return response()->json([
                'message' => 'success',
                'post' => $post
            ], 200);
        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'error' => '' . $error->getMessage
            ], 500);
        }
    }

    // ==================== UPDATE ====================

    public function update(Request $request, string $postId)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'min:5'],
            'typeId' => ['required', 'integer'],
            'userId' => ['required', 'integer'],

            'image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:2048',
            ],
        ]);

        try {
            $post = Post::findOrFail($postId);
            $postType = PostType::findOrFail(
                $validated['typeId']
            );
            $result = DB::transaction(function () use (
                $validated,
                $request,
                $post,
                $postType,
            ) {
                $post->update([
                    'title' => $validated['title'],
                    'content' => $validated['content'],
                    'type_id' => $postType->id,
                    'user_id' => $validated['userId'],
                ]);

                // Update Image
                if ($request->hasFile('image')) {

                    $imageFile = $request->file('image');

                    $imageData = file_get_contents(
                        $imageFile->getRealPath()
                    );

                    $imageDataBase64 = base64_encode($imageData);

                    $postImage = PostImage::where(
                        'post_id',
                        $post->id
                    )->first();

                    $imageValues = [
                        'image_name' => $imageFile->getClientOriginalName(),
                        'image_data' => $imageDataBase64,
                    ];

                    if ($postImage) {

                        $postImage->update($imageValues);
                    } else {
                        $post->postImage()->create($imageValues);
                    }
                }

                return $post;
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

    public function storeRecover(string $postId, string $status)
    {
        try {

            $post = Post::findOrFail($postId);
            $result = DB::transaction(function () use ($post, $status) {
                $post->update([
                    'status' => $status,
                ]);
                return $post;
            });
            return response()->json([
                'message' => 'success',
                'postStatus' => $post->status
            ], 200);
        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'message' => 'function error' . $error->getMessage()
            ]);
        }
    }

    // ==================== POP LIKE ====================

    public function popLikePost(
        string $postId,
        string $userId,
        string $status
    ) {
        try {

            $post = Post::findOrFail($postId);

            $validatedStatus = ['like', 'dislike'];

            if (!in_array($status, $validatedStatus, true)) {
                return response()->json([
                    'message' => 'Invalid reaction status.',
                ], 422);
            }

            $dateTime = Carbon::now();

            $result = DB::transaction(function () use (
                $post,
                $userId,
                $status,
                $dateTime
            ) {

                $postPop = PostPop::updateOrCreate(
                    [
                        'post_id' => $post->id,
                        'user_id' => $userId,
                    ],
                    [
                        'status' => $status,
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
                'message' => 'Unable to update post reaction.',
            ], 500);
        }
    }
}
