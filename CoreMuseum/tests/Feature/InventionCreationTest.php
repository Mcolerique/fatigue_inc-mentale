<?php

use App\Models\Invention;
use App\Models\Myuser;
use App\Models\Theme;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('public');
});

/**
 * Vraie image PNG de 1x1 pixel (sans dépendre de l'extension GD).
 */
function fakePng(string $name = 'grille-pain.png'): UploadedFile
{
    return UploadedFile::fake()->createWithContent(
        $name,
        base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII='),
    );
}

/**
 * @param  array<int, int>  $themeIds
 * @return array<string, mixed>
 */
function inventionData(array $themeIds, array $overrides = []): array
{
    return array_merge([
        'nom_invention' => 'Grille-pain quantique',
        'date_invention' => '2031-04-12',
        'description' => 'Grille le pain dans tous les univers à la fois.',
        'image' => fakePng(),
        'themes' => $themeIds,
    ], $overrides);
}

test('a validated user can propose an invention that stays pending', function () {
    $user = Myuser::factory()->valide()->create();
    $themes = Theme::factory()->count(2)->create();

    $this->actingAs($user)
        ->post(route('account.inventions.store'), inventionData($themes->pluck('id')->all()))
        ->assertRedirect(route('account'))
        ->assertSessionHas('tab', 'pending')
        ->assertSessionHasNoErrors();

    $invention = Invention::firstWhere('nom_invention', 'Grille-pain quantique');

    expect($invention->validee)->toBeFalse()
        ->and($invention->createur)->toBe($user->id)
        ->and($invention->themes->pluck('id')->sort()->values()->all())->toBe($themes->pluck('id')->sort()->values()->all());

    expect($invention->ref_image)->toStartWith('inventions/')
        ->and($invention->image_url)->toBe(asset('storage/'.$invention->ref_image));

    Storage::disk('public')->assertExists($invention->ref_image);
});

test('an admin can propose an invention whatever the account status', function () {
    $admin = Myuser::factory()->create(['role' => 'admin', 'statut' => 'attente']);
    $theme = Theme::factory()->create();

    $this->actingAs($admin)
        ->post(route('account.inventions.store'), inventionData([$theme->id]))
        ->assertRedirect(route('account'));

    expect(Invention::count())->toBe(1);
});

test('a user whose account is not validated cannot propose an invention', function (string $statut) {
    $user = Myuser::factory()->create(['statut' => $statut]);
    $theme = Theme::factory()->create();

    $this->actingAs($user)
        ->post(route('account.inventions.store'), inventionData([$theme->id]))
        ->assertForbidden();

    expect(Invention::count())->toBe(0);
})->with(['attente', 'pause', 'refuse', 'suppression']);

test('a guest cannot propose an invention', function () {
    $theme = Theme::factory()->create();

    $this->post(route('account.inventions.store'), inventionData([$theme->id]))
        ->assertRedirect(route('login'));

    expect(Invention::count())->toBe(0);
});

test('the pending status cannot be bypassed from the form', function () {
    $user = Myuser::factory()->valide()->create();
    $otherUser = Myuser::factory()->create();
    $theme = Theme::factory()->create();

    $this->actingAs($user)->post(
        route('account.inventions.store'),
        inventionData([$theme->id], ['validee' => true, 'createur' => $otherUser->id]),
    );

    $invention = Invention::first();

    expect($invention->validee)->toBeFalse()
        ->and($invention->createur)->toBe($user->id);
});

test('all required fields and at least one existing theme must be provided', function () {
    $user = Myuser::factory()->valide()->create();

    $this->actingAs($user)
        ->post(route('account.inventions.store'), [])
        ->assertSessionHasErrorsIn('invention', ['nom_invention', 'date_invention', 'description', 'image', 'themes']);

    $this->actingAs($user)
        ->post(route('account.inventions.store'), inventionData([999]))
        ->assertSessionHasErrorsIn('invention', ['themes.0']);

    $this->actingAs($user)
        ->post(route('account.inventions.store'), inventionData(
            [Theme::factory()->create()->id],
            ['image' => UploadedFile::fake()->create('virus.exe', 10)],
        ))
        ->assertSessionHasErrorsIn('invention', ['image']);

    expect(Invention::count())->toBe(0);
});

test('the account page lists the available themes in the creation form', function () {
    $user = Myuser::factory()->valide()->create();
    Theme::factory()->create(['nom' => 'informatique']);
    Theme::factory()->create(['nom' => 'medecine']);

    $this->withoutVite()
        ->actingAs($user)
        ->get(route('account'))
        ->assertOk()
        ->assertSee(route('account.inventions.store'))
        ->assertSee('Informatique')
        ->assertSee('Medecine');
});

test('a user that is not validated sees a message instead of the creation form', function () {
    $this->withoutVite()
        ->actingAs(Myuser::factory()->create())
        ->get(route('account'))
        ->assertOk()
        ->assertDontSee(route('account.inventions.store'))
        ->assertSee('une fois votre compte validé');
});

test('the account page lists only the pending inventions of the user', function () {
    $user = Myuser::factory()->valide()->create();
    $theme = Theme::factory()->create(['nom' => 'science']);

    $pending = Invention::factory()->for($user, 'auteur')->create(['nom_invention' => 'Ma machine en attente']);
    $pending->themes()->attach($theme);
    Invention::factory()->for($user, 'auteur')->validee()->create(['nom_invention' => 'Ma machine validée']);
    Invention::factory()->create(['nom_invention' => 'Machine d’un autre']);

    $this->withoutVite()
        ->actingAs($user)
        ->get(route('account'))
        ->assertOk()
        ->assertSee('Ma machine en attente')
        ->assertSee('Science')
        ->assertDontSee('Ma machine validée')
        ->assertDontSee('Machine d’un autre');
});

test('pending inventions do not appear on the timeline', function () {
    Invention::factory()->create(['nom_invention' => 'Invention en attente']);
    Invention::factory()->validee()->create(['nom_invention' => 'Invention validée']);

    $this->withoutVite()
        ->get(route('invention_accueil'))
        ->assertOk()
        ->assertSee('Invention validée')
        ->assertDontSee('Invention en attente');
});

test('the invention date must use the Y-m-d format so that dates sort correctly', function (string $date) {
    $user = Myuser::factory()->valide()->create();
    $theme = Theme::factory()->create();

    $this->actingAs($user)
        ->post(route('account.inventions.store'), inventionData([$theme->id], ['date_invention' => $date]))
        ->assertSessionHasErrorsIn('invention', ['date_invention']);

    expect(Invention::count())->toBe(0);
})->with(['12/04/2031', 'April 12 2031', '2031']);

test('a failed image write shows an error instead of creating an invention without image', function () {
    $user = Myuser::factory()->valide()->create();
    $theme = Theme::factory()->create();

    $image = Mockery::mock(fakePng())->makePartial();
    $image->shouldReceive('store')->andReturn(false);

    $this->actingAs($user)
        ->post(route('account.inventions.store'), inventionData([$theme->id], ['image' => $image]))
        ->assertSessionHasErrorsIn('invention', ['image']);

    expect(Invention::count())->toBe(0);
});

test('the timeline shows an uploaded image from the storage folder', function () {
    $user = Myuser::factory()->valide()->create();
    $theme = Theme::factory()->create();

    $this->actingAs($user)
        ->post(route('account.inventions.store'), inventionData([$theme->id]));

    $invention = Invention::first();
    $invention->update(['validee' => true]);

    $this->withoutVite()
        ->get(route('invention_accueil'))
        ->assertOk()
        ->assertSee(asset('storage/'.$invention->ref_image), false);
});
