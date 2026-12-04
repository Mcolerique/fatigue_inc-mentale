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
}