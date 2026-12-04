<?php

use App\Models\Achievement;
use App\Models\Myuser;
use Database\Seeders\AchievementSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('un utilisateur peut débloquer des achievements avec leur date de déblocage', function () {
    $user = Myuser::factory()->create();
    $achievements = Achievement::factory()->count(2)->create();

    $this->freezeSecond();
    $user->achievements()->attach($achievements);

    expect($user->achievements)->toHaveCount(2)
        ->and($user->achievements->first()->pivot->created_at->equalTo(now()))->toBeTrue()
        ->and($achievements->first()->myusers->pluck('id')->all())->toBe([$user->id]);
});

test('un utilisateur ne peut pas débloquer deux fois le même achievement', function () {
    $user = Myuser::factory()->create();
    $achievement = Achievement::factory()->create();

    $user->achievements()->attach($achievement);

    expect(fn () => $user->achievements()->attach($achievement))->toThrow(QueryException::class);
});

test('les achievements débloqués disparaissent avec l utilisateur supprimé', function () {
    $user = Myuser::factory()->create();
    $achievement = Achievement::factory()->create();
    $user->achievements()->attach($achievement);

    $user->delete();

    expect($achievement->myusers()->count())->toBe(0)
        ->and(Achievement::find($achievement->id))->not->toBeNull();
});

test('le seeder crée les 16 achievements et peut être relancé sans doublon', function () {
    $this->seed(AchievementSeeder::class);
    $this->seed(AchievementSeeder::class);

    expect(Achievement::count())->toBe(16)
        ->and(Achievement::firstWhere('code', 'acheter-claude')->description)->toBe('Acheter Claude, sans erreur stp.');
});

test('un utilisateur connecté débloque un achievement par son code', function () {
    $user = Myuser::factory()->create();
    $achievement = Achievement::factory()->create(['code' => 'acheter-grok', 'titre' => "Grok'n'roll"]);

    $this->actingAs($user)
        ->postJson(route('achievements.unlock', $achievement))
        ->assertOk()
        ->assertJson(['nouveau' => true, 'titre' => "Grok'n'roll"]);

    expect($user->achievements()->pluck('code')->all())->toBe(['acheter-grok']);
});

test('débloquer deux fois le même achievement ne change pas sa date de déblocage', function () {
    $user = Myuser::factory()->create();
    $achievement = Achievement::factory()->create();

    $this->travelTo(now()->subDay());
    $this->actingAs($user)->postJson(route('achievements.unlock', $achievement))->assertJson(['nouveau' => true]);
    $premierDeblocage = $user->achievements()->first()->pivot->created_at;

    $this->travelBack();
    $this->actingAs($user)->postJson(route('achievements.unlock', $achievement))->assertJson(['nouveau' => false]);

    expect($user->achievements()->count())->toBe(1)
        ->and($user->achievements()->first()->pivot->created_at->equalTo($premierDeblocage))->toBeTrue();
});

test('un visiteur ne peut pas débloquer d achievement', function () {
    $achievement = Achievement::factory()->create();

    $this->postJson(route('achievements.unlock', $achievement))->assertUnauthorized();

    expect($achievement->myusers()->count())->toBe(0);
});

test('un code d achievement inconnu renvoie une 404', function () {
    $this->actingAs(Myuser::factory()->create())
        ->postJson('/achievements/code-inconnu/debloquer')
        ->assertNotFound();
});

test('les pages indiquent au JS les achievements déjà débloqués', function () {
    $user = Myuser::factory()->create();
    $user->achievements()->attach(Achievement::factory()->create(['code' => 'cliquer-1']));

    $this->withoutVite()->actingAs($user)
        ->get(route('invention_accueil'))
        ->assertOk()
        ->assertSee('window.debloquerAchievement', false)
        ->assertSee('cliquer-1', false);
});

test('l onglet achievements du compte affiche uniquement les achievements débloqués', function () {
    $user = Myuser::factory()->create();
    $user->achievements()->attach(Achievement::factory()->create(['titre' => 'Premier clic']));
    Achievement::factory()->create(['titre' => 'Tendinite']);

    $this->withoutVite()->actingAs($user)
        ->get(route('account'))
        ->assertOk()
        ->assertSee('Achievements (1)')
        ->assertSee('Premier clic')
        ->assertDontSee('Tendinite');
});
