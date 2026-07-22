<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\Patron;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class ResetPasswordController extends Controller
{
    public function verifyAndReset(Request $request): JsonResponse
    {
        Log::info('Reset password request received', ['email' => $request->email]);

        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'current_password' => 'required',
            'new_password' => 'required|min:8',
            'new_password_confirmation' => 'required|same:new_password'
        ], [
            'new_password.min' => 'Password must be at least 8 characters.',
            'new_password_confirmation.same' => 'New passwords do not match.'
        ]);

        if ($validator->fails()) {
            Log::warning('Validation failed', ['errors' => $validator->errors()]);
            return response()->json([
                'success' => false,
                'message' => 'Please fix the validation errors.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Find user by email
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                Log::warning('User not found', ['email' => $request->email]);
                return response()->json([
                    'success' => false,
                    'message' => 'No account found with this email address.'
                ], 404);
            }

            Log::info('User found', ['user_id' => $user->id, 'email' => $user->email]);

            // Verify current password
            if (!Hash::check($request->current_password, $user->password)) {
                Log::warning('Current password mismatch', ['email' => $request->email]);
                return response()->json([
                    'success' => false,
                    'message' => 'The current password you entered is incorrect.'
                ], 401);
            }

            // Check if new password is same as current password
            if (Hash::check($request->new_password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'New password cannot be the same as your current password.'
                ], 422);
            }

            // Update password
            $user->password = Hash::make($request->new_password);
            $user->save();

            Log::info('Password reset successful', ['email' => $user->email]);

            return response()->json([
                'success' => true,
                'message' => 'Password has been reset successfully! You can now login with your new password.'
            ]);

        } catch (\Exception $e) {
            Log::error('Password reset exception: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Server error occurred. Please try again later.'
            ], 500);
        }
    }

    public function librarianRequest(Request $request): JsonResponse
    {
        Log::info('Librarian request received', ['email' => $request->email]);

        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'reason' => 'required|min:10|max:500'
        ], [
            'reason.min' => 'Please provide more details (at least 10 characters).',
            'reason.max' => 'Reason must not exceed 500 characters.'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please check your input.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Find user by email
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'No account found with this email address.'
                ], 404);
            }

            // Log the request (in real app, you'd save to database and send notifications)
            Log::info('LIBRARIAN PASSWORD RESET REQUEST', [
                'user_id' => $user->id,
                'email' => $user->email,
                'name' => $user->name,
                'reason' => $request->reason,
                'timestamp' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Your request has been submitted. A librarian will contact you at ' . $user->email . ' within 24-48 hours.'
            ]);

        } catch (\Exception $e) {
            Log::error('Librarian request exception: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Server error occurred. Please try again later.'
            ], 500);
        }
    }

}
