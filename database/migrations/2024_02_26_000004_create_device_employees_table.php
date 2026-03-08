<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_id')->constrained()->onDelete('cascade');
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->string('device_user_id');
            $table->timestamp('assigned_at')->default(now());
            $table->timestamps();
            
            $table->unique(['device_id', 'device_user_id']);
            $table->unique(['device_id', 'employee_id']);
            $table->index(['device_id', 'employee_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_employees');
    }
};
