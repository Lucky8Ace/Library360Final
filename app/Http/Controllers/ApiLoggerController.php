<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use MongoDB\Client as Mongo;
use Carbon\Carbon;

class ApiLoggerController extends Controller
{
    public function getApiCount()
    {
        $mongo = new Mongo(env('MONGO_DSN', 'mongodb://localhost:27017'));
        $db = $mongo->selectDatabase('Library360');

        $totalRequests = $db->ApiLogs->countDocuments();

        // Optionally, count successful vs failed
        $successCount = $db->ApiLogs->countDocuments(['status' => 200]);
        $failedCount  = $db->ApiLogs->countDocuments(['status' => ['$ne' => 200]]);

        return response()->json([
            'total_requests' => $totalRequests,
            'success' => $successCount,
            'failed' => $failedCount
        ]);
    }


     public function getTotalApiLogs()
    {
        $mongo = new Mongo(env('MONGO_DSN', 'mongodb://localhost:27017'));
        $db = $mongo->selectDatabase('Library360');

        $count = $db->ApiLogs->countDocuments();

        return response()->json([
            'count' => $count
        ]);
    }


    public function getAuditLogs()
{
    $mongo = new Mongo(env('MONGO_DSN', 'mongodb://localhost:27017'));
    $db = $mongo->selectDatabase('Library360');

    // Fetch latest 50 logs (sorted by timestamp desc)
    $logs = $db->ApiLogs
        ->find(
            [],
            [
                'sort' => ['timestamp' => -1],
                'limit' => 50
            ]
        )
        ->toArray();

    // Convert BSON objects to simple arrays + format timestamp
    $formatted = array_map(function ($log) {
        return [
            'id'        => (string)$log->_id,
            'type'      => $log->type ?? '',
            'email'     => $log->email ?? '',
            'ip'        => $log->ip ?? '',
            'route'     => $log->route ?? '',
            'method'    => $log->method ?? '',
            'status'    => $log->status ?? '',
            'timestamp' => isset($log->timestamp) ? $log->timestamp->toDateTime()->format('Y-m-d H:i:s') : null,
        ];
    }, $logs);

    return response()->json($formatted);
}


}
