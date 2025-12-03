<?php

namespace App\Http\Controllers;

use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        $totalPemasukan = Pemasukan::sum('jumlah');
        $totalPengeluaran = Pengeluaran::sum('jumlah');
        $saldo = $totalPemasukan - $totalPengeluaran;

        return view('laporan.index', compact(
            'totalPemasukan',
            'totalPengeluaran',
            'saldo'
        ));
    }

    public function pdf()
    {
        $totalPemasukan = Pemasukan::sum('jumlah');
        $totalPengeluaran = Pengeluaran::sum('jumlah');
        $saldo = $totalPemasukan - $totalPengeluaran;

        $pdf = Pdf::loadView('laporan.pdf', compact(
            'totalPemasukan',
            'totalPengeluaran',
            'saldo'
        ));

        return $pdf->download('laporan-kas-rt.pdf');
    }
}
