<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Post;
use App\Models\UserProfile;
use App\Models\UserWallet;
use Throwable;

class PostController extends Controller
{
    // Create Post
    public function create (Request $request, UserProfile $profile) {
    $user_id = $profile->user_id;
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'required|string|min:5',
        'status' => '',
        'user_id' => $user_id
    ]);
    try {
        $result = DB::transaction(function () use ($validated) {
            $post = Post::create([

            ]);
        });
    } catch (Throwable $error) {
        report($error);
        return response()->json([
            'message' => 'function error'. $error->getMessage()
        ], 500);
    }
    }
    // Update Post
    public function update () {}
    // Delete Post
    public function delete () {}
    // Pop Like Post
    public function popLikePost () {}
    // Store Recover Post
    public function storeRecover () {}
}
