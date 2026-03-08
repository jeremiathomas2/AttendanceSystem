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
            // Add missing enrollment_date column
            if (!Schema::hasColumn('device_employees', 'enrollment_date')) {
                $table->timestamp('enrollment_date')->nullable()->after('device_user_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('device_employees', function (Blueprint $table) {
            $table->dropColumn('enrollment_date');
        });
    }
};
