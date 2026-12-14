<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

class CheckEnvironment extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'vergeflow:check-environment 
                            {--fix : Attempt to fix common issues}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check production environment configuration and security settings';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('🔍 VergeFlow Environment Check');
        $this->info('================================');
        $this->newLine();

        $issues = [];
        $warnings = [];
        $passed = [];

        // 1. Check APP_ENV
        $this->checkAppEnvironment($issues, $warnings, $passed);

        // 2. Check APP_DEBUG
        $this->checkAppDebug($issues, $warnings, $passed);

        // 3. Check APP_URL
        $this->checkAppUrl($issues, $warnings, $passed);

        // 4. Check APP_KEY
        $this->checkAppKey($issues, $warnings, $passed);

        // 5. Check Database Connection
        $this->checkDatabaseConnection($issues, $warnings, $passed);

        // 6. Check Cache Configuration
        $this->checkCacheConfiguration($issues, $warnings, $passed);

        // 7. Check Session Configuration
        $this->checkSessionConfiguration($issues, $warnings, $passed);

        // 8. Check Mail Configuration
        $this->checkMailConfiguration($issues, $warnings, $passed);

        // 9. Check File Permissions
        $this->checkFilePermissions($issues, $warnings, $passed);

        // 10. Check Security Headers
        $this->checkSecurityHeaders($issues, $warnings, $passed);

        // Display Results
        $this->displayResults($issues, $warnings, $passed);

        // Return exit code
        return count($issues) > 0 ? 1 : 0;
    }

    protected function checkAppEnvironment(&$issues, &$warnings, &$passed)
    {
        try {
            $env = config('app.env');
            if ($env === 'production') {
                $passed[] = "✅ APP_ENV is set to 'production'";
            } else {
                $warnings[] = "⚠️  APP_ENV is '{$env}' (should be 'production' in production)";
            }
        } catch (\Exception $e) {
            $warnings[] = "⚠️  Could not check APP_ENV: " . $e->getMessage();
        }
    }

    protected function checkAppDebug(&$issues, &$warnings, &$passed)
    {
        try {
            $debug = config('app.debug');
            if ($debug === false) {
                $passed[] = "✅ APP_DEBUG is false";
            } else {
                $issues[] = "❌ APP_DEBUG is true (CRITICAL: Must be false in production!)";
                if ($this->option('fix')) {
                    $this->warn('   Cannot auto-fix: Update APP_DEBUG=false in .env file');
                }
            }
        } catch (\Exception $e) {
            $warnings[] = "⚠️  Could not check APP_DEBUG: " . $e->getMessage();
        }
    }

    protected function checkAppUrl(&$issues, &$warnings, &$passed)
    {
        $url = config('app.url');
        if (empty($url) || $url === 'http://localhost') {
            $warnings[] = "⚠️  APP_URL is not set or is localhost (should be your production domain)";
        } elseif (strpos($url, 'https://') === 0) {
            $passed[] = "✅ APP_URL uses HTTPS: {$url}";
        } else {
            $warnings[] = "⚠️  APP_URL does not use HTTPS: {$url} (should use https://)";
        }
    }

    protected function checkAppKey(&$issues, &$warnings, &$passed)
    {
        try {
            $key = config('app.key');
            if (empty($key) || $key === 'base64:YOUR_PRODUCTION_APP_KEY_HERE') {
                $issues[] = "❌ APP_KEY is not set or is placeholder (CRITICAL: Generate new key!)";
                if ($this->option('fix')) {
                    try {
                        $this->call('key:generate');
                        $this->info('   ✅ Generated new APP_KEY');
                    } catch (\Exception $e) {
                        $this->warn('   Could not auto-generate key: ' . $e->getMessage());
                    }
                }
            } else {
                $passed[] = "✅ APP_KEY is set";
            }
        } catch (\Exception $e) {
            $warnings[] = "⚠️  Could not check APP_KEY: " . $e->getMessage();
        }
    }

    protected function checkDatabaseConnection(&$issues, &$warnings, &$passed)
    {
        try {
            DB::connection('main')->getPdo();
            $passed[] = "✅ Main database connection successful";
        } catch (\Exception $e) {
            $issues[] = "❌ Main database connection failed: " . $e->getMessage();
        }
    }

    protected function checkCacheConfiguration(&$issues, &$warnings, &$passed)
    {
        $driver = config('cache.default');
        if ($driver === 'redis' || $driver === 'memcached') {
            $passed[] = "✅ Cache driver is '{$driver}' (good for production)";
            
            // Test cache
            try {
                Cache::put('test_key', 'test_value', 10);
                $value = Cache::get('test_key');
                if ($value === 'test_value') {
                    $passed[] = "✅ Cache is working correctly";
                    Cache::forget('test_key');
                } else {
                    $warnings[] = "⚠️  Cache read/write test failed";
                }
            } catch (\Exception $e) {
                $warnings[] = "⚠️  Cache test failed: " . $e->getMessage();
            }
        } else {
            $warnings[] = "⚠️  Cache driver is '{$driver}' (consider using Redis for production)";
        }
    }

    protected function checkSessionConfiguration(&$issues, &$warnings, &$passed)
    {
        $driver = config('session.driver');
        if ($driver === 'redis' || $driver === 'database') {
            $passed[] = "✅ Session driver is '{$driver}' (good for production)";
        } else {
            $warnings[] = "⚠️  Session driver is '{$driver}' (consider using Redis or database)";
        }

        $secure = config('session.secure');
        if (app()->environment('production') && !$secure) {
            $warnings[] = "⚠️  SESSION_SECURE_COOKIE should be true in production";
        } elseif ($secure) {
            $passed[] = "✅ SESSION_SECURE_COOKIE is enabled";
        }
    }

    protected function checkMailConfiguration(&$issues, &$warnings, &$passed)
    {
        $mailer = config('mail.default');
        $host = config('mail.mailers.smtp.host');
        
        if ($mailer === 'smtp' && strpos($host, 'mailtrap') !== false) {
            $warnings[] = "⚠️  Mail is configured for Mailtrap (development service) - configure production email service";
        } elseif ($mailer === 'smtp' && !empty($host)) {
            $passed[] = "✅ Mail is configured (using {$mailer})";
        } elseif ($mailer === 'mailgun' || $mailer === 'ses') {
            $passed[] = "✅ Mail is configured (using {$mailer})";
        } else {
            $warnings[] = "⚠️  Mail configuration may be incomplete";
        }

        $fromAddress = config('mail.from.address');
        if (empty($fromAddress) || strpos($fromAddress, 'example.com') !== false) {
            $warnings[] = "⚠️  MAIL_FROM_ADDRESS is not set or is placeholder";
        } else {
            $passed[] = "✅ MAIL_FROM_ADDRESS is set: {$fromAddress}";
        }
    }

    protected function checkFilePermissions(&$issues, &$warnings, &$passed)
    {
        $storagePath = storage_path();
        $bootstrapCachePath = base_path('bootstrap/cache');

        if (!is_writable($storagePath)) {
            $issues[] = "❌ Storage directory is not writable: {$storagePath}";
        } else {
            $passed[] = "✅ Storage directory is writable";
        }

        if (!is_writable($bootstrapCachePath)) {
            $issues[] = "❌ Bootstrap cache directory is not writable: {$bootstrapCachePath}";
        } else {
            $passed[] = "✅ Bootstrap cache directory is writable";
        }
    }

    protected function checkSecurityHeaders(&$issues, &$warnings, &$passed)
    {
        // Check if SecurityHeaders middleware exists
        $middlewarePath = app_path('Http/Middleware/SecurityHeaders.php');
        if (file_exists($middlewarePath)) {
            $passed[] = "✅ SecurityHeaders middleware exists";
        } else {
            $warnings[] = "⚠️  SecurityHeaders middleware not found";
        }
    }

    protected function displayResults($issues, $warnings, $passed)
    {
        $this->newLine();
        
        if (count($passed) > 0) {
            $this->info('✅ Passed Checks:');
            foreach ($passed as $check) {
                $this->line("   {$check}");
            }
            $this->newLine();
        }

        if (count($warnings) > 0) {
            $this->warn('⚠️  Warnings:');
            foreach ($warnings as $warning) {
                $this->line("   {$warning}");
            }
            $this->newLine();
        }

        if (count($issues) > 0) {
            $this->error('❌ Critical Issues:');
            foreach ($issues as $issue) {
                $this->line("   {$issue}");
            }
            $this->newLine();
        }

        // Summary
        $this->info('📊 Summary:');
        $this->line("   ✅ Passed: " . count($passed));
        $this->line("   ⚠️  Warnings: " . count($warnings));
        $this->line("   ❌ Issues: " . count($issues));
        $this->newLine();

        if (count($issues) > 0) {
            $this->error('❌ Environment check FAILED - Please fix critical issues before deploying to production!');
        } elseif (count($warnings) > 0) {
            $this->warn('⚠️  Environment check passed with warnings - Review and fix warnings when possible.');
        } else {
            $this->info('✅ Environment check PASSED - All checks successful!');
        }
    }
}

