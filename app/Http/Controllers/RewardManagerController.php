<?php

namespace App\Http\Controllers;

use App\Models\RewardManager;
use App\Models\Reward;
use App\Models\RewardImage;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Throwable;

class RewardManagerController extends Controller
{

    // ==================== ADD ====================

    public function add(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'point' => 'required|integer|min:1',
            'amount' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',

            // Image
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'image_data' => 'nullable|string',
        ]);

        try {

            $result = DB::transaction(function () use ($request, $validated) {

                // Create Reward
                $reward = Reward::create([
                    'name' => $validated['name'],
                    'point' => $validated['point'],
                    'amount' => $validated['amount'],
                    'status' => $validated['status'],
                ]);

                // Prepare Image
                $imageData = null;

                if ($request->hasFile('image')) {

                    $image = $request->file('image');

                    $imageData = base64_encode(
                        file_get_contents($image->getRealPath())
                    );
                } elseif (!empty($validated['image_data'])) {

                    $imageData = $validated['image_data'];
                }

                // Create Reward Image
                if ($imageData !== null) {

                    $reward->rewardImage()->create([
                        'image_data' => $imageData,
                        'image_url' => null,
                    ]);
                }

                return $reward->load('rewardImage');
            });

            return response()->json([
                'message' => 'Create reward successfully',
                'reward' => $result,
            ], 201);
        } catch (Throwable $error) {

            report($error);

            return response()->json([
                'message' => 'Create reward failed',
                'error' => $error->getMessage(),
            ], 500);
        }
    }

    // ==================== EDIT ====================

    public function edit(string $rewardId)
    {
        $reward = Reward::with('rewardImage')
            ->findOrFail($rewardId);

        return response()->json([
            'message' => 'Get reward successfully',
            'reward' => $reward,
        ], 200);
    }

    // ==================== UPDATE ====================

    public function update(Request $request, string $rewardId)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:50',
            'point' => 'sometimes|required|integer|min:1',
            'amount' => 'sometimes|required|integer|min:0',
            'status' => 'sometimes|required|in:active,inactive',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'image_data' => 'nullable|string',
            'image_url' => 'nullable|url|max:2048',

            'remove_image' => 'sometimes|boolean',
        ]);

        $reward = Reward::findOrFail($rewardId);

        try {

            $result = DB::transaction(function () use (
                $request,
                $validated,
                $reward
            ) {

                // Update Reward
                $reward->update([
                    'name' => $validated['name'] ?? $reward->name,
                    'point' => $validated['point'] ?? $reward->point,
                    'amount' => $validated['amount'] ?? $reward->amount,
                    'status' => $validated['status'] ?? $reward->status,
                ]);

                // Remove Image
                if ($request->boolean('remove_image')) {

                    $reward->rewardImage()->delete();
                } else {

                    $imagePayload = null;

                    // Upload Image File
                    if ($request->hasFile('image')) {

                        $image = $request->file('image');

                        $imagePayload = [
                            'image_data' => base64_encode(
                                file_get_contents($image->getRealPath())
                            ),
                            'image_url' => null,
                        ];
                    }
                    // Base64 Image
                    elseif (isset($validated['image_data'])) {

                        $imagePayload = [
                            'image_data' => $validated['image_data'],
                            'image_url' => null,
                        ];
                    }
                    // Image URL
                    elseif (isset($validated['image_url'])) {

                        $imagePayload = [
                            'image_data' => null,
                            'image_url' => $validated['image_url'],
                        ];
                    }

                    // Update or Create Image
                    if ($imagePayload !== null) {

                        $reward->rewardImage()->updateOrCreate(
                            [],
                            $imagePayload
                        );
                    }
                }

                return $reward->load('rewardImage');
            });

            return response()->json([
                'message' => 'Update reward successfully',
                'reward' => $result,
            ], 200);
        } catch (Throwable $error) {

            report($error);

            return response()->json([
                'message' => 'Update reward failed',
                'error' => $error->getMessage(),
            ], 500);
        }
    }

    // ==================== DELETE ====================

    public function delete(string $rewardId)
    {
        $reward = Reward::findOrFail($rewardId);

        try {

            DB::transaction(function () use ($reward) {

                // Delete Reward Image
                $reward->rewardImage()->delete();

                // Delete Reward
                $reward->delete();
            });

            return response()->json([
                'message' => 'Delete reward successfully',
                'rewardId' => $rewardId,
            ], 200);
        } catch (Throwable $error) {

            report($error);

            return response()->json([
                'message' => 'Delete reward failed',
                'error' => $error->getMessage(),
            ], 500);
        }
    }

    // ==================== SEARCH ====================

    public function searchReport(Request $request)
    {
        $validated = $request->validate([
            'keyword' => 'nullable|string|max:100',
            'status' => 'nullable|in:active,inactive',

            'min_point' => 'nullable|integer|min:0',
            'max_point' => 'nullable|integer|min:0',

            'min_amount' => 'nullable|integer|min:0',
            'max_amount' => 'nullable|integer|min:0',

            'per_page' => 'nullable|integer|min:1|max:100',
            'page' => 'nullable|integer|min:1',
        ]);

        // Validate range
        if (
            isset($validated['min_point'], $validated['max_point']) &&
            $validated['min_point'] > $validated['max_point']
        ) {
            return response()->json([
                'message' => 'Minimum point cannot exceed maximum point',
            ], 422);
        }

        if (
            isset($validated['min_amount'], $validated['max_amount']) &&
            $validated['min_amount'] > $validated['max_amount']
        ) {
            return response()->json([
                'message' => 'Minimum amount cannot exceed maximum amount',
            ], 422);
        }

        try {

            $query = Reward::with('rewardImage');

            // Search by name
            $query->when(
                !empty($validated['keyword']),
                function ($q) use ($validated) {

                    $q->where(
                        'name',
                        'LIKE',
                        '%' . $validated['keyword'] . '%'
                    );
                }
            );

            // Filter status
            $query->when(
                isset($validated['status']),
                function ($q) use ($validated) {

                    $q->where('status', $validated['status']);
                }
            );

            // Filter point
            $query->when(
                isset($validated['min_point']),
                function ($q) use ($validated) {

                    $q->where('point', '>=', $validated['min_point']);
                }
            );

            $query->when(
                isset($validated['max_point']),
                function ($q) use ($validated) {

                    $q->where('point', '<=', $validated['max_point']);
                }
            );

            // Filter amount
            $query->when(
                isset($validated['min_amount']),
                function ($q) use ($validated) {

                    $q->where('amount', '>=', $validated['min_amount']);
                }
            );

            $query->when(
                isset($validated['max_amount']),
                function ($q) use ($validated) {

                    $q->where('amount', '<=', $validated['max_amount']);
                }
            );

            // Pagination
            $perPage = $validated['per_page'] ?? 10;

            $result = $query
                ->orderBy('created_at', 'desc')
                ->paginate(
                    $perPage,
                    ['*'],
                    'page',
                    $validated['page'] ?? 1
                );

            return response()->json([
                'message' => 'Search reward successfully',

                'data' => $result->items(),

                'pagination' => [
                    'current_page' => $result->currentPage(),
                    'last_page' => $result->lastPage(),
                    'per_page' => $result->perPage(),
                    'total' => $result->total(),
                    'from' => $result->firstItem(),
                    'to' => $result->lastItem(),
                ],

            ], 200);
        } catch (Throwable $error) {

            report($error);

            return response()->json([
                'message' => 'Search reward failed',
                'error' => $error->getMessage(),
            ], 500);
        }
    }
}
