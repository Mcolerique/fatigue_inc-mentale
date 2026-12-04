<?php

use App\Models\Invention;
use App\Models\Myuser;
use App\Notifications\RappelFermetureCompte;
use App\StatutCompte;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('public');
    $this->freezeTime();
});

test('a user schedules the closure of their account with the chosen retention', function () {
    $user = Myuser::factory()->valide()->create(['conservation' => 'courte']);

    $this->actingAs($user)
        ->post(route('account.closure.schedule'), ['conservation' => 'longue', 'mot_de_passe' => 'password'])
        ->assertRedirect(route('account'))
        ->assertSessionHas('status');

    $user->refresh();

    expect($user->statut)->toBe(StatutCompte::Suppression)
        ->and($user->statut_avant_fermeture)->toBe(StatutCompte::Valide)
        ->and($user->conservation)->toBe('longue')
        ->and($user->date_demande_suppression->toDateTimeString())->toBe(now()->toDateTimeString())
        ->and($user->date_fermeture->toDateTimeString())->toBe(now()->addDays(365)->toDateTimeString());
});

test('scheduling a closure requires the current password', function () {
    $user = Myuser::factory()->valide()->create();

    $this->actingAs($user)
        ->post(route('account.closure.schedule'), ['conservation' => 'courte', 'mot_de_passe' => 'mauvais'])
        ->assertSessionHasErrors('mot_de_passe', null, 'fermeture');

    expect($user->refresh()->statut)->toBe(StatutCompte::Valide);
});

test('a user can cancel a scheduled closure and gets their previous status back', function () {
    $user = Myuser::factory()->valide()->create();
    $user->scheduleClosure('courte');

    $this->actingAs($user)
        ->delete(route('account.closure.cancel'))
        ->assertRedirect(route('account'));

    $user->refresh();

    expect($user->statut)->toBe(StatutCompte::Valide)
        ->and($user->date_fermeture)->toBeNull()
        ->and($user->date_demande_suppression)->toBeNull();
});

test('the account page shows the closure form, then the deadline once scheduled', function () {
    $user = Myuser::factory()->valide()->create();

    $this->withoutVite()->actingAs($user)
        ->get(route('account'))
        ->assertOk()
        ->assertSee('Programmer la fermeture')
        ->assertDontSee('Annuler la fermeture');

    $user->scheduleClosure('courte');

    $this->withoutVite()->actingAs($user)
        ->get(route('account'))
        ->assertOk()
        ->assertSee(now()->addDays(30)->format('d/m/Y'))
        ->assertSee('Annuler la fermeture')
        ->assertDontSee('Programmer la fermeture');
});

test('the daily command sends a reminder to the user and the admins before the deadline', function () {
    $admin = Myuser::factory()->admin()->create();
    $user = Myuser::factory()->valide()->create();
    $user->scheduleClosure('courte');

    $this->artisan('comptes:fermer')->assertSuccessful();
    expect($user->notifications()->count())->toBe(0);

    $this->travel(30 - Myuser::JOURS_RAPPEL_AVANT_FERMETURE)->days();
    $this->artisan('comptes:fermer')->assertSuccessful();

    expect($user->refresh()->rappel_fermeture_envoye_le)->not->toBeNull()
        ->and($user->notifications()->where('type', RappelFermetureCompte::class)->count())->toBe(1)
        ->and($admin->notifications()->where('type', RappelFermetureCompte::class)->count())->toBe(1);

    $this->artisan('comptes:fermer')->assertSuccessful();
    expect($user->notifications()->count())->toBe(1);
});

test('the reminder is shown once on the account page', function () {
    $user = Myuser::factory()->valide()->create();
    $user->scheduleClosure('courte');
    $this->travel(25)->days();
    $this->artisan('comptes:fermer');

    $this->withoutVite()->actingAs($user)
        ->get(route('account'))
        ->assertSee('Rappel : votre compte sera définitivement fermé');

    $this->withoutVite()->actingAs($user)
        ->get(route('account'))
        ->assertDontSee('Rappel : votre compte sera définitivement fermé');
});

test('an account is deleted at its deadline, keeping published inventions without author', function () {
    $user = Myuser::factory()->valide()->create();
    $published = Invention::factory()->create(['createur' => $user->id, 'validee' => true]);
    $pending = Invention::factory()->create(['createur' => $user->id, 'validee' => false]);
    $user->scheduleClosure('courte');

    $this->travel(25)->days();
    $this->artisan('comptes:fermer');
    $this->travel(5)->days();
    $this->artisan('comptes:fermer');

    expect(Myuser::find($user->id))->toBeNull()
        ->and($published->refresh()->createur)->toBeNull()
        ->and(Invention::find($pending->id))->toBeNull();
});

test('an account is never deleted before a reminder was sent', function () {
    $user = Myuser::factory()->valide()->create();
    $user->scheduleClosure('courte');

    $this->travel(40)->days();
    $this->artisan('comptes:fermer');

    expect(Myuser::find($user->id))->not->toBeNull()
        ->and($user->refresh()->rappel_fermeture_envoye_le)->not->toBeNull();

    $this->travel(1)->days();
    $this->artisan('comptes:fermer');

    expect(Myuser::find($user->id))->toBeNull();
});

test('admins see scheduled closures in their panel', function () {
    $user = Myuser::factory()->valide()->create(['identifiant' => 'partant']);
    $user->scheduleClosure('longue');

    $this->withoutVite()
        ->actingAs(Myuser::factory()->admin()->create())
        ->get(route('account', ['onglet' => 'fermetures']))
        ->assertOk()
        ->assertSee('Fermetures programmées')
        ->assertSee('partant')
        ->assertSee(now()->addDays(365)->format('d/m/Y'));
});

test('the closure command is scheduled daily', function () {
    $this->artisan('schedule:list')
        ->expectsOutputToContain('comptes:fermer')
        ->assertSuccessful();
});
