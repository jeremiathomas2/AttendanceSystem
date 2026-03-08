<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->foreignId('device_id')->nullable()->constrained()->onDelete('set null');
            $table->timestamp('punch_time');
            $table->enum('punch_type', ['check_in', 'check_out', 'break_in', 'break_out', 'overtime_start', 'overtime_end']);
            $table->enum('verification_type', ['fingerprint', 'face', 'rfid', 'password']);
            $table->string('device_ip')->nullable();
            $table->string('location')->nullable();
            $table->decimal('latitude', 8, 6)->nullable();
            $table->decimal('longitude', 9, 6)->nullable();
            $table->string('work_code')->nullable();
            $table->enum('exception_type', ['late', 'early_checkout', 'absent', 'overtime', 'holiday', 'leave'])->nullable();
            $table->boolean('processed')->default(false);
            $table->enum('sync_status', ['pending', 'synced', 'failed'])->default('pending');
            $table->timestamps();
            
            $table->index(['employee_id', 'punch_time']);
            $table->index(['device_id', 'punch_time']);
            $table->index('punch_time');
            $table->index('sync_status');
            $table->index('processed');
            $table->index(['punch_type', 'punch_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
