<?php
namespace App\Http\Controllers;

use App\Models\BookLiv;
use App\Models\RatingComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log; // Add this import

class HomeController extends Controller
{
    public function index()
{
    // Get featured books for slider
    $featuredBooks = BookLiv::orderBy('_id', 'desc')->take(10)->get();

    // Get ratings for featured books
    $bookTitles = $featuredBooks->pluck('title')->toArray();
    $allRatings = RatingComment::whereIn('book_title', $bookTitles)->get();

    $featuredBooks->each(function ($book) use ($allRatings) {
        $bookRatings = $allRatings->where('book_title', $book->title);
        if ($bookRatings->isNotEmpty()) {
            $book->average_rating = number_format($bookRatings->avg('rating'), 1);
            $book->rating_count = $bookRatings->count();
        } else {
            $book->average_rating = number_format(mt_rand(70, 95) / 10, 1);
            $book->rating_count = 0;
        }
    });

    // Get popular books
    $popularBooks = $this->popularBooks();

    // Get new books
    $newBooks = $this->newBooks();

    return view('L360.Index.index', compact('featuredBooks', 'popularBooks', 'newBooks'));
}
    public function fetchFeaturedBooks()
    {
        try {
            // Use the same method as index()
            try {
                $books = BookLiv::raw(function($collection) {
                    return $collection->aggregate([
                        ['$sample' => ['size' => 10]]
                    ]);
                });
            } catch (\Exception $e) {
                $allBooks = BookLiv::all();
                $books = $allBooks->shuffle()->take(10);
            }

            $bookTitles = $books->pluck('title')->toArray();
            $allRatings = RatingComment::whereIn('book_title', $bookTitles)->get();

            $transformedBooks = $books->map(function ($book) use ($allRatings) {
                $bookRatings = $allRatings->where('book_title', $book->title);

                $averageRating = $bookRatings->isNotEmpty()
                    ? number_format($bookRatings->avg('rating'), 1)
                    : number_format(mt_rand(70, 95) / 10, 1);

                return [
                    'id' => (string) $book->_id,
                    'title' => $book->title,
                    'author' => $book->author,
                    'year' => $book->year,
                    'language' => $book->language,
                    'genre' => $book->genre,
                    'cover_image' => $this->getImageUrl($book->cover_image),
                    'description' => $book->description,
                    'availability' => $book->availability ?? 'available',
                    'format' => $book->format,
                    'location' => $book->location,
                    'publisher' => $book->publisher,
                    'callnumber' => $book->callnumber,
                    'average_rating' => $averageRating,
                    'rating_count' => $bookRatings->count()
                ];
            });

            return response()->json($transformedBooks);

        } catch (\Exception $e) {
            Log::error('Error fetching featured books: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to fetch books'], 500);
        }
    }

    private function getImageUrl($coverImage)
    {
        if (!$coverImage || $coverImage === '') {
            return asset('icons/default-book.jpg');
        }

        if (str_starts_with($coverImage, 'http')) {
            return $coverImage;
        }

        if (str_contains($coverImage, 'storage')) {
            $filename = basename($coverImage);
            return asset('storage/book_covers/' . $filename);
        }

        return asset('storage/book_covers/' . $coverImage);
    }


      public function popularBooks()
    {
        try {
            // Get all ratings grouped by book title with average rating and count
            $booksWithRatings = RatingComment::all()
                ->groupBy('book_title')
                ->map(function ($ratings, $bookTitle) {
                    $averageRating = $ratings->avg('rating');
                    $ratingCount = $ratings->count();

                    return [
                        'average_rating' => $averageRating,
                        'rating_count' => $ratingCount,
                        'meets_criteria' => $averageRating >= 3 || $ratingCount >= 5 // 3+ stars OR at least 5 reviews
                    ];
                })
                ->filter(function ($data) {
                    return $data['meets_criteria']; // Only include books that meet criteria
                })
                ->sortByDesc('rating_count') // Sort by most reviews first
                ->take(10); // Take top 10

            // Get book titles that meet criteria
            $qualifiedBookTitles = $booksWithRatings->keys()->toArray();

            // Get the actual book objects for these titles
            $popularBooks = BookLiv::whereIn('title', $qualifiedBookTitles)->get();

            // Add rating data to each book and sort by review count
            $popularBooks = $popularBooks->map(function ($book) use ($booksWithRatings) {
                $ratingData = $booksWithRatings[$book->title];
                $book->average_rating = $ratingData['average_rating'];
                $book->rating_count = $ratingData['rating_count'];
                return $book;
            })->sortByDesc('rating_count'); // Sort by most reviews

            return $popularBooks;

        } catch (\Exception $e) {
            Log::error('Error fetching popular books: ' . $e->getMessage());
            return collect(); // Return empty collection on error
        }
    }


    public function newBooks()
    {
        try {
            // Get the most recently added books by _id
            $newBooks = BookLiv::orderBy('_id', 'desc')
                              ->take(10)
                              ->get();

            return $newBooks;

        } catch (\Exception $e) {
            Log::error('Error fetching new books: ' . $e->getMessage());
            return collect();
        }
    }



    public function popularCategories()
{
    try {
        $allBooks = \App\Models\BookLiv::all();
        $allRatings = \App\Models\RatingComment::all();

        // Group books by genre and calculate statistics
        $genresWithStats = $allBooks->groupBy('genre')->map(function ($books, $genre) use ($allRatings) {
            $totalBooks = $books->count();
            $totalRatings = 0;
            $totalRatingScore = 0;
            $bookCountWithRatings = 0;

            foreach ($books as $book) {
                $bookRatings = $allRatings->where('book_title', $book->title);
                if ($bookRatings->isNotEmpty()) {
                    $totalRatings += $bookRatings->count();
                    $totalRatingScore += $bookRatings->avg('rating');
                    $bookCountWithRatings++;
                }
            }

            $averageRating = $bookCountWithRatings > 0 ? $totalRatingScore / $bookCountWithRatings : 0;

            return [
                'genre' => $genre,
                'total_books' => $totalBooks,
                'total_ratings' => $totalRatings,
                'average_rating' => $averageRating,
                'books_with_ratings' => $bookCountWithRatings,
                'score' => ($averageRating * 0.6) + (min($totalRatings, 100) * 0.4) // Weighted score
            ];
        })->filter(function ($data) {
            // Only include genres that have at least some ratings
            return $data['total_ratings'] > 0 && $data['books_with_ratings'] > 0;
        })->sortByDesc('score') // Sort by weighted score
        ->take(6) // Take top 6 genres
        ->values();

        return $genresWithStats;

    } catch (\Exception $e) {
        \Log::error('Error fetching popular categories: ' . $e->getMessage());
        return collect();
    }
}
}
