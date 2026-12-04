<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Départ programmé : la fermeture d'un compte a une échéance,
 * un rappel est envoyé avant, et le statut d'origine est gardé
 * pour pouvoir annuler la fermeture.
 * (date_demande_suppression existe déjà.)
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('myusers', function (Blueprint $table) {
            $table->timestamp('date_fermeture')->nullable();
            $table->timestamp('rappel_fermeture_envoye_le')->nullable();
            $table->string('statut_avant_fermeture')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('myusers', function (Blueprint $table) {
            $table->dropColumn(['date_fermeture', 'rappel_fermeture_envoye_le', 'statut_avant_fermeture']);
        });
    }
};
