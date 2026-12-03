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
        // Table pivot : une invention a plusieurs thèmes, un thème a plusieurs inventions
        Schema::create('invention_theme', function (Blueprint $table) {
            $table->foreignId('invention_id')->constrained()->cascadeOnDelete();
            $table->foreignId('theme_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            // Empêche d'ajouter deux fois le même thème à une invention
            $table->primary(['invention_id', 'theme_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invention_theme');
    }
};
