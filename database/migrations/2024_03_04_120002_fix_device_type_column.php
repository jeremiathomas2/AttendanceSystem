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
        Schema::table('devices', function (Blueprint $table) {
            // Modify device_type column to be longer
            $table->enum('device_type', ['fingerprint', 'face', 'face_recognition', 'multi_biometric', 'rfid', 'rfid_only', 'mobile', 'web'])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            // No need to reverse, just keep the current structure
        });
    }
};
