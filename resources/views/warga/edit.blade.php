@extends('layout.master')

@section('title', 'Data Warga')

@section('content')
<h1 class="text-2xl font-bold mb-4">Edit Warga</h1>

<form action="{{ route('warga.update', $warga->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>NIK</label>
    <input type="text" name="nik" value="{{ $warga->nik }}" class="border p-2 w-full">

    <label>Nama</label>
    <input type="text" name="nama" value="{{ $warga->nama }}" class="border p-2 w-full">

    <label>Jenis Kelamin</label>
    <select name="jenis_kelamin" class="border p-2 w-full">
        <option {{ $warga->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
        <option {{ $warga->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
    </select>

    <label>Tanggal Lahir</label>
    <input type="date" name="tanggal_lahir" value="{{ $warga->tanggal_lahir }}" class="border p-2 w-full">

    <label>Status Dalam Keluarga</label>
    <input type="text" name="status_dalam_keluarga" value="{{ $warga->status_dalam_keluarga }}" class="border p-2 w-full">

    <label>Masuk Dalam Keluarga</label>
    <select name="keluarga_id" class="border p-2 w-full">
        @foreach($keluargas as $k)
        <option value="{{ $k->id }}" {{ $k->id == $warga->keluarga_id ? 'selected' : '' }}>
            {{ $k->kepala_keluarga }} - ({{ $k->no_kk }})
        </option>
        @endforeach
    </select>

    <button class="bg-blue-500 text-white px-4 py-2 rounded mt-4">Update</button>
</form>
@endsection