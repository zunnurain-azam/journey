<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('places', function (Blueprint $table) {
            // Rename columns
            $table->renameColumn('name', 'city');
            $table->renameColumn('location', 'country');

            // Remove level column
            $table->dropColumn('level');
        });
    }

    public function down(): void
    {
        Schema::table('places', function (Blueprint $table) {
            // Reverse: rename back
            $table->renameColumn('city', 'name');
            $table->renameColumn('country', 'location');

            // Add level back (if needed in future rollback)
            $table->enum('level', ['National', 'International'])->nullable()->after('country');
        });
    }
};