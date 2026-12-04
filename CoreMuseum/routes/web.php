<?php

use App\Http\Controllers\AchievementController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\InventionController;
use App\Http\Controllers\MyuserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [InventionController::class, 'all'])->name('invention_accueil');

Route::view('/contact', 'contact')->name('view_contact');
Route::view('/mentions', 'mentions')->name('view_mentions');
Route::view('/confidentialite', 'confidential')->name('view_confidential');

Route::view('/invention', 'invention.exemple');
Route::view('/defi', 'defis')->name('view_defis');

Route::get('/inventions/{invention}', [InventionController::class, 'detail'])->name('invention_detail');

Route::get('/roulette', [InventionController::class, 'roulette'])->name('roulette');

Route::middleware('guest')->group(function () {
    // Pas de page de connexion : on renvoie vers l'accueil avec la popup ouverte.
    // Le nom "login" est utilisé par le middleware "auth" pour rediriger les visiteurs.
    Route::get('/connexion', fn () => redirect()->route('invention_accueil')->with('openAuth', true))->name('login');

    Route::post('/connexion', [MyuserController::class, 'login'])->name('login.submit');
    Route::post('/inscription', [MyuserController::class, 'register'])->name('register');
});

Route::middleware('auth')->group(function () {
    Route::get('/mon-compte', [MyuserController::class, 'account'])->name('account');
    Route::post('/mon-compte/inventions', [InventionController::class, 'store'])->name('account.inventions.store');
    Route::post('/mon-compte/fermeture', [MyuserController::class, 'scheduleClosure'])->name('account.closure.schedule');
    Route::delete('/mon-compte/fermeture', [MyuserController::class, 'cancelClosure'])->name('account.closure.cancel');
    Route::post('/deconnexion', [MyuserController::class, 'logout'])->name('logout');
    Route::post('/achievements/{achievement:code}/debloquer', [AchievementController::class, 'unlock'])->name('achievements.unlock');
});

// Panneau d'administration (affiché dans "Mon compte")
Route::middleware(['auth', 'can:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::patch('/utilisateurs/{myuser}/valider', [AdminController::class, 'validateUser'])->name('users.validate');
    Route::patch('/utilisateurs/{myuser}/refuser', [AdminController::class, 'refuseUser'])->name('users.refuse');

    Route::patch('/inventions/{invention}/valider', [AdminController::class, 'validateInvention'])->name('inventions.validate');
    Route::delete('/inventions/{invention}/refuser', [AdminController::class, 'refuseInvention'])->name('inventions.refuse');
    Route::delete('/inventions/{invention}', [AdminController::class, 'destroyInvention'])->name('inventions.destroy');

    Route::post('/themes', [AdminController::class, 'storeTheme'])->name('themes.store');
});
