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
            // Add missing columns
            if (!Schema::hasColumn('devices', 'last_heartbeat')) {
                $table->timestamp('last_heartbeat')->nullable();
            }
            
            if (!Schema::hasColumn('devices', 'model')) {
                $table->string('model')->nullable();
            }
            
            if (!Schema::hasColumn('devices', 'configuration')) {
                $table->json('configuration')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            $table->dropColumn(['last_heartbeat', 'model', 'configuration']);
        });
    }
};
