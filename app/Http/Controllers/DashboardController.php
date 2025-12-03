<?php

namespace App\Http\Controllers;

use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
   public function index()
{
    $totalPemasukan = Pemasukan::sum('jumlah');
    $totalPengeluaran = Pengeluaran::sum('jumlah');
    $saldo = $totalPemasukan - $totalPengeluaran;

    // Grafik
    $grafikPemasukan = Pemasukan::selectRaw('MONTH(tanggal) as bulan, SUM(jumlah) as total')
        ->groupBy('bulan')
        ->get();

    $grafikPengeluaran = Pengeluaran::selectRaw('MONTH(tanggal) as bulan, SUM(jumlah) as total')
        ->groupBy('bulan')
        ->get();

    return view('dashboard.index', compact(
        'totalPemasukan',
        'totalPengeluaran',
        'saldo',
        'grafikPemasukan',
        'grafikPengeluaran',
    ));
}

}
