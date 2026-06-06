@extends('layouts.wisata')

@section('title', 'Pesan Tiket - ' . $wahana->name)

@section('content')

<!-- Header Background -->
<div class="relative bg-gradient-to-br from-slate-900 via-primary-900 to-slate-900 pt-28 pb-20">
    <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-block text-primary-300 font-semibold text-sm uppercase tracking-wider mb-3">Pesan Tiket</span>
        <h1 class="font-display text-3xl lg:text-4xl font-bold text-white mb-3">{{ $wahana->name }}</h1>
        <p class="text-white/60 max-w-xl mx-auto">Isi form di bawah untuk memesan tiket masuk wahana ini.</p>
    </div>
</div>

<section class="py-12 lg:py-16 bg-slate-50 -mt-6">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-5 gap-8">

            <!-- Form Section (3 cols) -->
            <div class="lg:col-span-3">
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8 animate-fade-in-up">
                    <h2 class="text-xl font-bold text-slate-900 mb-6 flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Data Pengunjung
                    </h2>

                    @if($errors->any())
                    <div class="mb-6 bg-danger-50 border border-red-200 rounded-xl p-4">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-danger-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <div>
                                <p class="font-medium text-danger-600 text-sm">Terjadi kesalahan:</p>
                                <ul class="text-sm text-danger-500 mt-1 list-disc list-inside">
                                    @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                    @endif

                    <form action="{{ route('booking.store') }}" method="POST" id="bookingForm">
                        @csrf
                        <input type="hidden" name="wahana_id" value="{{ $wahana->id }}">

                        <div class="space-y-5">
                            <!-- Nama -->
                            <div>
                                <label for="buyer_name" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Lengkap <span class="text-danger-500">*</span></label>
                                <input type="text" name="buyer_name" id="buyer_name" value="{{ old('buyer_name') }}"
                                       class="w-full rounded-xl border-slate-200 focus:border-primary-500 focus:ring-primary-500/20 text-sm py-3 px-4 transition-colors"
                                       placeholder="Masukkan nama lengkap Anda" required>
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="buyer_email" class="block text-sm font-medium text-slate-700 mb-1.5">Email <span class="text-danger-500">*</span></label>
                                <input type="email" name="buyer_email" id="buyer_email" value="{{ old('buyer_email') }}"
                                       class="w-full rounded-xl border-slate-200 focus:border-primary-500 focus:ring-primary-500/20 text-sm py-3 px-4 transition-colors"
                                       placeholder="contoh@email.com" required>
                            </div>

                            <!-- No HP -->
                            <div>
                                <label for="buyer_phone" class="block text-sm font-medium text-slate-700 mb-1.5">No. Handphone <span class="text-danger-500">*</span></label>
                                <input type="tel" name="buyer_phone" id="buyer_phone" value="{{ old('buyer_phone') }}"
                                       class="w-full rounded-xl border-slate-200 focus:border-primary-500 focus:ring-primary-500/20 text-sm py-3 px-4 transition-colors"
                                       placeholder="08xxxxxxxxxx" required>
                            </div>

                            <!-- Tanggal Kunjungan -->
                            <div>
                                <label for="visit_date" class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Kunjungan <span class="text-danger-500">*</span></label>
                                <input type="date" name="visit_date" id="visit_date" value="{{ old('visit_date', now()->format('Y-m-d')) }}"
                                       min="{{ now()->format('Y-m-d') }}"
                                       class="w-full rounded-xl border-slate-200 focus:border-primary-500 focus:ring-primary-500/20 text-sm py-3 px-4 transition-colors" required>
                            </div>

                            <!-- Jumlah Tiket -->
                            <div>
                                <label for="quantity" class="block text-sm font-medium text-slate-700 mb-1.5">Jumlah Tiket <span class="text-danger-500">*</span></label>
                                <div class="flex items-center gap-3">
                                    <button type="button" id="decreaseBtn"
                                            class="w-12 h-12 rounded-xl bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-600 font-bold text-xl transition-colors">−</button>
                                    <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 1) }}" min="1" max="10"
                                           class="w-24 text-center rounded-xl border-slate-200 focus:border-primary-500 focus:ring-primary-500/20 text-lg font-bold py-3" required>
                                    <button type="button" id="increaseBtn"
                                            class="w-12 h-12 rounded-xl bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-600 font-bold text-xl transition-colors">+</button>
                                </div>
                                <p class="text-xs text-slate-400 mt-1.5">Sisa kuota hari ini: <span class="font-semibold text-primary-600">{{ $remainingQuota }}</span> tiket</p>
                            </div>
                        </div>

                        <!-- Submit -->
                        <button type="submit" id="submitBtn"
                                class="w-full mt-8 bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white py-4 rounded-2xl font-bold text-lg transition-all duration-300 hover:shadow-xl hover:shadow-primary-500/30 btn-shimmer">
                            Konfirmasi Pemesanan
                        </button>
                    </form>
                </div>
            </div>

            <!-- Summary Card (2 cols) -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 lg:sticky lg:top-24 animate-fade-in-up delay-200">
                    <!-- Wahana Info -->
                    <div class="relative h-40 bg-slate-900 rounded-2xl mb-5 overflow-hidden">
                        @php
                            $slugMap = [
                                'roller-coaster-halilintar' => asset('images/roller-coaster-halilintar.jpg'),
                                'dunia-air-atlantis' => asset('images/dunia-air-atlantis.jpg'),
                                'bianglala-senja' => asset('images/bianglala-senja.jpg'),
                                'kora-kora' => asset('images/kora-kora.jpg'),
                                'safari-virtual-zoo' => asset('images/safari-virtual-zoo.jpg'),
                            ];
                            $imgUrl = $slugMap[$wahana->slug] ?? asset('images/dunia-air-atlantis.jpg');
                        @endphp
                        <img src="{{ $imgUrl }}" alt="{{ $wahana->name }}" class="w-full h-full object-cover">
                    </div>

                    <h3 class="font-display text-lg font-bold text-slate-900 mb-1">{{ $wahana->name }}</h3>
                    <p class="text-sm text-slate-500 mb-5 line-clamp-2">{{ $wahana->description }}</p>

                    <div class="border-t border-slate-100 pt-5 space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">Harga per tiket</span>
                            <span class="font-semibold text-slate-700">Rp {{ number_format($wahana->price, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">Jumlah tiket</span>
                            <span class="font-semibold text-slate-700" id="summaryQuantity">1</span>
                        </div>
                        <div class="border-t border-dashed border-slate-200 pt-3">
                            <div class="flex justify-between">
                                <span class="font-semibold text-slate-700">Total Harga</span>
                                <span class="text-xl font-bold text-slate-900" id="summaryTotal">Rp {{ number_format($wahana->price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Info Box -->
                    <div class="mt-5 bg-primary-50 border border-primary-100 rounded-xl p-4">
                        <div class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-primary-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <p class="text-xs text-primary-700 leading-relaxed">
                                Setelah pembayaran, Anda akan mendapat <strong>Barcode</strong> yang perlu ditunjukkan di gerbang masuk. Tiket berlaku hanya untuk tanggal yang dipilih.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const price = {{ $wahana->price }};
        const maxQuota = {{ $remainingQuota }};
        const quantityInput = document.getElementById('quantity');
        const decreaseBtn = document.getElementById('decreaseBtn');
        const increaseBtn = document.getElementById('increaseBtn');
        const summaryQuantity = document.getElementById('summaryQuantity');
        const summaryTotal = document.getElementById('summaryTotal');

        function formatRupiah(num) {
            return 'Rp ' + num.toLocaleString('id-ID');
        }

        function updateSummary() {
            let qty = parseInt(quantityInput.value) || 1;
            qty = Math.max(1, Math.min(10, Math.min(qty, maxQuota)));
            quantityInput.value = qty;
            summaryQuantity.textContent = qty;
            summaryTotal.textContent = formatRupiah(price * qty);
        }

        decreaseBtn.addEventListener('click', () => {
            let v = parseInt(quantityInput.value) || 1;
            if (v > 1) { quantityInput.value = v - 1; updateSummary(); }
        });

        increaseBtn.addEventListener('click', () => {
            let v = parseInt(quantityInput.value) || 1;
            if (v < 10 && v < maxQuota) { quantityInput.value = v + 1; updateSummary(); }
        });

        quantityInput.addEventListener('input', updateSummary);
        quantityInput.addEventListener('change', updateSummary);

        // Initial
        updateSummary();
    });
</script>
@endpush
