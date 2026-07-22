<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CirculationModel;
use App\Models\BookCatalog;
use Illuminate\Support\Facades\Log;
use MongoDB\BSON\ObjectId;
use DB;

class ReservationController extends Controller
{
 public function place(Request $request)
{
    try {
        $patronId = trim($request->input('patron_id'));
        $bookTitle = trim($request->input('book_title'));

        if (!$patronId || !$bookTitle) {
            return response()->json([
                'status' => 'error',
                'message' => 'Patron ID and Book Title are required.'
            ]);
        }

        // Find book in catalog
        $book = BookCatalog::where('descriptive_fields.title', $bookTitle)->first();
        if (!$book) {
            return response()->json([
                'status' => 'error',
                'message' => 'Book not found in catalog.'
            ]);
        }

        $copies = (int) data_get($book, 'holdings.copies', 0);
        if ($copies <= 0) {
            return response()->json([
                'status' => 'error',
                'message' => 'No copies available for reservation.'
            ]);
        }

        // Check if patron already has this reserved or on-loan
        $alreadyReserved = CirculationModel::where('patron_id', $patronId)
            ->where('item_barcode', $book->holdings['barcode'] ?? '')
            ->whereIn('status', ['reserved','on-loan'])
            ->exists();

        if ($alreadyReserved) {
            return response()->json([
                'status' => 'error',
                'message' => 'You have already reserved or checked out this item.'
            ]);
        }

        $loanDate = now();
        $dueDate = $loanDate->copy()->addDays(7);

        // Create reservation
        $reservation = CirculationModel::create([
            'patron_id'       => $patronId,
            'item_barcode'    => $book->holdings['barcode'] ?? 'N/A',
            'title'           => $bookTitle,
            'loan_date'       => $loanDate,
            'due_date'        => $dueDate,
            'return_date'     => null,
            'status'          => 'reserved',
            'loan_period_days'=> 7,
            'fine_amount'     => 5,
            'fine_currency'   => 'PHP',
            'created_at'      => $loanDate,
            'updated_at'      => $loanDate,
        ]);

        // Decrement copies properly using dot notation
        BookCatalog::where('_id', $book->_id)
            ->update(['holdings.copies' => (string) max(0, $copies - 1)]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Reservation successfully created! Claim before ' . $dueDate->format('M j, Y'),
            'data'    => $reservation
        ]);

    } catch (\Exception $e) {
        Log::error('Reservation placement failed: '.$e->getMessage());
        return response()->json([
            'status' => 'error',
            'message' => 'Server error while placing reservation.',
            'error' => $e->getMessage() // optional, for debugging
        ]);
    }
}


}
