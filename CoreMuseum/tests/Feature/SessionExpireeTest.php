<?php

use App\Models\Myuser;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// Laravel désactive la vérification CSRF pendant les tests : on la réactive en sortant de l'environnement "testing"
beforeEach(fn () => $this->app['env'] = 'local');

test('une connexion avec une session expirée rouvre la popup avec une explication', function () {
    $this->withoutVite()
        ->from(route('invention_accueil'))
        ->post(route('login.submit'), ['_token' => 'jeton-perime', 'identifiant' => 'jean', 'mot_de_passe' => 'secret123'])
        ->assertRedirect(route('invention_accueil'))
        ->assertSessionHas('authTab', 'login')
        ->assertSessionHas('sessionExpiree')
        ->assertSessionHasInput('identifiant', 'jean')
        ->assertSessionMissing('_old_input.mot_de_passe');

    $this->get(route('invention_accueil'))
        ->assertOk()
        ->assertSee('Votre session a expiré, veuillez réessayer.')
        ->assertSee('value="jean"', false);
});

test('une inscription avec une session expirée rouvre l onglet inscription', function () {
    $this->from(route('invention_accueil'))
        ->post(route('register'), ['_token' => 'jeton-perime', 'identifiant' => 'jean'])
        ->assertRedirect(route('invention_accueil'))
        ->assertSessionHas('authTab', 'register');
});

test('un autre formulaire avec une session expirée affiche un bandeau d explication', function () {
    $this->withoutVite()
        ->actingAs(Myuser::factory()->create())
        ->from(route('account'))
        ->post(route('logout'), ['_token' => 'jeton-perime'])
        ->assertRedirect(route('account'))
        ->assertSessionHas('sessionExpiree')
        ->assertSessionMissing('authTab');

    $this->get(route('account'))->assertSee('Votre session a expiré, veuillez réessayer.');
});

test('une requête JSON avec une session expirée garde son erreur 419', function () {
    $this->actingAs(Myuser::factory()->create())
        ->postJson('/achievements/cliquer-1/debloquer', ['_token' => 'jeton-perime'])
        ->assertStatus(419);
});
