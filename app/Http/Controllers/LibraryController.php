<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;

use Illuminate\Http\Request;
use MongoDB\Client as MongoClient;
use Exception;
use App\Models\User;
use App\Models\BookCatalog;
use App\Models\BookLiv;

class LibraryController extends Controller
{
    protected $db;

    public function __construct()
    {
        try {
            $this->db = (new MongoClient)->Library360;
        } catch (Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Database connection failed: ' . $e->getMessage()], 500);
        }
    }

   public function validateCheckout(Request $request)
{
    try {
        $patronId = trim($request->input('patron_id'));
        $barcode = trim($request->input('barcode'));

        if (!$patronId || !$barcode) {
            return response()->json([
                'status' => 'error',
                'message' => 'Missing Patron ID or Item Barcode.'
            ], 400);
        }

        // ✅ 1. Validate Patron
        $patron = User::where('patron_id', $patronId)->first();
        if (!$patron) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid Patron ID.'
            ], 404);
        }

        // ✅ 2. Access book_catalogs directly via MongoDB client
        $collection = $this->db->book_catalogs;
        $bookDoc = $collection->findOne(['holdings.barcode' => $barcode]);

        if (!$bookDoc) {
            return response()->json([
                'status' => 'error',
                'message' => 'Book not found for this barcode.'
            ], 404);
        }

        // ✅ 3. Convert BSON to associative array
        $book = json_decode(json_encode($bookDoc), true);
        $title = $book['descriptive_fields']['title'] ?? 'Untitled';

        // ✅ 4. Diagnose and safely extract copies (no matter structure)
        $rawCopies = data_get($book, 'holdings.copies')
                  ?? data_get($book, '0.holdings.copies')
                  ?? data_get($book, 'holdings.0.copies')
                  ?? data_get($book, 'holdings.0.0.copies')
                  ?? '0';

        $copies = (int) preg_replace('/\D+/', '', (string) $rawCopies);

        // ✅ Diagnostic log (helps confirm what MongoDB returned)
        Log::info('Book Copies Check:', [
            'barcode' => $barcode,
            'rawCopies' => $rawCopies,
            'parsedCopies' => $copies,
            'book_id' => $book['_id']['$oid'] ?? null
        ]);

        if ($copies <= 0) {
            return response()->json([
                'status' => 'error',
                'message' => "No copies available for '{$title}'. Current DB value: {$rawCopies}"
            ], 400);
        }

        // ✅ 5. SUCCESS - ONLY VALIDATE, DON'T DECREMENT COPIES
        return response()->json([
            'status' => 'success',
            'message' => "Book '{$title}' is available for checkout.",
            'book_title' => $title,
            'available_copies' => $copies // Return current copies, not decremented
        ], 200);

    } catch (\Throwable $e) {
        Log::error('Checkout Validation Error:', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'status' => 'error',
            'message' => 'Server Error: ' . $e->getMessage()
        ], 500);
    }
}


    private function extractTitleFromCatalog($bookCatalog)
    {
        $catalogArray = $bookCatalog->toArray();

        Log::info('Catalog Array Structure:', [
            'descriptive_fields' => $catalogArray['descriptive_fields'] ?? 'not found',
            'has_title' => isset($catalogArray['descriptive_fields']['title'])
        ]);

        if (isset($catalogArray['descriptive_fields']['title'])) {
            $title = $catalogArray['descriptive_fields']['title'];
            Log::info('Found title in descriptive_fields.title:', ['title' => $title]);
            return $this->cleanTitle($title);
        }

        if (is_object($bookCatalog->descriptive_fields) && isset($bookCatalog->descriptive_fields->title)) {
            $title = $bookCatalog->descriptive_fields->title;
            Log::info('Found title in object descriptive_fields->title:', ['title' => $title]);
            return $this->cleanTitle($title);
        }

        $title = data_get($catalogArray, 'descriptive_fields.title');
        if ($title) {
            Log::info('Found title with data_get:', ['title' => $title]);
            return $this->cleanTitle($title);
        }

        if (isset($catalogArray['title'])) {
            $title = $catalogArray['title'];
            Log::info('Found title in root level:', ['title' => $title]);
            return $this->cleanTitle($title);
        }

        Log::warning('No title found in catalog:', array_keys($catalogArray));
        return null;
    }

    private function cleanTitle($title)
    {
        if (is_array($title)) {
            $title = implode(' ', $title);
        }

        if (is_object($title)) {
            $title = (string) $title;
        }

        $title = trim(preg_replace('/\s+/', ' ', $title));

        Log::info('Title Cleaning:', [
            'original' => $title,
            'cleaned' => $title,
            'length' => strlen($title)
        ]);

        return $title;
    }

    private function findMatchingBookLiv($title)
    {
        Log::info('Searching book_livs for title:', ['title' => $title]);

        $bookLiv = BookLiv::where('title', $title)->first();
        if ($bookLiv) {
            Log::info('Exact match found:', ['title' => $title]);
            return $bookLiv;
        }

        $bookLiv = BookLiv::whereRaw([
            'title' => [
                '$regex' => '^' . preg_quote($title) . '$',
                '$options' => 'i'
            ]
        ])->first();

        if ($bookLiv) {
            Log::info('Case-insensitive match found:', ['title' => $title]);
            return $bookLiv;
        }

        return null;
    }

    private function findAlternativeBookLivMatch($title)
    {
        Log::info('Trying alternative search methods for:', ['title' => $title]);

        $bookLiv = BookLiv::where('title', 'like', "%{$title}%")->first();
        if ($bookLiv) {
            Log::info('Partial match found:', ['search_title' => $title, 'found_title' => $bookLiv->title]);
            return $bookLiv;
        }

        $words = explode(' ', $title);
        if (count($words) > 1) {
            $firstWord = $words[0];
            $bookLiv = BookLiv::where('title', 'like', "{$firstWord}%")->first();
            if ($bookLiv) {
                Log::info('First word match found:', ['search_word' => $firstWord, 'found_title' => $bookLiv->title]);
                return $bookLiv;
            }
        }

        $allBooks = BookLiv::all();
        Log::info('All books in book_livs:', $allBooks->toArray());

        return null;
    }





}
