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
        Schema::create('myusers', function (Blueprint $table) {
            $table->id();
            $table->text('identifiant');
            $table->text('mot_de_passe');
            $table->string('email')->unique();
            $table->timestamp('date_demande_suppression')->nullable();
            $table->enum('conservation', ['courte', 'longue']);
            $table->enum('statut', ['valide', 'refuse', 'pause', 'attente', 'suppression'])->default('attente');
            $table->enum('role', ['admin', 'user'])->default('user');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('myusers');
    }
};
