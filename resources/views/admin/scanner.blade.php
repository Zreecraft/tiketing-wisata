@extends('layouts.admin')

@section('title', 'Validasi Tiket')
@section('page_title', 'Validasi Tiket (Scanner)')

@section('content')

<div class="max-w-3xl mx-auto">
    <!-- Scanner Card -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden animate-fade-in-up">
        <!-- Header -->
        <div class="bg-gradient-to-r from-primary-600 to-primary-700 px-8 py-6 text-center">
            <div class="w-16 h-16 mx-auto mb-4 bg-white/20 rounded-2xl flex items-center justify-center">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
            </div>
            <h2 class="text-xl font-bold text-white mb-1">Scanner Siap</h2>
            <p class="text-primary-100 text-sm">Arahkan Barcode tiket ke scanner atau ketik kode tiket manual</p>
        </div>

        <!-- Scanner Input Area -->
        <div class="p-8">
            <!-- Active Scanner Indicator -->
            <div class="flex items-center justify-center gap-3 mb-6" id="scannerStatus">
                <div class="relative">
                    <span class="flex h-4 w-4">
                        <span class="scanner-ring absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-4 w-4 bg-green-500"></span>
                    </span>
                </div>
                <span class="text-sm font-medium text-green-600">Scanner Aktif — Menunggu scan Barcode...</span>
            </div>

            <!-- Hidden Scanner Input (auto-focus) -->
            <div class="relative">
                <input type="text"
                       id="scannerInput"
                       class="w-full text-center text-2xl font-mono font-bold tracking-widest rounded-2xl border-2 border-dashed border-primary-200 focus:border-primary-500 focus:ring-4 focus:ring-primary-500/20 py-6 px-4 bg-primary-50/50 transition-all duration-300 placeholder:text-slate-300 placeholder:text-lg placeholder:tracking-normal placeholder:font-normal"
                       placeholder="Kode tiket akan muncul di sini..."
                       autocomplete="off"
                       autofocus>

                <!-- Scan Icon Overlay -->
                <div class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-300" id="scanIcon">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                </div>
            </div>

            <p class="text-center text-xs text-slate-400 mt-3">Tekan <kbd class="px-2 py-0.5 bg-slate-100 rounded text-slate-500 font-mono text-xs">Enter</kbd> setelah scan / ketik manual</p>
        </div>
    </div>

    <!-- Result Card (hidden by default) -->
    <div id="resultCard" class="mt-6 hidden">
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden animate-scale-in">
            <!-- Dynamic Header (changes color based on status) -->
            <div id="resultHeader" class="px-8 py-6">
                <div class="flex items-center gap-4">
                    <div id="resultIcon" class="w-16 h-16 rounded-2xl flex items-center justify-center text-white text-3xl flex-shrink-0">
                        <!-- Icon injected by JS -->
                    </div>
                    <div>
                        <h3 id="resultTitle" class="text-xl font-bold text-white">—</h3>
                        <p id="resultMessage" class="text-white/80 text-sm mt-1">—</p>
                    </div>
                </div>
            </div>

            <!-- Ticket Details (shown on success/warning) -->
            <div id="resultDetails" class="px-8 py-6 hidden">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-slate-400 uppercase tracking-wider mb-1">Kode Tiket</p>
                        <p id="detailCode" class="font-mono font-bold text-slate-800">—</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 uppercase tracking-wider mb-1">Nama Pengunjung</p>
                        <p id="detailBuyer" class="font-semibold text-slate-800">—</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 uppercase tracking-wider mb-1">Wahana</p>
                        <p id="detailWahana" class="font-semibold text-slate-800">—</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 uppercase tracking-wider mb-1">Waktu Scan</p>
                        <p id="detailScanned" class="font-semibold text-slate-800">—</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scan History -->
    <div class="mt-6 bg-white rounded-3xl shadow-sm border border-slate-100 p-6 animate-fade-in-up delay-200">
        <h3 class="font-semibold text-slate-900 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Riwayat Scan Terakhir
        </h3>
        <div id="scanHistory" class="space-y-2">
            <p class="text-sm text-slate-400 text-center py-4">Belum ada scan hari ini</p>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('scannerInput');
    const resultCard = document.getElementById('resultCard');
    const resultHeader = document.getElementById('resultHeader');
    const resultIcon = document.getElementById('resultIcon');
    const resultTitle = document.getElementById('resultTitle');
    const resultMessage = document.getElementById('resultMessage');
    const resultDetails = document.getElementById('resultDetails');
    const scanHistory = document.getElementById('scanHistory');

    let scanCount = 0;
    let isProcessing = false;

    // Keep focus on input always
    function keepFocus() {
        if (!isProcessing) {
            input.focus();
        }
    }
    setInterval(keepFocus, 300);
    input.focus();

    // Click anywhere to refocus
    document.addEventListener('click', function(e) {
        if (e.target !== input) {
            input.focus();
        }
    });

    // Audio beep functions
    function playBeep(type) {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.connect(gain);
            gain.connect(ctx.destination);
            gain.gain.value = 0.15;

            if (type === 'success') {
                osc.frequency.value = 880;
                osc.type = 'sine';
                osc.start();
                osc.stop(ctx.currentTime + 0.15);
            } else if (type === 'warning') {
                osc.frequency.value = 440;
                osc.type = 'triangle';
                osc.start();
                osc.stop(ctx.currentTime + 0.3);
            } else {
                osc.frequency.value = 220;
                osc.type = 'sawtooth';
                osc.start();
                osc.stop(ctx.currentTime + 0.4);
            }
        } catch(e) {}
    }

    // Handle scan/enter
    input.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const code = input.value.trim();
            if (!code || isProcessing) return;

            isProcessing = true;
            validateTicket(code);
        }
    });

    function validateTicket(code) {
        // Show loading state
        resultCard.classList.remove('hidden');
        resultHeader.className = 'px-8 py-6 bg-slate-200';
        resultIcon.innerHTML = '<div class="w-8 h-8 border-4 border-white/30 border-t-white rounded-full animate-spin"></div>';
        resultIcon.className = 'w-16 h-16 rounded-2xl flex items-center justify-center bg-slate-400 flex-shrink-0';
        resultTitle.textContent = 'Memproses...';
        resultMessage.textContent = `Memvalidasi kode: ${code}`;
        resultDetails.classList.add('hidden');

        fetch('{{ route("admin.scanner.validate") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ ticket_code: code })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                showResult('success', data);
                playBeep('success');
            } else if (data.status === 'warning') {
                showResult('warning', data);
                playBeep('warning');
            } else {
                showResult('error', data);
                playBeep('error');
            }

            addToHistory(code, data.status, data.title);
        })
        .catch(err => {
            showResult('error', {
                title: 'Error Koneksi',
                message: 'Tidak dapat terhubung ke server. Periksa koneksi internet Anda.'
            });
            playBeep('error');
            addToHistory(code, 'error', 'Koneksi Gagal');
        })
        .finally(() => {
            input.value = '';
            isProcessing = false;
            setTimeout(() => input.focus(), 100);
        });
    }

    function showResult(type, data) {
        const configs = {
            success: {
                bg: 'bg-gradient-to-r from-green-500 to-emerald-600',
                iconBg: 'bg-white/20',
                icon: '✓',
            },
            warning: {
                bg: 'bg-gradient-to-r from-amber-500 to-orange-500',
                iconBg: 'bg-white/20',
                icon: '⚠',
            },
            error: {
                bg: 'bg-gradient-to-r from-red-500 to-rose-600',
                iconBg: 'bg-white/20',
                icon: '✕',
            }
        };

        const cfg = configs[type];
        resultHeader.className = `px-8 py-6 ${cfg.bg}`;
        resultIcon.className = `w-16 h-16 rounded-2xl flex items-center justify-center ${cfg.iconBg} flex-shrink-0`;
        resultIcon.innerHTML = `<span class="text-3xl text-white font-bold">${cfg.icon}</span>`;
        resultTitle.textContent = data.title || '—';
        resultMessage.textContent = data.message || '—';

        // Show details if ticket data exists
        if (data.ticket) {
            resultDetails.classList.remove('hidden');
            document.getElementById('detailCode').textContent = data.ticket.code || '—';
            document.getElementById('detailBuyer').textContent = data.ticket.buyer || '—';
            document.getElementById('detailWahana').textContent = data.ticket.wahana || '—';
            document.getElementById('detailScanned').textContent = data.ticket.scanned_at || '—';
        } else {
            resultDetails.classList.add('hidden');
        }

        // Animate card
        resultCard.classList.remove('hidden');
        const inner = resultCard.querySelector('.bg-white');
        inner.classList.remove('animate-scale-in');
        void inner.offsetWidth; // Force reflow
        inner.classList.add('animate-scale-in');
    }

    function addToHistory(code, status, title) {
        scanCount++;
        const statusColors = {
            success: 'bg-green-100 text-green-700',
            warning: 'bg-amber-100 text-amber-700',
            error: 'bg-red-100 text-red-700'
        };

        const icons = { success: '✓', warning: '⚠', error: '✕' };
        const now = new Date().toLocaleTimeString('id-ID');

        // Remove placeholder if first scan
        if (scanCount === 1) {
            scanHistory.innerHTML = '';
        }

        const entry = document.createElement('div');
        entry.className = 'flex items-center justify-between px-4 py-3 rounded-xl bg-slate-50 animate-fade-in-down';
        entry.innerHTML = `
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-lg ${statusColors[status]} flex items-center justify-center font-bold text-sm">${icons[status]}</span>
                <div>
                    <p class="font-mono text-sm font-semibold text-slate-700">${code}</p>
                    <p class="text-xs text-slate-400">${title}</p>
                </div>
            </div>
            <span class="text-xs text-slate-400">${now}</span>
        `;

        scanHistory.insertBefore(entry, scanHistory.firstChild);

        // Keep max 10
        while (scanHistory.children.length > 10) {
            scanHistory.removeChild(scanHistory.lastChild);
        }
    }
});
</script>
@endpush
