<?php

namespace App\Http\Controllers;

use App\Models\Mapel;

class MapelController extends Controller
{
    // Menampilkan data mata pelajaran
    public function index()
    {
        $mapel = Mapel::all();

        return view('mapel.index', compact('mapel'));
    }
}
