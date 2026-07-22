<?php
namespace App\Http\Controllers;

use App\Models\BookLiv;
use App\Models\SearchRes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class SearchResController extends Controller
{
    public function fetchBooks(Request $request)
    {
        $search = $request->query('search');
        $page = $request->query('page');
        $perPage = $request->query('per_page', 8);

        $query = BookLiv::query();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('publisher', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // If no page parameter, return all books (for initial load)
        if (!$page) {
            $books = $query->get();

            $transformedBooks = $books->map(function ($book) {
                return [
                    'id' => $book->id,
                    'title' => $book->title,
                    'author' => $book->author,
                    'year' => $book->year,
                    'language' => $book->language,
                    'genre' => $book->genre,
                    'cover_image' => $book->cover_image,
                    'description' => $book->description,
                    'availability' => $book->availability ?? 'available',
                    'format' => $book->format,
                    'location' => $book->location,
                    'publisher' => $book->publisher,
                    'callnumber' => $book->callnumber,
                ];
            });

            return response()->json($transformedBooks);
        }

        // If page parameter exists, return paginated results
        $books = $query->paginate($perPage, ['*'], 'page', $page);

        $transformedBooks = $books->getCollection()->map(function ($book) {
            return [
                'id' => $book->id,
                'title' => $book->title,
                'author' => $book->author,
                'year' => $book->year,
                'language' => $book->language,
                'genre' => $book->genre,
                'cover_image' => $book->cover_image,
                'description' => $book->description,
                'availability' => $book->availability ?? 'available',
                'format' => $book->format,
                'location' => $book->location,
                'publisher' => $book->publisher,
                'callnumber' => $book->callnumber,
            ];
        });

        return response()->json([
            'data' => $transformedBooks,
            'total' => $books->total(),
            'per_page' => $books->perPage(),
            'current_page' => $books->currentPage(),
            'last_page' => $books->lastPage(),
        ]);
    }
}
