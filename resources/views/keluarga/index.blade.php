@extends('layout.master')

@section('title', 'Data Keluarga')

@section('content')
<h1 class="text-2xl font-bold mb-4">Data Keluarga</h1>

<form method="GET" action="{{ route('keluarga.index') }}" class="flex gap-2 mt-4">
    <input type="text" name="search" value="{{ $search }}"
           placeholder="Cari No KK / Nama Kepala / Alamat..."
           class="border p-2 rounded w-64">

    <button class="bg-blue-600 text-white px-4 py-2 rounded">Cari</button>

    @if(request()->search)
        <a href="{{ route('keluarga.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded">
            Reset
        </a>
    @endif
</form>

<br>

<a href="{{ route('keluarga.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">Tambah Keluarga</a>

@if(session('success'))
    <div class="bg-green-200 p-2 mt-3">{{ session('success') }}</div>
@endif

<table class="w-full mt-4 border">
    <thead>
        <tr class="bg-gray-200">
            <th class="p-2 border">No KK</th>
            <th class="p-2 border">Kepala Keluarga</th>
            <th class="p-2 border">Alamat</th>
            <th class="p-2 border">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($keluargas as $k)
        <tr>
            <td class="p-2 border">{{ $k->no_kk }}</td>
            <td class="p-2 border">{{ $k->kepala_keluarga }}</td>
            <td class="p-2 border">{{ $k->alamat }}</td>
            <td class="p-2 border flex gap-2">
                <a href="{{ route('keluarga.edit', $k->id) }}" class="bg-yellow-400 px-2 py-1 rounded">Edit</a>
                <form action="{{ route('keluarga.destroy', $k->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Hapus data?')" class="bg-red-500 text-white px-2 py-1 rounded">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
