<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use App\Models\SecurityLog;

class SecurityController extends Controller
{
    public function getSecurityStatus(): JsonResponse
    {
        try {
            $stats = SecurityLog::getSecurityStats(24, 7);

            return response()->json([
                'success' => true,
                'securityRisk' => $stats['securityRisk'],
                'lastScan' => $stats['lastScan'] ? $stats['lastScan']->format('Y-m-d H:i:s') : 'Never',
                'highRiskUsers' => $stats['highRiskUsers'],
                'totalFailedAttempts' => $stats['totalFailedAttempts'],
                'message' => $stats['securityRisk'] === 0
                    ? 'No high-risk users detected'
                    : $stats['securityRisk'].' user(s) with 7+ failed attempts',
                'timeRange' => $stats['timeRange']
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'securityRisk' => 0,
                'lastScan' => 'Error',
                'message' => 'Unable to load security status: '.$e->getMessage()
            ], 500);
        }
    }

    public function getSecurityLogs(): JsonResponse
    {
        try {
            $logs = SecurityLog::getAllSecurityLogs(24);
            return response()->json([
                'success' => true,
                'logs' => $logs,
                'count' => $logs->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'logs' => [],
                'message' => 'Unable to load security logs: '.$e->getMessage()
            ], 500);
        }
    }
}
