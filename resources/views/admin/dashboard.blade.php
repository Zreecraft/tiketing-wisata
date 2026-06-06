@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Overview')

@section('content')

<!-- Stat Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
    <!-- Revenue -->
    <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm card-hover animate-fade-in-up">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-primary-400 to-primary-600 flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <span class="text-xs font-medium text-slate-400 bg-slate-50 px-2 py-1 rounded-lg">Hari Ini</span>
        </div>
        <p class="text-2xl font-bold text-slate-900">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
        <p class="text-sm text-slate-500 mt-1">Total Pendapatan</p>
    </div>

    <!-- Visitors -->
    <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm card-hover animate-fade-in-up delay-100">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-info-500 to-blue-600 flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <span class="text-xs font-medium text-slate-400 bg-slate-50 px-2 py-1 rounded-lg">Hari Ini</span>
        </div>
        <p class="text-2xl font-bold text-slate-900">{{ number_format($todayVisitors) }}</p>
        <p class="text-sm text-slate-500 mt-1">Pengunjung Masuk</p>
    </div>

    <!-- Tickets Sold -->
    <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm card-hover animate-fade-in-up delay-200">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-accent-400 to-accent-600 flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
            </div>
            <span class="text-xs font-medium text-slate-400 bg-slate-50 px-2 py-1 rounded-lg">Hari Ini</span>
        </div>
        <p class="text-2xl font-bold text-slate-900">{{ number_format($todayTicketsSold) }}</p>
        <p class="text-sm text-slate-500 mt-1">Tiket Terjual</p>
    </div>

    <!-- Remaining Quota -->
    <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm card-hover animate-fade-in-up delay-300">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-success-500 to-green-600 flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            </div>
            <span class="text-xs font-medium text-slate-400 bg-slate-50 px-2 py-1 rounded-lg">Hari Ini</span>
        </div>
        <p class="text-2xl font-bold text-slate-900">{{ number_format($remainingQuota) }} <span class="text-sm font-normal text-slate-400">/ {{ number_format($totalQuota) }}</span></p>
        <p class="text-sm text-slate-500 mt-1">Sisa Kuota</p>
        <!-- Progress Bar -->
        @php $usedPercent = $totalQuota > 0 ? (($totalQuota - $remainingQuota) / $totalQuota) * 100 : 0; @endphp
        <div class="mt-3 w-full bg-slate-100 rounded-full h-2">
            <div class="bg-gradient-to-r from-success-500 to-primary-500 h-2 rounded-full transition-all duration-500" style="width: {{ $usedPercent }}%"></div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="grid lg:grid-cols-2 gap-6 mb-8">
    <!-- Weekly Chart -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 animate-fade-in-up delay-200">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="font-semibold text-slate-900">Penjualan Mingguan</h3>
                <p class="text-sm text-slate-500">7 hari terakhir</p>
            </div>
            <div class="flex items-center gap-4 text-xs">
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-primary-500"></span> Pendapatan</span>
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-accent-400"></span> Tiket</span>
            </div>
        </div>
        <div class="relative h-64">
            <canvas id="weeklyChart"></canvas>
        </div>
    </div>

    <!-- Monthly Chart -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 animate-fade-in-up delay-300">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="font-semibold text-slate-900">Tren Bulanan</h3>
                <p class="text-sm text-slate-500">6 bulan terakhir</p>
            </div>
            <div class="flex items-center gap-4 text-xs">
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-primary-500"></span> Pendapatan</span>
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-accent-400"></span> Tiket</span>
            </div>
        </div>
        <div class="relative h-64">
            <canvas id="monthlyChart"></canvas>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="grid sm:grid-cols-3 gap-5 animate-fade-in-up delay-400">
    <a href="{{ route('admin.scanner') }}" class="bg-gradient-to-br from-primary-500 to-primary-700 rounded-2xl p-6 text-white card-hover group">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
            </div>
            <div>
                <p class="font-bold text-lg">Scan Tiket</p>
                <p class="text-white/70 text-sm">Validasi di gerbang masuk</p>
            </div>
        </div>
    </a>

    <a href="{{ route('admin.transactions') }}" class="bg-gradient-to-br from-slate-700 to-slate-900 rounded-2xl p-6 text-white card-hover group">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <div>
                <p class="font-bold text-lg">Transaksi</p>
                <p class="text-white/70 text-sm">Lihat semua data pembelian</p>
            </div>
        </div>
    </a>

    <a href="{{ route('landing') }}" class="bg-gradient-to-br from-accent-400 to-accent-600 rounded-2xl p-6 text-slate-900 card-hover group">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-white/30 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            </div>
            <div>
                <p class="font-bold text-lg">Website</p>
                <p class="text-slate-700 text-sm">Lihat halaman pengunjung</p>
            </div>
        </div>
    </a>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const weeklyData = @json($weeklyData);
    const monthlyData = @json($monthlyData);

    // Shared chart defaults
    Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
    Chart.defaults.color = '#94a3b8';

    const sharedOptions = {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { intersect: false, mode: 'index' },
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#1e293b',
                titleColor: '#fff',
                bodyColor: '#cbd5e1',
                cornerRadius: 12,
                padding: 12,
                titleFont: { weight: 'bold' },
                callbacks: {
                    label: function(ctx) {
                        if (ctx.dataset.yAxisID === 'y') {
                            return 'Rp ' + ctx.parsed.y.toLocaleString('id-ID');
                        }
                        return ctx.parsed.y + ' tiket';
                    }
                }
            }
        },
        scales: {
            x: {
                grid: { display: false },
                ticks: { font: { size: 11 } },
                border: { display: false }
            },
            y: {
                position: 'left',
                grid: { color: '#f1f5f9' },
                ticks: {
                    font: { size: 11 },
                    callback: v => v >= 1000000 ? (v/1000000)+'jt' : v >= 1000 ? (v/1000)+'k' : v
                },
                border: { display: false }
            },
            y1: {
                position: 'right',
                grid: { display: false },
                ticks: { font: { size: 11 } },
                border: { display: false }
            }
        }
    };

    // Weekly Chart
    new Chart(document.getElementById('weeklyChart'), {
        type: 'bar',
        data: {
            labels: weeklyData.map(d => d.label),
            datasets: [
                {
                    label: 'Pendapatan',
                    data: weeklyData.map(d => d.revenue),
                    backgroundColor: 'rgba(14, 168, 125, 0.15)',
                    borderColor: '#0ea87d',
                    borderWidth: 2,
                    borderRadius: 8,
                    yAxisID: 'y',
                    order: 2,
                },
                {
                    label: 'Tiket',
                    data: weeklyData.map(d => d.tickets),
                    type: 'line',
                    borderColor: '#fbbf24',
                    backgroundColor: 'rgba(251, 191, 36, 0.1)',
                    borderWidth: 2.5,
                    pointRadius: 4,
                    pointBackgroundColor: '#fbbf24',
                    tension: 0.4,
                    fill: true,
                    yAxisID: 'y1',
                    order: 1,
                }
            ]
        },
        options: sharedOptions
    });

    // Monthly Chart
    new Chart(document.getElementById('monthlyChart'), {
        type: 'line',
        data: {
            labels: monthlyData.map(d => d.label),
            datasets: [
                {
                    label: 'Pendapatan',
                    data: monthlyData.map(d => d.revenue),
                    borderColor: '#0ea87d',
                    backgroundColor: 'rgba(14, 168, 125, 0.08)',
                    borderWidth: 2.5,
                    pointRadius: 5,
                    pointBackgroundColor: '#0ea87d',
                    tension: 0.4,
                    fill: true,
                    yAxisID: 'y',
                },
                {
                    label: 'Tiket',
                    data: monthlyData.map(d => d.tickets),
                    borderColor: '#fbbf24',
                    backgroundColor: 'rgba(251, 191, 36, 0.08)',
                    borderWidth: 2.5,
                    pointRadius: 5,
                    pointBackgroundColor: '#fbbf24',
                    tension: 0.4,
                    fill: true,
                    yAxisID: 'y1',
                }
            ]
        },
        options: sharedOptions
    });
});
</script>
@endpush
