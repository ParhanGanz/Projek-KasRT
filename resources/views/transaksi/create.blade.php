@extends('layout.master')

@section('content')
<h1 class="text-2xl font-bold mb-4">Tambah Transaksi Iuran</h1>

@if(session('error'))
    <div class="bg-red-100 text-red-700 p-2 rounded mb-3">
        {{ session('error') }}
    </div>
@endif


<form action="{{ route('transaksi.store') }}" method="POST">
    @csrf

    <div class="mb-4">
        <label>Nama Warga</label>
        <select name="warga_id" class="w-full border px-2 py-1">
            <option value="">-- pilih warga --</option>
            @foreach($wargas as $w)
            <option value="{{ $w->id }}">{{ $w->nama }} ({{ $w->nik }})</option>
            @endforeach
        </select>
    </div>

    <div class="mb-4">
        <label>Jenis Iuran</label>
        <select name="iuran_type_id" class="w-full border px-2 py-1">
            @foreach($iuranTypes as $i)
            <option value="{{ $i->id }}">{{ $i->nama }} - Rp {{ number_format($i->jumlah) }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-4">
        <label>Bulan</label>
        <input type="text" name="bulan" class="w-full border px-2 py-1" placeholder="contoh: Januari">
    </div>

    <div class="mb-4">
        <label>Tahun</label>
        <input type="number" name="tahun" class="w-full border px-2 py-1">
    </div>

    <div class="mb-4">
        <label>Jumlah</label>
        <input type="number" name="jumlah" class="w-full border px-2 py-1">
    </div>

    <button class="bg-green-600 text-white px-4 py-2 rounded">Simpan</button>
</form>
@endsection
