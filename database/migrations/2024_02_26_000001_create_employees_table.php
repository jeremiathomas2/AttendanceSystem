<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('employee_id')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('department');
            $table->string('position');
            $table->date('hire_date');
            $table->enum('status', ['active', 'inactive', 'suspended', 'terminated'])->default('active');
            $table->json('fingerprint_template')->nullable();
            $table->json('face_template')->nullable();
            $table->string('rfid_card')->nullable()->unique();
            $table->string('password')->nullable();
            $table->string('device_user_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['department', 'is_active']);
            $table->index('employee_id');
            $table->index('rfid_card');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
