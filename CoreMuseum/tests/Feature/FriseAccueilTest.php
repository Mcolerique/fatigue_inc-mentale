<?php

use App\Models\Invention;
use Database\Seeders\InventionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/**
 * @param  array<string, mixed>  $attributes
 */
function creerInvention(array $attributes = []): Invention
{
    return Invention::create([
        'nom_invention' => 'Invention test',
        'date_invention' => '2030-01-01',
        'ref_image' => 'chaffy.png',
        'description' => 'Une description',
        'createur' => null,
        'validee' => true,
        ...$attributes,
    ]);
}

test('la frise affiche l image, le nom et le lien de chaque invention validée', function () {
    $invention = creerInvention(['nom_invention' => 'Voiture volante']);

    $this->get(route('invention_accueil'))
        ->assertOk()
        ->assertSee('Voiture volante')
        ->assertSee(asset('img/chaffy.png'), false)
        ->assertSee(route('invention_detail', $invention), false);
});

test('la frise n affiche pas les inventions non validées', function () {
    creerInvention(['nom_invention' => 'Invention secrète', 'validee' => false]);

    $this->get(route('invention_accueil'))
        ->assertOk()
        ->assertDontSee('Invention secrète')
        ->assertSee('inventions à vous montrer');
});

test('la frise trie les inventions par date', function () {
    creerInvention(['nom_invention' => 'Plus récente', 'date_invention' => '2040-01-01']);
    creerInvention(['nom_invention' => 'Plus ancienne', 'date_invention' => '2025-01-01']);

    $this->get(route('invention_accueil'))
        ->assertOk()
        ->assertSeeInOrder(['Plus ancienne', 'Plus récente']);
});

test('les inventions du seeder et celles du formulaire sont triées ensemble par date', function () {
    $this->seed(InventionSeeder::class);
    creerInvention(['nom_invention' => 'Ajoutée via le formulaire', 'date_invention' => '2026-12-31']);

    $this->get(route('invention_accueil'))
        ->assertOk()
        ->assertSeeInOrder(['Ajoutée via le formulaire', 'Monster en poudre', 'Balatro 2']);
});

test('la date d une invention est affichée au format européen', function () {
    $invention = creerInvention(['date_invention' => '2031-04-12']);

    $this->get(route('invention_detail', $invention))
        ->assertOk()
        ->assertSee('12/04/2031')
        ->assertDontSee('2031-04-12');
});

test('la roulette affiche la date de l invention tirée au format européen', function () {
    creerInvention(['date_invention' => '2031-04-12']);

    $this->get(route('roulette'))
        ->assertOk()
        ->assertSee('12/04/2031')
        ->assertDontSee('2031-04-12');
});

test('l image du joueur du flappy pointe vers un fichier qui existe', function () {
    creerInvention();

    $this->get(route('invention_accueil'))
        ->assertOk()
        ->assertSee(asset('img/tux.png'), false);

    expect(public_path('img/tux.png'))->toBeFile();
});

test('chaque obstacle du jeu porte l adresse de la page de son invention', function () {
    $invention = creerInvention(['nom_invention' => 'Obstacle']);

    $this->get(route('invention_accueil'))
        ->assertOk()
        ->assertSee('data-invention-url="'.route('invention_detail', $invention).'"', false)
        ->assertSee('const url = obstacle.dataset.inventionUrl;', false);
});
