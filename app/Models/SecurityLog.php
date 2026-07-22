<?php

namespace App\Models;

use MongoDB\Laravel\Auth\User as Authenticatable;
use Jenssegers\Mongodb\Eloquent\Model;
use Carbon\Carbon;
use MongoDB\BSON\UTCDateTime;

class SecurityLog extends Authenticatable
{
    protected $connection = 'mongodb';
    protected $collection = 'SecurityLogs';

    protected $fillable = [
        'type', 'email', 'password', 'ip', 'status', 'timestamp'
    ];

    protected $dates = ['timestamp'];

    /**
     * Get high-risk users (7+ failed attempts in last $hours)
     */
    public static function getHighRiskUsers($hours = 24, $minAttempts = 7)
{
    $since = Carbon::now()->subHours($hours);

    $failedAttempts = self::where('type', 'failed_login')
        ->where('status', 'warning')
        ->where('timestamp', '>=', $since)
        ->get();

    $grouped = [];

    foreach ($failedAttempts as $attempt) {
        $email = $attempt->email;
        if (!isset($grouped[$email])) {
            $grouped[$email] = [
                'email' => $email,
                'attempt_count' => 0,
                'last_attempt' => $attempt->timestamp,
                'last_ip' => $attempt->ip ?? 'N/A',
            ];
        }

        $grouped[$email]['attempt_count']++;
        if ($attempt->timestamp > $grouped[$email]['last_attempt']) {
            $grouped[$email]['last_attempt'] = $attempt->timestamp;
            $grouped[$email]['last_ip'] = $attempt->ip ?? 'N/A';
        }
    }

    // Only emails with 7+ attempts
    $highRisk = array_filter($grouped, fn($u) => $u['attempt_count'] >= $minAttempts);

    return collect($highRisk)->map(fn($u) => [
        ...$u,
        'risk_level' => self::calculateRiskLevel($u['attempt_count'])
    ])->values();
}
    private static function calculateRiskLevel($count)
    {
        if ($count >= 15) return 'critical';
        if ($count >= 10) return 'high';
        if ($count >= 7) return 'medium';
        return 'low';
    }

    /**
     * Get stats for dashboard
     */
    public static function getSecurityStats($hours = 24, $minAttempts = 7)
    {
        $highRiskUsers = self::getHighRiskUsers($hours, $minAttempts);
        $totalFailedAttempts = $highRiskUsers->sum('attempt_count');

        $lastLog = self::orderBy('timestamp', 'desc')->first();

        return [
            'securityRisk' => $highRiskUsers->count(),
            'highRiskUsers' => $highRiskUsers,
            'lastScan' => $lastLog ? $lastLog->timestamp instanceof UTCDateTime
                ? Carbon::createFromTimestampMs($lastLog->timestamp->toDateTime()->getTimestamp())
                : $lastLog->timestamp
                : null,
            'totalFailedAttempts' => $totalFailedAttempts,
            'timeRange' => $hours
        ];
    }

    /**
     * Get all logs for modal
     */
    public static function getAllSecurityLogs($hours = 24)
{
    $since = Carbon::now()->subHours($hours);

    return self::where('timestamp', '>=', $since)
        ->where('type', 'failed_login')
        ->where('status', 'warning')
        ->orderBy('timestamp', 'desc')
        ->get();
}

}
