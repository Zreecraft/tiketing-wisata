<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Admin Wisata Nusantara</title>

    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🎢</text></svg>">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    @stack('styles')
</head>
<body class="bg-slate-100 font-body text-slate-800 min-h-screen">

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="hidden lg:flex lg:w-72 flex-col fixed inset-y-0 left-0 bg-slate-900 text-white z-40" id="sidebar">
            <!-- Logo -->
            <div class="flex items-center gap-3 px-6 h-20 border-b border-slate-700/50">
                <div class="w-9 h-9 bg-accent-400 rounded-lg flex items-center justify-center text-slate-900 shadow-md shadow-accent-400/20">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 20c3-10 6-16 10-16s5 8 5 11-2 5-4 5-3-3-3-6 2-10 6-10 4 10 4 16" />
                        <path d="M6 14v6" />
                        <path d="M10 8v12" />
                        <path d="M14 16v4" />
                    </svg>
                </div>
                <div>
                    <h1 class="font-display text-base font-black leading-tight uppercase tracking-wider">Wisata Nusantara</h1>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Admin Panel</p>
                </div>
            </div>

            <!-- Nav Items -->
            <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider px-3 mb-3">Menu Utama</p>

                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-primary-500/20 text-primary-400' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/></svg>
                    Dashboard
                </a>

                <a href="{{ route('admin.scanner') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.scanner') ? 'bg-primary-500/20 text-primary-400' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                    Validasi Tiket
                    <span class="ml-auto w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                </a>

                <a href="{{ route('admin.transactions') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.transactions') ? 'bg-primary-500/20 text-primary-400' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                    Daftar Transaksi
                </a>

                <div class="!mt-6">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider px-3 mb-3">Lainnya</p>

                    <a href="{{ route('landing') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition-all duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        Lihat Website
                    </a>
                </div>
            </nav>

            <!-- Bottom Info -->
            <div class="px-4 py-4 border-t border-slate-700/50">
                <div class="flex items-center gap-3 px-3 py-2">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-primary-400 to-primary-600 flex items-center justify-center text-white text-sm font-bold">
                        A
                    </div>
                    <div>
                        <p class="text-sm font-medium text-white">Admin</p>
                        <p class="text-xs text-slate-400">{{ now()->format('d M Y') }}</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Mobile Sidebar Overlay -->
        <div class="lg:hidden fixed inset-0 z-40 hidden" id="sidebarOverlay">
            <div class="absolute inset-0 bg-black/60" id="sidebarBackdrop"></div>
            <aside class="relative w-72 h-full bg-slate-900 text-white flex flex-col" id="mobileSidebar">
                <!-- Same nav content will be injected via JS -->
            </aside>
        </div>

        <!-- Main Content -->
        <div class="flex-1 lg:ml-72 flex flex-col min-h-screen">
            <!-- Top Bar -->
            <header class="sticky top-0 z-30 bg-white/80 backdrop-blur-xl border-b border-slate-200/50 px-4 lg:px-8 h-16 flex items-center justify-between">
                <!-- Mobile menu toggle -->
                <button class="lg:hidden p-2 rounded-lg hover:bg-slate-100 text-slate-600" id="mobileSidebarBtn">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>

                <div class="flex items-center gap-2">
                    <h2 class="text-lg font-semibold text-slate-800">@yield('page_title', 'Dashboard')</h2>
                </div>

                <div class="flex items-center gap-3">
                    <span class="text-sm text-slate-500">{{ now()->translatedFormat('l, d F Y') }}</span>
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-primary-400 to-primary-600 flex items-center justify-center text-white text-xs font-bold">
                        A
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-4 lg:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        // Mobile sidebar toggle
        const mobileSidebarBtn = document.getElementById('mobileSidebarBtn');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const sidebarBackdrop = document.getElementById('sidebarBackdrop');

        mobileSidebarBtn?.addEventListener('click', () => {
            sidebarOverlay.classList.remove('hidden');
        });
        sidebarBackdrop?.addEventListener('click', () => {
            sidebarOverlay.classList.add('hidden');
        });
    </script>

    @stack('scripts')
</body>
</html>
