<?php

namespace App\Helpers;

use MongoDB\Client as Mongo;

class ApiLogger
{
    public static function logRequest($route, $method, $status, $patronId = null, $responseTime = null)
    {
        try {
            $mongo = new Mongo(env('MONGO_DSN', 'mongodb://localhost:27017'));
            $db = $mongo->selectDatabase('Library360');

            $logEntry = [
                'route' => $route,
                'method' => $method,
                'status' => $status,
                'patron_id' => $patronId,
                'timestamp' => new \MongoDB\BSON\UTCDateTime(),
                'response_time' => $responseTime
            ];

            $db->ApiLogs->insertOne($logEntry);
        } catch (\Exception $e) {
            // Silently fail so logging doesn't break your app
            \Log::error('API log failed: ' . $e->getMessage());
        }
    }
}
