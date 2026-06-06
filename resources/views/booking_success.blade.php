@extends('layouts.wisata')

@section('title', 'Pemesanan Berhasil!')

@section('content')

<!-- Header -->
<div class="relative bg-gradient-to-br from-slate-900 via-primary-900 to-slate-900 pt-28 pb-24">
    <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;"></div>

    <div class="relative z-10 max-w-3xl mx-auto px-4 text-center animate-fade-in-up">
        <!-- Success Icon -->
        <div class="w-20 h-20 mx-auto mb-6 bg-success-500 rounded-full flex items-center justify-center shadow-xl shadow-success-500/30">
            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
        </div>
        <h1 class="font-display text-3xl lg:text-4xl font-bold text-white mb-3">Pemesanan Berhasil! 🎉</h1>
        <p class="text-white/70 text-lg">Tiket Anda telah berhasil dipesan. Simpan Barcode di bawah untuk masuk ke wahana.</p>
    </div>
</div>

<section class="py-12 bg-slate-50 -mt-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Transaction Summary -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden mb-8 animate-fade-in-up">
            <div class="bg-gradient-to-r from-primary-500 to-primary-600 px-8 py-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-primary-100 text-sm">Kode Transaksi</p>
                        <p class="text-white text-xl font-bold font-mono tracking-wider">{{ $transaction->transaction_code }}</p>
                    </div>
                    <span class="badge-success text-sm px-4 py-1.5">✓ Berhasil</span>
                </div>
            </div>

            <div class="p-8">
                <div class="grid sm:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div>
                            <p class="text-xs text-slate-400 uppercase tracking-wider mb-1">Nama Pemesan</p>
                            <p class="font-semibold text-slate-800">{{ $transaction->buyer_name }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 uppercase tracking-wider mb-1">Email</p>
                            <p class="font-semibold text-slate-800">{{ $transaction->buyer_email }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 uppercase tracking-wider mb-1">No. HP</p>
                            <p class="font-semibold text-slate-800">{{ $transaction->buyer_phone }}</p>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <p class="text-xs text-slate-400 uppercase tracking-wider mb-1">Wahana</p>
                            <p class="font-semibold text-slate-800">{{ $transaction->wahana->name }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 uppercase tracking-wider mb-1">Tanggal Kunjungan</p>
                            <p class="font-semibold text-slate-800">{{ $transaction->visit_date->translatedFormat('l, d F Y') }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 uppercase tracking-wider mb-1">Total Pembayaran</p>
                            <p class="text-2xl font-bold text-slate-900">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tickets with Barcodes -->
        <div class="mb-6">
            <h2 class="text-xl font-bold text-slate-900 mb-2 flex items-center gap-2">
                <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                Tiket Anda ({{ $transaction->tickets->count() }} tiket)
            </h2>
            <p class="text-slate-500 text-sm">Tunjukkan Barcode di bawah kepada petugas di gerbang masuk.</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($transaction->tickets as $index => $ticket)
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden animate-fade-in-up delay-{{ ($index + 1) * 100 }}">
                <!-- Ticket Header -->
                <div class="bg-gradient-to-r from-primary-50 to-primary-100 px-6 py-4 border-b border-primary-100">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-primary-700">Tiket #{{ $index + 1 }}</span>
                        <span class="badge-success text-xs">Aktif</span>
                    </div>
                </div>

                <!-- Barcode 1D -->
                <div class="p-6 flex flex-col items-center">
                    <div class="bg-white p-4 rounded-2xl border-2 border-dashed border-slate-200 mb-4 w-full flex justify-center items-center overflow-hidden">
                        <div class="w-full flex justify-center py-2">
                            {!! $ticket->barcode_svg !!}
                        </div>
                    </div>

                    <p class="font-mono text-base font-bold text-slate-900 tracking-wider mb-1">{{ $ticket->ticket_code }}</p>
                    <p class="text-[10px] uppercase font-black tracking-wider text-slate-500">{{ $transaction->wahana->name }}</p>
                </div>

                <!-- Ticket Footer (perforated line effect) -->
                <div class="relative">
                    <div class="absolute left-0 right-0 top-0 border-t-2 border-dashed border-slate-200"></div>
                    <div class="absolute -left-3 -top-3 w-6 h-6 bg-slate-50 rounded-full"></div>
                    <div class="absolute -right-3 -top-3 w-6 h-6 bg-slate-50 rounded-full"></div>
                </div>
                <div class="px-6 py-4 text-center">
                    <p class="text-xs text-slate-400">Berlaku pada: {{ $transaction->visit_date->format('d/m/Y') }}</p>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Action Buttons -->
        <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center animate-fade-in-up">
            <button onclick="window.print()"
                    class="inline-flex items-center justify-center gap-2 bg-slate-800 hover:bg-slate-900 text-white px-8 py-3.5 rounded-xl font-semibold transition-all duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak / Screenshot
            </button>
            <a href="{{ route('landing') }}"
               class="inline-flex items-center justify-center gap-2 bg-primary-500 hover:bg-primary-600 text-white px-8 py-3.5 rounded-xl font-semibold transition-all duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Kembali ke Beranda
            </a>
        </div>

        <!-- Important Note -->
        <div class="mt-8 bg-accent-300/10 border border-accent-300/30 rounded-2xl p-6 animate-fade-in-up">
            <div class="flex items-start gap-3">
                <span class="text-2xl">⚠️</span>
                <div>
                    <p class="font-semibold text-slate-800 mb-1">Penting!</p>
                    <ul class="text-sm text-slate-600 space-y-1 list-disc list-inside">
                        <li>Simpan atau screenshot Barcode ini. Anda akan membutuhkannya di gerbang masuk.</li>
                        <li>Setiap tiket hanya dapat digunakan <strong>1 kali</strong>.</li>
                        <li>Tiket hanya berlaku pada tanggal kunjungan yang telah dipilih.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
