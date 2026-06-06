@extends('layouts.wisata')

@section('title', 'Wisata Nusantara')
@section('meta_description', 'Destinasi wisata terbaik dengan wahana seru. Pesan tiket online sekarang dan nikmati pengalaman tak terlupakan!')

@section('content')

<!-- Hero Section -->
<section class="relative min-h-screen flex items-center justify-center overflow-hidden">
    <!-- Gradient Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-primary-900 to-slate-900"></div>

    <!-- Animated Orbs -->
    <div class="absolute top-20 left-10 w-72 h-72 bg-primary-400/20 rounded-full blur-3xl animate-float"></div>
    <div class="absolute bottom-20 right-10 w-96 h-96 bg-accent-400/15 rounded-full blur-3xl animate-float" style="animation-delay: 1.5s"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-primary-500/10 rounded-full blur-3xl"></div>

    <!-- Dot Pattern -->
    <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="animate-fade-in-up">
            <!-- Badge -->
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full px-5 py-2 mb-8">
                <span class="w-2.5 h-2.5 bg-primary-400 rounded-full animate-ping"></span>
                <span class="text-white text-sm font-medium tracking-wide">🏝️ Destinasi Wisata Terbaik Indonesia</span>
            </div>

            <!-- Heading -->
            <h1 class="font-display text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-bold text-white leading-tight mb-6">
                Temukan Petualangan
                <span class="block gradient-text">Seru di Wisata Nusantara</span>
            </h1>

            <!-- Subtitle -->
            <p class="text-lg md:text-xl text-white/70 max-w-3xl mx-auto mb-10 leading-relaxed">
                Pesan tiket wahana favorit secara online dengan mudah & cepat. Lewati antrean panjang, scan barcode di gerbang masuk, dan langsung rasakan keseruannya!
            </p>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="#wahana"
                   class="inline-flex items-center justify-center gap-2 bg-primary-500 hover:bg-primary-600 text-white px-8 py-4 rounded-2xl text-lg font-bold transition-all duration-300 hover:shadow-2xl hover:shadow-primary-500/30 hover:-translate-y-1 btn-shimmer">
                    🎟️ Pesan Tiket Sekarang
                </a>
                <a href="#about"
                   class="inline-flex items-center justify-center gap-2 bg-white/10 hover:bg-white/20 text-white border border-white/20 px-8 py-4 rounded-2xl text-lg font-medium transition-all duration-300 backdrop-blur-sm">
                    Lihat Wahana Kami
                </a>
            </div>

            <!-- Stats Bar -->
            <div class="mt-16 grid grid-cols-3 gap-4 max-w-lg mx-auto">
                <div class="glass rounded-2xl px-4 py-4">
                    <p class="text-3xl font-bold text-white">5+</p>
                    <p class="text-xs text-white/60 mt-1">Wahana Seru</p>
                </div>
                <div class="glass rounded-2xl px-4 py-4">
                    <p class="text-3xl font-bold text-white">10K+</p>
                    <p class="text-xs text-white/60 mt-1">Pengunjung</p>
                </div>
                <div class="glass rounded-2xl px-4 py-4">
                    <p class="text-3xl font-bold text-white">⭐4.9</p>
                    <p class="text-xs text-white/60 mt-1">Rating</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce">
        <svg class="w-6 h-6 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div class="animate-fade-in-up">
                <span class="inline-block text-primary-500 font-semibold text-sm uppercase tracking-wider mb-3">Tentang Kami</span>
                <h2 class="font-display text-3xl lg:text-4xl font-bold text-slate-900 mb-6">
                    Destinasi Wisata <span class="gradient-text">Favorit Keluarga</span>
                </h2>
                <p class="text-slate-600 leading-relaxed mb-6">
                    Wisata Nusantara adalah taman rekreasi modern yang menghadirkan berbagai wahana berkelas dunia untuk semua usia. Dengan teknologi terbaru dan keamanan berstandar internasional, kami menjamin setiap kunjungan Anda penuh kesenangan dan kenyamanan.
                </p>
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-primary-50 flex items-center justify-center">
                            <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <span class="text-sm font-medium text-slate-700">Keamanan Terjamin</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-accent-300/20 flex items-center justify-center">
                            <svg class="w-5 h-5 text-accent-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <span class="text-sm font-medium text-slate-700">Ramah Anak</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-info-50 flex items-center justify-center">
                            <svg class="w-5 h-5 text-info-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        </div>
                        <span class="text-sm font-medium text-slate-700">E-Ticket Mudah</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-success-50 flex items-center justify-center">
                            <svg class="w-5 h-5 text-success-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <span class="text-sm font-medium text-slate-700">Lokasi Strategis</span>
                    </div>
                </div>
            </div>
            <div class="relative flex justify-center items-center py-6">
                <!-- Glowing Backlights -->
                <div class="absolute w-72 h-72 bg-primary-500/20 rounded-full blur-3xl -z-10 animate-pulse"></div>
                <div class="absolute w-48 h-48 bg-accent-500/10 rounded-full blur-3xl -z-10" style="animation-delay: 1.5s"></div>

                <!-- Digital Ticket Card -->
                <div class="w-full max-w-sm bg-gradient-to-b from-slate-900 via-slate-900 to-slate-950 rounded-3xl border border-slate-800 shadow-2xl relative overflow-hidden">
                    
                    <!-- Ticket Header -->
                    <div class="px-6 pt-6 pb-4 border-b border-slate-800/80 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="text-2xl">🏝️</span>
                            <span class="text-sm font-bold tracking-wider text-white">WISATA NUSANTARA</span>
                        </div>
                        <div class="flex items-center gap-1.5 bg-emerald-500/10 border border-emerald-500/20 px-3 py-1 rounded-full">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-ping"></span>
                            <span class="text-[10px] font-bold text-emerald-400 uppercase tracking-wider">Ready to Scan</span>
                        </div>
                    </div>

                    <!-- Perforated Line with Cutouts -->
                    <div class="relative py-2">
                        <div class="absolute -left-3 top-1/2 -translate-y-1/2 w-6 h-6 bg-white rounded-full border-r border-slate-800"></div>
                        <div class="absolute -right-3 top-1/2 -translate-y-1/2 w-6 h-6 bg-white rounded-full border-l border-slate-800"></div>
                        <div class="border-t border-dashed border-slate-800 w-[88%] mx-auto"></div>
                    </div>

                    <!-- Ticket Details -->
                    <div class="px-8 py-4 space-y-4">
                        <div>
                            <p class="text-[10px] text-slate-500 uppercase tracking-widest">Destinasi</p>
                            <p class="text-sm font-bold text-white">All Access Pass (5 Wahana)</p>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-[10px] text-slate-500 uppercase tracking-widest">Pengunjung</p>
                                <p class="text-xs font-semibold text-slate-200">Budi Santoso</p>
                            </div>
                            <div>
                                <p class="text-[10px] text-slate-500 uppercase tracking-widest">Tanggal</p>
                                <p class="text-xs font-semibold text-slate-200">{{ now()->format('d M Y') }}</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-[10px] text-slate-500 uppercase tracking-widest">ID Pemesanan</p>
                                <p class="text-xs font-mono font-bold text-primary-400">WN-8921-7362</p>
                            </div>
                            <div>
                                <p class="text-[10px] text-slate-500 uppercase tracking-widest">Gate</p>
                                <p class="text-xs font-semibold text-slate-200">Main Entrance</p>
                            </div>
                        </div>
                    </div>

                    <!-- Barcode Section -->
                    <div class="px-8 pb-8 pt-4 bg-slate-950/50 flex flex-col items-center border-t border-slate-900">
                        <div class="w-full flex items-center justify-between h-14 bg-white p-3 rounded-xl border border-slate-800 overflow-hidden mb-4 opacity-90">
                            <!-- Custom HTML Barcode Lines -->
                            <div class="flex items-center w-full justify-between h-full px-1">
                                @for ($i = 0; $i < 40; $i++)
                                    @php
                                        $widths = [1, 2, 3, 4];
                                        $width = $widths[($i * 3 + 7) % 4];
                                        $spacing = $i % 3 == 0 ? 'mr-0.5' : ($i % 5 == 0 ? 'mr-1' : 'mr-[1px]');
                                    @endphp
                                    <div class="h-full bg-slate-900 {{ $spacing }}" style="width: {{ $width }}px"></div>
                                @endfor
                            </div>
                        </div>
                        <span class="text-[10px] text-slate-400 uppercase tracking-widest">Tunjukkan barcode untuk scan masuk</span>
                    </div>

                </div>

                <!-- Floating Badges -->
                <div class="absolute top-10 -right-6 bg-gradient-to-r from-primary-500 to-emerald-600 text-white px-5 py-3 rounded-2xl shadow-xl animate-float border border-primary-400/20">
                    <p class="text-xs font-bold flex items-center gap-1.5">🎟️ E-Ticket Instan</p>
                </div>
                <div class="absolute bottom-10 -left-6 bg-slate-900 text-white px-5 py-3 rounded-2xl shadow-xl animate-float border border-slate-800" style="animation-delay: 1.5s">
                    <p class="text-xs font-bold flex items-center gap-1.5">⚡ Scan Langsung</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Wahana Section -->
<section id="wahana" class="py-20 lg:py-28 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center mb-16 animate-fade-in-up">
            <span class="inline-block text-primary-500 font-semibold text-sm uppercase tracking-wider mb-3">Wahana & Atraksi</span>
            <h2 class="font-display text-3xl lg:text-5xl font-bold text-slate-900 mb-4">
                Pilih Wahana <span class="gradient-text">Favorit Anda</span>
            </h2>
            <p class="text-slate-500 max-w-2xl mx-auto">
                Temukan berbagai wahana menarik yang cocok untuk semua usia. Pesan tiket online dan langsung masuk tanpa antri!
            </p>
        </div>

        <!-- Wahana Cards Grid -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($wahanas as $index => $wahana)
            @php
                $slugMap = [
                    'roller-coaster-halilintar' => ['img' => asset('images/roller-coaster-halilintar.jpg'), 'emoji' => '🎢'],
                    'dunia-air-atlantis' => ['img' => asset('images/dunia-air-atlantis.jpg'), 'emoji' => '💦'],
                    'bianglala-senja' => ['img' => asset('images/bianglala-senja.jpg'), 'emoji' => '🎡'],
                    'kora-kora' => ['img' => asset('images/kora-kora.jpg'), 'emoji' => '🏴‍☠️'],
                    'safari-virtual-zoo' => ['img' => asset('images/safari-virtual-zoo.jpg'), 'emoji' => '🐘'],
                ];
                $meta = $slugMap[$wahana->slug] ?? ['img' => asset('images/dunia-air-atlantis.jpg'), 'emoji' => '🎠'];
            @endphp
            <div class="group bg-white rounded-3xl overflow-hidden shadow-sm border border-slate-100 card-hover animate-fade-in-up delay-{{ ($index + 1) * 100 }}">
                <!-- Image -->
                <div class="relative h-52 overflow-hidden">
                    <img src="{{ $meta['img'] }}" alt="{{ $wahana->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                    <!-- Price Badge -->
                    <div class="absolute bottom-3 right-3 bg-white/95 backdrop-blur-sm rounded-xl px-3 py-1.5 shadow-md">
                        <p class="text-xs text-slate-500">Mulai</p>
                        <p class="text-sm font-bold text-slate-900">Rp{{ number_format($wahana->price, 0, ',', '.') }}</p>
                    </div>
                </div>

                <!-- Content -->
                <div class="p-6">
                    <h3 class="font-display text-lg font-bold text-slate-900 mb-2 group-hover:text-primary-600 transition-colors">
                        {{ $meta['emoji'] }} {{ $wahana->name }}
                    </h3>
                    <p class="text-slate-500 text-sm leading-relaxed mb-4 line-clamp-2">
                        {{ $wahana->description }}
                    </p>

                    <!-- Quota -->
                    <div class="flex items-center gap-2 mb-4 text-xs text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Kuota: {{ $wahana->quota }}/hari</span>
                    </div>

                    <!-- CTA -->
                    <a href="{{ route('booking.form', $wahana) }}"
                       class="block w-full text-center bg-primary-500 hover:bg-primary-600 text-white px-4 py-3 rounded-xl font-semibold text-sm transition-all duration-300 hover:shadow-lg hover:shadow-primary-500/20 btn-shimmer">
                        🎟️ Pesan Tiket
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 lg:py-28 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-primary-600 via-primary-700 to-slate-900"></div>
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 30px 30px;"></div>

    <div class="relative z-10 max-w-4xl mx-auto px-4 text-center">
        <h2 class="font-display text-3xl lg:text-5xl font-bold text-white mb-6">
            Siap Berpetualang? 🎢
        </h2>
        <p class="text-white/70 text-lg mb-10 max-w-2xl mx-auto">
            Jangan lewatkan kesempatan untuk menikmati wahana-wahana terbaik kami. Pesan tiket sekarang dan dapatkan pengalaman yang tak terlupakan!
        </p>
        <a href="#wahana"
           class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 text-primary-700 px-10 py-4 rounded-2xl text-lg font-bold transition-all duration-300 hover:shadow-2xl hover:-translate-y-1">
            🎟️ Pesan Tiket Sekarang
        </a>
    </div>
</section>

@endsection
