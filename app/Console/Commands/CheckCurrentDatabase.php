<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use App\Models\Client;
use App\Services\MultiTenantService;

class CheckCurrentDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:current 
                            {--user= : Check for specific user ID}
                            {--client= : Check for specific client ID}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check which client database is currently connected';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Current Database Connection Status');
        $this->info('=====================================');
        $this->newLine();

        // Get current default connection
        $defaultConnection = Config::get('database.default');
        $this->line("Default Connection: <fg=cyan>{$defaultConnection}</>");
        $this->newLine();

        // Get connection details
        $connectionConfig = Config::get("database.connections.{$defaultConnection}");
        
        if ($connectionConfig) {
            $this->info('Connection Details:');
            $this->line("  Host: <fg=yellow>{$connectionConfig['host']}</>");
            $this->line("  Port: <fg=yellow>{$connectionConfig['port']}</>");
            $this->line("  Database: <fg=green>{$connectionConfig['database']}</>");
            $this->line("  Username: <fg=yellow>{$connectionConfig['username']}</>");
            $this->newLine();

            // Try to get actual database name from connection
            try {
                $actualDb = DB::connection($defaultConnection)->getDatabaseName();
                $this->info("✓ Connected to database: <fg=green>{$actualDb}</>");
            } catch (\Exception $e) {
                $this->error("✗ Connection failed: " . $e->getMessage());
            }
        } else {
            $this->warn("Connection '{$defaultConnection}' not found in config");
        }

        $this->newLine();
        $this->info('Session & Context:');
        
        // Check session
        if (session()->isStarted()) {
            $sessionClientId = session('current_client_id') ?? session('client_id');
            if ($sessionClientId) {
                $this->line("  Session Client ID: <fg=cyan>{$sessionClientId}</>");
                $client = Client::on('main')->find($sessionClientId);
                if ($client) {
                    $this->line("  Client Name: <fg=green>{$client->name}</>");
                    $this->line("  Client Database: <fg=green>{$client->database_name}</>");
                }
            } else {
                $this->line("  Session Client ID: <fg=yellow>Not set</>");
            }
        } else {
            $this->line("  Session: <fg=yellow>Not started (CLI mode)</>");
        }

        // Check authenticated user
        $this->newLine();
        $this->info('Authenticated User:');
        if (Auth::check()) {
            $user = Auth::user();
            $this->line("  User ID: <fg=cyan>{$user->id}</>");
            $this->line("  User Name: <fg=green>{$user->name}</>");
            $this->line("  User Email: <fg=green>{$user->email}</>");
            $this->line("  User Role: <fg=yellow>{$user->role}</>");
            
            if ($user->client_id) {
                $this->line("  User Client ID: <fg=cyan>{$user->client_id}</>");
                $client = Client::on('main')->find($user->client_id);
                if ($client) {
                    $this->line("  Client Name: <fg=green>{$client->name}</>");
                    $this->line("  Client Database: <fg=green>{$client->database_name}</>");
                    
                    // Expected connection name
                    $expectedConnection = 'client_' . $user->client_id;
                    $this->newLine();
                    $this->info('Expected Connection:');
                    $this->line("  Connection Name: <fg=cyan>{$expectedConnection}</>");
                    
                    // Check if connection exists
                    $connectionExists = Config::has("database.connections.{$expectedConnection}");
                    if ($connectionExists) {
                        $this->line("  Status: <fg=green>✓ Configured</>");
                        $expectedConfig = Config::get("database.connections.{$expectedConnection}");
                        $this->line("  Database: <fg=green>{$expectedConfig['database']}</>");
                    } else {
                        $this->line("  Status: <fg=yellow>⚠ Not configured</>");
                    }
                }
            } else {
                $this->line("  User Client ID: <fg=yellow>Not set</>");
            }
        } else {
            $this->line("  Status: <fg=yellow>Not authenticated</>");
        }

        // Check all configured client connections
        $this->newLine();
        $this->info('All Configured Client Connections:');
        $allConnections = Config::get('database.connections', []);
        $clientConnections = array_filter($allConnections, function($key) {
            return strpos($key, 'client_') === 0;
        }, ARRAY_FILTER_USE_KEY);

        if (empty($clientConnections)) {
            $this->line("  <fg=yellow>No client connections configured</>");
        } else {
            foreach ($clientConnections as $connName => $connConfig) {
                $isActive = ($connName === $defaultConnection);
                $status = $isActive ? '<fg=green>✓ ACTIVE</>' : '<fg=gray>  </>';
                $this->line("  {$status} {$connName} → {$connConfig['database']}");
            }
        }

        // Check command line options
        $userId = $this->option('user');
        $clientId = $this->option('client');

        if ($userId || $clientId) {
            $this->newLine();
            $this->info('Checking Specific Options:');
            
            if ($userId) {
                $user = \App\Models\User::on('main')->find($userId);
                if ($user) {
                    $this->line("  User ID {$userId}: {$user->name} ({$user->email})");
                    if ($user->client_id) {
                        $client = Client::on('main')->find($user->client_id);
                        if ($client) {
                            $this->line("    → Client: {$client->name} (ID: {$client->id})");
                            $this->line("    → Database: {$client->database_name}");
                        }
                    }
                } else {
                    $this->error("  User ID {$userId} not found");
                }
            }

            if ($clientId) {
                $client = Client::on('main')->find($clientId);
                if ($client) {
                    $this->line("  Client ID {$clientId}: {$client->name}");
                    $this->line("    → Database: {$client->database_name}");
                    $expectedConnection = 'client_' . $clientId;
                    $this->line("    → Connection: {$expectedConnection}");
                } else {
                    $this->error("  Client ID {$clientId} not found");
                }
            }
        }

        $this->newLine();
        return 0;
    }
}
