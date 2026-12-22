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

            $post = Post::with('postImage')->findOrFail($postId);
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
