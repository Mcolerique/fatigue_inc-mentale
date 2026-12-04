<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInventionRequest;
use App\Models\Invention;
use App\Models\Theme;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class InventionController extends Controller
{
    public function detail(Invention $invention)
    {
        // Même logique que ton mémo : une invention non validée n'est visible que par un admin.
        abort_unless($invention->validee || session('user')?->role === 'admin', 403);

        return view('invention.exemple', ['invention' => $invention]);
    }

    public function all(Request $request): View
    {
        $themes = Theme::orderBy('nom')->get();
        $allThemeIds = $themes->pluck('id');

        $selectedThemeIds = $request->has('filtre')
            ? collect(Arr::wrap($request->input('themes')))
                ->filter(fn ($id) => is_numeric($id))
                ->map(fn ($id) => (int) $id)
                ->intersect($allThemeIds)
                ->values()
            : $allThemeIds;

        $isFiltered = $selectedThemeIds->count() < $allThemeIds->count();

        $inventions = Invention::query()
            ->where('validee', true)
            ->when($isFiltered, fn ($query) => $query->whereHas(
                'themes',
                fn ($themeQuery) => $themeQuery->whereIn('themes.id', $selectedThemeIds),
            ))
            ->orderBy('date_invention')
            ->get();

        return view('home', [
            'inventions' => $inventions,
            'themes' => $themes,
            'selectedThemeIds' => $selectedThemeIds->all(),
            'isFiltered' => $isFiltered,
        ]);
    }

    public function roulette()
    {
        $inventions = Invention::where('validee', true)
            ->orderBy('id')
            ->get(['id', 'nom_invention', 'date_invention']);

        $count = $inventions->count();
        $segment = $count > 0 ? 360 / $count : 360;

        // Couleurs de la charte + couleur du texte lisible dessus
        $palette = [
            ['name' => 'Violet', 'bg' => '#645e9d', 'text' => '#ffffff'],
            ['name' => 'Nuit',   'bg' => '#2d2244', 'text' => '#ffffff'],
            ['name' => 'Bleu',   'bg' => '#a7cced', 'text' => '#201e1f'],
            ['name' => 'Gris',   'bg' => '#201e1f', 'text' => '#ffffff'],
        ];

        // Couleur de chaque quartier (on cycle sur la palette)
        $wedgeColors = [];
        for ($i = 0; $i < $count; $i++) {
            $wedgeColors[$i] = $i % count($palette);
        }
        // Le dernier quartier touche le premier : on évite qu'ils aient la même couleur
        if ($count > 1 && $wedgeColors[$count - 1] === $wedgeColors[0]) {
            $wedgeColors[$count - 1] = 2;
        }

        // Nombre de quartiers par couleur : affiché au joueur pour qu'il choisisse en connaissance de cause
        $wedgeCounts = array_count_values($wedgeColors);
        foreach ($palette as $k => $color) {
            $palette[$k]['wedges'] = $wedgeCounts[$k] ?? 0;
        }

        // On ne peut parier que si les 4 couleurs sont présentes sur la roue
        // (sinon on pourrait mettre le ×0,5 sur une couleur qui ne sort jamais).
        $betting = $count > 0 && count($wedgeCounts) === count($palette);

        // Le gagnant est tiré ici, à chaque chargement de la page.
        $index = $count > 0 ? random_int(0, $count - 1) : null;
        $winner = $index !== null ? $inventions[$index] : null;
        $winnerColor = $index !== null ? $wedgeColors[$index] : null;

        // La flèche est en haut (0°) et la roue tourne dans le sens horaire.
        // Rotation finale = 6 tours complets - l'angle du point visé dans le quartier gagnant.
        // Le décalage aléatoire (±35 % du quartier) évite de tomber toujours pile au milieu.
        $offset = $count > 0 ? random_int(-35, 35) / 100 * $segment : 0;
        $rotation = $count > 0 ? round(360 * 6 - (($index + 0.5) * $segment + $offset), 2) : 0;

        return view('invention.roulette', [
            'inventions' => $inventions,
            'winner' => $winner,
            'segment' => $segment,
            'rotation' => $rotation,
            'palette' => $palette,
            'wedgeColors' => $wedgeColors,
            'betting' => $betting,
            // Données passées au composant Alpine de la page
            'config' => [
                'winnerColor' => $winnerColor,
                'total' => $count,
                'colors' => array_map(
                    fn ($k) => ['key' => $k, 'name' => $palette[$k]['name'], 'bg' => $palette[$k]['bg'], 'wedges' => $palette[$k]['wedges']],
                    array_keys($palette)
                ),
                // Coefficients à répartir : un ×0,5, deux ×1, un ×2.
                'choices' => [0.5, 1, 2],
                // Répartition de départ, une valeur par couleur (dans l'ordre de la palette)
                'defaultAssign' => [1, 1, 2, 0.5],
            ],
        ]);
    }

    public function store(StoreInventionRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $imagePath = $request->file('image')->store(Invention::UPLOAD_DIRECTORY, 'public');

        // Le disque ne lève pas d'exception : sans ce contrôle, l'invention serait créée sans image
        if ($imagePath === false) {
            throw ValidationException::withMessages([
                'image' => "L'image n'a pas pu être enregistrée, réessayez.",
            ])->errorBag('invention');
        }

        DB::transaction(function () use ($validated, $imagePath, $request): void {
            $invention = Invention::create([
                'nom_invention' => $validated['nom_invention'],
                'date_invention' => $validated['date_invention'],
                'description' => $validated['description'],
                'ref_image' => $imagePath,
                'createur' => $request->user()->id,
                'validee' => false,
            ]);

            $invention->themes()->attach($validated['themes']);
        });

        return redirect()->route('account')
            ->with('tab', 'pending')
            ->with('status', 'Invention envoyée ! Elle apparaîtra sur la frise une fois validée par un administrateur.');
    }
}
