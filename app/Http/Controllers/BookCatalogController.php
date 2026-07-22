<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\BookCatalog;
use App\Models\CirculationModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookCatalogController extends Controller
{
    public function store(Request $request)
    {
        try {
            Log::info('=== START BOOK CATALOG STORE ===');

            // Handle image upload FIRST before validation
            $coverUrl = $request->cover_image ?? null;

            if ($request->hasFile('cover_upload')) {
                Log::info('Processing file upload...');
                $file = $request->file('cover_upload');
                $path = $file->store('book_covers', 'public');
                $coverUrl = asset('storage/' . $path);
                Log::info('File stored at: ' . $coverUrl);
            }

            Log::info('Cover URL before validation: ' . ($coverUrl ?? 'NULL'));

            $validated = $request->validate([
                // === PRIMARY IDENTIFIER ===
                'book_id' => 'required|string|unique:BookCatalog,book_id',

                // === FIXED FIELDS AS ARRAY ===
                'fixed_fields' => 'required|array',
                'fixed_fields.record_type' => 'required|string',
                'fixed_fields.bibliographic_level' => 'required|string',
                'fixed_fields.pub_country' => 'nullable|string',
                'fixed_fields.pub_date' => 'required|integer',
                'fixed_fields.language' => 'required|string',
                'fixed_fields.target_audience' => 'nullable|string',
                'fixed_fields.illustrations' => 'nullable|string',

                // === DESCRIPTIVE FIELDS AS ARRAY ===
                'descriptive_fields' => 'required|array',
                'descriptive_fields.control_number' => 'nullable|string',
                'descriptive_fields.title' => 'required|string',
                'descriptive_fields.remainder_title' => 'nullable|string',
                'descriptive_fields.statement_of_responsibility' => 'nullable|string',
                'descriptive_fields.edition' => 'nullable|string',
                'descriptive_fields.isbn' => 'nullable|string',
                'descriptive_fields.publication_info' => 'nullable|string',
                'descriptive_fields.physical_description' => 'nullable|string',
                'descriptive_fields.classification_number' => 'nullable|string',
                'descriptive_fields.language_code' => 'nullable|string',
                'descriptive_fields.content_type' => 'nullable|string',
                'descriptive_fields.media_type' => 'nullable|string',
                'descriptive_fields.carrier_type' => 'nullable|string',

                // === ACCESS POINTS AS ARRAY ===
                'access_points' => 'nullable|array',
                'access_points.main_entry' => 'nullable|string',
                'access_points.subjects' => 'nullable|array',
                'access_points.subject_added_entries' => 'nullable|array',
                'access_points.added_entries' => 'nullable|array',
                'access_points.series_title' => 'nullable|string',
                'access_points.series_statement' => 'nullable|string',

                // === NOTES AS ARRAY ===
                'notes' => 'nullable|array',
                'notes.summary' => 'nullable|string',
                'notes.general_notes' => 'nullable|string',
                'notes.bibliography_note' => 'nullable|string',
                'notes.contents_note' => 'nullable|string',

                // === HOLDINGS AS ARRAY ===
                'holdings' => 'required|array',
                'holdings.accession_number' => 'required|string|unique:BookCatalog,accession_number',
                'holdings.barcode' => 'required|string|unique:BookCatalog,barcode',
                'holdings.item_type' => 'required|string',
                'holdings.location' => 'required|string',
                'holdings.home_library' => 'required|string',
                'holdings.holding_branch' => 'required|string',
                'holdings.shelving_location' => 'required|string',
                'holdings.call_number' => 'required|string',
                'holdings.date_acquired' => 'required|date',
                'holdings.source_of_acquisition' => 'required|string',
                'holdings.cost' => 'nullable|string',
                'holdings.copies' => 'nullable|numeric',
                'holdings.collection' => 'nullable|string',
                'holdings.Borrowed_Count' => 'nullable|numeric',

                // === IMAGE FIELDS (less strict validation) ===
                'cover_upload' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
                'cover_image' => 'nullable|url'
            ]);

            // === Check if barcode already exists ===
            $existingBarcode = BookCatalog::where('holdings.barcode', $validated['holdings']['barcode'])->first();
            if ($existingBarcode) {
                // Delete uploaded file if validation fails
                if ($request->hasFile('cover_upload')) {
                    Storage::disk('public')->delete(str_replace(asset('storage/'), '', $coverUrl));
                }
                return response()->json([
                    'success' => false,
                    'message' => 'Barcode already exists in the catalog!'
                ], 422);
            }

            // === Check if accession number already exists ===
            $existingAccession = BookCatalog::where('holdings.accession_number', $validated['holdings']['accession_number'])->first();
            if ($existingAccession) {
                // Delete uploaded file if validation fails
                if ($request->hasFile('cover_upload')) {
                    Storage::disk('public')->delete(str_replace(asset('storage/'), '', $coverUrl));
                }
                return response()->json([
                    'success' => false,
                    'message' => 'Accession number already exists in the catalog!'
                ], 422);
            }

            // Ensure Borrowed_Count is initialized to 0 if not provided
                if (!isset($validated['holdings']['Borrowed_Count']) || $validated['holdings']['Borrowed_Count'] === null) {
                    $validated['holdings']['Borrowed_Count'] = 0;
                }

            Log::info('Final cover URL: ' . ($coverUrl ?? 'NULL'));

            // Create new book catalog record WITH COVER IMAGE
            $book = BookCatalog::create([
                'book_id' => $validated['book_id'],
                'fixed_fields' => $validated['fixed_fields'],
                'descriptive_fields' => $validated['descriptive_fields'],
                'access_points' => $validated['access_points'],
                'notes' => $validated['notes'],
                'holdings' => $validated['holdings'],
                'cover_image' => $coverUrl // This will NEVER be null if image was provided
            ]);

            Log::info('Book created with cover_image: ' . ($book->cover_image ?? 'NULL'));

            return response()->json([
                'success' => true,
                'message' => 'Book record added successfully!',
                'data' => $book
            ]);

        } catch (\Exception $e) {
            Log::error('Error in store method: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to add book record: ' . $e->getMessage()
            ], 500);
        }
    }


      public function getCatalogCount()
    {
        try {
            // Count all documents in the correct collection
            $count = BookCatalog::count();

            return response()->json([
                'success' => true,
                'count' => $count
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching catalog count: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch catalog count: ' . $e->getMessage()
            ], 500);
        }
    }



   public function getBorrowedAndReservedTotal()
{
    try {
        // ✅ Use your CirculationModel to count directly from MongoDB
        $borrowedCount = CirculationModel::where('status', 'checked out')->count();
        $reservedCount = CirculationModel::where('status', 'reserved')->count();

        $total = $borrowedCount + $reservedCount;

        return response()->json([
            'success' => true,
            'count' => $total,
            'borrowed' => $borrowedCount,
            'reserved' => $reservedCount,
        ]);
    } catch (\Exception $e) {
        Log::error('Error fetching Borrowed and Reserved total: ' . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'Failed to fetch total: ' . $e->getMessage(),
        ], 500);
    }
}
}
