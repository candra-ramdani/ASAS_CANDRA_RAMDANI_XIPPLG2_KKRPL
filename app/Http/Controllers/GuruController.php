<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Mapel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GuruController extends Controller
{
    // Menampilkan data guru
    public function index()
    {
        $guru = Guru::with('mapel')->get();

        return view('guru.index', compact('guru'));
    }

    // Form tambah guru
    public function create()
    {
        return view('guru.create');
    }

    // Menyimpan guru baru
    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|max:30',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama_guru' => 'required|max:100',
            'nama_mapel' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required',
        ]);

        // Mencari atau membuat mata pelajaran baru
        $mapel = Mapel::firstOrCreate([
            'nama_mapel' => trim($request->nama_mapel)
        ]);

        // Upload foto
        $namaFoto = null;

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');

            $namaFoto = time() . Str::random(6) . '.' . $file->extension();

            $file->move(public_path('images'), $namaFoto);
        }

        // Menyimpan data guru
        Guru::create([
            'nip' => $request->nip,
            'foto' => $namaFoto,
            'nama_guru' => $request->nama_guru,
            'id_mapel' => $mapel->id_mapel,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil ditambahkan!');
    }

    // Form edit guru
    public function edit(string $id)
    {
        $guru = Guru::with('mapel')->findOrFail($id);

        return view('guru.edit', compact('guru'));
    }
}