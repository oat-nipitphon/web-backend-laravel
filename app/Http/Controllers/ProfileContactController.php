<?php

namespace App\Http\Controllers;

use App\Models\ProfileContact;

use Throwable;
use Carbon\Carbon;
use RuntimeException;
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
                'error' => $error->getMessage(),
                'line' => $error->getLine()
            ], 500);
        }
    }

    // ==================== ADD CONTACTS ================= //

    public function addContact(Request $request)
    {

        $validated = $request->validate([
            'contacts' => 'required|array|min:1',
            'contacts.*.detail' => 'nullable|string',
            'contacts.*.link' => 'nullable|string',
            'contacts.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif'
        ]);

        try {

            $profileId = Auth::user()->userProfile->id;
            if (!$profileId) {
                return response()->json([
                    'message' => 'profileId false'
                ], 404);
            }

            $contacts = DB::transaction(function () use ($validated, $request, $profileId) {
                $loopContacts = [];
                foreach ($validated['contacts'] as $index => $contact) {
                    $iconBase64 = null;
                    if ($request->hasFile("contacts.{$index}.image")) {
                        $iconFile = $request->file("contacts.{$index}.image");
                        $iconBase64 = base64_encode(file_get_contents($iconFile->getRealPath()));
                    }
                    $profileContact = new ProfileContact();
                    $profileContact->profile_id = $profileId;
                    $profileContact->detail = $contact['detail'] ?? null;
                    $profileContact->link = $contact['link'] ?? null;
                    $profileContact->icon_data = $iconBase64;

                    if (!$profileContact->save()) {
                        throw new RuntimeException('Save contact false.');
                    }
                    $loopContacts[] = $profileContact;
                }
                return $loopContacts;
            });

            return response()->json([
                'message' => 'add contact success',
                'loop' => count($contacts),
                'contacts' => $contacts
            ], 201);
        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'error' => $error->getMessage(),
                'line' => $error->getLine()
            ], 500);
        }
    }

    // ==================== EDIT CONTACTS ================= //

    public function editContact(Request $request, int $contactId): JsonResponse|array
    {
        try {

            $profileId = Auth::user()->userProfile->id;

            $contact = ProfileContact::where('profile_id', $profileId)->findOrFail($contactId);
            if (!$contact) {
                return response()->json([
                    'message' => 'edit contact false'
                ], 404);
            }

            return response()->json([
                'message' => 'success',
                'contact' => $contact
            ], 200);
        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'error' => $error->getMessage(),
                'line' => $error->getLine()
            ], 500);
        }
    }

    // ==================== UPDATE CONTACTS ================= //

    public function updateContact(Request $request, int $contactId): JsonResponse|array
    {

        $validated = $request->validate([
            'detail' => 'sometimes|nullable|string',
            'link' => 'sometimes|nullable|string',
            'image' => 'sometimes|nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'removeImage' => 'somtimes|nullable|boolean'
        ]);

        try {

            $profileId = Auth::user()->userProfile->id;
            if (!$profileId) {
                return response()->json([
                    'message' => 'profile id not found.'
                ], 404);
            }

            $contact = ProfileContact::where('profile_id', $profileId)->findOrFail($contactId);

            DB::transaction(function () use (
                $request,
                $validated,
                $contact,
            ) {

                if (array_key_exists('detail', $validated)) {
                    $contact->detail = $validated['detail'];
                }

                if (array_key_exists('link', $validated)) {
                    $contact->link = $validated['link'];
                }

                if ($request->boolean('removeImage')) {
                    $contact->icon_data = null;
                }

                if ($request->hasFile('image')) {
                    $imageFile = $request->file('image');
                    $contact->icon_data = base64_encode(file_get_contents($imageFile->getRealPath()));
                }

                $contact->save();
            });

            return response()->json([
                'message' => 'update contact success',
                'contacts' => null
            ], 201);
        } catch (Throwable $error) {
            report($error);
            return response()->json([
                'error' => $error->getMessage(),
                'line' => $error->getLine()
            ], 500);
        }
    }

    // ==================== DELETE CONTACTS ================= //

    public function deleteContact(Request $request, int $contactId)
    {
        try {
            $contact = ProfileContact::where('profile_id', Auth::user()->userProfile->id)->findOrFail($contactId);

            if (!$contact) {
                return response()->json([
                    'message' => 'delete contact not found.'
                ], 404);
            }

            DB::beginTransaction();
            $contact->delete();
            DB::commit();
        } catch (Throwable $error) {
            DB::rollBack();
            report($error);
            return response()->json([
                'error' => $error->getMessage(),
                'line' => $error->getLine()
            ], 500);
        }
    }
}
