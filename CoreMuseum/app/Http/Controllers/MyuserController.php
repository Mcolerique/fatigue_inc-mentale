<?php

namespace App\Http\Controllers;

use App\Models\Invention;
use App\Models\Myuser;
use App\Models\Theme;
use App\StatutCompte;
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
            'identifiant' => ['required', 'string', 'max:50', 'unique:myusers,identifiant'],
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
            'identifiant' => ['required', 'string'],
            'mot_de_passe' => ['required', 'string'],
        ]);

        $user = Myuser::where('identifiant', $credentials['identifiant'])->first();

        if (! $user || ! Hash::check($credentials['mot_de_passe'], $user->mot_de_passe)) {
            return back()
                ->withErrors(['identifiant' => 'Identifiant ou mot de passe incorrect.'], 'login')
                ->onlyInput('identifiant');
        }

        Auth::login($user);
        $request->session()->regenerate();

        // Un administrateur arrive directement sur son panneau (dans "Mon compte")
        if ($user->isAdmin()) {
            return redirect()->route('account');
        }

        return redirect()->intended(url()->previous());
    }

    /**
     * Page "Mon compte" : informations, statut d'acceptation,
     * formulaire de proposition d'invention et inventions en attente de l'utilisateur.
     * Pour un administrateur, ajoute les données du panneau d'administration.
     */
    public function account(Request $request): View
    {
        $user = $request->user();

        $data = [
            'user' => $user,
            'themes' => Theme::orderBy('nom')->get(),
            'myPendingInventions' => $user->inventions()
                ->where('validee', false)
                ->with('themes')
                ->latest('id')
                ->get(),
            // Uniquement les achievements débloqués, du plus récent au plus ancien
            'myAchievements' => $user->achievements()
                ->orderByPivot('created_at', 'desc')
                ->get(),
        ];

        if ($user->isAdmin()) {
            $data += [
                'pendingUsers' => Myuser::where('statut', StatutCompte::Attente)->orderBy('created_at')->get(),
                'pendingInventions' => Invention::where('validee', false)->orderBy('id')->get(),
                'validatedInventions' => Invention::where('validee', true)->orderBy('date_invention')->get(),
                'activeTab' => in_array($request->query('onglet'), AdminController::TABS, true)
                    ? $request->query('onglet')
                    : AdminController::TABS[0],
            ];
        }

        return view('account', $data);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('invention_accueil');
    }
}
