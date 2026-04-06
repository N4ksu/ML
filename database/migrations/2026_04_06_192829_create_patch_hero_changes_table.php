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
        Schema::create('patch_hero_changes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patch_id')->constrained()->onDelete('cascade');
            $table->foreignId('hero_id')->constrained()->onDelete('cascade');
            $table->enum('change_type', ['buff', 'nerf', 'adjust', 'revamp']);
            $table->text('description');
            $table->decimal('impact_score', 3, 1)->default(0.0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patch_hero_changes');
    }
};
