<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Mapel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GuruController extends Controller
{
    // Menampilkan data guru untuk semua pengunjung
    public function index()
    {
        $guru = Guru::with('mapel')->get();

        return view('guru.index', compact('guru'));
    }

    // Form tambah guru
    public function create()
    {
        $mapel = Mapel::all();

        return view('guru.create', compact('mapel'));
    }

    // Menyimpan guru baru
    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|max:30',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama_guru' => 'required|max:100',
            'id_mapel' => 'required|exists:tbl_mapel,id_mapel',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required',
        ]);

        $namaFoto = null;

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFoto = time() . Str::random(6) . '.' . $file->extension();

            $file->move(public_path('images'), $namaFoto);
        }

        Guru::create([
            'nip' => $request->nip,
            'foto' => $namaFoto,
            'nama_guru' => $request->nama_guru,
            'id_mapel' => $request->id_mapel,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil ditambahkan!');
    }

    // Form edit guru
    public function edit(string $id)
    {
        $guru = Guru::findOrFail($id);
        $mapel = Mapel::all();

        return view('guru.edit', compact('guru', 'mapel'));
    }

    // Memperbarui data guru
    public function update(Request $request, string $id)
    {
        $guru = Guru::findOrFail($id);

        $request->validate([
            'nip' => 'required|max:30',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama_guru' => 'required|max:100',
            'id_mapel' => 'required|exists:tbl_mapel,id_mapel',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required',
        ]);

        $namaFoto = $guru->foto;

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFoto = time() . Str::random(6) . '.' . $file->extension();

            $file->move(public_path('images'), $namaFoto);

            if ($guru->foto && file_exists(public_path('images/' . $guru->foto))) {
                unlink(public_path('images/' . $guru->foto));
            }
        }

        $guru->update([
            'nip' => $request->nip,
            'foto' => $namaFoto,
            'nama_guru' => $request->nama_guru,
            'id_mapel' => $request->id_mapel,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil diperbarui!');
    }

    // Menghapus data guru
    public function destroy(string $id)
    {
        $guru = Guru::findOrFail($id);

        if ($guru->foto && file_exists(public_path('images/' . $guru->foto))) {
            unlink(public_path('images/' . $guru->foto));
        }

        $guru->delete();

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil dihapus!');
    }
}
