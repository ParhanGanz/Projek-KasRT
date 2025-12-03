<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Kas RT — Transparan, Modern, Profesional</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">

    <style>
        /* Menggunakan font Inter secara default */
        body {
            font-family: 'Inter', sans-serif;
        }
        /* Latar belakang hero yang lebih dinamis */
        .hero-bg {
            /* Perubahan gradient agar lebih gelap, dalam, dan fokus */
            background: radial-gradient(circle at center top, rgba(17, 24, 39, 0.95), #0f172a 75%);
        }
        /* Efek Glassmorphism yang lebih tegas */
        .glass {
            background: rgba(255, 255, 255, 0.08); /* Sedikit lebih terang */
            backdrop-filter: blur(25px); /* Blur lebih kuat */
            border: 1px solid rgba(255, 255, 255, 0.15); /* Border lebih jelas */
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.2);
        }
        /* Tombol dengan efek Glow yang lebih elegan */
        .glow-btn {
            box-shadow: 0 0 15px rgba(34,197,94,0.6);
            transition: all 0.3s ease;
        }
        .glow-btn:hover {
            box-shadow: 0 0 30px rgba(34,197,94,1), 0 0 5px rgba(34,197,94,0.3);
            transform: translateY(-2px); /* Efek sedikit naik saat hover */
        }
        /* Styling untuk card fitur */
        .feature-card {
            transition: all 0.3s ease;
            cursor: default;
        }
        .feature-card:hover {
            border-color: #4ade80; /* Border berubah warna saat hover */
            box-shadow: 0 10px 20px rgba(34,197,94,0.15);
            transform: translateY(-5px); /* Efek melayang saat hover */
        }
    </style>
</head>

<body class="hero-bg text-white antialiased">

    <header class="fixed top-0 left-0 w-full z-50 glass">
        <div class="max-w-7xl mx-auto flex items-center justify-between p-4">
            <h1 class="text-3xl font-extrabold text-green-400 tracking-wider">KasRT<span class="text-white">+</span></h1>

            <nav class="hidden md:flex gap-10 text-gray-300 font-medium">
                <a href="#" class="hover:text-green-400 transition">Beranda</a>
                <a href="#fitur" class="hover:text-green-400 transition">Fitur Unggulan</a>
                <a href="#tentang" class="hover:text-green-400 transition">Tentang Kami</a>
            </nav>

            <a href="/login" class="px-6 py-2.5 bg-green-500 rounded-full glow-btn font-semibold text-sm">
                Masuk
            </a>
        </div>
    </header>

    <section class="pt-40 pb-32 px-6 overflow-hidden">
        <div class="max-w-7xl mx-auto grid md:grid-cols-12 gap-12 items-center">
            
            <div class="md:col-span-7" data-aos="fade-right" data-aos-duration="1200">
                <p class="text-green-400 font-semibold uppercase tracking-widest mb-3 text-sm">SOLUSI KEUANGAN RT MODERN</p>

                <h2 class="text-6xl lg:text-7xl font-extrabold leading-tight">
                    Kelola Kas RT <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-300 to-green-500">Transparan & Digital</span>
                </h2>

                <p class="mt-6 text-gray-300 text-xl max-w-lg">
                    Sistem Kas RT modern yang otomatis mencatat iuran, pengeluaran, dan menyajikan laporan keuangan secara real-time untuk transparansi penuh.
                </p>

                <div class="mt-12 flex flex-col sm:flex-row gap-4">
                    <a href="/register"
                       class="px-9 py-4 bg-green-500 rounded-full font-bold text-lg glow-btn text-center">
                        Mulai Gratis 7 Hari
                    </a>

                    <a href="#fitur"
                       class="px-9 py-4 border border-gray-600 rounded-full font-bold text-lg text-center hover:border-green-400 hover:text-green-400 transition">
                        Pelajari Fitur
                    </a>
                </div>
            </div>

            <div class="md:col-span-5 relative mt-10 md:mt-0" data-aos="zoom-in" data-aos-duration="1200" data-aos-delay="300">
                
            </div>
        </div>
    </section>

    <section class="py-24 px-6">
        <div class="max-w-7xl mx-auto text-center">
            <h3 class="text-3xl font-bold text-white mb-12">Kenapa Harus Pindah ke KasRT+?</h3>
            <div class="grid md:grid-cols-3 gap-10">
                
                <div class="p-6 rounded-xl border border-white/10 bg-white/5 feature-card" data-aos="fade-up">
                    <div class="text-5xl mb-4">✨</div>
                    <h4 class="text-xl font-bold text-green-300 mb-2">Transparansi Penuh</h4>
                    <p class="text-gray-400">Setiap warga dapat melihat laporan keuangan RT secara real-time dari perangkat mereka.</p>
                </div>

                <div class="p-6 rounded-xl border border-white/10 bg-white/5 feature-card" data-aos="fade-up" data-aos-delay="150">
                    <div class="text-5xl mb-4">🤖</div>
                    <h4 class="text-xl font-bold text-green-300 mb-2">Pencatatan Otomatis</h4>
                    <p class="text-gray-400">Kesalahan manual diminimalisir. Transaksi dan saldo terhitung otomatis.</p>
                </div>

                <div class="p-6 rounded-xl border border-white/10 bg-white/5 feature-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="text-5xl mb-4">📱</div>
                    <h4 class="text-xl font-bold text-green-300 mb-2">Akses Mudah</h4>
                    <p class="text-gray-400">Dapat diakses kapan saja, di mana saja, baik oleh pengurus maupun warga.</p>
                </div>

            </div>
        </div>
    </section>

    <section id="fitur" class="py-24 px-6 bg-white/5 border-t border-white/10">
        <div class="max-w-7xl mx-auto text-center mb-16">
            <h3 class="text-4xl font-extrabold text-green-300">Fitur Unggulan Kami</h3>
            <p class="text-gray-300 mt-4 text-xl max-w-2xl mx-auto">Dirancang spesifik untuk kebutuhan administrasi Rukun Tetangga di Indonesia.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-10 max-w-7xl mx-auto">

            <div class="glass p-8 rounded-2xl feature-card" data-aos="fade-up">
                <div class="text-4xl mb-4 text-green-400">👤</div>
                <h4 class="text-2xl font-bold mb-3">Manajemen Data Warga</h4>
                <p class="text-gray-300">Kelola informasi kepala keluarga, nomor rumah, dan status iuran dengan rapi dan terpusat.</p>
            </div>

            <div class="glass p-8 rounded-2xl feature-card" data-aos="fade-up" data-aos-delay="150">
                <div class="text-4xl mb-4 text-green-400">💸</div>
                <h4 class="text-2xl font-bold mb-3">Pencatatan Kas Fleksibel</h4>
                <p class="text-gray-300">Catat Pemasukan (iuran, donasi) dan Pengeluaran (operasional, acara) dengan kategori yang jelas.</p>
            </div>

            <div class="glass p-8 rounded-2xl feature-card" data-aos="fade-up" data-aos-delay="300">
                <div class="text-4xl mb-4 text-green-400">📈</div>
                <h4 class="text-2xl font-bold mb-3">Laporan Real-Time & Audit</h4>
                <p class="text-gray-300">Visualisasi data saldo, total per bulan, dan riwayat transaksi yang siap dicetak untuk rapat warga.</p>
            </div>
            
        </div>
    </section>
    
    <section class="py-24 px-6">
        <div class="max-w-4xl mx-auto text-center p-12 bg-green-500/10 rounded-3xl border border-green-500/30" data-aos="zoom-in" data-aos-duration="1000">
            <h3 class="text-4xl font-extrabold mb-4 text-green-300">Siap untuk RT yang Lebih Maju?</h3>
            <p class="text-xl text-gray-200 mb-8">Ubah cara Anda mengelola kas RT dari manual menjadi digital dan transparan.</p>
            <a href="/register" class="px-10 py-4 bg-green-500 rounded-full font-bold text-xl glow-btn hover:bg-green-600 transition">
                Daftar & Coba Gratis Sekarang
            </a>
        </div>
    </section>

    <section id="tentang" class="py-24 px-6 border-t border-white/10">
        <div class="max-w-6xl mx-auto text-center">
            <h3 class="text-4xl font-bold text-green-300 mb-6">Misi Kami</h3>
            <p class="text-gray-300 text-xl max-w-4xl mx-auto leading-relaxed">
                KasRT+ didirikan dengan misi untuk **mendigitalisasi administrasi RT** di seluruh Indonesia, menjadikannya lebih <span class="text-green-400 font-semibold">transparan, akurat, dan minim konflik</span>. Kami percaya, pengelolaan keuangan yang baik adalah kunci dari komunitas yang harmonis.
            </p>
        </div>
    </section>

    <footer class="border-t border-white/10 py-10 text-center text-gray-500">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-8 text-left border-b border-white/10 pb-8 mb-8">
                <div>
                    <h5 class="text-2xl font-extrabold text-green-400 mb-3">KasRT+</h5>
                    <p class="text-sm">Sistem Keuangan RT modern & transparan untuk komunitas yang lebih baik.</p>
                </div>
                <div>
                    <h5 class="font-bold text-white mb-3">Navigasi</h5>
                    <ul>
                        <li><a href="#" class="text-sm hover:text-green-400">Beranda</a></li>
                        <li><a href="#fitur" class="text-sm hover:text-green-400">Fitur</a></li>
                        <li><a href="#tentang" class="text-sm hover:text-green-400">Tentang Kami</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="font-bold text-white mb-3">Legal</h5>
                    <ul>
                        <li><a href="#" class="text-sm hover:text-green-400">Kebijakan Privasi</a></li>
                        <li><a href="#" class="text-sm hover:text-green-400">Syarat & Ketentuan</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="font-bold text-white mb-3">Kontak</h5>
                    <p class="text-sm">Email: support@kasrtplus.id</p>
                </div>
            </div>
            
            <p class="text-sm">© 2025 KasRT+ — Dibuat dengan ❤️ untuk RT di Indonesia.</p>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true, // Animasi hanya berjalan sekali
            offset: 50, // Mulai animasi lebih awal
        });
    </script>

</body>
</html>