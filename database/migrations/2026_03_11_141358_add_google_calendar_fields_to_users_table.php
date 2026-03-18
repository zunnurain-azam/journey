<?php
// database/migrations/2024_03_11_xxxxxx_add_google_calendar_fields_to_users_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Pehle check karo columns exist karte hain ya nahi
            if (!Schema::hasColumn('users', 'google_token')) {
                $table->json('google_token')->nullable()->after('remember_token');
            }
            
            if (!Schema::hasColumn('users', 'google_refresh_token')) {
                $table->text('google_refresh_token')->nullable()->after('google_token');
            }
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['google_token', 'google_refresh_token']);
        });
    }
};