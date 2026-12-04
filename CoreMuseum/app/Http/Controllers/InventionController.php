<?php

namespace App\Http\Controllers;

use App\Models\Invention;

class InventionController extends Controller
{
    public function detail(Invention $invention)
    {
        abort_unless($invention->validee || session('user')?->role === 'admin', 403);

        return view('invention.exemple', ['invention' => $invention]);
    }

    public function all()
    {
        $inventions = Invention::query()
            ->where('validee', true)
            ->orderBy('date_invention')
            ->get();

        return view('home', ['inventions' => $inventions]);
    }

    public function roulette()
    {
        $inventions = Invention::where('validee', true)
            ->orderBy('id')
            ->get(['id', 'nom_invention', 'date_invention']);

        $count = $inventions->count();
        $segment = $count > 0 ? 360 / $count : 360;

        $index = $count > 0 ? random_int(0, $count - 1) : null;
        $winner = $index !== null ? $inventions[$index] : null;

        $offset = $count > 0 ? random_int(-35, 35) / 100 * $segment : 0;
        $rotation = $count > 0 ? round(360 * 6 - (($index + 0.5) * $segment + $offset), 2) : 0;

        return view('invention.roulette', [
            'inventions' => $inventions,
            'winner' => $winner,
            'segment' => $segment,
            'rotation' => $rotation,
        ]);
    }
}
