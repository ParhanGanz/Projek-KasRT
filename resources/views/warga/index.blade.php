@extends('layout.master')

@section('title', 'Data Warga')

@section('content')
<h1 class="text-2xl font-bold mb-4">Data Warga</h1>

<form action="{{ route('warga.index') }}" method="GET" class="mb-4 flex gap-2">
    <input type="text"
           name="search"
           value="{{ request('search') }}"
           placeholder="Cari NIK / Nama / Status..."
           class="border p-2 rounded w-64">

    <button class="bg-blue-500 text-white px-4 py-2 rounded">
        Cari
    </button>

    @if(request('search'))
    <a href="{{ route('warga.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">
        Reset
    </a>
    @endif
</form>


<a href="{{ route('warga.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">Tambah Warga</a>

@if(session('success'))
    <div class="bg-green-200 p-2 mt-3">{{ session('success') }}</div>
@endif

<table class="w-full mt-4 border">
    <thead>
        <tr class="bg-gray-200">
            <th class="p-2 border">NIK</th>
            <th class="p-2 border">Nama</th>
            <th class="p-2 border">Jenis Kelamin</th>
            <th class="p-2 border">Tanggal Lahir</th>
            <th class="p-2 border">Status</th>
            <th class="p-2 border">Keluarga</th>
            <th class="p-2 border">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($wargas as $w)
        <tr>
            <td class="p-2 border">{{ $w->nik }}</td>
            <td class="p-2 border">{{ $w->nama }}</td>
            <td class="p-2 border">{{ $w->jenis_kelamin }}</td>
            <td class="p-2 border">{{ $w->tanggal_lahir }}</td>
            <td class="p-2 border">{{ $w->status_dalam_keluarga }}</td>
            <td class="p-2 border">{{ $w->keluarga->kepala_keluarga }}</td>
            <td class="p-2 border flex gap-2">
                <a href="{{ route('warga.edit', $w->id) }}" class="bg-yellow-400 px-2 py-1 rounded">Edit</a>

                <form action="{{ route('warga.destroy', $w->id) }}" method="POST">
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
