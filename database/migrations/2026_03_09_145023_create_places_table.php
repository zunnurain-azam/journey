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
    Schema::create('places', function (Blueprint $table) {
        $table->id();
        $table->string('name');                  // e.g., "Murree", "Paris"
        $table->string('location');              // e.g., "Pakistan", "France"
        $table->enum('level', ['National', 'International']); // National / International
        $table->text('description')->nullable();
        $table->string('image')->nullable();     // featured image
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('places');
    }
};
