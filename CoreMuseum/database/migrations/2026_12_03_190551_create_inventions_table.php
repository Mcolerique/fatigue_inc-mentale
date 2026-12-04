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
        Schema::create('inventions', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->text('nom_invention');
            $table->date('date_invention');
            $table->text('ref_image');
            $table->text('description');
            $table->foreignId('createur')->nullable()->constrained('myusers');
            $table->boolean('validee');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventions');
    }
};
