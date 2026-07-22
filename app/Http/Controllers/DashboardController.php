<?php
namespace App\Http\Controllers;
use MongoDB\Client as MongoClient;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Magazine;
use Illuminate\Http\JsonResponse;
use App\Models\BookCatalog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function getUptime()
    {
        $client = new MongoClient('mongodb://127.0.0.1:27017');
        $db = $client->selectDatabase('admin');
        $status = $db->command(['serverStatus' => 1])->toArray()[0];

        $uptimeSeconds = $status['uptime'];
        $uptimeDays = floor($uptimeSeconds / 86400);
        $uptimeHours = floor(($uptimeSeconds % 86400) / 3600);
        $uptimeMinutes = floor(($uptimeSeconds % 3600) / 60);

        $formatted = "{$uptimeDays}d {$uptimeHours}h {$uptimeMinutes}m";

        return response()->json([
            'uptime_seconds' => $uptimeSeconds,
            'uptime_formatted' => $formatted,
        ]);
    }

     public function showDashboard()
    {
        try {
            $client = new MongoClient('mongodb://127.0.0.1:27017');
            $db = $client->selectDatabase('Library360');
            $users = $db->selectCollection('users');

            $now = Carbon::now();
            $sevenDaysAgo = $now->copy()->subDays(7);
            $fiveMinutesAgo = $now->copy()->subMinutes(5);

            // Active users in last 7 days
            $activeUsers = $users->countDocuments([
                'last_active' => ['$gte' => new \MongoDB\BSON\UTCDateTime($sevenDaysAgo)]
            ]);

            // Online users in last 5 minutes
            $onlineUsers = $users->countDocuments([
                'last_active' => ['$gte' => new \MongoDB\BSON\UTCDateTime($fiveMinutesAgo)]
            ]);
        } catch (\Exception $e) {
            $activeUsers = 0;
            $onlineUsers = 0;
        }

        // Pass data directly to the view
        return view('L360.Account.Provider.SuperAdminDash', compact('activeUsers', 'onlineUsers'));
    }


    public function getUserStats()
{
    try {
        $client = new \MongoDB\Client('mongodb://127.0.0.1:27017');
        $db = $client->selectDatabase('Library360');
        $users = $db->selectCollection('users');

        $now = now();
        $sevenDaysAgo = $now->copy()->subDays(7);
        $fiveMinutesAgo = $now->copy()->subMinutes(5);

        $activeUsers = $users->countDocuments([
            'last_active' => ['$gte' => new \MongoDB\BSON\UTCDateTime($sevenDaysAgo)]
        ]);

        $onlineUsers = $users->countDocuments([
            'last_active' => ['$gte' => new \MongoDB\BSON\UTCDateTime($fiveMinutesAgo)]
        ]);

        return response()->json([
            'activeUsers' => $activeUsers,
            'onlineUsers' => $onlineUsers
        ]);
    } catch (\Exception $e) {
        return response()->json(['activeUsers' => 0, 'onlineUsers' => 0]);
    }
}


public function getDatabaseStats()
{
    try {
        $client = new MongoClient('mongodb://127.0.0.1:27017');
        $db = $client->selectDatabase('Library360');
        $stats = $db->command(['dbStats' => 1])->toArray()[0];

        $dataSize = $stats['dataSize'] ?? 0;
        $storageSize = $stats['storageSize'] ?? 0;
        $indexSize = $stats['indexSize'] ?? 0;

        // Helper to format sizes nicely
        $formatSize = function ($bytes) {
            if ($bytes >= 1073741824) {
                return round($bytes / 1073741824, 2) . ' GB';
            } elseif ($bytes >= 1048576) {
                return round($bytes / 1048576, 2) . ' MB';
            } elseif ($bytes >= 1024) {
                return round($bytes / 1024, 2) . ' KB';
            } else {
                return $bytes . ' B';
            }
        };

        $utilization = $storageSize > 0 ? round(($dataSize / $storageSize) * 100, 1) : 0;

        return response()->json([
            'dataSize' => $formatSize($dataSize),
            'storageSize' => $formatSize($storageSize),
            'indexSize' => $formatSize($indexSize),
            'utilization' => $utilization,
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Failed to get database stats: ' . $e->getMessage()
        ], 500);
    }
}


public function getSystemAlerts()
{
    try {
        $client = new MongoClient('mongodb://127.0.0.1:27017');
        $db = $client->selectDatabase('Library360');
        $alertsCollection = $db->selectCollection('alerts');

        // Get recent alerts (last 7 days)
        $since = new \MongoDB\BSON\UTCDateTime((time() - 7 * 24 * 60 * 60) * 1000);
        $alerts = $alertsCollection->find(
            ['timestamp' => ['$gte' => $since]],
            ['sort' => ['timestamp' => -1]]
        )->toArray();

        // Count alerts by type
        $warningCount = 0;
        $criticalCount = 0;
        foreach ($alerts as $alert) {
            if ($alert['type'] === 'warning') $warningCount++;
            if ($alert['type'] === 'critical') $criticalCount++;
        }

        return response()->json([
            'total' => count($alerts),
            'warnings' => $warningCount,
            'critical' => $criticalCount,
            'alerts' => $alerts
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Failed to load alerts: ' . $e->getMessage()
        ], 500);
    }
}




}
