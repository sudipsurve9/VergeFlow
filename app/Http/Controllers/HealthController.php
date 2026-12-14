<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;
use App\Models\Client;

class HealthController extends Controller
{
    /**
     * Basic health check endpoint for load balancers
     */
    public function check()
    {
        try {
            DB::connection('main')->select('SELECT 1');

            if (! is_writable(storage_path())) {
                throw new \RuntimeException('Storage directory is not writable');
            }

            return response()->json([
                'status' => 'healthy',
                'timestamp' => now()->toIso8601String(),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'unhealthy',
                'error' => app()->environment('production') ? 'Service unavailable' : $e->getMessage(),
                'timestamp' => now()->toIso8601String(),
            ], 503);
        }
    }

    /**
     * Production readiness probe (ops). Does not affect load-balancer health.
     */
    public function ready()
    {
        $checks = [];
        $status = 'ready';

        try {
            DB::connection('main')->select('SELECT 1');
            $checks['database'] = 'ok';
        } catch (\Exception $e) {
            $checks['database'] = 'failed';
            $status = 'not_ready';
        }

        $checks['storage'] = is_writable(storage_path()) ? 'ok' : 'failed';
        if ($checks['storage'] !== 'ok') {
            $status = 'not_ready';
        }

        $mailer = config('mail.default');
        $checks['mail'] = ($mailer === 'log' || $mailer === 'array') ? 'needs_smtp' : 'ok';

        $checks['queue'] = config('queue.default') === 'database' ? 'ok' : 'sync_only';
        $checks['stripe'] = filled(config('services.stripe.secret')) ? 'ok' : 'needs_keys';

        return response()->json([
            'status' => $status,
            'checks' => $checks,
            'timestamp' => now()->toIso8601String(),
        ], $status === 'ready' ? 200 : 503);
    }

    /**
     * Detailed health check endpoint
     */
    public function detailed()
    {
        if (app()->environment('production')) {
            abort(404);
        }
        $health = [
            'status' => 'healthy',
            'timestamp' => now()->toIso8601String(),
            'checks' => [],
        ];

        // Database check
        try {
            DB::connection('main')->select('SELECT 1');
            $health['checks']['main_database'] = [
                'status' => 'ok',
                'response_time_ms' => $this->measureTime(function() {
                    DB::connection('main')->select('SELECT 1');
                }),
            ];
        } catch (\Exception $e) {
            $health['status'] = 'unhealthy';
            $health['checks']['main_database'] = [
                'status' => 'failed',
                'error' => $e->getMessage(),
            ];
        }

        // Redis check
        try {
            if (config('cache.default') === 'redis' || config('session.driver') === 'redis') {
                Redis::ping();
                $health['checks']['redis'] = [
                    'status' => 'ok',
                    'response_time_ms' => $this->measureTime(function() {
                        Redis::ping();
                    }),
                ];
            } else {
                $health['checks']['redis'] = [
                    'status' => 'skipped',
                    'reason' => 'Redis not configured',
                ];
            }
        } catch (\Exception $e) {
            $health['status'] = 'degraded';
            $health['checks']['redis'] = [
                'status' => 'failed',
                'error' => $e->getMessage(),
            ];
        }

        // Cache check
        try {
            $testKey = 'health_check_' . time();
            Cache::put($testKey, 'test', 10);
            $value = Cache::get($testKey);
            Cache::forget($testKey);
            
            $health['checks']['cache'] = [
                'status' => $value === 'test' ? 'ok' : 'failed',
                'driver' => config('cache.default'),
            ];
        } catch (\Exception $e) {
            $health['status'] = 'degraded';
            $health['checks']['cache'] = [
                'status' => 'failed',
                'error' => $e->getMessage(),
            ];
        }

        // Client databases check
        try {
            $clients = Client::count();
            $health['checks']['clients'] = [
                'status' => 'ok',
                'total_clients' => $clients,
            ];
        } catch (\Exception $e) {
            $health['status'] = 'degraded';
            $health['checks']['clients'] = [
                'status' => 'failed',
                'error' => $e->getMessage(),
            ];
        }

        // Disk space check
        $diskFree = disk_free_space(storage_path());
        $diskTotal = disk_total_space(storage_path());
        $diskUsedPercent = (($diskTotal - $diskFree) / $diskTotal) * 100;
        
        $health['checks']['disk'] = [
            'status' => $diskUsedPercent < 90 ? 'ok' : 'warning',
            'free_gb' => round($diskFree / 1024 / 1024 / 1024, 2),
            'total_gb' => round($diskTotal / 1024 / 1024 / 1024, 2),
            'used_percent' => round($diskUsedPercent, 2),
        ];

        if ($diskUsedPercent >= 90) {
            $health['status'] = 'degraded';
        }

        $statusCode = $health['status'] === 'healthy' ? 200 : ($health['status'] === 'degraded' ? 200 : 503);
        
        return response()->json($health, $statusCode);
    }

    /**
     * Measure execution time of a callable
     */
    private function measureTime(callable $callback): float
    {
        $start = microtime(true);
        $callback();
        $end = microtime(true);
        return round(($end - $start) * 1000, 2);
    }
}

