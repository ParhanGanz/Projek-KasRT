@extends('layout.master')

@section('title', 'Pengaturan Akun')

@section('content')

<div class="py-16 bg-gray-50 min-h-screen">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="mb-12 flex flex-col sm:flex-row sm:items-center sm:justify-between border-b border-gray-200 pb-6">
            <div class="flex items-center gap-5">
                <div class="w-20 h-20 bg-indigo-600 text-white rounded-full flex items-center justify-center text-4xl font-extrabold shadow-lg ring-4 ring-indigo-200 ring-opacity-50">
                    {{-- Pastikan Auth::user() tersedia --}}
                    @if(Auth::check())
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    @else
                        U
                    @endif
                </div>

                <div>
                    <p class="text-sm font-semibold uppercase tracking-wider text-indigo-600">Pengaturan</p>
                    <h2 class="text-3xl font-extrabold text-gray-900 leading-tight">Profil Akun Saya</h2>
                    <p class="text-gray-500 mt-1 text-md">Kelola data pribadi, keamanan kata sandi, dan hapus akun.</p>
                </div>
            </div>
            
            {{-- Tombol Aksi Tambahan (Opsional) --}}
            {{-- <a href="/dashboard" class="mt-4 sm:mt-0 text-indigo-600 hover:text-indigo-800 font-semibold flex items-center gap-1">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard
            </a> --}}
        </div>

        <div class="grid lg:grid-cols-3 gap-8 space-y-8 lg:space-y-0">

            <div class="lg:col-span-2 space-y-8">

                <div class="bg-white p-6 sm:p-10 rounded-2xl shadow-2xl border border-gray-100 transition duration-300 hover:shadow-indigo-100" data-aos="fade-up">
                    <header class="mb-6">
                        <h3 class="text-2xl font-bold text-gray-900 flex items-center gap-3">
                            <i class="fa-solid fa-address-card text-indigo-500"></i>
                            Informasi Dasar Akun
                        </h3>
                        <p class="mt-1 text-md text-gray-500">
                            Perbarui nama dan alamat email yang terkait dengan akun Anda.
                        </p>
                    </header>

                    <div class="pt-4 border-t border-gray-100">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div class="bg-white p-6 sm:p-10 rounded-2xl shadow-2xl border border-gray-100 transition duration-300 hover:shadow-green-100" data-aos="fade-up" data-aos-delay="150">
                    <header class="mb-6">
                        <h3 class="text-2xl font-bold text-gray-900 flex items-center gap-3">
                            <i class="fa-solid fa-key text-green-600"></i>
                            Perbarui Kata Sandi
                        </h3>
                        <p class="mt-1 text-md text-gray-500">
                            Gunakan kata sandi yang kuat dan unik untuk melindungi akun Anda.
                        </p>
                    </header>

                    <div class="pt-4 border-t border-gray-100">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </div>
            
            <div class="lg:col-span-1 space-y-8">
                
                <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100" data-aos="fade-up" data-aos-delay="300">
                    <header class="mb-4">
                        <h3 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                            <i class="fa-solid fa-bell text-yellow-600"></i>
                            Notifikasi
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Kelola preferensi notifikasi email.
                        </p>
                    </header>
                    <div class="pt-4 border-t border-gray-100">
                        {{-- Placeholder untuk form notifikasi --}}
                        <p class="text-sm text-gray-400">Form pengaturan notifikasi akan dimuat di sini...</p>
                    </div>
                </div>

                <div class="bg-red-50 p-6 rounded-2xl shadow-2xl border-2 border-red-200 transition duration-300 hover:shadow-red-200" data-aos="fade-up" data-aos-delay="450">
                    <header class="mb-4">
                        <h3 class="text-xl font-bold text-red-700 flex items-center gap-2">
                            <i class="fa-solid fa-fire-flame-curved text-red-500"></i>
                            Hapus Akun Permanen
                        </h3>
                        <p class="mt-1 text-sm text-gray-700">
                            Tindakan ini tidak dapat dibatalkan. Semua data akan hilang.
                        </p>
                    </header>

                    <div class="pt-4 border-t border-red-200">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

@endsection