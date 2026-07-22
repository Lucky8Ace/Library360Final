<?php

namespace App\Http\Controllers;

use App\Models\CirculationModel;
use Illuminate\Support\Facades\Log;
use MongoDB\BSON\UTCDateTime;
use Exception;

class SuperAdminDashController extends Controller
{
     public function getReservedStats()
    {
        try {
            // Today range
            $startOfToday = new UTCDateTime(now()->startOfDay()->timestamp * 1000);
            $endOfToday   = new UTCDateTime(now()->endOfDay()->timestamp * 1000);

            // Yesterday range
            $startOfYesterday = new UTCDateTime(now()->subDay()->startOfDay()->timestamp * 1000);
            $endOfYesterday   = new UTCDateTime(now()->subDay()->endOfDay()->timestamp * 1000);

            // Today count
            $todayReserved = CirculationModel::where('status', 'reserved')
                ->where('created_at', '>=', $startOfToday)
                ->where('created_at', '<=', $endOfToday)
                ->count();

            // Yesterday count
            $yesterdayReserved = CirculationModel::where('status', 'reserved')
                ->where('created_at', '>=', $startOfYesterday)
                ->where('created_at', '<=', $endOfYesterday)
                ->count();

            // Trend calculation
            $trendPercentage = $yesterdayReserved > 0
                ? round((($todayReserved - $yesterdayReserved) / $yesterdayReserved) * 100)
                : 0;

            $trendText = ($trendPercentage >= 0 ? '+' : '') . $trendPercentage . '% from yesterday';

            return response()->json([
                'status' => 'success',
                'reservedCount' => $todayReserved,
                'trend' => $trendText,
                'trendPercentage' => $trendPercentage
            ]);

        } catch (Exception $e) {
            Log::error('Error fetching reserved stats: '.$e->getMessage());
            return response()->json([
                'status' => 'error',
                'reservedCount' => 0,
                'trend' => 'Error loading data',
                'trendPercentage' => 0,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Borrowed/Checked Out stats (today + trend vs yesterday)
     */
    public function getBorrowedStats()
    {
        try {
            $startOfToday = new UTCDateTime(now()->startOfDay()->timestamp * 1000);
            $endOfToday   = new UTCDateTime(now()->endOfDay()->timestamp * 1000);

            $startOfYesterday = new UTCDateTime(now()->subDay()->startOfDay()->timestamp * 1000);
            $endOfYesterday   = new UTCDateTime(now()->subDay()->endOfDay()->timestamp * 1000);

            $todayBorrowed = CirculationModel::where('status', 'Checked Out')
                ->where('created_at', '>=', $startOfToday)
                ->where('created_at', '<=', $endOfToday)
                ->count();

            $yesterdayBorrowed = CirculationModel::where('status', 'Checked Out')
                ->where('created_at', '>=', $startOfYesterday)
                ->where('created_at', '<=', $endOfYesterday)
                ->count();

            $trendPercentage = $yesterdayBorrowed > 0
                ? round((($todayBorrowed - $yesterdayBorrowed) / $yesterdayBorrowed) * 100)
                : 0;

            $trendText = ($trendPercentage >= 0 ? '+' : '') . $trendPercentage . '% from yesterday';

            return response()->json([
                'status' => 'success',
                'borrowedCount' => $todayBorrowed,
                'trend' => $trendText,
                'trendPercentage' => $trendPercentage
            ]);

        } catch (Exception $e) {
            Log::error('Error fetching borrowed stats: '.$e->getMessage());
            return response()->json([
                'status' => 'error',
                'borrowedCount' => 0,
                'trend' => 'Error loading data',
                'trendPercentage' => 0,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Returned stats (today + trend vs yesterday)
     */
    public function getReturnedStats()
    {
        try {
            $startOfToday = new UTCDateTime(now()->startOfDay()->timestamp * 1000);
            $endOfToday   = new UTCDateTime(now()->endOfDay()->timestamp * 1000);

            $startOfYesterday = new UTCDateTime(now()->subDay()->startOfDay()->timestamp * 1000);
            $endOfYesterday   = new UTCDateTime(now()->subDay()->endOfDay()->timestamp * 1000);

            $todayReturned = CirculationModel::where('status', 'Returned')
                ->where('created_at', '>=', $startOfToday)
                ->where('created_at', '<=', $endOfToday)
                ->count();

            $yesterdayReturned = CirculationModel::where('status', 'Returned')
                ->where('created_at', '>=', $startOfYesterday)
                ->where('created_at', '<=', $endOfYesterday)
                ->count();

            $trendPercentage = $yesterdayReturned > 0
                ? round((($todayReturned - $yesterdayReturned) / $yesterdayReturned) * 100)
                : 0;

            $trendText = ($trendPercentage >= 0 ? '+' : '') . $trendPercentage . '% from yesterday';

            return response()->json([
                'status' => 'success',
                'returnedCount' => $todayReturned,
                'trend' => $trendText,
                'trendPercentage' => $trendPercentage
            ]);

        } catch (Exception $e) {
            Log::error('Error fetching returned stats: '.$e->getMessage());
            return response()->json([
                'status' => 'error',
                'returnedCount' => 0,
                'trend' => 'Error loading data',
                'trendPercentage' => 0,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    //ALLTIME
    public function getReservedStatsAllTime()
    {
        try {
            // Current all-time count
            $currentReserved = CirculationModel::where('status', 'reserved')->count();

            // Yesterday range for trend
            $startOfYesterday = new UTCDateTime(now()->subDay()->startOfDay()->timestamp * 1000);
            $endOfYesterday   = new UTCDateTime(now()->subDay()->endOfDay()->timestamp * 1000);

            $yesterdayReserved = CirculationModel::where('status', 'reserved')
                ->where('created_at', '>=', $startOfYesterday)
                ->where('created_at', '<=', $endOfYesterday)
                ->count();

            $trendPercentage = $yesterdayReserved > 0
                ? round((($currentReserved - $yesterdayReserved) / $yesterdayReserved) * 100)
                : 0;

            $trendText = ($trendPercentage >= 0 ? '+' : '') . $trendPercentage . '% from yesterday';

            return response()->json([
                'status' => 'success',
                'reservedCount' => $currentReserved,
                'trend' => $trendText,
                'trendPercentage' => $trendPercentage
            ]);

        } catch (Exception $e) {
            Log::error('Error fetching all-time reserved stats: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'reservedCount' => 0,
                'trend' => 'Error loading data',
                'trendPercentage' => 0,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Borrowed stats (all-time + trend vs yesterday)
     */
    public function getBorrowedStatsAllTime()
    {
        try {
            $currentBorrowed = CirculationModel::where('status', 'Checked Out')->count();

            $startOfYesterday = new UTCDateTime(now()->subDay()->startOfDay()->timestamp * 1000);
            $endOfYesterday   = new UTCDateTime(now()->subDay()->endOfDay()->timestamp * 1000);

            $yesterdayBorrowed = CirculationModel::where('status', 'Checked Out')
                ->where('created_at', '>=', $startOfYesterday)
                ->where('created_at', '<=', $endOfYesterday)
                ->count();

            $trendPercentage = $yesterdayBorrowed > 0
                ? round((($currentBorrowed - $yesterdayBorrowed) / $yesterdayBorrowed) * 100)
                : 0;

            $trendText = ($trendPercentage >= 0 ? '+' : '') . $trendPercentage . '% from yesterday';

            return response()->json([
                'status' => 'success',
                'borrowedCount' => $currentBorrowed,
                'trend' => $trendText,
                'trendPercentage' => $trendPercentage
            ]);

        } catch (Exception $e) {
            Log::error('Error fetching all-time borrowed stats: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'borrowedCount' => 0,
                'trend' => 'Error loading data',
                'trendPercentage' => 0,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Returned stats (all-time + trend vs yesterday)
     */
    public function getReturnedStatsAllTime()
    {
        try {
            $currentReturned = CirculationModel::where('status', 'Returned')->count();

            $startOfYesterday = new UTCDateTime(now()->subDay()->startOfDay()->timestamp * 1000);
            $endOfYesterday   = new UTCDateTime(now()->subDay()->endOfDay()->timestamp * 1000);

            $yesterdayReturned = CirculationModel::where('status', 'Returned')
                ->where('created_at', '>=', $startOfYesterday)
                ->where('created_at', '<=', $endOfYesterday)
                ->count();

            $trendPercentage = $yesterdayReturned > 0
                ? round((($currentReturned - $yesterdayReturned) / $yesterdayReturned) * 100)
                : 0;

            $trendText = ($trendPercentage >= 0 ? '+' : '') . $trendPercentage . '% from yesterday';

            return response()->json([
                'status' => 'success',
                'returnedCount' => $currentReturned,
                'trend' => $trendText,
                'trendPercentage' => $trendPercentage
            ]);

        } catch (Exception $e) {
            Log::error('Error fetching all-time returned stats: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'returnedCount' => 0,
                'trend' => 'Error loading data',
                'trendPercentage' => 0,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    
}
