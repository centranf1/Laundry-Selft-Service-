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
        Schema::create('smart_devices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('smart_connection_id')->constrained()->restrictOnDelete();
            $table->foreignId('machine_id')->unique()->constrained()->restrictOnDelete();
            $table->string('device_id');
            $table->string('model')->nullable();
            $table->string('connectivity_status', 16)->default('offline');
            $table->string('power_status', 16)->default('off');
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();
            $table->unique(['smart_connection_id', 'device_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('smart_devices');
    }
};
