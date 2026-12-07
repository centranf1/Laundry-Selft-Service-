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
        Schema::table('usage_sessions', function (Blueprint $table) {
            $table->unsignedInteger('duration_minutes')->default(0)->after('version');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('usage_sessions', function (Blueprint $table) {
            $table->dropColumn('duration_minutes');
        });
    }
};
