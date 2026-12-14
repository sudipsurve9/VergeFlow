<?php

namespace App\Console\Commands;

use App\Models\Client;
use App\Services\MultiTenantService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class BootstrapDefaultStore extends Command
{
    protected $signature = 'vergeflow:bootstrap-default-store {--force : Recreate client record if needed}';

    protected $description = 'Create the default client, tenant database, and run client migrations';

    public function handle(MultiTenantService $multiTenantService): int
    {
        $clientId = (int) env('DEFAULT_CLIENT_ID', 1);
        $databaseName = 'vergeflow_client_' . $clientId;

        $this->info("Bootstrapping default store (client {$clientId}, database {$databaseName})");

        $multiTenantService->switchToMainDatabase();

        $client = Client::on('main')->find($clientId);
        if (!$client) {
            $client = new Client();
            $client->id = $clientId;
            $client->name = 'VergeFlow Store';
            $client->company_name = 'VergeFlow';
            $client->contact_email = 'admin@vergeflow.com';
            $client->contact_phone = '+1-555-0000';
            $client->subdomain = 'store';
            $client->theme = 'modern';
            $client->primary_color = '#007bff';
            $client->secondary_color = '#6c757d';
            $client->is_active = true;
            $client->status = 'active';
            $client->database_name = $databaseName;
            $client->save();
            $this->info("Created client record #{$client->id}");
        } else {
            if (empty($client->database_name)) {
                $client->update(['database_name' => $databaseName]);
            } else {
                $databaseName = $client->database_name;
            }
            $this->info("Using existing client: {$client->name}");
        }

        DB::connection('main')->statement(
            "CREATE DATABASE IF NOT EXISTS `{$databaseName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
        );
        $this->info("Database {$databaseName} is ready");

        $multiTenantService->setClientDatabaseConnection($client->id, $databaseName);
        $connectionName = $multiTenantService->getClientConnection($client->id);

        $this->info("Running migrations on {$connectionName}...");
        Artisan::call('migrate', [
            '--database' => $connectionName,
            '--force' => true,
        ]);
        $this->output->write(Artisan::output());

        $this->info('Default store bootstrap complete.');
        return self::SUCCESS;
    }
}
