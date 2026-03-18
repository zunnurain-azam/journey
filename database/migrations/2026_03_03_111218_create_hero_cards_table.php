<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_cards', function (Blueprint $table) {
            $table->id();
            $table->string('title');                // e.g. "Joyful Moments"
            $table->string('subtitle');             // e.g. "Together forever"
            $table->text('description')->nullable(); // optional long desc
            $table->string('image');                // path like "hero-cards/img1.jpg"
            $table->integer('order')->default(0);   // sorting ke liye (1 to 5)
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_cards');
    }
};