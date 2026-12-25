<?php

namespace App\Http\Controllers;

use App\Models\PostManager;
use App\Models\Post;
use App\Models\PostImage;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Throwable;

class PostManagerController extends Controller
{
    // ==================== ADD ====================

    public function add(Request $request)
    {
        $validated = $request->validate([
            // Add validation fields here
        ]);

        try {
        } catch (Throwable $error) {

            report($error);

            return response()->json([
                'message' => 'Add post failed',
                'error' => $error->getMessage(),
            ], 500);
        }
    }


    // ==================== EDIT ====================

    public function edit(string $postId)
    {
        try {
        } catch (Throwable $error) {

            report($error);

            return response()->json([
                'message' => 'Edit post failed',
                'error' => $error->getMessage(),
            ], 500);
        }
    }


    // ==================== UPDATE ====================

    public function update(Request $request, string $postId)
    {
        $validated = $request->validate([
            // Update validation fields here
        ]);

        try {
        } catch (Throwable $error) {

            report($error);

            return response()->json([
                'message' => 'Update post failed',
                'error' => $error->getMessage(),
            ], 500);
        }
    }


    // ==================== DELETE ====================

    public function delete(string $postId)
    {
        try {
        } catch (Throwable $error) {

            report($error);

            return response()->json([
                'message' => 'Delete post failed',
                'error' => $error->getMessage(),
            ], 500);
        }
    }


    // ==================== SEARCH REPORT ====================

    public function searchReport(Request $request)
    {
        $validated = $request->validate([
            // Search validation fields here

            'keyword' => 'nullable|string|max:255',

            'status' => 'nullable|string|max:50',

            'per_page' => 'nullable|integer|min:1|max:100',

            'page' => 'nullable|integer|min:1',
        ]);

        try {
        } catch (Throwable $error) {

            report($error);

            return response()->json([
                'message' => 'Search post failed',
                'error' => $error->getMessage(),
            ], 500);
        }
    }
}
