<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RatingComment;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class RatingCommentController extends Controller
{
    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['message' => 'User not logged in'], 401);
        }

        $data = $request->json()->all();

        $bookTitle = trim($data['book_title'] ?? '');
        $rating    = intval($data['rating'] ?? 0);
        $comment   = trim($data['comment'] ?? '');

        if (!$bookTitle || !$rating || !$comment) {
            return response()->json(['message' => 'Missing required fields'], 422);
        }

        $now = Carbon::now();

        // Store exactly what the user typed for the title (or you could normalize it)
        $review = RatingComment::create([
            'patron_id'  => $user->patron_id,
            'name'       => $user->name,
            'book_title' => $bookTitle, // store user input, not DB value with author appended
            'rating'     => $rating,
            'comment'    => $comment,
            'date'       => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Compute average rating for this title
        $allRatings = RatingComment::where('book_title', $bookTitle)->pluck('rating');
        $averageRating = $allRatings->avg();
        $totalReviews  = $allRatings->count();

        return response()->json([
            'message' => 'Review submitted successfully',
            'average_rating' => $averageRating,
            'total_reviews'  => $totalReviews,
            'review'         => $review,
        ]);
    }
}
