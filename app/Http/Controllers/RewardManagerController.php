<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\RewardManager;
use Throwable;

class RewardManagerController extends Controller
{
    public function add(Request $request)
    {
        $validated = $request->request([
            'rewardId' => 'string',
        ]);
        try {

            if ($validated['rewardId']) {
                return response()->json([
                    'reward' => $validated['rewardId'],
                ], 200);
            }
        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'error' => 'function error ' . $error->getMessage()
            ], 500);
        }
    }
    public function edit(string $rewardId)
    {
        try {
            if ($rewardId) {
                return response()->json($rewardId, 200);
            }
        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'error' => 'function error' . $error->getMessage()
            ]);
        }
    }
    public function update(Request $request)
    {
        $validated = $request->request([
            'rewardId' => 'string',
        ]);
        try {

            if ($validated['rewardId']) {
                return response()->json([
                    'reward' => $validated['rewardId'],
                ], 200);
            }
        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'error' => 'function error ' . $error->getMessage()
            ], 500);
        }
    }
    public function delete(string $rewardId)
    {
        try {
            if ($rewardId) {
                return response()->json($rewardId, 200);
            }
        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'error' => 'function error' . $error->getMessage()
            ]);
        }
    }
    public function searchReport(Request $request)
    {
        $validated = $request->request([
            'rewardId' => 'string',
        ]);
        try {

            if ($validated['rewardId']) {
                return response()->json([
                    'reward' => $validated['rewardId'],
                ], 200);
            }
        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'error' => 'function error ' . $error->getMessage()
            ], 500);
        }
    }
}
