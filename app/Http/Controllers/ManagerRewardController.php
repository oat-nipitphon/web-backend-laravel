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
        //
        try {

            $rewards = ManagerReward::all();

            if (!$rewards) {
                return response()->json([
                    'message' => 'get reward false'
                ], 404);
            }

            return response()->json([
                'message' => 'get reward success',
                'reward' => $rewards ?? null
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
            'status' => 'sometimes|string',
            'image' => 'sometimes|image|'
        ]);
        try {

            $reward = new ManagerReward;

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
            'status' => 'sometimes|string'
        ]);
        try {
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
        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'message' => $error->getMessage(),
                'line' => $error->getLine()
            ], 500);
        }
    }
}
