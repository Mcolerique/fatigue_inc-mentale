<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Déblocage des achievements, appelé en JS (voir components/achievements) par les mini-jeux.
 */
class AchievementController extends Controller
{
    /**
     * Débloque l'achievement pour l'utilisateur connecté.
     * "nouveau" vaut false s'il l'avait déjà débloqué (la date de déblocage n'est pas modifiée).
     */
    public function unlock(Request $request, Achievement $achievement): JsonResponse
    {
        $changes = $request->user()->achievements()->syncWithoutDetaching([$achievement->id]);

        return response()->json([
            'nouveau' => $changes['attached'] !== [],
            'titre' => $achievement->titre,
            'description' => $achievement->description,
        ]);
    }
}
