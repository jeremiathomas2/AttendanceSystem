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
        Schema::table('attendances', function (Blueprint $table) {
            // Add missing columns
            if (!Schema::hasColumn('attendances', 'device_serial')) {
                $table->string('device_serial')->nullable();
            }
            
            if (!Schema::hasColumn('attendances', 'ip_address')) {
                $table->string('ip_address')->nullable();
            }
            
            if (!Schema::hasColumn('attendances', 'is_exception')) {
                $table->boolean('is_exception')->default(false);
            }
            
            if (!Schema::hasColumn('attendances', 'exception_reason')) {
                $table->string('exception_reason')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['device_serial', 'ip_address', 'is_exception', 'exception_reason']);
        });
    }
};
