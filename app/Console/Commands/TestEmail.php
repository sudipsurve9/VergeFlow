<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Models\Client;
use App\Services\ClientMailService;

class TestEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'vergeflow:test-email 
                            {email : The email address to send test email to}
                            {--client= : Client/Company ID to use for email configuration}
                            {--service= : Email service to test (smtp, mailgun, ses)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test email configuration by sending a test email';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $email = $this->argument('email');
        $service = $this->option('service') ?? config('mail.default');

        $this->info('📧 Testing Email Configuration');
        $this->info('================================');
        $this->newLine();

        // Validate email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error("❌ Invalid email address: {$email}");
            return 1;
        }

        // Display current configuration
        $this->info('Current Email Configuration:');
        $this->line("   Mailer: " . config('mail.default'));
        $this->line("   Host: " . config('mail.mailers.smtp.host'));
        $this->line("   Port: " . config('mail.mailers.smtp.port'));
        $this->line("   From: " . config('mail.from.address') . ' (' . config('mail.from.name') . ')');
        $this->newLine();

        // Confirm before sending
        if (!$this->confirm("Send test email to {$email}?", true)) {
            $this->info('Cancelled.');
            return 0;
        }

        try {
            // Check if testing for specific client
            $client = null;
            if ($this->option('client')) {
                $client = Client::find($this->option('client'));
                if ($client) {
                    $this->info("Using email configuration for: {$client->company_name}");
                    $mailService = new ClientMailService();
                    $mailService->configureForClient($client);
                }
            }

            $this->info("Sending test email to {$email}...");

            Mail::raw("This is a test email from VergeFlow.\n\nIf you receive this, your email configuration is working correctly!\n\nSent at: " . now()->toDateTimeString() . ($client ? "\n\nCompany: {$client->company_name}" : ''), function($message) use ($email, $client) {
                $message->to($email)
                        ->subject('VergeFlow Email Test - ' . now()->format('Y-m-d H:i:s') . ($client ? " ({$client->company_name})" : ''));
            });

            $this->newLine();
            $this->info('✅ Test email sent successfully!');
            $this->info("   Please check {$email} (including spam folder)");
            $this->newLine();
            $this->comment('💡 If email is not received:');
            $this->line('   1. Check spam/junk folder');
            $this->line('   2. Verify email service credentials');
            $this->line('   3. Check email service status page');
            $this->line('   4. Review logs: storage/logs/laravel.log');

            return 0;
        } catch (\Exception $e) {
            $this->newLine();
            $this->error('❌ Failed to send test email!');
            $this->error("   Error: " . $e->getMessage());
            $this->newLine();
            $this->comment('💡 Troubleshooting:');
            $this->line('   1. Check MAIL_* settings in .env file');
            $this->line('   2. Verify SMTP credentials are correct');
            $this->line('   3. Check firewall/network settings');
            $this->line('   4. Review EMAIL_CONFIGURATION_GUIDE.md');
            $this->line('   5. Check logs: storage/logs/laravel.log');
            $this->newLine();

            return 1;
        }
    }
}

