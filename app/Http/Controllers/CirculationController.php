<?php


namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\CirculationModel;
use Carbon\Carbon;
use MongoDB\Operation\FindOneAndUpdate;
use Illuminate\Support\Facades\Log;
use MongoDB\Client as MongoClient;
use Exception;
use App\Models\User;
use App\Models\BookCatalog;
use App\Models\BookLiv;
use Illuminate\Support\Facades\Validator;

class CirculationController extends Controller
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
    public function confirmCheckout(Request $request)
{
    // Validate input
    $validator = Validator::make($request->all(), [
        'records' => 'required|array|min:1',
        'records.*.patron_id' => 'required|string',
        'records.*.item_barcode' => 'required|string',
        'records.*.title' => 'required|string',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'message' => 'Validation failed',
            'errors' => $validator->errors()
        ], 422);
    }

    $records = $request->input('records');

    try {
        $createdRecords = [];
        $collection = $this->db->book_catalogs; // Add MongoDB collection

        // ✅ CHECK 1: Validate patron doesn't exceed 3 book limit
        $patronId = $records[0]['patron_id'] ?? null;
        if ($patronId) {
            $currentLoansCount = CirculationModel::where('patron_id', $patronId)
                ->where('status', 'Checked Out')
                ->orWhere('return_date', null)
                ->count();

            $totalAfterCheckout = $currentLoansCount + count($records);

            if ($totalAfterCheckout > 3) {
                return response()->json([
                    'status' => 'error',
                    'message' => "Patron cannot checkout more than 3 books. Currently has {$currentLoansCount} books, trying to checkout " . count($records) . " more."
                ], 422);
            }
        }

        foreach ($records as $record) {
            $barcode = $record['item_barcode'];
            $patronId = $record['patron_id'];

            // ✅ CHECK 2: Validate patron isn't already borrowing this book
            $existingLoan = CirculationModel::where('patron_id', $patronId)
                ->where('item_barcode', $barcode)
                ->where(function($query) {
                    $query->where('status', 'Checked Out')
                          ->orWhere('return_date', null);
                })
                ->exists();

            if ($existingLoan) {
                throw new \Exception("Patron {$patronId} is already borrowing item {$barcode}.");
            }

            // ✅ 1. DECREMENT COPIES IN BOOK_CATALOGS (MOVED FROM VALIDATE)
            $bookDoc = $collection->findOne(['holdings.barcode' => $barcode]);

            if (!$bookDoc) {
                throw new \Exception("Book with barcode {$barcode} not found.");
            }

            $book = json_decode(json_encode($bookDoc), true);

            // Extract current copies
            $rawCopies = data_get($book, 'holdings.copies')
                      ?? data_get($book, '0.holdings.copies')
                      ?? data_get($book, 'holdings.0.copies')
                      ?? data_get($book, 'holdings.0.0.copies')
                      ?? '0';

            $currentCopies = (int) preg_replace('/\D+/', '', (string) $rawCopies);

            if ($currentCopies <= 0) {
                throw new \Exception("No copies available for item {$barcode}.");
            }

            // Decrement copies
            $newCopies = (string) max(0, $currentCopies - 1);

            // Update MongoDB
            $updateResult = $collection->updateOne(
                ['_id' => new \MongoDB\BSON\ObjectId($book['_id']['$oid'])],
                ['$set' => ['holdings.copies' => $newCopies]]
            );

            if ($updateResult->getModifiedCount() === 0) {
                throw new \Exception("Failed to update copies for item {$barcode}.");
            }

            // ✅ 2. Create circulation record
            $circulationRecord = CirculationModel::create([
                'patron_id'        => $record['patron_id'],
                'item_barcode'     => $record['item_barcode'],
                'title'            => $record['title'] ?? 'Untitled',
                'loan_date'        => isset($record['loan_date']) ? Carbon::parse($record['loan_date']) : now(),
                'due_date'         => isset($record['due_date']) ? Carbon::parse($record['due_date']) : Carbon::now()->addDays($record['loan_period_days'] ?? 7),
                'return_date'      => null,
                'status'           => $record['status'] ?? 'Checked Out',
                'loan_period_days' => $record['loan_period_days'] ?? 7,
                'fine_amount'      => (float)($record['fine_amount'] ?? 0),
                'fine_currency'    => $record['fine_currency'] ?? 'PHP',
            ]);

            $createdRecords[] = $circulationRecord;

            Log::info('Book copies decremented', [
                'barcode' => $barcode,
                'old_copies' => $currentCopies,
                'new_copies' => $newCopies,
                'patron_id' => $record['patron_id']
            ]);
        }

        Log::info('Checkout completed successfully', [
            'count' => count($createdRecords),
            'patron_id' => $records[0]['patron_id'] ?? 'unknown',
            'items_processed' => array_column($records, 'item_barcode')
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Checkout records saved successfully and copies updated.',
            'data' => ['count' => count($createdRecords)]
        ]);

    } catch (\Throwable $e) {
        Log::error('Checkout failed', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'records_count' => count($records)
        ]);

        return response()->json([
            'status' => 'error',
            'message' => 'Error saving records: ' . $e->getMessage()
        ], 500);
    }
}
public function checkin(Request $request)
{
    // Get input and normalize
    $itemBarcode = preg_replace('/\s+/', '', trim($request->input('item_barcode')));
    $patronId = trim($request->input('patron_id'));

    if (empty($itemBarcode)) {
        return response()->json([
            'status' => 'error',
            'message' => 'Please enter an item barcode.'
        ], 422);
    }

    // Query checked-out record exactly
    $query = CirculationModel::where('item_barcode', $itemBarcode)
                ->where('status', 'Checked Out');

    if (!empty($patronId)) {
        $query->where('patron_id', $patronId);
    }

    $record = $query->first();

    if (!$record) {
        return response()->json([
            'status' => 'error',
            'message' => 'No checked-out record found for this item.'
        ], 404);
    }

    try {
        $now = \Carbon\Carbon::now();
        $fine = 0;

        // Ensure due_date is parsed correctly
        $dueDate = \Carbon\Carbon::parse($record->due_date);

        // Fine calculation (₱5 per day overdue)
        if ($now->gt($dueDate)) {
            $daysOverdue = $dueDate->diffInDays($now);
            $fine = $daysOverdue * 5;
        }

        // Update circulation record
        $record->update([
            'status' => 'Returned',
            'return_date' => $now,
            'fine_amount' => $fine
        ]);

        $record->refresh();

        // ✅ INCREMENT BORROWED_COUNT IN BOOK CATALOG
        $bookCatalog = BookCatalog::where('holdings.barcode', $itemBarcode)->first();

        if ($bookCatalog) {
            // Get the current holdings array
            $holdings = $bookCatalog->holdings;

            // Get current Borrowed_Count or initialize to 0 if not exists
            $currentCount = $holdings['Borrowed_Count'] ?? 0;

            // Increment the count by 1
            $holdings['Borrowed_Count'] = $currentCount + 1;

            // Update the book catalog with new holdings data
            $bookCatalog->update([
                'holdings' => $holdings
            ]);

            // Optional: Log the update
            Log::info("Borrowed_Count incremented for barcode: {$itemBarcode}. New count: " . $holdings['Borrowed_Count']);
        }

        // Always show fine, even if 0
        $message = "Item '{$record->title}' successfully checked in. Fine: PHP {$record->fine_amount}.";

        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $record,
            'borrowed_count_updated' => $bookCatalog ? $holdings['Borrowed_Count'] : null
        ]);

    } catch (\Throwable $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Check-in failed: ' . $e->getMessage()
        ], 500);
    }
}





public function getCheckedOutItems()
{
    try {
        $checkedOutItems = \App\Models\CirculationModel::where('status', 'Checked Out')
            ->orderBy('loan_date', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $checkedOutItems
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to retrieve checked-out items: ' . $e->getMessage()
        ], 500);
    }
}


public function renewItem(Request $request)
{
    $patronId = trim($request->input('patron_id'));
    $itemBarcode = preg_replace('/\s+/', '', trim($request->input('item_barcode')));
    $extensionDays = (int) $request->input('extension_days', 7);

    if (!$patronId || !$itemBarcode) {
        return response()->json([
            'status' => 'error',
            'message' => 'Patron ID and item barcode are required.'
        ], 422);
    }

    $record = CirculationModel::where('item_barcode', $itemBarcode)
        ->where('patron_id', $patronId)
        ->where('status', 'Checked Out')
        ->first();

    if (!$record) {
        return response()->json([
            'status' => 'error',
            'message' => 'No checked-out record found for this item and patron.'
        ], 404);
    }

    try {
        // Handle MongoDB date format for due_date
        $currentDueDate = $record->due_date;
        if (is_array($currentDueDate) && isset($currentDueDate['$date'])) {
            $currentDueDate = \Carbon\Carbon::parse($currentDueDate['$date']);
        } else {
            $currentDueDate = \Carbon\Carbon::parse($currentDueDate);
        }

        // Calculate new due date by adding extension days
        $newDueDate = $currentDueDate->copy()->addDays($extensionDays);

        // Update the record with proper date handling
        $record->update([
            'due_date' => $newDueDate,
            'loan_period_days' => $extensionDays // Optionally update loan period
        ]);

        return response()->json([
            'status' => 'success',
            'message' => "Item '{$record->title}' successfully renewed. New due date: {$newDueDate->toDateString()}.",
            'data' => [
                'patron_id' => $record->patron_id,
                'item_barcode' => $record->item_barcode,
                'title' => $record->title,
                'old_due_date' => $currentDueDate->toDateString(),
                'new_due_date' => $newDueDate->toDateString(),
                'extension_days' => $extensionDays
            ]
        ]);
    } catch (\Throwable $e) {
        \Log::error('Renewal failed', [
            'patron_id' => $patronId,
            'item_barcode' => $itemBarcode,
            'error' => $e->getMessage()
        ]);

        return response()->json([
            'status' => 'error',
            'message' => 'Renewal failed: ' . $e->getMessage()
        ], 500);
    }
}

//RESERVATION
 public function checkEligibility(Request $request)
{
    $validator = Validator::make($request->all(), [
        'patron_id'    => 'required|string',
        'item_barcode' => 'required|string',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'message' => 'Validation failed',
            'errors' => $validator->errors()
        ], 422);
    }

    try {
        $patronId = trim($request->input('patron_id'));
        $itemBarcode = trim($request->input('item_barcode'));

        // Check Patron exists
        $patronExists = \App\Models\User::where('patron_id', $patronId)->exists();
        if (!$patronExists) {
            return response()->json([
                'status' => 'error',
                'message' => "Patron {$patronId} not found."
            ]);
        }

        // Check Item exists in book_catalogs (nested in holdings.barcode)
        $itemExists = \App\Models\BookCatalog::where('holdings.barcode', $itemBarcode)->exists();
        if (!$itemExists) {
            return response()->json([
                'status' => 'error',
                'message' => "Item {$itemBarcode} not found in catalog."
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Patron and item are valid for reservation.'
        ]);

    } catch (\Throwable $e) {
        Log::error('Eligibility check failed', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'patron_id' => $request->input('patron_id'),
            'item_barcode' => $request->input('item_barcode')
        ]);

        return response()->json([
            'status' => 'error',
            'message' => 'Server error while validating patron or item.',
            'debug' => $e->getMessage()
        ], 500);
    }
}




public function create(Request $request)
{
    try {
        $validated = $request->validate([
            'patron_id'    => 'required|string',
            'item_barcode' => 'required|string',
            'claim_date'   => 'required|date',
        ]);

        $patronExists = \App\Models\User::where('patron_id', $validated['patron_id'])->exists();
        $book = \App\Models\BookCatalog::where('holdings.barcode', $validated['item_barcode'])->first();

        if (!$patronExists || !$book) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid patron or item.'
            ]);
        }

        // ✅ FIXED: Check if the SAME patron already reserved/checked out the SAME item
        $alreadyReserved = CirculationModel::where('patron_id', $validated['patron_id'])
            ->where('item_barcode', $validated['item_barcode'])
            ->whereIn('status', ['reserved', 'on-loan', 'Checked Out'])
            ->exists();

        if ($alreadyReserved) {
            return response()->json([
                'status' => 'error',
                'message' => 'You have already reserved or checked out this item.'
            ]);
        }

        $itemTitle = $book->descriptive_fields['title'] ?? 'Unknown Title';

        // ✅ CHANGED: Set due date to 5 days from now for reservations
        $dueDate = now()->addDays(7);

        $reservation = CirculationModel::create([
            'patron_id'       => $validated['patron_id'],
            'item_barcode'    => $validated['item_barcode'],
            'title'           => $itemTitle,
            'loan_date'       => now(),
            'due_date'        => $dueDate, // 5 days from reservation date
            'return_date'     => null,
            'status'          => 'reserved',
            'loan_period_days'=> 7, // Default to 7 days (standard loan period)
            'fine_amount'     => 5,
            'fine_currency'   => 'PHP',
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        // ✅ APPLY DECREMENTATION LOGIC (similar to confirmCheckout)
        $collection = DB::getMongoDB()->selectCollection('book_catalogs');
        $bookDoc = $collection->findOne(['holdings.barcode' => $validated['item_barcode']]);

        if ($bookDoc) {
            $book = json_decode(json_encode($bookDoc), true);

            // Extract current copies using the same logic
            $rawCopies = data_get($book, 'holdings.copies')
                      ?? data_get($book, '0.holdings.copies')
                      ?? data_get($book, 'holdings.0.copies')
                      ?? data_get($book, 'holdings.0.0.copies')
                      ?? '0';

            $currentCopies = (int) preg_replace('/\D+/', '', (string) $rawCopies);

            if ($currentCopies <= 0) {
                // Rollback the reservation if no copies available
                $reservation->delete();
                return response()->json([
                    'status' => 'error',
                    'message' => 'No copies available for reservation.'
                ]);
            }

            // Decrement copies
            $newCopies = (string) max(0, $currentCopies - 1);

            // Update MongoDB
            $updateResult = $collection->updateOne(
                ['_id' => new \MongoDB\BSON\ObjectId($book['_id']['$oid'])],
                ['$set' => ['holdings.copies' => $newCopies]]
            );

            if ($updateResult->getModifiedCount() === 0) {
                // Rollback the reservation if update failed
                $reservation->delete();
                return response()->json([
                    'status' => 'error',
                    'message' => 'Failed to update book copies. Please try again.'
                ]);
            }

            Log::info('Reservation copies decremented', [
                'barcode' => $validated['item_barcode'],
                'old_copies' => $currentCopies,
                'new_copies' => $newCopies,
                'patron_id' => $validated['patron_id'],
                'reservation_id' => $reservation->id,
                'due_date' => $dueDate->toDateString()
            ]);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Reservation created successfully. Item must be claimed by ' . $dueDate->format('M j, Y') . ' (5 days from now).',
            'data'    => $reservation
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Failed to create reservation. Server error.',
            'error'   => $e->getMessage(),
        ], 500);
    }
}



    // 🟢 Place a reservation (temporary reservation)
    public function place(Request $request)
    {
        try {
            $patronId = trim($request->input('patron_id'));
            $itemBarcode = trim($request->input('item_barcode'));
            $claimDate = trim($request->input('claim_date'));

            if (empty($patronId) || empty($itemBarcode)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Patron ID and Item Barcode are required.'
                ]);
            }

            // Validate patron and item exist
            $patronExists = CirculationModel::where('patron_id', $patronId)->exists();
            $itemExists = CirculationModel::where('item_barcode', $itemBarcode)->exists();

            if (!$patronExists) {
                return response()->json(['status' => 'error', 'message' => 'Patron not found.']);
            }
            if (!$itemExists) {
                return response()->json(['status' => 'error', 'message' => 'Item not found.']);
            }

            $reservationData = [
                'patron_id' => $patronId,
                'item_barcode' => $itemBarcode,
                'claim_by_date' => $claimDate ?: now()->addDays(3)->toDateString(),
                'status' => 'pending',
                'reservation_date' => now(),
            ];

            // save to MongoDB
            $reservation = CirculationModel::create($reservationData);

            return response()->json([
                'status' => 'success',
                'message' => 'Reservation placed successfully.',
                'data' => $reservation
            ]);
        } catch (\Exception $e) {
            Log::error('Reservation placement failed: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Server error while placing reservation.'
            ]);
        }
    }

    // 🟢 Confirm reservation
   public function confirm(Request $request)
{
    try {
        $barcode = trim($request->input('item_barcode'));
        $patronId = trim($request->input('patron_id'));

        if (empty($barcode) || empty($patronId)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Missing required fields.'
            ]);
        }

        // Find the pending reservation
        $reservation = CirculationModel::where('item_barcode', $barcode)
            ->where('patron_id', $patronId)
            ->where('status', 'pending')
            ->first();

        if (!$reservation) {
            return response()->json([
                'status' => 'error',
                'message' => 'No pending reservation found.'
            ]);
        }

        // Update reservation status
        $reservation->status = 'active';
        $reservation->confirmed_at = now();
        $reservation->save();

        // Reduce the number of copies in BookCatalog
        $book = \App\Models\BookCatalog::where('holdings.barcode', $barcode)->first();

        if ($book && isset($book->holdings['copies'])) {
            $book->holdings['copies'] = max(0, (int)$book->holdings['copies'] - 1);
            $book->save();
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Reservation confirmed successfully and book copy updated.'
        ]);

    } catch (\Exception $e) {
        Log::error('Reservation confirm failed: ' . $e->getMessage());
        return response()->json([
            'status' => 'error',
            'message' => 'Server error while confirming reservation.',
            'error' => $e->getMessage()
        ]);
    }
}


    // 🟢 Claim reservation (check out item)
    public function claim(Request $request)
    {
        try {
            Log::info('🎯 CLAIM REQUEST RECEIVED:', $request->all());

            $barcode = trim($request->input('item_barcode'));
            $patronId = trim($request->input('patron_id'));

            Log::info('🔍 Searching for reservation:', [
                'barcode' => $barcode,
                'patron_id' => $patronId
            ]);

            // ✅ FIXED: Look for 'reserved' status instead of 'active'
            $reservation = CirculationModel::where('item_barcode', $barcode)
                ->where('patron_id', $patronId)
                ->where('status', 'reserved') // CHANGED from 'active' to 'reserved'
                ->first();

            if (!$reservation) {
                Log::warning('❌ Reservation not found for claim:', [
                    'barcode' => $barcode,
                    'patron_id' => $patronId,
                    'existing_reservations' => CirculationModel::where('item_barcode', $barcode)
                        ->where('patron_id', $patronId)
                        ->get()->toArray()
                ]);

                return response()->json([
                    'status' => 'error',
                    'message' => 'Reservation not found or already claimed.'
                ], 404);
            }

            Log::info('✅ Reservation found, updating status:', [
                'reservation_id' => $reservation->id,
                'current_status' => $reservation->status
            ]);

            // ✅ FIXED: Update to 'Checked Out' instead of 'claimed'
            $reservation->status = 'Checked Out';
            $reservation->claimed_at = now();
            $reservation->save();

            Log::info('🎉 Reservation claimed successfully:', [
                'reservation_id' => $reservation->id,
                'new_status' => $reservation->status
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Reservation claimed successfully and status updated to Checked Out.'
            ]);

        } catch (\Exception $e) {
            Log::error('💥 Claim failed:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Server error while claiming reservation: ' . $e->getMessage()
            ], 500);
        }
    }

    // 🟢 List all reservations
    public function list()
    {
        try {
            $reservations = CirculationModel::whereIn('status', ['pending', 'active', 'claimed'])
                ->orderBy('reservation_date', 'desc')
                ->get();

            return response()->json([
                'status' => 'success',
                'data' => $reservations
            ]);
        } catch (\Exception $e) {
            Log::error('Reservation list failed: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Server error while loading reservations.']);
        }
    }

    // 🟢 Cancel a reservation
   public function cancel(Request $request)
{
    try {
        $barcode = trim($request->input('item_barcode'));
        $patronId = trim($request->input('patron_id'));

        // Find the reservation - use 'reserved' status since that's what you use in create()
        $reservation = CirculationModel::where('item_barcode', $barcode)
            ->where('patron_id', $patronId)
            ->where('status', 'reserved') // Changed to match your create function
            ->first();

        if (!$reservation) {
            return response()->json([
                'status' => 'error',
                'message' => 'Reservation not found or already cancelled.'
            ], 404);
        }

        // ✅ INCREMENT BOOK COPIES FIRST
        $collection = DB::getMongoDB()->selectCollection('book_catalogs');
        $bookDoc = $collection->findOne(['holdings.barcode' => $barcode]);

        if ($bookDoc) {
            $book = json_decode(json_encode($bookDoc), true);

            // Extract current copies
            $rawCopies = data_get($book, 'holdings.copies')
                      ?? data_get($book, '0.holdings.copies')
                      ?? data_get($book, 'holdings.0.copies')
                      ?? data_get($book, 'holdings.0.0.copies')
                      ?? '0';

            $currentCopies = (int) preg_replace('/\D+/', '', (string) $rawCopies);

            // Increment copies
            $newCopies = (string) ($currentCopies + 1);

            // Update MongoDB
            $updateResult = $collection->updateOne(
                ['_id' => new \MongoDB\BSON\ObjectId($book['_id']['$oid'])],
                ['$set' => ['holdings.copies' => $newCopies]]
            );

            Log::info('Reservation cancelled - copies incremented', [
                'barcode' => $barcode,
                'old_copies' => $currentCopies,
                'new_copies' => $newCopies,
                'patron_id' => $patronId,
                'modified_count' => $updateResult->getModifiedCount()
            ]);
        }

        // ✅ DELETE THE RESERVATION RECORD (instead of just marking as cancelled)
        $reservation->delete();

        Log::info('Reservation deleted', [
            'barcode' => $barcode,
            'patron_id' => $patronId
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Reservation cancelled successfully and book copies restored.'
        ]);

    } catch (\Exception $e) {
        Log::error('Cancel failed: ' . $e->getMessage(), [
            'barcode' => $barcode ?? 'unknown',
            'patron_id' => $patronId ?? 'unknown',
            'error' => $e->getMessage()
        ]);

        return response()->json([
            'status' => 'error',
            'message' => 'Server error while cancelling reservation.'
        ], 500);
    }
}



    public function getReservedItems()
{
    try {
        // Get items with "reserved" status
        $reservedItems = CirculationModel::where('status', 'reserved')
            ->orderBy('loan_date', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $reservedItems
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to load reserved items: ' . $e->getMessage()
        ], 500);
    }
}

//CIRCLOGS
public function getCirculationLogs()
{
    try {
        // Get all circulation records (including reserved), ordered by most recent
        $logs = CirculationModel::orderBy('created_at', 'desc')
            ->get()
            ->map(function ($log) {
                return [
                    'id' => $log->_id,
                    'patron_id' => $log->patron_id,
                    'item_barcode' => $log->item_barcode,
                    'title' => $log->title,
                    'loan_date' => $log->loan_date,
                    'due_date' => $log->due_date,
                    'return_date' => $log->return_date,
                    'status' => $log->status,
                    'loan_period_days' => $log->loan_period_days,
                    'fine_amount' => $log->fine_amount,
                    'fine_currency' => $log->fine_currency,
                    'created_at' => $log->created_at,
                    'updated_at' => $log->updated_at,
                ];
            });

        return response()->json([
            'status' => 'success',
            'data' => $logs
        ]);

    } catch (\Exception $e) {
        Log::error('Failed to load circulation logs: ' . $e->getMessage());
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to load circulation logs: ' . $e->getMessage()
        ], 500);
    }
}



public function QuickRenew()
{
    try {
        // Get all checked out items
        $checkedOutItems = CirculationModel::where('status', 'Checked Out')
            ->orderBy('due_date', 'asc')
            ->get()
            ->map(function ($item) {
                // Handle MongoDB date format
                $dueDate = $item->due_date;
                if (is_array($dueDate) && isset($dueDate['$date'])) {
                    $dueDate = \Carbon\Carbon::parse($dueDate['$date']);
                } else {
                    $dueDate = \Carbon\Carbon::parse($dueDate);
                }

                $loanDate = $item->loan_date;
                if (is_array($loanDate) && isset($loanDate['$date'])) {
                    $loanDate = \Carbon\Carbon::parse($loanDate['$date']);
                } else {
                    $loanDate = \Carbon\Carbon::parse($loanDate);
                }

                return [
                    'patron_id' => $item->patron_id,
                    'item_barcode' => $item->item_barcode,
                    'title' => $item->title,
                    'due_date' => $dueDate->toISOString(),
                    'loan_date' => $loanDate->toISOString(),
                ];
            });

        return response()->json([
            'status' => 'success',
            'data' => $checkedOutItems
        ]);

    } catch (\Exception $e) {
        \Log::error('Failed to load checked out items: ' . $e->getMessage());
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to load checked out items: ' . $e->getMessage()
        ], 500);
    }
}

}
