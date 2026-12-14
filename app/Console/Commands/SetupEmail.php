<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Client;

class SetupEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'vergeflow:setup-email 
                            {--service=sendgrid : Email service (sendgrid, mailgun, ses)}
                            {--client= : Client/Company ID to configure email for}
                            {--interactive : Interactive setup mode}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Interactive email configuration setup (global or company-wise)';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $service = $this->option('service') ?? 'sendgrid';
        $clientId = $this->option('client');
        $interactive = $this->option('interactive') ?? true;

        $this->info('📧 VergeFlow Email Configuration Setup');
        $this->info('=====================================');
        $this->newLine();

        // Determine if setting up for a specific client or globally
        $client = null;
        if ($clientId) {
            $client = Client::find($clientId);
            if (!$client) {
                $this->error("Client with ID {$clientId} not found!");
                return 1;
            }
            $this->info("Setting up email for: {$client->company_name} (ID: {$client->id})");
        } else {
            // Ask if they want to set up for a company or globally
            if ($interactive) {
                $setupType = $this->choice(
                    'What would you like to configure?',
                    ['Global (default for all companies)', 'Specific Company'],
                    0
                );

                if ($setupType === 'Specific Company') {
                    $clients = Client::all();
                    if ($clients->isEmpty()) {
                        $this->error('No companies found!');
                        return 1;
                    }

                    $clientOptions = $clients->map(function ($c) {
                        return "{$c->id} - {$c->company_name}";
                    })->toArray();

                    $selected = $this->choice('Select a company:', $clientOptions);
                    $clientId = (int) explode(' -', $selected)[0];
                    $client = Client::find($clientId);
                }
            }
        }

        $this->newLine();

        if ($service === 'sendgrid') {
            return $this->setupSendGrid($interactive, $client);
        } elseif ($service === 'mailgun') {
            return $this->setupMailgun($interactive, $client);
        } elseif ($service === 'ses') {
            return $this->setupSES($interactive, $client);
        } else {
            $this->error("Unknown service: {$service}");
            $this->info('Available services: sendgrid, mailgun, ses');
            return 1;
        }
    }

    protected function setupSendGrid($interactive, ?Client $client = null)
    {
        $this->info('🚀 Setting up SendGrid Email Service');
        $this->newLine();
        $this->line('Step 1: Create SendGrid Account');
        $this->line('   → Go to https://sendgrid.com');
        $this->line('   → Sign up for free account');
        $this->line('   → Verify your email');
        $this->newLine();

        if (!$this->confirm('Have you created and verified your SendGrid account?', false)) {
            $this->info('Please create your SendGrid account first, then run this command again.');
            return 0;
        }

        $this->line('Step 2: Create API Key');
        $this->line('   → Go to Settings → API Keys');
        $this->line('   → Click "Create API Key"');
        $this->line('   → Name: "VergeFlow Production"');
        $this->line('   → Select "Full Access" or "Mail Send"');
        $this->line('   → Copy the API key');
        $this->newLine();

        $apiKey = $this->secret('Enter your SendGrid API Key:');
        if (empty($apiKey)) {
            $this->error('API key is required!');
            return 1;
        }

        $this->newLine();
        $this->line('Step 3: Verify Sender Email');
        $this->line('   → Go to Settings → Sender Authentication');
        $this->line('   → Click "Verify a Single Sender"');
        $this->line('   → Fill in your details and verify');
        $this->newLine();

        $fromEmail = $this->ask('Enter verified sender email (e.g., noreply@yourdomain.com):');
        if (empty($fromEmail) || !filter_var($fromEmail, FILTER_VALIDATE_EMAIL)) {
            $this->error('Valid email address is required!');
            return 1;
        }

        $fromName = $this->ask('Enter sender name (default: VergeFlow):', 'VergeFlow');

        $this->newLine();
        $this->info('📝 Email Configuration:');
        $this->table(
            ['Setting', 'Value'],
            [
                ['MAIL_MAILER', 'smtp'],
                ['MAIL_HOST', 'smtp.sendgrid.net'],
                ['MAIL_PORT', '587'],
                ['MAIL_USERNAME', 'apikey'],
                ['MAIL_PASSWORD', str_repeat('*', strlen($apiKey))],
                ['MAIL_ENCRYPTION', 'tls'],
                ['MAIL_FROM_ADDRESS', $fromEmail],
                ['MAIL_FROM_NAME', $fromName],
            ]
        );

        $this->newLine();

        if ($client) {
            // Save to client
            $this->info('💾 Saving email configuration to company...');
            
            $client->update([
                'mail_enabled' => true,
                'mail_mailer' => 'smtp',
                'mail_host' => 'smtp.sendgrid.net',
                'mail_port' => 587,
                'mail_username' => 'apikey',
                'mail_password' => $apiKey,
                'mail_encryption' => 'tls',
                'mail_from_address' => $fromEmail,
                'mail_from_name' => $fromName,
                'mail_service' => 'sendgrid',
                'mail_api_key' => $apiKey,
            ]);

            $this->info("✅ Email configuration saved for {$client->company_name}!");
            $this->newLine();

            if ($this->confirm('Send a test email?', true)) {
                $testEmail = $this->ask('Enter email address to test:');
                if ($testEmail && filter_var($testEmail, FILTER_VALIDATE_EMAIL)) {
                    $this->info('Sending test email...');
                    $this->call('vergeflow:test-email', [
                        'email' => $testEmail,
                        '--client' => $client->id
                    ]);
                }
            }
        } else {
            // Global setup - show .env instructions
            $this->warn('⚠️  Add these lines to your .env file:');
            $this->newLine();
            $this->line('MAIL_MAILER=smtp');
            $this->line('MAIL_HOST=smtp.sendgrid.net');
            $this->line('MAIL_PORT=587');
            $this->line('MAIL_USERNAME=apikey');
            $this->line('MAIL_PASSWORD=' . $apiKey);
            $this->line('MAIL_ENCRYPTION=tls');
            $this->line('MAIL_FROM_ADDRESS=' . $fromEmail);
            $this->line('MAIL_FROM_NAME="' . $fromName . '"');
            $this->newLine();

            if ($this->confirm('Have you updated your .env file?', true)) {
                $this->info('Clearing config cache...');
                $this->call('config:clear');
                $this->newLine();

                $testEmail = $this->ask('Enter your email to send a test email:');
                if ($testEmail && filter_var($testEmail, FILTER_VALIDATE_EMAIL)) {
                    $this->info('Sending test email...');
                    $this->call('vergeflow:test-email', ['email' => $testEmail]);
                } else {
                    $this->warn('Invalid email, skipping test. Run: php artisan vergeflow:test-email your@email.com');
                }
            } else {
                $this->info('After updating .env, run: php artisan config:clear');
                $this->info('Then test with: php artisan vergeflow:test-email your@email.com');
            }
        }

        return 0;
    }

    protected function setupMailgun($interactive, ?Client $client = null)
    {
        $this->info('🚀 Setting up Mailgun Email Service');
        $this->newLine();
        $this->warn('Mailgun requires domain verification (24-48 hours)');
        $this->newLine();

        $domain = $this->ask('Enter your verified Mailgun domain:');
        $apiKey = $this->secret('Enter your Mailgun API Key:');
        $fromEmail = $this->ask('Enter from email address:', 'noreply@' . $domain);
        $fromName = $this->ask('Enter sender name:', 'VergeFlow');

        $this->newLine();
        $this->warn('⚠️  First install Mailgun package:');
        $this->line('composer require symfony/mailgun-mailer symfony/http-client');
        $this->newLine();
        $this->warn('⚠️  Then add these to your .env file:');
        $this->newLine();
        $this->line('MAIL_MAILER=mailgun');
        $this->line('MAILGUN_DOMAIN=' . $domain);
        $this->line('MAILGUN_SECRET=' . $apiKey);
        $this->line('MAILGUN_ENDPOINT=api.mailgun.net');
        $this->line('MAIL_FROM_ADDRESS=' . $fromEmail);
        $this->line('MAIL_FROM_NAME="' . $fromName . '"');

        return 0;
    }

    protected function setupSES($interactive, ?Client $client = null)
    {
        $this->info('🚀 Setting up AWS SES Email Service');
        $this->newLine();

        $accessKey = $this->secret('Enter AWS Access Key ID:');
        $secretKey = $this->secret('Enter AWS Secret Access Key:');
        $region = $this->ask('Enter AWS Region (default: us-east-1):', 'us-east-1');
        $fromEmail = $this->ask('Enter verified sender email:');
        $fromName = $this->ask('Enter sender name:', 'VergeFlow');

        $this->newLine();
        $this->warn('⚠️  First install AWS SDK:');
        $this->line('composer require aws/aws-sdk-php');
        $this->newLine();
        $this->warn('⚠️  Then add these to your .env file:');
        $this->newLine();
        $this->line('MAIL_MAILER=ses');
        $this->line('AWS_ACCESS_KEY_ID=' . $accessKey);
        $this->line('AWS_SECRET_ACCESS_KEY=' . $secretKey);
        $this->line('AWS_DEFAULT_REGION=' . $region);
        $this->line('MAIL_FROM_ADDRESS=' . $fromEmail);
        $this->line('MAIL_FROM_NAME="' . $fromName . '"');

        return 0;
    }
}

