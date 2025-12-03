@extends('layout.master')

@section('title', 'Transaksi Iuran')

@section('content')
<h1 class="text-2xl font-bold mb-4">Transaksi Iuran</h1>

    <!-- Form Search -->
    <form action="{{ route('transaksi.index') }}" method="GET" class="flex">
        <input type="text" name="search" placeholder="Cari warga / iuran / bulan / tahun..."
            class="border p-2 rounded-l w-64" value="{{ request('search') }}">
        <button class="bg-blue-600 text-white px-4 py-2 rounded-r">Cari</button>
    </form>
    <br>

<a href="{{ route('transaksi.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">
    + Tambah Transaksi
</a>

<table class="w-full mt-4 border">
    <thead class="bg-gray-200">
        <tr>
            <th class="p-2 border">Warga</th>
            <th class="p-2 border">Jenis Iuran</th>
            <th class="p-2 border">Bulan</th>
            <th class="p-2 border">Tahun</th>
            <th class="p-2 border">Jumlah</th>
        </tr>
    </thead>

    <tbody>
        @foreach($transaksi as $t)
        <tr>
            <td class="p-2 border">{{ $t->warga->nama ?? '-' }}</td>
            <td class="p-2 border">{{ $t->iuran->nama ?? '-'}}</td>
            <td class="p-2 border">{{ $t->bulan ?? '-'}}</td>
            <td class="p-2 border">{{ $t->tahun ?? '-'}}</td>
            <td class="p-2 border">Rp {{ number_format($t->jumlah, 0, ',', '.') ?? '-' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
