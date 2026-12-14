<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * This creates the email_configuration table in COMPANY databases
     * (matching TrackMate Lite structure)
     */
    public function up(): void
    {
        // Check if table already exists
        if (Schema::hasTable('email_configuration')) {
            return;
        }

        Schema::create('email_configuration', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('status')->default(1)->comment('1=Active, 2=Inactive, 3=Deleted');
            $table->string('name')->comment('Config name: billing, operations, accounts, etc.');
            $table->string('from_name')->comment('Display name for sender');
            $table->string('email_id')->comment('SMTP username/email address');
            $table->string('password')->comment('SMTP password');
            $table->string('email_host')->comment('SMTP host: smtp.gmail.com, smtp.sendgrid.net, etc.');
            $table->string('email_port')->comment('SMTP port: 587, 465, etc.');
            $table->string('email_protocol')->comment('Encryption: tls or ssl');
            $table->datetime('created_date');
            $table->unsignedBigInteger('created_by');
            $table->datetime('modified_date');
            $table->unsignedBigInteger('modified_by');
            
            $table->index('status');
            $table->index('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('email_configuration');
    }
};
