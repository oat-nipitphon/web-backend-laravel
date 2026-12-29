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

class ManagerController extends Controller
{

    public function updateStatusAccountProfile(string $profileId, string $status)
    {
        try {

            $accountProfile = ManagerAccountProfile::findOrFail($profileId);

            $result = DB::transaction(function () use ($accountProfile, $status) {
                $accountProfile->update([
                    'status' => $status
                ]);
                return $accountProfile->fresh();
            });

            return response()->json([
                'message' => 'success',
                'accountProfileStatus' => $result->status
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
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
