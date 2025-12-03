<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Kas RT</title>

    {{-- Tailwind via Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Font Awesome --}}
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-gray-100 font-sans">

<div class="flex">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-white h-screen shadow-xl fixed border-r flex flex-col justify-between">

        <!-- Logo -->
        <div>
            <div class="p-6 text-2xl font-extrabold border-b text-blue-600 tracking-wide flex items-center gap-2">
                <i class="fa-solid fa-building-columns text-blue-600"></i>
                Kas RT
            </div>

            <!-- Menu -->
            <nav class="p-4 space-y-1">

                @php
                    $active = fn($r) => request()->is($r) ? 'bg-blue-100 text-blue-700 font-semibold' : 'text-gray-700';
                @endphp

                <a href="/dashboard"
                   class="flex items-center gap-3 p-3 rounded-lg hover:bg-blue-50 transition {{ $active('dashboard') }}">
                    <i class="fa-solid fa-chart-line w-6"></i> Dashboard
                </a>

                <a href="/keluarga"
                   class="flex items-center gap-3 p-3 rounded-lg hover:bg-blue-50 transition {{ $active('keluarga*') }}">
                    <i class="fa-solid fa-people-roof w-6"></i> Data Keluarga
                </a>

                <a href="/warga"
                   class="flex items-center gap-3 p-3 rounded-lg hover:bg-blue-50 transition {{ $active('warga*') }}">
                    <i class="fa-solid fa-user-group w-6"></i> Data Warga
                </a>

                <a href="{{ route('iuran-types.index') }}"
                   class="flex items-center gap-3 p-3 rounded-lg hover:bg-blue-50 transition {{ $active('iuran-types*') }}">
                    <i class="fa-solid fa-tags w-6"></i> Jenis Iuran
                </a>

                <a href="/transaksi"
                   class="flex items-center gap-3 p-3 rounded-lg hover:bg-blue-50 transition {{ $active('transaksi*') }}">
                    <i class="fa-solid fa-right-left w-6"></i> Transaksi Iuran
                </a>

                <a href="/pemasukan"
                   class="flex items-center gap-3 p-3 rounded-lg hover:bg-blue-50 transition {{ $active('pemasukan*') }}">
                    <i class="fa-solid fa-arrow-down-wide-short w-6"></i> Pemasukan
                </a>

                <a href="/pengeluaran"
                   class="flex items-center gap-3 p-3 rounded-lg hover:bg-blue-50 transition {{ $active('pengeluaran*') }}">
                    <i class="fa-solid fa-arrow-up-wide-short w-6"></i> Pengeluaran
                </a>

                <a href="/laporan"
                   class="flex items-center gap-3 p-3 rounded-lg hover:bg-blue-50 transition {{ $active('laporan*') }}">
                    <i class="fa-solid fa-file-lines w-6"></i> Laporan
                </a>

            </nav>
        </div>

        <!-- Profile + Logout -->
        <div class="p-4 border-t">

            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-3 p-3 rounded-lg hover:bg-blue-50 transition {{ $active('profile*') }}">
                <i class="fa-solid fa-user-gear w-6"></i> Profile
            </a>

            <form action="/logout" method="POST" class="mt-2">
                @csrf
                <button
                    class="flex items-center gap-3 p-3 w-full text-left bg-red-500 hover:bg-red-600 text-white rounded-lg shadow transition">
                    <i class="fa-solid fa-right-from-bracket w-6"></i> Logout
                </button>
            </form>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="ml-64 w-full min-h-screen">

        <!-- TOP NAVBAR -->
        <header class="bg-white p-5 shadow-md border-b flex justify-between items-center sticky top-0 z-50">
            <h1 class="text-xl font-semibold text-gray-700 flex items-center gap-2">
                <i class="fa-solid fa-circle-dot text-blue-500"></i>
                @yield('title')
            </h1>
        </header>

        <!-- PAGE CONTENT -->
        <div class="p-8 animate-fadeIn">
            @yield('content')
        </div>

    </main>

</div>

</body>
</html>
