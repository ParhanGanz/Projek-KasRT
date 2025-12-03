@extends('layout.master')

@section('title', 'Data Pengeluaran')

@section('content')
<div class="bg-white p-6 rounded shadow">
  <div class="flex justify-between mb-4">
    <h2 class="text-xl font-bold">Data Pengeluaran</h2>

    <form action="{{ route('pengeluaran.index') }}" method="GET" class="flex">
        <input 
            type="text" 
            name="search" 
            placeholder="Cari..." 
            value="{{ $search ?? '' }}"
            class="border px-3 py-2 rounded-l"
        >
        <button class="bg-blue-600 text-white px-4 rounded-r">
            Cari
        </button>
    </form>

    <a href="{{ route('pengeluaran.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">
        + Tambah
    </a>
</div>


    <table class="w-full border">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-2 border">#</th>
                <th class="p-2 border">Tanggal</th>
                <th class="p-2 border">Keterangan</th>
                <th class="p-2 border">Jumlah</th>
                <th class="p-2 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pengeluaran as $item)
            <tr>
                <td class="p-2 border">{{ $loop->iteration }}</td>
                <td class="p-2 border">{{ $item->tanggal }}</td>
                <td class="p-2 border">{{ $item->keterangan }}</td>
                <td class="p-2 border">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                <td class="p-2 border flex gap-2">
                    <a href="{{ route('pengeluaran.edit', $item->id) }}" class="bg-yellow-400 px-2 py-1 rounded">Edit</a>
                   
                    <form action="{{ route('pengeluaran.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus pengeluaran ini?')">
                        @csrf @method('DELETE')
                        <button class="px-3 py-1 bg-red-600 text-white rounded">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach

            @if($pengeluaran->count() == 0)
            <tr>
                <td colspan="5" class="p-4 text-center text-gray-500">
                    Tidak ada data pengeluaran.
                </td>
            </tr>
            @endif
        </tbody>
    </table>
</div>
@endsection
