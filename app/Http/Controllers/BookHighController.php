<?php

namespace App\Http\Controllers;

use App\Models\BookLiv;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BookHighController extends Controller
{
   public function show($title)
{
    Log::info("BookHighController called with title: " . $title);

    try {
        // Decode URL-encoded title
        $decodedTitle = urldecode($title);
        Log::info("Decoded title: " . $decodedTitle);

        // Search for the book (case-sensitive first)
        $book = BookLiv::where('title', $decodedTitle)->first();

        // Fallback to case-insensitive search
        if (!$book) {
            Log::info("Trying case-insensitive search");
            $book = BookLiv::where('title', 'like', '%' . $decodedTitle . '%')->first();
        }

        if (!$book) {
            Log::error("Book not found: " . $decodedTitle);

            // Show what books are available
            $availableBooks = BookLiv::limit(5)->get(['title', 'author']);
            $availableTitles = $availableBooks->pluck('title')->toArray();

            abort(404, "Book '" . $decodedTitle . "' not found. Available books: " . implode(', ', $availableTitles));
        }

        Log::info("Book found: " . $book->title);

        // Get similar books based on genre - TITLE-BASED EXCLUSION
        $similarBooks = BookLiv::where('genre', $book->genre)
            ->where('title', '!=', $book->title) // Use title instead of ID
            ->limit(4)
            ->get();

        // Fallback if no similar books found by exact genre match
        if ($similarBooks->isEmpty()) {
            $similarBooks = BookLiv::where('genre', 'like', '%' . $book->genre . '%')
                ->where('title', '!=', $book->title)
                ->limit(4)
                ->get();
        }

        // Fetch reviews for this book
        $reviews = \App\Models\RatingComment::where('book_title', $book->title)
            ->orderBy('created_at', 'desc')
            ->get();

        // Compute average rating
        $averageRating = $reviews->avg('rating');
        $totalReviews = $reviews->count();

        // ✅ Check available copies for reservation (used in AJAX)
        $copies = intval($book->holdings['copies'] ?? 0);
        $borrowed = intval($book->holdings['Borrowed_Count'] ?? 0);
        $availableCopies = max($copies - $borrowed, 0);

        return view('L360.SearchEngine.IndexSearch.BookHigh', [
            'book' => $book,
            'similarBooks' => $similarBooks,
            'reviews' => $reviews,
            'averageRating' => $averageRating,
            'totalReviews' => $totalReviews,
            'title' => $book->title,
            'availableCopies' => $availableCopies,
        ]);

    } catch (\Exception $e) {
        Log::error("Error in BookHighController: " . $e->getMessage());
        abort(404, 'Error: ' . $e->getMessage());
    }
}

    public function getBookData($title)
    {
        try {
            $decodedTitle = urldecode($title);
            $book = BookLiv::where('title', $decodedTitle)->first();

            if (!$book) {
                $book = BookLiv::where('title', 'like', '%' . $decodedTitle . '%')->first();
            }

            if (!$book) {
                return response()->json(['error' => 'Book not found'], 404);
            }

            return response()->json([
                'book' => $book,
                'image_url' => $book->cover_image
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Book not found: ' . $e->getMessage()], 404);
        }
    }
}
