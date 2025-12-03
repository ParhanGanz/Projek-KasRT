<?php

namespace App\Http\Controllers;

use App\Models\IuranType;
use Illuminate\Http\Request;

class IuranTypeController extends Controller
{
   public function index(Request $request)
{
    $search = $request->search;

    $types = IuranType::when($search, function($query) use ($search) {
        $query->where('nama', 'like', "%{$search}%")
              ->orWhere('jumlah', 'like', "%{$search}%");
    })->get();

    return view('iuran_types.index', compact('types', 'search'));
}


    public function create()
    {
        return view('iuran_types.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'jumlah' => 'required|numeric',
        ]);

        IuranType::create($request->all());

        return redirect()->route('iuran-types.index')
            ->with('success', 'Jenis iuran berhasil ditambahkan');
    }

    public function edit($id)
    {
        $type = IuranType::findOrFail($id);
        return view('iuran_types.edit', compact('type'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'jumlah' => 'required|numeric',
        ]);

        $type = IuranType::findOrFail($id);
        $type->update($request->all());

        return redirect()->route('iuran-types.index')
            ->with('success', 'Jenis iuran berhasil diperbarui');
    }

    public function destroy($id)
    {
        $type = IuranType::findOrFail($id);
        $type->delete();

        return redirect()->route('iuran-types.index')
            ->with('success', 'Jenis iuran berhasil dihapus');
    }
}
