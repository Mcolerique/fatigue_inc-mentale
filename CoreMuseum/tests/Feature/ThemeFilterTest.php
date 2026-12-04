<?php

use App\Models\Invention;
use App\Models\Theme;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();

    $this->informatique = Theme::factory()->create(['nom' => 'informatique']);
    $this->medecine = Theme::factory()->create(['nom' => 'medecine']);

    $this->robot = Invention::factory()->validee()->create(['nom_invention' => 'Robot codeur']);
    $this->robot->themes()->attach($this->informatique);

    $this->potion = Invention::factory()->validee()->create(['nom_invention' => 'Potion de soin']);
    $this->potion->themes()->attach($this->medecine);

    $this->sansTheme = Invention::factory()->validee()->create(['nom_invention' => 'Invention sans thème']);
});

test('without filter every validated invention is shown and every theme is checked', function () {
    $this->get(route('invention_accueil'))
        ->assertOk()
        ->assertSee('Robot codeur')
        ->assertSee('Potion de soin')
        ->assertSee('Invention sans thème')
        ->assertSee('Filtrer la frise par thèmes')
        ->assertSee('Informatique')
        ->assertSee('Medecine')
        ->assertViewHas('selectedThemeIds', [$this->informatique->id, $this->medecine->id]);
});

test('only the inventions linked to a checked theme are shown', function () {
    $this->get(route('invention_accueil', ['filtre' => 1, 'themes' => [$this->informatique->id]]))
        ->assertOk()
        ->assertSee('Robot codeur')
        ->assertDontSee('Potion de soin')
        ->assertDontSee('Invention sans thème')
        ->assertViewHas('selectedThemeIds', [$this->informatique->id]);
});

test('an invention with several themes is shown once when several of them are checked', function () {
    $this->robot->themes()->attach($this->medecine);
    Theme::factory()->create(['nom' => 'divers']);

    $response = $this->get(route('invention_accueil', [
        'filtre' => 1,
        'themes' => [$this->informatique->id, $this->medecine->id],
    ]));

    $response->assertOk()->assertDontSee('Invention sans thème');
    expect($response->viewData('inventions')->pluck('nom_invention')->all())
        ->toEqualCanonicalizing(['Robot codeur', 'Potion de soin']);
});

test('checking every theme shows every invention, including those without theme', function () {
    $this->get(route('invention_accueil', [
        'filtre' => 1,
        'themes' => [$this->informatique->id, $this->medecine->id],
    ]))
        ->assertOk()
        ->assertSee('Invention sans thème')
        ->assertViewHas('isFiltered', false);
});

test('unchecking every theme shows no invention and a dedicated message', function () {
    $this->get(route('invention_accueil', ['filtre' => 1]))
        ->assertOk()
        ->assertDontSee('Robot codeur')
        ->assertDontSee('Potion de soin')
        ->assertSee('Aucune invention ne correspond aux thèmes sélectionnés.')
        ->assertViewHas('selectedThemeIds', []);
});

test('unknown or invalid theme ids are ignored', function () {
    $this->get(route('invention_accueil', ['filtre' => 1, 'themes' => [$this->medecine->id, 999, 'abc']]))
        ->assertOk()
        ->assertSee('Potion de soin')
        ->assertDontSee('Robot codeur')
        ->assertViewHas('selectedThemeIds', [$this->medecine->id]);
});

test('pending inventions stay hidden even when their theme is checked', function () {
    Invention::factory()->create(['nom_invention' => 'Invention en attente'])->themes()->attach($this->informatique);

    $this->get(route('invention_accueil', ['filtre' => 1, 'themes' => [$this->informatique->id]]))
        ->assertOk()
        ->assertDontSee('Invention en attente');
});

test('the invention page lists its themes under the date', function () {
    $this->robot->themes()->attach($this->medecine);

    $this->get(route('invention_detail', $this->robot))
        ->assertOk()
        ->assertSeeInOrder([$this->robot->date_invention_formatee, 'Informatique', 'Medecine', $this->robot->description]);
});

test('the invention page shows no theme list when the invention has none', function () {
    $this->get(route('invention_detail', $this->sansTheme))
        ->assertOk()
        ->assertDontSee('Thèmes de l\'invention', false);
});
