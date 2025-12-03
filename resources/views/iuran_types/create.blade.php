@extends('layout.master')

@section('content')
<h1 class="text-2xl font-bold mb-4">Tambah Jenis Iuran</h1>

<form action="{{ route('iuran-types.store') }}" method="POST">
    @csrf

    <label>Nama Iuran</label>
    <input type="text" name="nama" class="border p-2 w-full">

    <label>Nominal (Rp)</label>
    <input type="number" name="jumlah" class="border p-2 w-full">

    <button class="bg-blue-500 text-white px-4 py-2 rounded mt-4">Simpan</button>
</form>
@endsection
