@extends('layouts.admin')

@section('title', 'Daftar Transaksi')
@section('page_title', 'Daftar Transaksi')

@section('content')

<!-- Search & Filter Bar -->
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 mb-6 animate-fade-in-up">
    <form method="GET" action="{{ route('admin.transactions') }}" class="flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" name="search" value="{{ request('search') }}"
                   class="w-full pl-12 pr-4 py-3 rounded-xl border-slate-200 focus:border-primary-500 focus:ring-primary-500/20 text-sm transition-colors"
                   placeholder="Cari kode transaksi, nama, email, atau no HP...">
        </div>
        <button type="submit"
                class="bg-primary-500 hover:bg-primary-600 text-white px-6 py-3 rounded-xl font-semibold text-sm transition-all duration-300 flex items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            Cari
        </button>
        @if(request('search'))
        <a href="{{ route('admin.transactions') }}"
           class="bg-slate-100 hover:bg-slate-200 text-slate-600 px-6 py-3 rounded-xl font-semibold text-sm transition-all duration-300 flex items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            Reset
        </a>
        @endif
    </form>
</div>

<!-- Transactions Table -->
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden animate-fade-in-up delay-100">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100">
                    <th class="text-left px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Kode Transaksi</th>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Pembeli</th>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Wahana</th>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Tgl Kunjungan</th>
                    <th class="text-center px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Qty</th>
                    <th class="text-right px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Total</th>
                    <th class="text-center px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Tiket</th>
                    <th class="text-center px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($transactions as $trx)
                <tr class="hover:bg-slate-50/50 transition-colors" id="row-{{ $trx->id }}">
                    <td class="px-6 py-4">
                        <span class="font-mono text-sm font-bold text-primary-600">{{ $trx->transaction_code }}</span>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $trx->created_at->format('d/m/Y H:i') }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <p class="font-semibold text-sm text-slate-800">{{ $trx->buyer_name }}</p>
                        <p class="text-xs text-slate-400">{{ $trx->buyer_email }}</p>
                        <p class="text-xs text-slate-400">{{ $trx->buyer_phone }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm text-slate-700">{{ $trx->wahana->name }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm text-slate-700">{{ $trx->visit_date->format('d/m/Y') }}</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center w-8 h-8 bg-slate-100 rounded-lg text-sm font-semibold text-slate-600">
                            {{ $trx->quantity }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <span class="font-semibold text-sm text-slate-800">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-1">
                            @php
                                $used = $trx->tickets->where('status', 'Sudah Digunakan')->count();
                                $total = $trx->tickets->count();
                            @endphp
                            <span class="text-xs font-medium {{ $used === $total ? 'text-green-600' : ($used > 0 ? 'text-amber-600' : 'text-slate-400') }}">
                                {{ $used }}/{{ $total }}
                            </span>
                            @if($used === $total)
                                <span class="badge-success text-[10px]">Semua</span>
                            @elseif($used > 0)
                                <span class="badge-warning text-[10px]">Sebagian</span>
                            @else
                                <span class="inline-block bg-slate-100 text-slate-500 px-2 py-0.5 rounded-full text-[10px] font-semibold">Belum</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <button onclick="printTicket({{ $trx->id }})"
                                class="inline-flex items-center gap-1.5 bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-lg text-xs font-semibold transition-all duration-200 hover:shadow-lg"
                                id="printBtn-{{ $trx->id }}">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                            Cetak
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-16 text-center">
                        <div class="flex flex-col items-center">
                            <svg class="w-16 h-16 text-slate-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            <p class="text-slate-500 font-medium">Belum ada transaksi</p>
                            <p class="text-sm text-slate-400 mt-1">Transaksi akan muncul setelah ada pemesanan tiket.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($transactions->hasPages())
    <div class="border-t border-slate-100 px-6 py-4">
        {{ $transactions->links() }}
    </div>
    @endif
</div>

<!-- Print Alert Toast -->
<div id="printToast" class="fixed bottom-6 right-6 z-50 hidden animate-fade-in-up">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-100 p-5 max-w-sm">
        <div class="flex items-start gap-3">
            <div id="toastIcon" class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0">
                <!-- Injected by JS -->
            </div>
            <div>
                <p id="toastTitle" class="font-semibold text-slate-800 text-sm">—</p>
                <p id="toastMessage" class="text-xs text-slate-500 mt-1">—</p>
            </div>
            <button onclick="document.getElementById('printToast').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 ml-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function printTicket(id) {
    const btn = document.getElementById('printBtn-' + id);
    const originalHTML = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<div class="w-3.5 h-3.5 border-2 border-white/30 border-t-white rounded-full animate-spin"></div> Mencetak...';

    fetch(`/admin/transactions/${id}/print`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        showPrintToast(data.status, data.message);
    })
    .catch(err => {
        showPrintToast('error', 'Gagal menghubungi server. Periksa koneksi Anda.');
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = originalHTML;
    });
}

function showPrintToast(status, message) {
    const toast = document.getElementById('printToast');
    const icon = document.getElementById('toastIcon');
    const title = document.getElementById('toastTitle');
    const msg = document.getElementById('toastMessage');

    const configs = {
        success: { bg: 'bg-green-100', color: 'text-green-600', icon: '✓', label: 'Cetak Berhasil!' },
        warning: { bg: 'bg-amber-100', color: 'text-amber-600', icon: '⚠', label: 'Peringatan' },
        error: { bg: 'bg-red-100', color: 'text-red-600', icon: '✕', label: 'Gagal Cetak' }
    };

    const cfg = configs[status] || configs.error;
    icon.className = `w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 ${cfg.bg}`;
    icon.innerHTML = `<span class="text-lg font-bold ${cfg.color}">${cfg.icon}</span>`;
    title.textContent = cfg.label;
    msg.textContent = message;

    toast.classList.remove('hidden');

    // Auto-hide after 5s
    setTimeout(() => {
        toast.classList.add('hidden');
    }, 5000);
}
</script>
@endpush
