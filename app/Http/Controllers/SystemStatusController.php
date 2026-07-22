<?php

namespace App\Http\Controllers\L360;

use App\Http\Controllers\Controller;
use MongoDB\Client as Mongo;
use Illuminate\Support\Facades\Log;

class SystemStatusController extends Controller
{
    public function checkSystemAlerts()
    {
        $mongo = new Mongo(env('MONGO_DSN', 'mongodb://localhost:27017'));
        $db = $mongo->selectDatabase('library360');
        $alerts = [];

        // 1️⃣ System Health - Database storage
        try {
            $stats = $db->command(['dbStats' => 1])->toArray()[0];
            $dbSizeMB = round($stats->dataSize / 1024 / 1024, 2);
            $storageUsed = ($stats->dataSize / $stats->storageSize) * 100;

            if ($storageUsed > 80) {
                $alerts[] = [
                    'type' => 'warning',
                    'category' => 'System Health',
                    'message' => "Database storage nearing limit (" . round($storageUsed, 1) . "% used)",
                    'created_at' => new \MongoDB\BSON\UTCDateTime()
                ];
            }
        } catch (\Exception $e) {
            $alerts[] = [
                'type' => 'critical',
                'category' => 'System Health',
                'message' => 'Database connection failure',
                'created_at' => new \MongoDB\BSON\UTCDateTime()
            ];
        }

        // 2️⃣ System Uptime - Detect recent downtime
        try {
            $serverStatus = $db->command(['serverStatus' => 1])->toArray()[0];
            $uptimeSeconds = $serverStatus['uptime'] ?? null;

            if ($uptimeSeconds !== null && $uptimeSeconds < 3600) { // server restarted in last hour
                $alerts[] = [
                    'type' => 'critical',
                    'category' => 'System Health',
                    'message' => "System was recently restarted (uptime: " . round($uptimeSeconds / 60) . " min)",
                    'created_at' => new \MongoDB\BSON\UTCDateTime()
                ];
            }
        } catch (\Exception $e) {
            $alerts[] = [
                'type' => 'critical',
                'category' => 'System Health',
                'message' => 'Unable to check system uptime',
                'created_at' => new \MongoDB\BSON\UTCDateTime()
            ];
        }

        // 3️⃣ Analytics & Performance
        $alerts[] = [
            'type' => 'critical',
            'category' => 'Analytics',
            'message' => 'Real-time analytics module not yet configured',
            'created_at' => new \MongoDB\BSON\UTCDateTime()
        ];

        // ✅ Insert all system alerts into "alerts" collection
        try {
            if (count($alerts) > 0) {
                $db->alerts->insertMany($alerts);
            }
        } catch (\Exception $e) {
            Log::error('Failed to insert alerts into MongoDB: ' . $e->getMessage());
        }

        return response()->json([
            'total' => count($alerts),
            'warnings' => count(array_filter($alerts, fn($a) => $a['type'] === 'warning')),
            'critical' => count(array_filter($alerts, fn($a) => $a['type'] === 'critical')),
            'alerts' => $alerts
        ]);
    }
}
