@extends('layout.master')

@section('title', 'Laporan Keuangan')

@section('content')

<div class="bg-white p-8 rounded-xl shadow-lg border">

    <div class="flex justify-between items-center mb-6">
        <div>
            
            <h2 class="text-2xl font-bold text-gray-800">📊 Laporan Keuangan Kas RT</h2>
            <p class="text-gray-500 text-sm">Rekap keseluruhan pemasukan & pengeluaran</p>
        </div>

        <a href="{{ route('laporan.pdf') }}"
           class="bg-blue-600 text-white px-5 py-2 rounded-lg shadow hover:bg-blue-700 transition">
            📄 Cetak PDF
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4">

        <!-- Pemasukan -->
        <div class="bg-green-50 border-l-4 border-green-500 p-5 rounded-lg shadow-sm">
            <h3 class="text-lg font-semibold text-green-700">Total Pemasukan</h3>
            <p class="text-3xl font-bold text-green-600 mt-2">
                Rp {{ number_format($totalPemasukan,0,',','.') }}
            </p>
        </div>

        <!-- Pengeluaran -->
        <div class="bg-red-50 border-l-4 border-red-500 p-5 rounded-lg shadow-sm">
            <h3 class="text-lg font-semibold text-red-700">Total Pengeluaran</h3>
            <p class="text-3xl font-bold text-red-600 mt-2">
                Rp {{ number_format($totalPengeluaran,0,',','.') }}
            </p>
        </div>

        <!-- Saldo -->
        <div class="bg-blue-50 border-l-4 border-blue-500 p-5 rounded-lg shadow-sm">
            <h3 class="text-lg font-semibold text-blue-700">Saldo Saat Ini</h3>
            <p class="text-3xl font-bold text-blue-600 mt-2">
                Rp {{ number_format($saldo,0,',','.') }}
            </p>
        </div>

    </div>

    <div class="mt-8">
        <h3 class="text-xl font-semibold mb-4 text-gray-700">📅 Detail Laporan</h3>

        <p class="text-gray-600">
            Laporan ini berisi total keluar masuk kas RT mulai dari awal pencatatan hingga hari ini.
            Anda dapat mencetak laporan ini dalam bentuk PDF menggunakan tombol *Cetak PDF* di atas.
        </p>
    </div>

</div>

@endsection
