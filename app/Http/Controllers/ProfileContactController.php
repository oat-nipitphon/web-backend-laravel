<?php

namespace App\Http\Controllers;

use App\Models\ProfileContact;

use Throwable;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ProfileContactController extends Controller

{
    // ==================== LIST CONTACTS ================= //

    public function listContacts(int $profileId): JsonResponse
    {
        try {
            $contacts = ProfileContact::where('profile_id', $profileId)->get();
            return response()->json([
                'message' => 'success get profile contact lists',
                'contacts' => $contacts
            ], 200);
        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'error' => $error->getMessage()
            ], 500);
        }
    }

    // ==================== ADD CONTACTS ================= //

    public function addContact(Request $request)
    {
        $validated = $request->validate([
            'profileId' => 'required|integer',
            'detail' => 'nullable|string',
            'link' => 'nullable|string',
            'iconData' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120'
        ]);
        try {

            $profileId = Auth::user()->userProfile->id;

            $iconBase64 = null;
            if ($request->hasFile('iconData')) {
                $iconFile = $request->file('iconData');
                $iconData = file_get_contents($iconFile->getRealPath());
                $iconBase64 = base64_encode($iconData);
            }

            $contact = ProfileContact::create([
                'profile_id' => $profileId,
                'detail' => $validated['detail'],
                'link' => $validated['link'],
                'icon_data' => $iconBase64
            ]);

            return response()->json([
                'message' => 'add contact success',
                'contact' => $contact
            ]);
        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'error' => $error->getMessage()
            ], 500);
        }
    }

    // ==================== EDIT CONTACTS ================= //

    public function editContact(int $contactId)
    {
        try {
            $contact = ProfileContact::findOrFail($contactId);

            if (!$contact) {
                return response()->json([
                    'message' => 'false',
                    'contact' => $contact
                ], 401);
            }
            return response()->json([
                'message' => 'success',
                'contact' => $contact
            ], 200);
        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'error' => $error->getMessage()
            ], 500);
        }
    }

    // ==================== UPDATE CONTACTS ================= //

    public function updateContact(Request $request, int $id)
    {
        $validated = $request->validate([
            'detail' => 'nullable|string',
            'link' => 'nullable|string',
            'iconData' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120'
        ]);
        try {
            $iconBase64 = null;
            $contact = ProfileContact::findOrFail($id);
            if ($request->hasFile('iconData')) {
                $iconFile = $request->file('iconData');
                $iconData = file_get_contents($iconFile->getRealPath());
                $iconBase64 = base64_encode($iconData);
            }
            $contact->updateOrCreate(
                [
                    'id' => $id
                ],
                [
                    'detail' => $validated['detail'],
                    'link' => $validated['link'],
                    'iconData' => $iconBase64
                ]
            );
        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'error' => $error->getMessage()
            ], 500);
        }
    }

    // ==================== DELETE CONTACTS ================= //

    public function deleteContact(int $contactId)
    {
        try {
            $contact = ProfileContact::findOrFail($contactId);
            if ($contact) {
                $contact->delete();
            }
            return response()->json([
                'message' => 'success'
            ], 200);
        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'error' => $error->getMessage()
            ], 500);
        }
    }
}
