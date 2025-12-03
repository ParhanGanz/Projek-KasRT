@extends('layout.master')

@section('content')
<h1 class="text-2xl font-bold mb-4">Tambah Keluarga</h1>

<form action="{{ route('keluarga.store') }}" method="POST">
    @csrf

    <label>No KK</label>
    <input type="text" name="no_kk" class="border p-2 w-full">

    <label>Kepala Keluarga</label>
    <input type="text" name="kepala_keluarga" class="border p-2 w-full">

    <label>Alamat</label>
    <input type="text" name="alamat" class="border p-2 w-full">

    <button class="bg-blue-500 text-white px-4 py-2 rounded mt-4">Simpan</button>
</form>
@endsection
