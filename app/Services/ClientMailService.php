<?php

namespace App\Services;

use App\Models\Client;
use App\Models\EmailConfiguration;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class ClientMailService
{
    /**
     * Configure mail settings for a specific client
     * 
     * Supports two approaches:
     * 1. TrackMate-style: email_configuration table in company database (preferred)
     * 2. VergeFlow-style: email columns in clients table (fallback)
     *
     * @param Client|null $client
     * @param int|null $emailConfigId Optional: specific email config ID (TrackMate-style)
     * @return void
     */
    public function configureForClient(?Client $client = null, ?int $emailConfigId = null)
    {
        // If no client provided, try to get from current context
        if (!$client) {
            $client = $this->getCurrentClient();
        }

        if (!$client) {
            $this->useDefaultConfig();
            return;
        }

        // Try TrackMate-style: email_configuration table in company database
        if ($emailConfigId || $this->hasEmailConfigurationTable($client)) {
            $emailConfig = $this->getEmailConfigurationFromCompanyDb($client, $emailConfigId);
            if ($emailConfig) {
                $this->applyEmailConfiguration($emailConfig);
                return;
            }
        }

        // Fallback: VergeFlow-style: email columns in clients table
        if ($client->hasCustomEmailConfig()) {
            $this->applyClientEmailConfig($client);
        } else {
            // Use default email configuration from .env
            $this->useDefaultConfig();
        }
    }

    /**
     * Check if company database has email_configuration table (TrackMate-style)
     */
    protected function hasEmailConfigurationTable(Client $client): bool
    {
        try {
            if (!$client->database_name) {
                return false;
            }

            $connectionName = 'client_' . $client->id;
            $databaseService = new \App\Services\DatabaseService();
            $databaseService->createClientConnection($client, $connectionName);

            return DB::connection($connectionName)->getSchemaBuilder()->hasTable('email_configuration');
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Get email configuration from company database (TrackMate-style)
     */
    protected function getEmailConfigurationFromCompanyDb(Client $client, ?int $emailConfigId = null): ?EmailConfiguration
    {
        try {
            if (!$client->database_name) {
                return null;
            }

            $connectionName = 'client_' . $client->id;
            $databaseService = new \App\Services\DatabaseService();
            $databaseService->createClientConnection($client, $connectionName);

            $query = EmailConfiguration::on($connectionName)->where('status', 1);

            if ($emailConfigId) {
                $query->where('id', $emailConfigId);
            } else {
                // Get first active config, or by name 'default', 'billing', etc.
                $query->orderByRaw("CASE WHEN name = 'default' THEN 1 WHEN name = 'billing' THEN 2 ELSE 3 END")
                      ->orderBy('id');
            }

            return $query->first();
        } catch (\Exception $e) {
            \Log::warning('Failed to get email configuration from company DB: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Apply email configuration from EmailConfiguration model (TrackMate-style)
     */
    protected function applyEmailConfiguration(EmailConfiguration $emailConfig): void
    {
        $smtpConfig = $emailConfig->getSmtpConfig();

        Config::set('mail.default', 'smtp');
        Config::set('mail.mailers.smtp.host', $smtpConfig['host']);
        Config::set('mail.mailers.smtp.port', $smtpConfig['port']);
        Config::set('mail.mailers.smtp.username', $smtpConfig['username']);
        Config::set('mail.mailers.smtp.password', $smtpConfig['password']);
        Config::set('mail.mailers.smtp.encryption', $smtpConfig['encryption']);
        Config::set('mail.from.address', $smtpConfig['from']['address']);
        Config::set('mail.from.name', $smtpConfig['from']['name']);
    }

    /**
     * Apply client-specific email configuration
     *
     * @param Client $client
     * @return void
     */
    protected function applyClientEmailConfig(Client $client)
    {
        $config = $client->getEmailConfig();

        // Configure SMTP settings
        Config::set('mail.default', $config['mailer']);
        Config::set('mail.mailers.smtp.host', $config['host']);
        Config::set('mail.mailers.smtp.port', $config['port']);
        Config::set('mail.mailers.smtp.username', $config['username']);
        Config::set('mail.mailers.smtp.password', $config['password']);
        Config::set('mail.mailers.smtp.encryption', $config['encryption']);
        Config::set('mail.from.address', $config['from']['address']);
        Config::set('mail.from.name', $config['from']['name']);

        // Configure service-specific settings
        if ($config['service'] === 'mailgun' && $config['api_key']) {
            Config::set('services.mailgun.domain', $config['domain']);
            Config::set('services.mailgun.secret', $config['api_key']);
        } elseif ($config['service'] === 'ses' && $config['api_key']) {
            // For SES, api_key would be AWS_ACCESS_KEY_ID
            // This would need to be handled differently
        }
    }

    /**
     * Use default email configuration from .env
     *
     * @return void
     */
    protected function useDefaultConfig()
    {
        // Reset to default - Laravel will use .env values
        Config::set('mail.default', env('MAIL_MAILER', 'smtp'));
        Config::set('mail.mailers.smtp.host', env('MAIL_HOST'));
        Config::set('mail.mailers.smtp.port', env('MAIL_PORT', 587));
        Config::set('mail.mailers.smtp.username', env('MAIL_USERNAME'));
        Config::set('mail.mailers.smtp.password', env('MAIL_PASSWORD'));
        Config::set('mail.mailers.smtp.encryption', env('MAIL_ENCRYPTION'));
        Config::set('mail.from.address', env('MAIL_FROM_ADDRESS'));
        Config::set('mail.from.name', env('MAIL_FROM_NAME'));
    }

    /**
     * Get current client from context
     *
     * @return Client|null
     */
    protected function getCurrentClient()
    {
        // Try to get client from authenticated user
        if (auth()->check() && auth()->user()->client_id) {
            return Client::find(auth()->user()->client_id);
        }

        // Try to get from session
        if (session('client_id')) {
            return Client::find(session('client_id'));
        }

        // Try to get from subdomain/domain
        $host = request()->getHost();
        $parts = explode('.', $host);
        $subdomain = count($parts) >= 3 ? $parts[0] : null;

        if ($subdomain && $subdomain !== 'www') {
            $client = Client::where('subdomain', $subdomain)->first();
            if ($client) {
                return $client;
            }
        }

        $client = Client::where('domain', $host)->first();
        if ($client) {
            return $client;
        }

        return null;
    }

    /**
     * Send email using client-specific configuration
     *
     * @param string|array $to
     * @param string $subject
     * @param string|callable $message
     * @param Client|null $client
     * @return void
     */
    public function send($to, $subject, $message, ?Client $client = null)
    {
        // Configure for client
        $this->configureForClient($client);

        // Send email
        Mail::raw($message, function ($m) use ($to, $subject) {
            if (is_array($to)) {
                $m->to($to);
            } else {
                $m->to($to);
            }
            $m->subject($subject);
        });
    }
}

