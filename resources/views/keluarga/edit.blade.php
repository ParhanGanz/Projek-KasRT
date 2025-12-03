@extends('layout.master')

@section('content')
<h1 class="text-2xl font-bold mb-4">Edit Keluarga</h1>

<form action="{{ route('keluarga.update', $keluarga->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>No KK</label>
    <input type="text" name="no_kk" value="{{ $keluarga->no_kk }}" class="border p-2 w-full">

    <label>Kepala Keluarga</label>
    <input type="text" name="kepala_keluarga" value="{{ $keluarga->kepala_keluarga }}" class="border p-2 w-full">

    <label>Alamat</label>
    <input type="text" name="alamat" value="{{ $keluarga->alamat }}" class="border p-2 w-full">

    <button class="bg-blue-500 text-white px-4 py-2 rounded mt-4">Update</button>
</form>
@endsection
