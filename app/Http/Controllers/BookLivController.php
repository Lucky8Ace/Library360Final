<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use App\Models\BookLiv;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\BookCatalog;

use App\Models\User;

class BookLivController extends Controller
{
    // Store new book

    public function store(Request $request)
{
    // Validate input
    $validated = $request->validate([
        'title' => 'required|string',
        'author' => 'required|string',
        'year' => 'required|integer|min:1000|max:2100',
        'language' => 'required|string',
        'genre' => 'required|array|min:1|max:3',
        'genre.*' => 'required|string',
        'description' => 'required|string',
        'availability' => 'required|string',
        'format' => 'required|string',
        'copies' => 'nullable|integer|min:0',
        'cover_upload' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'cover_image' => 'nullable|string'
    ]);

    // Normalize title: remove extra spaces and lowercase
    $normalizedTitle = strtolower(preg_replace('/\s+/', ' ', trim($validated['title'])));

    // Check if title exists in book_catalogs (case & space insensitive)
    $existingCatalog = BookCatalog::all()->first(function ($book) use ($normalizedTitle) {
        $title = strtolower(preg_replace('/\s+/', ' ', trim($book->descriptive_fields['title'] ?? '')));
        return $title === $normalizedTitle;
    });

    if (!$existingCatalog) {
        return response()->json([
            'success' => false,
            'message' => 'Book title does not exist in the catalog. Operation stopped.'
        ], 422);
    }

    // Handle file upload if exists
    $coverUrl = $validated['cover_image'] ?? null;
    if ($request->hasFile('cover_upload')) {
        $file = $request->file('cover_upload');
        $path = $file->store('book_covers', 'public');
        $coverUrl = asset('storage/' . $path);
    }

    // Convert genre array to string (comma separated or JSON)
    $genreString = is_array($validated['genre']) ?
                   implode(', ', $validated['genre']) :
                   $validated['genre'];

    // Create BookLiv record
    $book = BookLiv::create([
        'title' => $validated['title'],
        'author' => $validated['author'],
        'year' => $validated['year'],
        'language' => $validated['language'],
        'genre' => $genreString, // Store as comma-separated string
        'description' => $validated['description'],
        'availability' => $validated['availability'],
        'format' => $validated['format'],
        'copies' => $validated['copies'] ?? 0,
        'cover_image' => $coverUrl
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Book added successfully!',
        'book' => $book
    ]);
}

}
