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

    // =================== Post Tyoe ==================
    public function postTypes(): JsonResponse
    {
        try {
            $postTypes = PostType::all();
            return response()->json([
                'message' => 'success',
                'postTypes' => $postTypes
            ], 200);
        } catch (Throwable $error) {
            return response()->json([
                'error' => $error->getMessage(),
                'line' => $error->getLine()
            ]);
        }
    }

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
                'string'
            ],

            'newType' => [
                'nullable',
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

    public function edit(int $id): JsonResponse
    {
        try {
            $post = Post::findOrFail($id);
            $postImages = $post?->postImage;
            $postTypes = $post?->postTypes;

            $post = [
                'id' => $post?->id,
                'title' => $post?->title,
                'content' => $post?->content,
                'typeId' => $post?->type_id,
                'userId' => $post?->user_id,
                'createdAt' => $post?->created_at,
                'updatedAt' => $post?->updated_at,

                'postType' => $postTypes ? [
                    'id' => $postTypes?->id,
                    'name' => $postTypes?->name
                ] : null,

                'postImage' => $postImages ? [
                    'id' => $postImages?->id,
                    'imageData' => $postImages?->image_data,
                    'createdAt' => $postImages?->created_at,
                    'updatedAt' => $postImages?->updated_at
                ] : null,

            ];

            if (!$post) {
                return response()->json([
                    'message' => 'post not found.',
                    'post' => null
                ], 404);
            }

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

    public function update(Request $request)
    {
        $validated = $request->validate([
            'id' => [
                'required',
                'integer'
            ],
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
                'string'
            ],

            'newType' => [
                'nullable',
                'string'
            ],

            'imageFile' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:2048'
            ],
        ]);
        try {

            $post = DB::transaction(function () use (
                $validated,
                $request,
            ) {

                $post = Post::findOrFail($validated['id']);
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

                if ($request->hasFile('imageFile')) {

                    $imageFile = $request->file('imageFile');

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

            if (!$post) {
                return response()->json([
                    'message' => 'update post false.',
                    'post' => null
                ], 404);
            }

            return response()->json([
                'message' => 'update post success.',
                'post' => $post,
            ], 200);
        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'error' => $error->getMessage(),
                'line' => $error->getLine()
            ], 500);
        }
    }

    // ==================== DELETE ====================

    public function delete(int $id)
    {
        try {
            DB::beginTransaction();
            $post = Post::findOrFail($id);
            if (!$post) {
                return response()->json([
                    'message' => 'post not found.',
                    'id' => $id
                ], 404);
            }
            $post->delete();
            DB::commit();
            return response()->json([
                'message' => 'post delete success'
            ], 200);
        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'error' => $error->getMessage(),
                'line' => $error->getLine()
            ], 500);
        }
    }

    // ==================== UPDATE STATUS POST ====================

    public function updateStatusPost(
        int $postId,
        string $statusPost
    ): JsonResponse {

        try {

            // ตรวจสอบสถานะที่อนุญาต
            if (!in_array($statusPost, ['public', 'store', 'banned'], true)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid post status',
                    'allowedStatus' => ['public', 'store', 'banned'],
                ], 422);
            }

            $post = DB::transaction(function () use ($postId, $statusPost) {

                // lockForUpdate ป้องกันการอัพเดพ จนกว่า Transaction ปัจุบันจะทำงานสำเร็จ
                $post = Post::lockForUpdate()->findOrFail($postId);

                // ไม่ต้อง Update หากสถานะเหมือนเดิม
                if ($post->status === $statusPost) {
                    return response()->json([
                        'message' => 'status === statusPost',
                        'post' => $post
                    ], 200);
                }

                $post->update([
                    'status' => $statusPost,
                ]);

                // fresh ดึงข้อมูลใหม่ล่าสุด
                return $post;
            });

            return response()->json([
                'success' => true,
                'message' => 'Post status updated successfully',
                'post' => $post,
                'oldStatus' => $post->getOriginal('status'), // getOriginal แสดงข้อมูลเดิม
                'postStatus' => $post->status, // แสดงข้อมูลใหม่ล่าสุด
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

    // ==================== POST POP LIKE ====================

    public function postPopLike(int $postId, int $userId)
    {

        try {

            $postPop = PostPop::where('post_id', $postId)->where('user_id', $userId)->first();
            $result = DB::transaction(function () use ($postPop, $postId, $userId) {
                if (!$postPop) {
                    PostPop::create([
                        'post_id' => $postId,
                        'user_id' => $userId,
                        'status_pop' => true,
                        'updated_at' => Carbon::now()
                    ]);
                    return true;
                }
                $postPop->delete();
                return false;
            });

            return response()->json([
                'message' => 'Post Pop Update Status Success.',
                'statusPop' => $result,
            ], 201);
        } catch (Throwable $error) {

            report($error);

            return response()->json([
                'message' => 'Post reaction failed.',
                'error' => $error->getMessage(),
            ], 500);
        }
    }

    // =================== Get POSTS (HOME VIEW) ==========================

    public function getPosts(): JsonResponse
    {
        try {
            $posts = Post::where('status', 'public')
                ->with('postPopLike', 'postImages', 'postTypes', 'user.userProfile')
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($post) {
                    return $post ? [

                        'id' => $post?->id,
                        'title' => $post?->title,
                        'content' => $post?->content,
                        'createdAt' => $post?->created_at,
                        'updatedAt' => $post?->updated_at,

                        // postTypes (BelongsTp)
                        'postType' => $post->postType ? [
                            'id' => $post->postType->id,
                            'name' => $post->postType->name,
                        ] : null,

                        // postImages (HasMany)
                        'postImage' => $post?->postImages->map(function ($postImg) {
                            return [
                                'id' => $postImg?->id,
                                'imageData' => $postImg?->image_data
                            ];
                        }),

                        // postPopLike (HasMany)
                        'postPopLike' => $post?->postPopLike?->map(fn($row) => [
                            'id' => $row->id,
                            'postId' => $row->post_id,
                            'userId' => $row->user_id,
                            'statusPop' => $row->status_pop,
                            'createdAt' => $row->created_at,
                            'updatedAt' => $row->updated_at
                        ]),

                        // users (BelongsTo)
                        'user' => $post->users ? [
                            'id' => $post->users->id,
                            'username' => $post->users->username,
                            'email' => $post->users->email,

                            // userProfile (HasOne)
                            'profile' => $post->users->userProfile ? [
                                'id' => $post->users->userProfile->id,
                                'fullName' => $post->users->userProfile->full_name,
                                'birthDay' => $post->users->userProfile->birth_day,

                                'profileImage' => $post->users->userProfile->profileImage ? [
                                    'id' => $post->users->userProfile->profileImage?->id,
                                    'imageData' => $post->users->userProfile->profileImage?->image_data
                                ] : null,

                            ] : null,

                        ] : null,

                    ] : null;
                });

            return response()->json([
                'posts' => $posts
            ], 200);
        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'error' => $error->getMessage()
            ], 500);
        }
    }
}
