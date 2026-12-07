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
        Schema::table('device_commands', function (Blueprint $table) {
            $table->foreignId('usage_session_id')->nullable()->after('smart_device_id')->constrained()->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('device_commands', function (Blueprint $table) {
            $table->dropConstrainedForeignId('usage_session_id');
        });
    }
};
