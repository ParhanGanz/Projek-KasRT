@extends('layout.master')

@section('title', 'Edit Pengeluaran')

@section('content')
<div class="bg-white p-6 rounded shadow">

    <form action="{{ route('pengeluaran.update', $pengeluaran->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label class="block font-bold">Tanggal</label>
            <input type="date" name="tanggal" class="w-full p-2 border rounded" value="{{ $pengeluaran->tanggal }}" required>
        </div>

        <div class="mb-3">
            <label class="block font-bold">Keterangan</label>
            <input type="text" name="keterangan" class="w-full p-2 border rounded" value="{{ $pengeluaran->keterangan }}" required>
        </div>

        <div class="mb-3">
            <label class="block font-bold">Jumlah (Rp)</label>
            <input type="number" name="jumlah" class="w-full p-2 border rounded" value="{{ $pengeluaran->jumlah }}" required>
        </div>
        <button class="bg-blue-500 text-white px-4 py-2 rounded mt-4">Update</button>
        <a href="{{ route('pengeluaran.index') }}" 
        class="inline-block mb-4 px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
        Kembali
        </a>

    </form>

</div>
@endsection
