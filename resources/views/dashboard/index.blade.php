@extends('layout.master')

@section('title', 'Dashboard')

@section('content')

{{-- GRID RINGKASAN --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <!-- Total Pemasukan -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-lg font-semibold mb-2">Total Pemasukan</h2>
        <p class="text-3xl font-bold text-green-600">
            Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
        </p>
    </div>

    <!-- Total Pengeluaran -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-lg font-semibold mb-2">Total Pengeluaran</h2>
        <p class="text-3xl font-bold text-red-500">
            Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
        </p>
    </div>

    <!-- Saldo -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-lg font-semibold mb-2">Saldo Saat Ini</h2>
        <p class="text-3xl font-bold text-blue-500">
            Rp {{ number_format($saldo, 0, ',', '.') }}
        </p>
    </div>

</div>

{{-- GRAFIK --}}
<div class="bg-white p-6 rounded-lg shadow mt-8">
    <h2 class="text-xl font-semibold mb-4">Grafik Pemasukan & Pengeluaran</h2>
    <canvas id="grafikKas" height="100"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('grafikKas').getContext('2d');

    const bulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

    const pemasukanData = Array(12).fill(0);
    const pengeluaranData = Array(12).fill(0);

    @foreach ($grafikPemasukan as $g)
        pemasukanData[{{ $g->bulan - 1 }}] = {{ $g->total }};
    @endforeach

    @foreach ($grafikPengeluaran as $g)
        pengeluaranData[{{ $g->bulan - 1 }}] = {{ $g->total }};
    @endforeach

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: bulan,
            datasets: [
                {
                    label: 'Pemasukan',
                    data: pemasukanData,
                    borderWidth: 3,
                    borderColor: 'green',
                    backgroundColor: 'rgba(0,128,0,0.3)',
                    tension: 0.3
                },
                {
                    label: 'Pengeluaran',
                    data: pengeluaranData,
                    borderWidth: 3,
                    borderColor: 'red',
                    backgroundColor: 'rgba(255,0,0,0.3)',
                    tension: 0.3
                }
            ]
        }
    });
</script>

@endsection