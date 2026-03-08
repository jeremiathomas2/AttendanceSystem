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
            // Modify punch_type column to be longer
            $table->enum('punch_type', ['check_in', 'check_out', 'break_in', 'break_out', 'overtime_start', 'overtime_end'])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            // No need to reverse, just keep the current structure
        });
    }
};
