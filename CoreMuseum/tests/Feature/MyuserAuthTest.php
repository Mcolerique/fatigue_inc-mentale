<?php

use App\Models\Myuser;
use App\StatutCompte;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

/**
 * @return array<string, string>
 */
function registrationData(array $overrides = []): array
{
    return array_merge([
        'identifiant' => 'ada',
        'email' => 'ada@example.com',
        'mot_de_passe' => 'motdepasse123',
        'mot_de_passe_confirmation' => 'motdepasse123',
        'conservation' => 'courte',
    ], $overrides);
}

test('a guest sees the login button and the closed auth popup', function () {
    $this->withoutVite()
        ->get(route('invention_accueil'))
        ->assertOk()
        ->assertSee("\$dispatch('open-auth', 'login')", false)
        ->assertSee(route('login.submit'))
        ->assertSee(route('register'))
        ->assertDontSee('x-init="$el.showModal()"', false)
        ->assertDontSee(route('account'));
});

test('a logged in user sees the account link instead of the login button', function () {
    $this->withoutVite()
        ->actingAs(Myuser::factory()->create())
        ->get(route('invention_accueil'))
        ->assertOk()
        ->assertSee(route('account'))
        ->assertSee('Mon compte')
        ->assertDontSee("\$dispatch('open-auth', 'login')", false)
        ->assertDontSee(route('login.submit'));
});

test('the auth popup opens on the register tab after a failed registration', function () {
    $this->withoutVite()
        ->from(route('invention_accueil'))
        ->followingRedirects()
        ->post(route('register'), registrationData(['email' => 'pas-un-email']))
        ->assertOk()
        ->assertSee('x-init="$el.showModal()"', false)
        ->assertSee("tab: 'register'", false);
});

test('a new account is pending, has a hashed password and is logged in', function () {
    $this->post(route('register'), registrationData())
        ->assertRedirect(route('account'))
        ->assertSessionHas('status');

    $user = Myuser::firstWhere('email', 'ada@example.com');

    expect($user->statut)->toBe(StatutCompte::Attente)
        ->and($user->role)->toBe('user')
        ->and(Hash::check('motdepasse123', $user->mot_de_passe))->toBeTrue();

    $this->assertAuthenticatedAs($user);
});

test('the status and role cannot be chosen from the registration form', function () {
    $this->post(route('register'), registrationData(['statut' => 'valide', 'role' => 'admin']));

    $user = Myuser::firstWhere('email', 'ada@example.com');

    expect($user->statut)->toBe(StatutCompte::Attente)
        ->and($user->role)->toBe('user');
});

test('registration errors are stored in the register error bag', function () {
    Myuser::factory()->create(['email' => 'ada@example.com']);

    $this->post(route('register'), registrationData(['mot_de_passe_confirmation' => 'autre']))
        ->assertSessionHasErrorsIn('register', ['email', 'mot_de_passe']);

    $this->assertGuest();
});

test('a user can log in whatever the status of the account', function (string $statut) {
    $user = Myuser::factory()->create(['email' => 'ada@example.com', 'statut' => $statut]);

    $this->from(route('view_defis'))
        ->post(route('login.submit'), ['email' => 'ada@example.com', 'mot_de_passe' => 'password'])
        ->assertRedirect(route('view_defis'));

    $this->assertAuthenticatedAs($user);
})->with(['attente', 'valide', 'pause', 'refuse', 'suppression']);

test('a wrong password is rejected', function () {
    Myuser::factory()->create(['email' => 'ada@example.com']);

    $this->post(route('login.submit'), ['email' => 'ada@example.com', 'mot_de_passe' => 'mauvais'])
        ->assertSessionHasErrorsIn('login', ['email']);

    $this->assertGuest();
});

test('the account page shows the user information and acceptance status', function (string $statut) {
    $user = Myuser::factory()->create(['identifiant' => 'ada', 'statut' => $statut]);
    $expectedStatut = StatutCompte::from($statut);

    $this->withoutVite()
        ->actingAs($user)
        ->get(route('account'))
        ->assertOk()
        ->assertSee('ada')
        ->assertSee($user->email)
        ->assertSee($expectedStatut->label())
        ->assertSee($expectedStatut->description());
})->with(['attente', 'valide', 'pause', 'refuse', 'suppression']);

test('guests are sent to the login popup when visiting the account page', function () {
    $this->get(route('account'))
        ->assertRedirect(route('login'));
});

test('a logged in user can log out', function () {
    $this->actingAs(Myuser::factory()->create())
        ->post(route('logout'))
        ->assertRedirect(route('invention_accueil'));

    $this->assertGuest();
});

test('the login route redirects to the home page with the popup open', function () {
    $this->get(route('login'))
        ->assertRedirect(route('invention_accueil'))
        ->assertSessionHas('openAuth', true);
});
