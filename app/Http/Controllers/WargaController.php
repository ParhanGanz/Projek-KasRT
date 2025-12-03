<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use App\Models\Keluarga;
use Illuminate\Http\Request;

class WargaController extends Controller
{
public function index(Request $request)
{
    $query = Warga::with('keluarga');

    if ($request->has('search')) {
        $search = $request->search;

        $query->where(function($q) use ($search) {
            $q->where('nik', 'like', "%$search%")
              ->orWhere('nama', 'like', "%$search%")
              ->orWhere('status_dalam_keluarga', 'like', "%$search%");
        });
    }

    $wargas = $query->get();

    return view('warga.index', compact('wargas'));
}


    public function create()
    {
        $keluargas = Keluarga::all();
        return view('warga.create', compact('keluargas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|unique:wargas',
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'tanggal_lahir' => 'required',
            'status_dalam_keluarga' => 'required',
            'keluarga_id' => 'required',
        ]);

        Warga::create($request->all());

        return redirect()->route('warga.index')->with('success', 'Data warga berhasil ditambah');
    }

    public function edit($id)
    {
        $warga = Warga::findOrFail($id);
        $keluargas = Keluarga::all();
        return view('warga.edit', compact('warga', 'keluargas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nik' => 'required',
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'tanggal_lahir' => 'required',
            'status_dalam_keluarga' => 'required',
            'keluarga_id' => 'required',
        ]);

        $warga = Warga::findOrFail($id);
        $warga->update($request->all());

        return redirect()->route('warga.index')->with('success', 'Data warga berhasil diupdate');
    }

    public function destroy($id)
    {
        $warga = Warga::findOrFail($id);
        $warga->delete();

        return redirect()->route('warga.index')->with('success', 'Data warga berhasil dihapus');
    }
}
