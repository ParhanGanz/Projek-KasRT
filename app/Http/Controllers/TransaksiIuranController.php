<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use App\Models\IuranType;
use App\Models\TransaksiIuran;
use Illuminate\Http\Request;

class TransaksiIuranController extends Controller
{
    // --- LIST DATA ---
   public function index(Request $request)
{
    $query = TransaksiIuran::with(['warga', 'iuran']);

    // Jika ada input search
    if ($request->search) {
        $search = $request->search;

        $query->whereHas('warga', function ($q) use ($search) {
            $q->where('nama', 'like', "%$search%");
        })
        ->orWhereHas('iuran', function ($q) use ($search) {
            $q->where('nama', 'like', "%$search%");
        })
        ->orWhere('bulan', 'like', "%$search%")
        ->orWhere('tahun', 'like', "%$search%");
    }

    $transaksi = $query->get();

    return view('transaksi.index', compact('transaksi'));
}


    // --- FORM CREATE ---
    public function create()
    {
        $wargas = Warga::all();
        $iuranTypes = IuranType::all();
        return view('transaksi.create', compact('wargas', 'iuranTypes'));
    }

    // --- SIMPAN DATA ---
 public function store(Request $request)
{
    // Validasi input
    $request->validate([
        'warga_id'      => 'required|exists:wargas,id',
        'iuran_type_id' => 'required|exists:iuran_types,id',
        'bulan'         => 'required',
        'tahun'         => 'required',
    ]);

    // Cek apakah transaksi sudah ada (duplikat)
    $cek = \App\Models\TransaksiIuran::where('warga_id', $request->warga_id)
        ->where('iuran_type_id', $request->iuran_type_id)
        ->where('bulan', $request->bulan)
        ->where('tahun', $request->tahun)
        ->first();

    if ($cek) {
        return back()->with('error', 'Warga ini sudah membayar iuran untuk bulan tersebut.');
    }

    // Ambil jumlah iuran otomatis
    $iuran = \App\Models\IuranType::find($request->iuran_type_id);

    // Simpan transaksi
    TransaksiIuran::create([
        'warga_id'      => $request->warga_id,
        'iuran_type_id' => $request->iuran_type_id,
        'bulan'         => $request->bulan,
        'tahun'         => $request->tahun,
        'jumlah'        => $iuran->jumlah,
    ]);

    return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil ditambahkan.');
}

}
