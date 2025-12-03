@extends('layout.master')

@section('content')
<h1 class="text-2xl font-bold mb-4">Tambah Warga</h1>

<form action="{{ route('warga.store') }}" method="POST">
    @csrf

    <label>NIK</label>
    <input type="text" name="nik" class="border p-2 w-full">

    <label>Nama</label>
    <input type="text" name="nama" class="border p-2 w-full">

    <label>Jenis Kelamin</label>
    <select name="jenis_kelamin" class="border p-2 w-full">
        <option value="Laki-laki">Laki-laki</option>
        <option value="Perempuan">Perempuan</option>
    </select>

    <label>Tanggal Lahir</label>
    <input type="date" name="tanggal_lahir" class="border p-2 w-full">

    <label>Status Dalam Keluarga</label>
    <input type="text" name="status_dalam_keluarga" class="border p-2 w-full">

    <label>Masuk Dalam Keluarga (KK)</label>
    <select name="keluarga_id" class="border p-2 w-full">
        @foreach($keluargas as $k)
        <option value="{{ $k->id }}">{{ $k->kepala_keluarga }} - ({{ $k->no_kk }})</option>
        @endforeach
    </select>

    <button class="bg-blue-500 text-white px-4 py-2 rounded mt-4">Simpan</button>
</form>
@endsection
