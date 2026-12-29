<?php

namespace App\Http\Controllers;

use Throwable;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

use App\Models\ManagerAccount;
use App\Models\ManagerAccountProfile;
use App\Models\ManagerAccountImage;
use App\Models\ManagerAccountWallet;



class ManagerAccountController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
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
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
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
            'status' => 'sometimes|string'
        ]);
        try {

            $profile = ManagerAccountProfile::findOrFail($id);

            $result = DB::transaction(function () use ($profile, $validated) {
                $profile->update([
                    'status' => $validated['status']
                ]);
                return $profile->fresh();
            });

            return response()->json([
                'message' => 'success',
                'profileStatus' => $result->status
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
        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'message' => $error->getMessage(),
                'line' => $error->getLine()
            ], 500);
        }
    }
}
