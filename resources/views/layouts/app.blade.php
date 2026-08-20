<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Poliklinik Sehat Sentosa')</title>

    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Three.js untuk elemen 3D interaktif -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <!-- GSAP + ScrollTrigger untuk animasi saat scroll -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

    <style>
        body { font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif; }

        /* ===== Background gradient mesh + blob mengambang ===== */
        .bg-mesh {
            position: fixed;
            inset: 0;
            z-index: -10;
            overflow: hidden;
            background: linear-gradient(180deg, #f0fdfa 0%, #ffffff 45%, #ecfeff 100%);
        }
        .blob {
            position: absolute;
            border-radius: 9999px;
            filter: blur(80px);
            opacity: 0.55;
            will-change: transform;
        }
        .blob-1 { width: 32rem; height: 32rem; top: -10rem; left: -8rem; background: radial-gradient(circle, #5eead4, transparent 70%); animation: floatSlow 18s ease-in-out infinite; }
        .blob-2 { width: 26rem; height: 26rem; top: 20rem; right: -10rem; background: radial-gradient(circle, #67e8f9, transparent 70%); animation: floatSlow 22s ease-in-out infinite reverse; }
        .blob-3 { width: 24rem; height: 24rem; bottom: -8rem; left: 30%; background: radial-gradient(circle, #99f6e4, transparent 70%); animation: floatSlow 26s ease-in-out infinite; }

        @keyframes floatSlow {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(40px, 60px) scale(1.08); }
            66% { transform: translate(-30px, 20px) scale(0.95); }
        }

        /* ===== Kaca (glassmorphism) ===== */
        .glass {
            background: rgba(255, 255, 255, 0.55);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.6);
        }
        .glass-dark {
            background: rgba(15, 118, 110, 0.25);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.25);
        }

        /* ===== Elemen reveal saat scroll (dikontrol GSAP) ===== */
        .reveal-up { opacity: 0; transform: translateY(40px); }
        .reveal-fade { opacity: 0; }
        .reveal-left { opacity: 0; transform: translateX(-50px); }
        .reveal-right { opacity: 0; transform: translateX(50px); }

        /* Tilt 3D untuk kartu (dikontrol JS) */
        .tilt-card { transform-style: preserve-3d; transition: transform 0.15s ease-out, box-shadow 0.3s ease; will-change: transform; }
    </style>
</head>
<body class="text-slate-700 antialiased">

    <!-- Background mesh + blob (fixed, di belakang semua konten) -->
    <div class="bg-mesh">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    @hasSection('navbar')
        @yield('navbar')
    @else
        <!-- ============ NAVBAR GLASS ============ -->
        <header class="sticky top-0 z-50 px-4 sm:px-6 pt-4">
            <nav class="max-w-6xl mx-auto glass rounded-2xl shadow-lg shadow-teal-900/5 px-5 sm:px-7 h-[70px] flex items-center justify-between">

                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                    <img src="{{ asset('images/logo-sehatsentosa.png') }}" alt="Logo Poliklinik Sehat Sentosa" class="w-11 h-11 object-contain">
                    <span class="text-lg font-bold text-slate-800 tracking-tight">Sehat<span class="text-teal-600">Sentosa</span></span>
                </a>

                <!-- Menu Tengah (desktop) -->
                <div class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
                    <a href="{{ route('home') }}#beranda" class="hover:text-teal-600 transition-colors">Beranda</a>
                    <a href="{{ route('home') }}#layanan" class="hover:text-teal-600 transition-colors">Layanan</a>
                    <a href="{{ route('home') }}#tentang" class="hover:text-teal-600 transition-colors">Tentang</a>
                    <a href="{{ route('home') }}#kontak" class="hover:text-teal-600 transition-colors">Kontak</a>
                </div>

                <!-- Tombol Kanan -->
                <div class="flex items-center gap-2 sm:gap-3">
                    <a href="{{ route('login') }}"
                       class="hidden sm:inline-block px-4 py-2 text-sm font-semibold text-slate-600 hover:text-teal-600 transition-colors">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                       class="inline-block px-5 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-teal-500 to-teal-600 rounded-full hover:shadow-lg hover:shadow-teal-600/30 hover:-translate-y-0.5 active:translate-y-0 transition-all">
                        Daftar
                    </a>
                </div>
            </nav>
        </header>
    @endif

    <!-- ============ KONTEN HALAMAN ============ -->
    <main class="relative z-10">
        @yield('content')
    </main>

    @hasSection('footer')
        @yield('footer')
    @else
        <!-- ============ FOOTER GLASS ============ -->
        <footer class="relative z-10 px-4 sm:px-6 pb-6 mt-24">
            <div class="max-w-6xl mx-auto glass rounded-3xl px-8 py-12 shadow-lg shadow-teal-900/5">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                    <div>
                        <div class="flex items-center gap-2.5 mb-4">
                            <img src="{{ asset('images/logo-sehatsentosa.png') }}" alt="Logo Poliklinik Sehat Sentosa" class="w-9 h-9 object-contain">
                            <span class="font-bold text-slate-800">Sehat<span class="text-teal-600">Sentosa</span></span>
                        </div>
                        <p class="text-sm text-slate-500 leading-relaxed max-w-xs">
                            Melayani kesehatan keluarga Anda dengan pelayanan yang cepat, ramah, dan terpercaya.
                        </p>
                    </div>

                    <div>
                        <h4 class="text-sm font-semibold text-slate-800 mb-4">Kontak Kami</h4>
                        <ul class="space-y-2.5 text-sm text-slate-500">
                            <li>Jl. Kesehatan Sejahtera No. 12, Semarang</li>
                            <li>(024) 1234-5678</li>
                            <li>info@sehatsentosa.id</li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="text-sm font-semibold text-slate-800 mb-4">Jam Operasional</h4>
                        <ul class="space-y-2.5 text-sm text-slate-500">
                            <li>Senin – Jumat: 07.00 – 20.00</li>
                            <li>Sabtu: 08.00 – 15.00</li>
                            <li>Minggu &amp; Libur: Tutup</li>
                        </ul>
                    </div>
                </div>

                <div class="border-t border-white/60 mt-10 pt-6 text-center text-xs text-slate-500">
                    &copy; {{ date('Y') }} Poliklinik Sehat Sentosa. Seluruh hak cipta dilindungi.
                </div>
            </div>
        </footer>
    @endif

    @stack('scripts')
</body>
</html>