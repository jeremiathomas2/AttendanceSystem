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
        Schema::table('employees', function (Blueprint $table) {
            // Add missing columns
            if (!Schema::hasColumn('employees', 'salary')) {
                $table->decimal('salary', 10, 2)->nullable();
            }
            
            if (!Schema::hasColumn('employees', 'employment_status')) {
                $table->enum('employment_status', ['active', 'terminated', 'suspended', 'on_leave'])->default('active');
            }
            
            if (!Schema::hasColumn('employees', 'work_schedule')) {
                $table->enum('work_schedule', ['regular', 'flexible', 'shift'])->default('regular');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn(['salary', 'employment_status', 'work_schedule']);
        });
    }
};
