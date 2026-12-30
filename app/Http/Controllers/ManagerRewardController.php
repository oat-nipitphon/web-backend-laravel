<?php

namespace App\Http\Controllers;

use Throwable;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

use App\Models\ManagerReward;
use App\Models\ManagerRewardImage;


class ManagerRewardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        // Table Manager Report Reward Status Active
        try {

            $rewards = ManagerReward::with(
                'rewardImage',
            )->where('status', 'active')
                ->get()
                ->map(function ($reward) {

                    $imgRow = $reward?->rewardImage;

                    return [
                        'id' => $reward?->id,
                        'name' => $reward?->name,
                        'point' => $reward?->point,
                        'amount' => $reward?->amount,
                        'status' => $reward?->status,
                        'createdAt' => $reward?->created_at,
                        'updatedAt' => $reward?->updated_at,

                        'image' => $imgRow ? [
                            'id' => $imgRow?->id,
                            'imageData' => $imgRow?->imageData,
                            'createdAt' => $imgRow?->created_at,
                            'updatedAt' => $imgRow?->updated_at,
                        ] : null,
                    ];
                });

                if ($rewards->isEmpty()) {
                    return response()->json([
                        'message' => 'get reward not found.',
                        'rewards' => null
                    ], 404);
                }

            return response()->json([
                'message' => 'get reward success',
                'rewards' => $rewards
            ], 200);

        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'message' => $error->getMessage(),
                'line' => $error->getLine()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255|unique:rewards,name',
            'point' => 'sometimes|numeric|decimal:0,2',
            'amount' => 'sometimes|nullable|integer',
            'status' => 'sometimes|nullable|string',

            'image' => 'sometimes|nullable|image|mimes:jpeg,jpg,png,gif|max:5120',
            'imageUrl' => 'sometimes|nullable|string|url|max:2048',
        ]);
        try {

            $reward = DB::transaction(function () use ($request, $validated) {

                $reward = ManagerReward::create([
                    'name' => $validated['name'],
                    'point' => $validated['point'],
                    'amount' => $validated['amount'] ?? null,
                    'status' => $validated['status'] ?? null,
                ]);

                if ($request->hasFile('image')) {
                    $imageFile = $request->file('image');
                    $imageBase64 = base64_encode(file_get_contents($imageFile->getRealPath()));
                    $reward->rewardImage()->create([
                        'image_data' => $imageBase64,
                        'image_url' => $validated['imageUrl'] ?? null
                    ]);
                }

                return $reward;
            });

            return response()->json([
                'message' => 'add reward success',
                'reward' => $reward->load('rewardImage'),
            ], 201);
        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'message' => $error->getMessage(),
                'line' => $error->getLine()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        try {

            $reward = ManagerReward::findOrFail($id);
            if (!$reward) {
                return response()->json([
                    'message' => 'reward not found.'
                ], 404);
            }

            return response()->json([
                'message' => 'get reward success',
                'reward' => $reward
            ], 200);
        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'message' => $error->getMessage(),
                'line' => $error->getLine()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255|unique:rewards,name',
            'point' => 'sometimes|numeric|decimal:0,2',
            'amount' => 'sometimes|nullable|integer',
            'status' => 'sometimes|nullable|string',

            'image' => 'sometimes|nullable|image|mimes:jpeg,jpg,png,gif|max:5120',
            'imageUrl' => 'sometimes|nullable|string|url|max:2048',
        ]);
        try {

            $reward = ManagerReward::findOrFail($id);

            if (!$reward) {
                return response()->json([
                    'message' => 'reward update not found.'
                ], 404);
            }

            $result = DB::transaction(function () use ($reward, $validated, $request) {

                $reward->update([
                    'name' => $validated['name'],
                    'point' => $validated['point'],
                    'amount' => $validated['amount'] ?? null,
                    'status' => $validated['status'] ?? null,
                ]);

                if ($request->hasFile('image')) {
                    $imageFile = $request->file('image');
                    $imageBase64 = base64_encode(file_get_contents($imageFile->getRealPath()));
                    $reward->rewardImage()->updateOrCreate(
                        [
                            'reward_id' => $reward->id
                        ],
                        [
                            'image_data' => $imageBase64,
                            'image_url' => $validated['imageUrl']
                        ]
                    );
                }

                return $reward->load('rewardImage');
            });

            return response()->json([
                'message' => 'update reward success',
                'reward' => $result
            ], 201);
        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'message' => $error->getMessage(),
                'line' => $error->getLine()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        try {
            $reward = ManagerReward::findOrFail($id);
            DB::beginTransaction();
            $reward->delete();
            DB::commit();
            return response()->json([
                'message' => 'delete reward success'
            ], 200);
        } catch (Throwable $error) {
            DB::rollBack();
            report($error);
            return response()->json([
                'message' => $error->getMessage(),
                'line' => $error->getLine()
            ], 500);
        }
    }
}
