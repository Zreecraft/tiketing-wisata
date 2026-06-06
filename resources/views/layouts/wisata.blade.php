<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'Wisata Nusantara - Destinasi wisata terbaik dengan wahana seru dan tiket online mudah.')">

    <title>@yield('title', 'Wisata Nusantara') — Tiket Online</title>

    <!-- Favicon -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🏝️</text></svg>">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-slate-50 font-body text-slate-800 min-h-screen flex flex-col">

    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-300" id="mainNav">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 lg:h-20">
                <!-- Logo -->
                <a href="{{ route('landing') }}" class="flex items-center gap-2.5 group">
                    <span class="text-3xl">🏝️</span>
                    <span class="font-display text-xl lg:text-2xl font-bold text-white group-hover:text-primary-300 transition-colors">
                        Wisata Nusantara
                    </span>
                </a>

                <!-- Nav Links -->
                <div class="hidden md:flex items-center gap-6">
                    <a href="{{ route('landing') }}#wahana" class="text-white/80 hover:text-white text-sm font-medium transition-colors">Wahana</a>
                    <a href="{{ route('landing') }}#about" class="text-white/80 hover:text-white text-sm font-medium transition-colors">Tentang</a>
                    <a href="{{ route('admin.dashboard') }}" class="text-white/80 hover:text-white text-sm font-medium transition-colors">Admin</a>
                    <a href="{{ route('landing') }}#wahana"
                       class="inline-flex items-center gap-2 bg-primary-500 hover:bg-primary-600 text-white px-5 py-2.5 rounded-full text-sm font-semibold transition-all duration-300 hover:shadow-lg hover:shadow-primary-500/30 btn-shimmer">
                        🎟️ Pesan Tiket
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <button class="md:hidden text-white" id="mobileMenuBtn">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div class="hidden md:hidden bg-slate-900/95 backdrop-blur-xl border-t border-white/10" id="mobileMenu">
            <div class="px-4 py-4 space-y-3">
                <a href="{{ route('landing') }}#wahana" class="block text-white/80 hover:text-white text-sm font-medium py-2">Wahana</a>
                <a href="{{ route('landing') }}#about" class="block text-white/80 hover:text-white text-sm font-medium py-2">Tentang</a>
                <a href="{{ route('admin.dashboard') }}" class="block text-white/80 hover:text-white text-sm font-medium py-2">Admin</a>
                <a href="{{ route('landing') }}#wahana"
                   class="block text-center bg-primary-500 hover:bg-primary-600 text-white px-5 py-2.5 rounded-full text-sm font-semibold">
                    🎟️ Pesan Tiket Sekarang
                </a>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-white pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 mb-10">
                <div>
                    <div class="flex items-center gap-2.5 mb-4">
                        <span class="text-2xl">🏝️</span>
                        <span class="font-display text-xl font-bold">Wisata Nusantara</span>
                    </div>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Destinasi wisata keluarga terlengkap dengan wahana modern dan pelayanan terbaik. Buat kenangan indah bersama orang tersayang.
                    </p>
                </div>
                <div>
                    <h4 class="font-semibold text-white mb-4">Jam Operasional</h4>
                    <div class="space-y-2 text-sm text-slate-400">
                        <p>Senin - Jumat: 09:00 - 17:00 WIB</p>
                        <p>Sabtu - Minggu: 08:00 - 18:00 WIB</p>
                        <p>Hari Libur Nasional: 08:00 - 18:00 WIB</p>
                    </div>
                </div>
                <div>
                    <h4 class="font-semibold text-white mb-4">Kontak</h4>
                    <div class="space-y-2 text-sm text-slate-400">
                        <p>📍 Jl. Wisata Nusantara No. 1, Surabaya</p>
                        <p>📞 (031) 1234-5678</p>
                        <p>📧 info@wisatanusantara.id</p>
                    </div>
                </div>
            </div>
            <div class="border-t border-slate-800 pt-6 text-center">
                <p class="text-slate-500 text-sm">&copy; {{ date('Y') }} Wisata Nusantara. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        const nav = document.getElementById('mainNav');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                nav.classList.add('bg-slate-900/95', 'backdrop-blur-xl', 'shadow-xl');
            } else {
                nav.classList.remove('bg-slate-900/95', 'backdrop-blur-xl', 'shadow-xl');
            }
        });

        const mobileBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        mobileBtn?.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>

    @stack('scripts')
</body>
</html>
