<?php

namespace App\Http\Controllers;

use App\Models\Magazine;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Models\BookCatalog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class MagazineController extends Controller
{
    public function store(Request $request)
    {
        try {
            // Validate only the most essential required fields
            $validated = $request->validate([
                'magazine_id' => 'required|string|max:255|unique:magazines,magazine_id',
                'control_number' => 'required|string|max:255',
                'issn' => 'required|string|max:255',
                'title_statement' => 'required|string',
                'publication_info' => 'required|string',
            ]);

            // Store all fields (Laravel automatically ignores missing ones)
            $magazine = Magazine::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Magazine record saved successfully.',
                'data' => $magazine,
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors(),
            ], 422);

        } catch (\Exception $e) {
            Log::error('Magazine store error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred while saving the record.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
