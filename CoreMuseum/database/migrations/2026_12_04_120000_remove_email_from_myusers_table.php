<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * L'email n'est plus collecté : la connexion se fait avec l'identifiant,
 * qui devient donc unique.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('myusers', function (Blueprint $table) {
            $table->dropUnique(['email']);
            $table->dropColumn('email');
        });

        Schema::table('myusers', function (Blueprint $table) {
            $table->string('identifiant', 50)->unique()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('myusers', function (Blueprint $table) {
            $table->dropUnique(['identifiant']);
        });

        Schema::table('myusers', function (Blueprint $table) {
            $table->text('identifiant')->change();
            $table->string('email')->nullable()->unique();
        });
    }
};
