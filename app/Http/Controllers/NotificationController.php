<?php

namespace App\Http\Controllers;

use App\Models\CirculationModel;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class NotificationController extends Controller
{
    /**
     * Get all notifications for the currently logged-in user
     */
    public function getNotifications(Request $request): JsonResponse
    {
        try {
            // Get patron_id from currently authenticated user
            $patronId = auth()->check() ? auth()->user()->patron_id : null;

            if (!$patronId) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated or patron_id not found',
                    'notifications' => [],
                    'count' => 0
                ]);
            }

            $currentDate = Carbon::now();

            // Debug logging
            Log::info('Notifications for authenticated user', [
                'user_id' => auth()->id(),
                'patron_id' => $patronId,
                'current_date' => $currentDate->toDateTimeString()
            ]);

            // Get overdue books (due date is BEFORE current time)
            $overdue = CirculationModel::where('patron_id', $patronId)
                                ->where('status', 'Checked Out')
                                ->where('due_date', '<', $currentDate)
                                ->get()
                                ->map(function ($circulation) use ($currentDate) {
                                    // FLAT integer days overdue (no decimals)
                                    $daysOverdue = (int) $currentDate->diffInDays($circulation->due_date);
                                    // FLAT penalty (₱5 per day, no decimals)
                                    $penalty = $daysOverdue * 5;

                                    return [
                                        'type' => 'overdue',
                                        'title' => 'Late Return Warning',
                                        'book_title' => $circulation->title,
                                        'days_overdue' => $daysOverdue, // FLAT integer
                                        'penalty' => $penalty, // FLAT integer
                                        'currency' => $circulation->fine_currency ?? 'PHP',
                                        'due_date' => $circulation->due_date->format('M j, Y'),
                                        'style' => 'border-left-color: #dc3545;'
                                    ];
                                });

            // Get books due soon (within next 2 days)
            $dueSoon = CirculationModel::where('patron_id', $patronId)
                                ->where('status', 'Checked Out')
                                ->where('due_date', '>=', $currentDate)
                                ->where('due_date', '<=', $currentDate->copy()->addDays(2))
                                ->get()
                                ->map(function ($circulation) use ($currentDate) {
                                    // FLAT integer days until due (no decimals)
                                    $daysUntilDue = (int) $currentDate->diffInDays($circulation->due_date);

                                    return [
                                        'type' => 'due_soon',
                                        'title' => $daysUntilDue === 1 ? 'Return Reminder' : 'Due Soon',
                                        'book_title' => $circulation->title,
                                        'days_until_due' => $daysUntilDue, // FLAT integer
                                        'due_date' => $circulation->due_date->format('M j, Y'),
                                        'style' => $daysUntilDue === 1 ? 'border-left-color: #ffc107;' : ''
                                    ];
                                });

            $notifications = $overdue->merge($dueSoon);

            return response()->json([
                'success' => true,
                'notifications' => $notifications,
                'count' => $notifications->count(),
                'debug_info' => [
                    'patron_id' => $patronId,
                    'current_server_time' => $currentDate->toDateTimeString(),
                    'overdue_books_found' => $overdue->count(),
                    'due_soon_books_found' => $dueSoon->count()
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Notification Error', [
                'error' => $e->getMessage(),
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch notifications',
                'error' => $e->getMessage(),
                'notifications' => [],
                'count' => 0
            ], 500);
        }
    }

    /**
     * Get notification count for the currently logged-in user
     */
    public function getNotificationCount(Request $request): JsonResponse
    {
        try {
            // Get patron_id from currently authenticated user
            $patronId = auth()->check() ? auth()->user()->patron_id : null;

            if (!$patronId) {
                return response()->json([
                    'success' => true,
                    'count' => 0
                ]);
            }

            $currentDate = Carbon::now();

            $count = CirculationModel::where('patron_id', $patronId)
                              ->where('status', 'Checked Out')
                              ->where(function ($query) use ($currentDate) {
                                  $query->where('due_date', '<', $currentDate) // Overdue
                                        ->orWhere('due_date', '<=', $currentDate->copy()->addDays(2)); // Due soon
                              })
                              ->count();

            return response()->json([
                'success' => true,
                'count' => $count
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'count' => 0
            ]);
        }
    }
}
