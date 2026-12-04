<?php

use App\Models\Invention;
use App\Models\Myuser;
use App\Models\Theme;
use App\StatutCompte;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

// Ne jamais toucher aux vraies images de public/img pendant les tests
beforeEach(fn () => Storage::fake('public'));

/**
 * @param  array<string, mixed>  $attributes
 */
function inventionPourAdmin(array $attributes = []): Invention
{
    return Invention::create([
        'nom_invention' => 'Invention test',
        'date_invention' => '2030-01-01',
        'ref_image' => 'chaffy.png',
        'description' => 'Une description',
        'createur' => null,
        'validee' => false,
        ...$attributes,
    ]);
}

test('an admin is redirected to the account page after logging in', function () {
    Myuser::factory()->admin()->create(['email' => 'admin@example.com']);

    $this->from(route('view_defis'))
        ->post(route('login.submit'), ['email' => 'admin@example.com', 'mot_de_passe' => 'password'])
        ->assertRedirect(route('account'));
});

test('the account page shows the admin panel with its four tabs to an admin', function () {
    $pendingUser = Myuser::factory()->create(['identifiant' => 'enattente']);
    inventionPourAdmin(['nom_invention' => 'Invention en attente']);
    inventionPourAdmin(['nom_invention' => 'Invention publiee', 'validee' => true]);
    Theme::create(['nom' => 'informatique']);

    $this->withoutVite()
        ->actingAs(Myuser::factory()->admin()->create())
        ->get(route('account'))
        ->assertOk()
        ->assertSee("Panneau d'administration", false)
        ->assertSeeInOrder(['Utilisateurs en attente', 'Inventions en attente', 'Supprimer une invention', 'Thèmes'])
        ->assertSee('enattente')
        ->assertSee(route('admin.users.validate', $pendingUser))
        ->assertSee('Invention en attente')
        ->assertSee('Invention publiee')
        ->assertSee('informatique');
});

test('a regular user does not see the admin panel', function () {
    $this->withoutVite()
        ->actingAs(Myuser::factory()->valide()->create())
        ->get(route('account'))
        ->assertOk()
        ->assertDontSee("Panneau d'administration", false);
});

test('a regular user cannot use the admin actions', function () {
    $pendingUser = Myuser::factory()->create();
    $invention = inventionPourAdmin();

    $this->actingAs(Myuser::factory()->valide()->create());

    $this->patch(route('admin.users.validate', $pendingUser))->assertForbidden();
    $this->patch(route('admin.inventions.validate', $invention))->assertForbidden();
    $this->delete(route('admin.inventions.destroy', $invention))->assertForbidden();
    $this->post(route('admin.themes.store'), ['nom' => 'pirate'])->assertForbidden();

    expect($pendingUser->fresh()->statut)->toBe(StatutCompte::Attente)
        ->and($invention->fresh()->validee)->toBeFalse()
        ->and(Theme::count())->toBe(0);
});

test('an admin can validate or refuse a pending user', function (string $route, StatutCompte $expected) {
    $pendingUser = Myuser::factory()->create();

    $this->actingAs(Myuser::factory()->admin()->create())
        ->patch(route($route, $pendingUser))
        ->assertRedirect(route('account', ['onglet' => 'utilisateurs']));

    expect($pendingUser->fresh()->statut)->toBe($expected);
})->with([
    'valider' => ['admin.users.validate', StatutCompte::Valide],
    'refuser' => ['admin.users.refuse', StatutCompte::Refuse],
]);

test('an admin can validate a pending invention', function () {
    $invention = inventionPourAdmin();

    $this->actingAs(Myuser::factory()->admin()->create())
        ->patch(route('admin.inventions.validate', $invention))
        ->assertRedirect(route('account', ['onglet' => 'inventions']));

    expect($invention->fresh()->validee)->toBeTrue();
});

test('refusing a pending invention deletes it', function () {
    $invention = inventionPourAdmin();

    $this->actingAs(Myuser::factory()->admin()->create())
        ->delete(route('admin.inventions.refuse', $invention))
        ->assertRedirect(route('account', ['onglet' => 'inventions']));

    $this->assertModelMissing($invention);
});

test('an already validated invention cannot be refused', function () {
    $invention = inventionPourAdmin(['validee' => true]);

    $this->actingAs(Myuser::factory()->admin()->create())
        ->delete(route('admin.inventions.refuse', $invention))
        ->assertNotFound();

    $this->assertModelExists($invention);
});

test('an admin can delete an invention and its theme links', function () {
    $invention = inventionPourAdmin(['validee' => true]);
    $theme = Theme::create(['nom' => 'science']);
    $theme->inventions()->attach($invention);

    $this->actingAs(Myuser::factory()->admin()->create())
        ->delete(route('admin.inventions.destroy', $invention))
        ->assertRedirect(route('account', ['onglet' => 'suppression']));

    $this->assertModelMissing($invention);
    $this->assertModelExists($theme);
    $this->assertDatabaseMissing('invention_theme', ['invention_id' => $invention->id]);
});

test('an admin can create a theme', function () {
    $this->actingAs(Myuser::factory()->admin()->create())
        ->post(route('admin.themes.store'), ['nom' => 'informatique'])
        ->assertRedirect(route('account', ['onglet' => 'themes']));

    $this->assertDatabaseHas('themes', ['nom' => 'informatique']);
});

test('a theme name must be filled and unique', function (string $nom) {
    Theme::create(['nom' => 'informatique']);

    $this->actingAs(Myuser::factory()->admin()->create())
        ->post(route('admin.themes.store'), ['nom' => $nom])
        ->assertSessionHasErrorsIn('theme', ['nom']);

    expect(Theme::count())->toBe(1);
})->with(['vide' => '', 'doublon' => 'informatique']);

test('the admin panel opens on the tab given in the url', function () {
    $this->withoutVite()
        ->actingAs(Myuser::factory()->admin()->create())
        ->get(route('account', ['onglet' => 'themes']))
        ->assertSee("tab: 'themes'", false);
});

test('an admin can preview a pending invention', function () {
    $invention = inventionPourAdmin(['nom_invention' => 'Secret']);

    $this->withoutVite()
        ->actingAs(Myuser::factory()->admin()->create())
        ->get(route('invention_detail', $invention))
        ->assertOk();
});

test('deleting or refusing an invention deletes its uploaded image', function (bool $validee, string $route) {
    Storage::disk('public')->put('inventions/grille-pain.png', 'image');
    $invention = inventionPourAdmin(['validee' => $validee, 'ref_image' => 'inventions/grille-pain.png']);

    $this->actingAs(Myuser::factory()->admin()->create())
        ->delete(route($route, $invention));

    Storage::disk('public')->assertMissing('inventions/grille-pain.png');
})->with([
    'supprimer' => [true, 'admin.inventions.destroy'],
    'refuser' => [false, 'admin.inventions.refuse'],
]);

test('an uploaded image shared with another invention is kept', function () {
    Storage::disk('public')->put('inventions/grille-pain.png', 'image');
    $invention = inventionPourAdmin(['validee' => true, 'ref_image' => 'inventions/grille-pain.png']);
    inventionPourAdmin(['validee' => true, 'ref_image' => 'inventions/grille-pain.png']);

    $this->actingAs(Myuser::factory()->admin()->create())
        ->delete(route('admin.inventions.destroy', $invention));

    Storage::disk('public')->assertExists('inventions/grille-pain.png');
});

test('deleting an invention never deletes a seeder image from public/img', function () {
    $invention = inventionPourAdmin(['validee' => true, 'ref_image' => 'chaffy.png']);

    $this->actingAs(Myuser::factory()->admin()->create())
        ->delete(route('admin.inventions.destroy', $invention));

    $this->assertModelMissing($invention);
    expect(public_path('img/chaffy.png'))->toBeFile();
});
