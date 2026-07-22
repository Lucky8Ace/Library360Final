<?php

namespace App\Http\Controllers;

use App\Models\Patron;
use App\Models\CirculationModel;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class PatronHistoryController extends Controller
{
    /**
     * Display the patron history page for the currently logged-in user
     */
    public function show()
    {
        // Get the currently authenticated patron
        $patron = Auth::user();

        if (!$patron) {
            abort(403, 'You must be logged in to view borrowing history');
        }

        $patronId = $patron->patron_id;
        return view('L360.Patron.PatronHis.userAct', compact('patronId'));
    }

    /**
     * Get patron history with statistics for the currently logged-in user
     */
    public function getPatronHistory(): JsonResponse
    {
        try {
            // Get the currently authenticated patron
            $patron = Auth::user();

            if (!$patron) {
                return response()->json([
                    'success' => false,
                    'error' => 'Authentication required'
                ], 401);
            }

            // Get circulation data for the current patron
            $circulationData = CirculationModel::where('patron_id', $patron->patron_id)
                ->orderBy('loan_date', 'desc')
                ->get();

            // Calculate statistics
            $totalBorrowed = $circulationData->count();
            $currentlyBorrowed = $circulationData->where('status', 'Checked Out')
                                                ->whereNull('return_date')
                                                ->count();

            // Calculate overdue items
            $overdueCount = $circulationData->filter(function ($item) {
                return $item->status === 'Checked Out' &&
                       $item->due_date &&
                       $item->due_date->isPast() &&
                       !$item->return_date;
            })->count();

            $totalFines = $circulationData->sum('fine_amount');

            return response()->json([
                'success' => true,
                'data' => [
                    'patron' => $patron,
                    'circulation' => $circulationData,
                    'statistics' => [
                        'totalBorrowed' => $totalBorrowed,
                        'currentlyBorrowed' => $currentlyBorrowed,
                        'overdueCount' => $overdueCount,
                        'totalFines' => $totalFines
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to fetch patron history',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
