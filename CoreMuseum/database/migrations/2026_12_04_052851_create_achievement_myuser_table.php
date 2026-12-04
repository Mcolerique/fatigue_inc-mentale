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
        // Table pivot (UserAchievement) : les achievements débloqués par chaque utilisateur.
        // created_at = date à laquelle l'utilisateur a débloqué l'achievement.
        Schema::create('achievement_myuser', function (Blueprint $table) {
            $table->foreignId('myuser_id')->constrained('myusers')->cascadeOnDelete();
            $table->foreignId('achievement_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            // Un utilisateur ne peut débloquer qu'une seule fois le même achievement
            $table->primary(['myuser_id', 'achievement_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('achievement_myuser');
    }
};
