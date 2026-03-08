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
        Schema::table('device_employees', function (Blueprint $table) {
            // Add missing is_active column
            if (!Schema::hasColumn('device_employees', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('enrollment_date');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('device_employees', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }
};
