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
}
