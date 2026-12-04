<?php

use App\Models\Invention;
use App\Models\Theme;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the database seeder links every seeded invention to its themes', function () {
    $this->seed();

    expect(Invention::count())->toBe(21)
        ->and(Invention::doesntHave('themes')->count())->toBe(0)
        ->and(Invention::find(21)->themes->pluck('nom')->all())
        ->toEqualCanonicalizing(['jeux vidéos', 'informatique', 'gambling']);
});

test('the seeded themes have no duplicates and are all used', function () {
    $this->seed();

    expect(Theme::doesntHave('inventions')->pluck('nom')->all())->toBe([]);
});
