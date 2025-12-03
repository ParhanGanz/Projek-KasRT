@extends('layout.master')

@section('title', 'Tambah Pengeluaran')

@section('content')
<div class="bg-white p-6 rounded shadow">

    <form action="{{ route('pengeluaran.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="block font-bold">Tanggal</label>
            <input type="date" name="tanggal" class="w-full p-2 border rounded" required>
        </div>

        <div class="mb-3">
            <label class="block font-bold">Keterangan</label>
            <input type="text" name="keterangan" class="w-full p-2 border rounded" required>
        </div>

        <div class="mb-3">
            <label class="block font-bold">Jumlah (Rp)</label>
            <input type="number" name="jumlah" class="w-full p-2 border rounded" required>
        </div>
        
        <button class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
       <a href="{{ route('pemasukan.index') }}" 
   class="inline-block mb-4 px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
    Kembali
</a>
    </form>

</div>
@endsection
