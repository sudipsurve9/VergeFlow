<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use App\Models\Client;
use Exception;

class DatabaseService
{
    /**
     * Create a new database for a client
     * Follows trackmate_lite pattern: vergeflow_company_{id}
     */
    public function createClientDatabase(Client $client): bool
    {
        try {
            // Client must be saved first to have an ID
            if (!$client->id) {
                throw new Exception('Client must be saved before creating database. ID is required.');
            }
            
            // If client already has a database, skip creation
            if ($client->database_name) {
                Log::info("Client {$client->name} already has database: {$client->database_name}");
                return true;
            }
            
            // Generate database name following trackmate_lite pattern: vergeflow_company_{id}
            $databaseName = $this->generateDatabaseName($client);
            
            // Create the database
            $this->createDatabase($databaseName);
            
            // Run migrations on the new database
            $this->runMigrationsOnDatabase($databaseName);
            
            // Update client with database name
            $client->update(['database_name' => $databaseName]);
            
            Log::info("Successfully created database {$databaseName} for client {$client->name} (ID: {$client->id})");
            return true;
        } catch (Exception $e) {
            Log::error('Failed to create client database: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Generate database name for client
     * Follows trackmate_lite pattern: vergeflow_company_{id}
     * 
     * Pattern matches trackmate_lite:
     * - Main DB: trackmate_lite → vergeflow_main
     * - Client DBs: trackmate_company_1 → vergeflow_company_1
     */
    private function generateDatabaseName(Client $client): string
    {
        // Use trackmate_lite pattern: vergeflow_company_{id}
        // This ensures consistent naming like trackmate_company_1, trackmate_company_2, etc.
        // Note: Client must be saved first to have an ID
        if ($client->id) {
            return "vergeflow_company_" . $client->id;
        }
        
        // This should not happen if client is saved before calling this method
        throw new Exception('Client must be saved before generating database name. Client ID is required.');
    }
    
    /**
     * Create database
     */
    private function createDatabase(string $databaseName): void
    {
        // Prefer MAIN_DB_* or CLIENT_DB_* credentials, fallback to mysql connection
        $mysqlConfig = config('database.connections.mysql', []);
        $host = env('CLIENT_DB_HOST', env('MAIN_DB_HOST', $mysqlConfig['host'] ?? env('DB_HOST', '127.0.0.1')));
        $port = env('CLIENT_DB_PORT', env('MAIN_DB_PORT', $mysqlConfig['port'] ?? env('DB_PORT', '3306')));
        $user = env('CLIENT_DB_USERNAME', env('MAIN_DB_USERNAME', $mysqlConfig['username'] ?? env('DB_USERNAME', 'root')));
        $pass = env('CLIENT_DB_PASSWORD', env('MAIN_DB_PASSWORD', $mysqlConfig['password'] ?? env('DB_PASSWORD', '')));
        
        try {
            // Use direct PDO connection for database creation
            $pdo = new \PDO(
                "mysql:host={$host};port={$port}",
                $user,
                $pass
            );
            
            // Create database
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$databaseName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            Log::info("Database created successfully: {$databaseName}");
            
        } catch (\Exception $e) {
            Log::error("Failed to create database {$databaseName}: " . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Run migrations on specific database
     */
    private function runMigrationsOnDatabase(string $databaseName): void
    {
        // Build a base connection preferring MAIN_DB_* / CLIENT_DB_* envs
        $base = config('database.connections.mysql', []);
        
        // Ensure we have a valid base config
        if (empty($base)) {
            $base = [
                'driver' => 'mysql',
                'charset' => 'utf8mb4',
                'collation' => 'utf8mb4_unicode_ci',
                'prefix' => '',
                'strict' => true,
                'engine' => null,
            ];
        }
        
        $base['host'] = env('CLIENT_DB_HOST', env('MAIN_DB_HOST', $base['host'] ?? env('DB_HOST', '127.0.0.1')));
        $base['port'] = env('CLIENT_DB_PORT', env('MAIN_DB_PORT', $base['port'] ?? env('DB_PORT', '3306')));
        $base['username'] = env('CLIENT_DB_USERNAME', env('MAIN_DB_USERNAME', $base['username'] ?? env('DB_USERNAME', 'root')));
        $base['password'] = env('CLIENT_DB_PASSWORD', env('MAIN_DB_PASSWORD', $base['password'] ?? env('DB_PASSWORD', '')));
        
        // Create temporary connection for the new database
        $clientConnection = array_merge($base, ['database' => $databaseName]);
        
        DB::purge('client_temp');
        config(['database.connections.client_temp' => $clientConnection]);
        
        try {
            // Run migrations
            Artisan::call('migrate', [
                '--database' => 'client_temp',
                '--force' => true,
                '--quiet' => true
            ]);
            
            Log::info("Migrations completed for database: {$databaseName}");
        } catch (Exception $e) {
            Log::error("Failed to run migrations on database {$databaseName}: " . $e->getMessage());
            // Don't throw the exception, just log it
        } finally {
            DB::purge('client_temp');
        }
    }
    
    /**
     * Get client database connection
     */
    public function getClientConnection(Client $client): string
    {
        if (!$client->database_name) {
            throw new Exception('Client database not found');
        }
        
        $connectionName = 'client_' . $client->id;
        
        if (!config("database.connections.{$connectionName}")) {
            $this->createClientConnection($client, $connectionName);
        }
        
        return $connectionName;
    }
    
    /**
     * Create client database connection
     */
    public function createClientConnection(Client $client, string $connectionName): void
    {
        // Build a base connection preferring MAIN_DB_* / CLIENT_DB_* envs
        $base = config('database.connections.mysql', []);
        
        // Ensure we have a valid base config
        if (empty($base)) {
            $base = [
                'driver' => 'mysql',
                'charset' => 'utf8mb4',
                'collation' => 'utf8mb4_unicode_ci',
                'prefix' => '',
                'strict' => true,
                'engine' => null,
            ];
        }
        
        // Get connection details with fallbacks
        $host = env('CLIENT_DB_HOST', env('MAIN_DB_HOST', $base['host'] ?? env('DB_HOST', '127.0.0.1')));
        $port = env('CLIENT_DB_PORT', env('MAIN_DB_PORT', $base['port'] ?? env('DB_PORT', '3306')));
        $username = env('CLIENT_DB_USERNAME', env('MAIN_DB_USERNAME', $base['username'] ?? env('DB_USERNAME', 'root')));
        $password = env('CLIENT_DB_PASSWORD', env('MAIN_DB_PASSWORD', $base['password'] ?? env('DB_PASSWORD', '')));
        
        $clientConnection = array_merge($base, [
            'host' => $host,
            'port' => $port,
            'username' => $username,
            'password' => $password,
            'database' => $client->database_name
        ]);
        
        config(["database.connections.{$connectionName}" => $clientConnection]);
    }
    
    /**
     * Migrate existing data to separate databases
     */
    public function migrateExistingData(): void
    {
        $clients = Client::all();
        
        foreach ($clients as $client) {
            if (!$client->database_name) {
                $this->createClientDatabase($client);
            }
        }
    }
    
    /**
     * Create Vault64 as first client with all existing data
     * Uses trackmate_lite pattern: vergeflow_company_1
     */
    public function createVault64Client(): Client
    {
        // Create Vault64 client (save first to get ID)
        $vault64Client = Client::create([
            'name' => 'Vault64',
            'company_name' => 'Vault64 Original Store',
            'contact_email' => 'admin@vault64.vergeflow.com',
            'contact_phone' => '+1-555-0000',
            'subdomain' => 'vault64',
            'theme' => 'modern',
            'primary_color' => '#007bff',
            'secondary_color' => '#6c757d',
            'is_active' => true,
            // database_name will be set automatically: vergeflow_company_1
        ]);
        
        // Create database for Vault64 (will use vergeflow_company_{id} pattern)
        $this->createClientDatabase($vault64Client);
        
        return $vault64Client;
    }
} 