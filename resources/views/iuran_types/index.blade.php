@extends('layout.master')

@section('title', 'Jenis Iuran')

@section('content')
<h1 class="text-2xl font-bold mb-4">Jenis Iuran</h1>

<!-- FORM SEARCH -->
<form method="GET" action="{{ route('iuran-types.index') }}" class="mb-4 flex gap-2">
    <input type="text"
           name="search"
           value="{{ $search ?? '' }}"
           placeholder="Cari jenis iuran..."
           class="border p-2 rounded w-64">

    <button class="bg-blue-500 text-white px-4 py-2 rounded">
        Cari
    </button>

    @if(!empty($search))
        <a href="{{ route('iuran-types.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded">
            Reset
        </a>
    @endif
</form>

<a href="{{ route('iuran-types.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">
    Tambah Jenis Iuran
</a>

@if(session('success'))
    <div class="bg-green-200 p-2 mt-3">{{ session('success') }}</div>
@endif

<table class="w-full mt-4 border">
    <thead class="bg-gray-200">
        <tr>
            <th class="p-2 border">Nama Iuran</th>
            <th class="p-2 border">Nominal</th>
            <th class="p-2 border">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($types as $t)
        <tr>
            <td class="p-2 border">{{ $t->nama }}</td>
            <td class="p-2 border">Rp {{ number_format($t->jumlah, 0, ',', '.') }}</td>
            <td class="p-2 border flex gap-3">
                <a href="{{ route('iuran-types.edit', $t->id) }}" class="bg-yellow-400 px-2 py-1 rounded">Edit</a>

                <form action="{{ route('iuran-types.destroy', $t->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Hapus?')" class="bg-red-500 text-white px-2 py-1 rounded">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
