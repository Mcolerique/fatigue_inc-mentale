<?php

namespace App\Http\Controllers;

use App\Models\Invention;
use App\Models\Myuser;
use App\Models\Theme;
use App\StatutCompte;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Actions du panneau d'administration (affiché dans "Mon compte").
 * Chaque action renvoie sur "Mon compte" en gardant l'onglet ouvert.
 */
class AdminController extends Controller
{
    /**
     * Onglets du panneau, le premier est ouvert par défaut.
     */
    public const TABS = ['utilisateurs', 'inventions', 'suppression', 'themes', 'fermetures'];

    public function validateUser(Myuser $myuser): RedirectResponse
    {
        $myuser->statut = StatutCompte::Valide;
        $myuser->save();

        return $this->backToTab('utilisateurs', "Le compte de {$myuser->identifiant} a été validé.");
    }

    public function refuseUser(Myuser $myuser): RedirectResponse
    {
        $myuser->statut = StatutCompte::Refuse;
        $myuser->save();

        return $this->backToTab('utilisateurs', "Le compte de {$myuser->identifiant} a été refusé.");
    }

    public function validateInvention(Invention $invention): RedirectResponse
    {
        $invention->update(['validee' => true]);

        return $this->backToTab('inventions', "L'invention « {$invention->nom_invention} » a été validée.");
    }

    /**
     * Refuser une invention en attente la supprime (il n'existe pas de statut "refusée").
     */
    public function refuseInvention(Invention $invention): RedirectResponse
    {
        abort_if($invention->validee, 404);

        $invention->delete();

        return $this->backToTab('inventions', "L'invention « {$invention->nom_invention} » a été refusée et supprimée.");
    }

    public function destroyInvention(Invention $invention): RedirectResponse
    {
        $invention->delete();

        return $this->backToTab('suppression', "L'invention « {$invention->nom_invention} » a été supprimée.");
    }

    public function storeTheme(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('theme', [
            'nom' => ['required', 'string', 'max:50', 'unique:themes,nom'],
        ]);

        $theme = Theme::create($validated);

        return $this->backToTab('themes', "Le thème « {$theme->nom} » a été créé.");
    }

    private function backToTab(string $tab, string $status): RedirectResponse
    {
        return redirect()->route('account', ['onglet' => $tab])->with('status', $status);
    }
}
