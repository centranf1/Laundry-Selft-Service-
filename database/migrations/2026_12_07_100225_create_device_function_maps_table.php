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
        Schema::create('device_function_maps', function (Blueprint $table) {
            $table->id();
            $table->string('model');
            $table->string('function_code');
            $table->string('on_value', 128);
            $table->string('off_value', 128);
            $table->timestamps();
            $table->unique(['model', 'function_code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('device_function_maps');
    }
};
