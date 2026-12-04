<?php

namespace App\Http\Controllers;

use App\Models\Myuser;
use App\Models\Theme;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Inscription, connexion, déconnexion et page "Mon compte".
 * Les formulaires sont affichés dans la popup (components/auth-modal) :
 * les erreurs sont rangées dans les sacs "login" et "register"
 * pour que la popup se rouvre sur le bon onglet.
 */
class MyuserController extends Controller
{
    /**
     * Crée un compte (statut 'attente' par défaut, voir le modèle)
     * puis connecte directement l'utilisateur.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('register', [
            'identifiant' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255', 'unique:myusers,email'],
            'mot_de_passe' => ['required', 'confirmed', Password::min(8)],
            'conservation' => ['required', Rule::in(['courte', 'longue'])],
        ]);

        $user = Myuser::create($validated);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('account')
            ->with('status', 'Compte créé ! Il doit maintenant être validé par un administrateur.');
    }

    /**
     * Connecte l'utilisateur, quel que soit le statut d'acceptation de son compte.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validateWithBag('login', [
            'email' => ['required', 'email'],
            'mot_de_passe' => ['required', 'string'],
        ]);

        $user = Myuser::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['mot_de_passe'], $user->mot_de_passe)) {
            return back()
                ->withErrors(['email' => 'Email ou mot de passe incorrect.'], 'login')
                ->onlyInput('email');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(url()->previous());
    }

    /**
     * Page "Mon compte" : informations, statut d'acceptation,
     * formulaire de proposition d'invention et inventions en attente.
     */
    public function account(Request $request): View
    {
        $user = $request->user();

        return view('account', [
            'user' => $user,
            'themes' => Theme::orderBy('nom')->get(),
            'pendingInventions' => $user->inventions()
                ->where('validee', false)
                ->with('themes')
                ->latest('id')
                ->get(),
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('invention_accueil');
    }
}
