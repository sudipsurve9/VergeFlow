<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class SetAdminPasswords extends Command
{
    protected $signature = 'vergeflow:set-admin-passwords {password : The new password for admin accounts}';

    protected $description = 'Update super admin and store admin passwords on the main database';

    public function handle(): int
    {
        $password = Hash::make($this->argument('password'));

        $emails = [
            'superadmin@vergeflow.com',
            'admin@vergeflow.com',
        ];

        foreach ($emails as $email) {
            $updated = User::on('main')->where('email', $email)->update(['password' => $password]);

            if ($updated) {
                $this->info("Updated password for {$email}");
            } else {
                $this->warn("User not found: {$email}");
            }
        }

        return self::SUCCESS;
    }
}
