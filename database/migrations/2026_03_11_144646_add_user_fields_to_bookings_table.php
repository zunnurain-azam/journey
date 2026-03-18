<?php
// database/migrations/2024_03_11_xxxxxx_add_user_fields_to_bookings_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Add user_id column if not exists
            if (!Schema::hasColumn('bookings', 'user_id')) {
                $table->foreignId('user_id')
                      ->nullable()
                      ->after('id')
                      ->constrained()
                      ->onDelete('cascade');
            }
            
            // Add status column if not exists
            if (!Schema::hasColumn('bookings', 'status')) {
                $table->string('status')
                      ->default('pending')
                      ->after('destination');
            }
            
            // Add google_event_id column if not exists
            if (!Schema::hasColumn('bookings', 'google_event_id')) {
                $table->string('google_event_id')
                      ->nullable()
                      ->after('status');
            }
        });
    }

    public function down()
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn(['user_id', 'status', 'google_event_id']);
        });
    }
};