<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::connection('main')->table('api_integrations', function (Blueprint $table) {
            if (!Schema::connection('main')->hasColumn('api_integrations', 'client_id')) {
                $table->unsignedBigInteger('client_id')->nullable()->after('id');
                $table->index(['type', 'client_id']);
            }
        });
    }

    public function down(): void
    {
        Schema::connection('main')->table('api_integrations', function (Blueprint $table) {
            if (Schema::connection('main')->hasColumn('api_integrations', 'client_id')) {
                $table->dropIndex(['type', 'client_id']);
                $table->dropColumn('client_id');
            }
        });
    }
};
