<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->string('device_name');
            $table->string('device_serial')->unique();
            $table->string('device_ip')->unique();
            $table->integer('device_port')->default(4370);
            $table->enum('device_type', ['fingerprint', 'face', 'face_recognition', 'multi_biometric', 'rfid', 'rfid_only', 'mobile', 'web']);
            $table->string('firmware_version')->nullable();
            $table->enum('communication_type', ['tcp_ip', 'wifi', 'usb', 'bluetooth', '4g'])->default('tcp_ip');
            $table->string('location');
            $table->string('department')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_sync')->nullable();
            $table->enum('status', ['online', 'offline', 'maintenance', 'error'])->default('offline');
            $table->integer('max_users')->default(1000);
            $table->integer('current_users')->default(0);
            $table->integer('attendance_buffer')->default(50000);
            $table->string('device_password')->nullable();
            $table->string('encryption_key')->nullable();
            $table->timestamps();
            
            $table->index(['is_active', 'status']);
            $table->index('device_serial');
            $table->index('device_ip');
            $table->index('last_sync');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};
