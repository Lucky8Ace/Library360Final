<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class UserController extends Controller
{
    public function edit()
    {
        return view('edit-profile');
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        // Validate input
        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'current_password' => 'sometimes|required_with:password',
            'password' => 'nullable|string|min:8|confirmed',
            'profile_picture_upload' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'profile_picture_url' => 'nullable|string'
        ]);

        $user->firstname = $validated['firstname'];
        $user->surname = $validated['surname'];

        // AUTO-UPDATE NAME FIELD: firstname + surname
        $user->name = $validated['firstname'] . ' ' . $validated['surname'];

        // Handle password change
        if ($request->password) {
            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Current password is incorrect'
                ], 422);
            }

            // Check if new password is the same as current password
            if (Hash::check($request->password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'New password cannot be the same as your current password'
                ], 422);
            }

            $user->password = Hash::make($request->password);
        }

        // Handle profile picture - URL takes priority, then file upload
        $profileUrl = $validated['profile_picture_url'] ?? null;

        if ($request->hasFile('profile_picture_upload')) {
            // Delete old profile picture if exists
            if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
                Storage::disk('public')->delete($user->profile_picture);
            }

            $file = $request->file('profile_picture_upload');
            $path = $file->store('profile-pictures', 'public');
            $profileUrl = asset('storage/' . $path);
        }

        // Only update profile picture if we have a new one
        if ($profileUrl) {
            $user->profile_picture = $profileUrl;
        }

        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully!',
            'profile_picture' => $user->profile_picture,
            'user' => $user
        ]);
    }
}
