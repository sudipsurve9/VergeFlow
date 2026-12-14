<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection('main')->table('clients', function (Blueprint $table) {
            // Check if columns already exist
            if (!Schema::connection('main')->hasColumn('clients', 'mail_mailer')) {
                $table->string('mail_mailer')->nullable()->after('settings');
            }
            if (!Schema::connection('main')->hasColumn('clients', 'mail_host')) {
                $table->string('mail_host')->nullable()->after('mail_mailer');
            }
            if (!Schema::connection('main')->hasColumn('clients', 'mail_port')) {
                $table->integer('mail_port')->nullable()->after('mail_host');
            }
            if (!Schema::connection('main')->hasColumn('clients', 'mail_username')) {
                $table->string('mail_username')->nullable()->after('mail_port');
            }
            if (!Schema::connection('main')->hasColumn('clients', 'mail_password')) {
                $table->text('mail_password')->nullable()->after('mail_username');
            }
            if (!Schema::connection('main')->hasColumn('clients', 'mail_encryption')) {
                $table->string('mail_encryption')->nullable()->after('mail_password');
            }
            if (!Schema::connection('main')->hasColumn('clients', 'mail_from_address')) {
                $table->string('mail_from_address')->nullable()->after('mail_encryption');
            }
            if (!Schema::connection('main')->hasColumn('clients', 'mail_from_name')) {
                $table->string('mail_from_name')->nullable()->after('mail_from_address');
            }
            if (!Schema::connection('main')->hasColumn('clients', 'mail_service')) {
                $table->string('mail_service')->nullable()->after('mail_from_name')->comment('sendgrid, mailgun, ses, smtp');
            }
            if (!Schema::connection('main')->hasColumn('clients', 'mail_api_key')) {
                $table->text('mail_api_key')->nullable()->after('mail_service')->comment('For SendGrid, Mailgun, SES');
            }
            if (!Schema::connection('main')->hasColumn('clients', 'mail_domain')) {
                $table->string('mail_domain')->nullable()->after('mail_api_key')->comment('For Mailgun domain');
            }
            if (!Schema::connection('main')->hasColumn('clients', 'mail_enabled')) {
                $table->boolean('mail_enabled')->default(false)->after('mail_domain')->comment('Enable client-specific email');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('main')->table('clients', function (Blueprint $table) {
            $table->dropColumn([
                'mail_mailer',
                'mail_host',
                'mail_port',
                'mail_username',
                'mail_password',
                'mail_encryption',
                'mail_from_address',
                'mail_from_name',
                'mail_service',
                'mail_api_key',
                'mail_domain',
                'mail_enabled',
            ]);
        });
    }
};
