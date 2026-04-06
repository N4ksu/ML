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
        Schema::create('hero_synergies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hero_id')->constrained('heroes')->onDelete('cascade');
            $table->foreignId('synergy_hero_id')->constrained('heroes')->onDelete('cascade');
            $table->integer('score')->default(1); // 1-5 strength
            $table->text('reason')->nullable();
            $table->timestamps();

            $table->unique(['hero_id', 'synergy_hero_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hero_synergies');
    }
};
