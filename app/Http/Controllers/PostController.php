<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Post;
use App\Models\PostImage;
use App\Models\PostType;
use App\Models\UserProfile;
use App\Models\UserWallet;
use Throwable;

class PostController extends Controller
{

    public function testCreate(Request $request)
    {

        $validated = $request->validate([
            'title' => 'required',
            'userId' => 'required',
            'image' => 'nullable',
            'image',
            'mimes:jpeg,png,jpg,gif,webp',
            'max:2048'
        ]);

        try {
            dd($validated);
        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'error' => 'function error' . $error->getMessage()
            ]);
        }
    }

    // Create Post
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
                'message' => 'Unable to create post.'. $error->getMessage()
            ], 500);
        }
    }
    // Update Post
    public function update() {}
    // Delete Post
    public function delete() {}
    // Pop Like Post
    public function popLikePost() {}
    // Store Recover Post
    public function storeRecover() {}
}
