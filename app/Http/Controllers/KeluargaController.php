<?php

namespace App\Http\Controllers;

use App\Models\Keluarga;
use Illuminate\Http\Request;

class KeluargaController extends Controller
{
    // Tampilkan semua keluarga
    public function index(Request $request)
    {
        $search = $request->search;

        $keluargas = Keluarga::when($search, function ($query) use ($search) {
            $query->where('no_kk', 'like', "%$search%")
                ->orWhere('kepala_keluarga', 'like', "%$search%")
                ->orWhere('alamat', 'like', "%$search%");
        })->get();

        return view('keluarga.index', compact('keluargas', 'search'));
    }


    // Form tambah keluarga
    public function create()
    {
        return view('keluarga.create');
    }

    // Simpan data keluarga baru
    public function store(Request $request)
    {
        $request->validate([
            'no_kk' => 'required|unique:keluargas',
            'kepala_keluarga' => 'required',
            'alamat' => 'required',
        ]);

        Keluarga::create($request->all());

        return redirect()->route('keluarga.index')->with('success', 'Data keluarga berhasil ditambah');
    }

    // Form edit keluarga
    public function edit($id)
    {
        $keluarga = Keluarga::findOrFail($id);
        return view('keluarga.edit', compact('keluarga'));
    }

    // Update data keluarga
    public function update(Request $request, $id)
    {
        $request->validate([
            'no_kk' => 'required',
            'kepala_keluarga' => 'required',
            'alamat' => 'required',
        ]);

        $keluarga = Keluarga::findOrFail($id);
        $keluarga->update($request->all());

        return redirect()->route('keluarga.index')->with('success', 'Data keluarga berhasil diupdate');
    }

    // Hapus data keluarga
    public function destroy($id)
    {
        $keluarga = Keluarga::findOrFail($id);
        $keluarga->delete();

        return redirect()->route('keluarga.index')->with('success', 'Data keluarga berhasil dihapus');
    }
}
