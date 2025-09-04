{{-- resources/views/admin/reports/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Laporan Sistem')

@section('content')
<div class="space-y-6">

    {{-- Header + filter --}}
    <x-section.conic variant="cool" density="soft" position="top-left" class="p-5 sm:p-6">
        <div class="flex flex-col gap-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">
                        Laporan Sistem
                    </h1>
                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                        Ringkasan metrik inti dan performa platform dalam rentang tanggal terpilih.
                    </p>
                </div>
                @if (Route::has('admin.reports.export'))
                <a href="{{ route('admin.reports.export', request()->all()) }}"
                   class="inline-flex items-center gap-2 rounded-full bg-brand-500 text-white px-4 py-2 text-sm font-medium hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M5 20h14v-2H5v2Zm7-16-5 5h3v4h4v-4h3l-5-5Z"/></svg>
                    Ekspor
                </a>
                @endif
            </div>

            {{-- Toolbar filter periode (GET) --}}
            <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <div>
                    <label for="start" class="block text-xs font-medium text-slate-600 dark:text-slate-300">Mulai</label>
                    <input id="start" name="start" type="date" value="{{ request('start') }}"
                           class="mt-1 block w-full rounded-xl bg-white/70 dark:bg-slate-900/40 border border-slate-200/70 dark:border-slate-700/60 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-transparent">
                </div>
                <div>
                    <label for="end" class="block text-xs font-medium text-slate-600 dark:text-slate-300">Selesai</label>
                    <input id="end" name="end" type="date" value="{{ request('end') }}"
                           class="mt-1 block w-full rounded-xl bg-white/70 dark:bg-slate-900/40 border border-slate-200/70 dark:border-slate-700/60 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-transparent">
                </div>
                <div>
                    <label for="q" class="block text-xs font-medium text-slate-600 dark:text-slate-300">Pencarian (opsional)</label>
                    <input id="q" name="q" value="{{ request('q','') }}" placeholder="Cari pengguna/tenant…"
                           class="mt-1 block w-full rounded-xl bg-white/70 dark:bg-slate-900/40 border border-slate-200/70 dark:border-slate-700/60 px-3 py-2 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-transparent">
                </div>
                <div class="flex items-end">
                    <button type="submit"
                            class="w-full rounded-xl px-4 py-2 text-sm font-medium surface-soft ring-1 ring-slate-900/5 hover:bg-white/60 dark:hover:bg-slate-800/60 focus:outline-none focus:ring-2 focus:ring-brand-400">
                        Terapkan Filter
                    </button>
                </div>
            </form>
        </div>
    </x-section.conic>

    {{-- GRID METRIK --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
        {{-- Total Pengguna --}}
        <div class="surface-soft rounded-2xl p-4 shadow-sm ring-1 ring-slate-900/5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Total Pengguna</p>
                    <h3 class="mt-1 text-2xl font-bold text-slate-800 dark:text-white">
                        {{ number_format($data['total_users'] ?? 0) }}
                    </h3>
                </div>
                <div class="grid h-10 w-10 place-items-center rounded-lg bg-secondary-100 text-secondary-600 dark:bg-secondary-500/20 dark:text-secondary-300">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M16 11a3 3 0 1 0-3-3 3 3 0 0 0 3 3ZM8 11a3 3 0 1 0-3-3 3 3 0 0 0 3 3Zm8 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4ZM8 13c-.95 0-1.87.1-2.73.29C3.87 13.86 2 14.93 2 17v2h6v-2c0-1.13.42-2.18 1.14-3.07A11 11 0 0 0 8 13Z"/></svg>
                </div>
            </div>
        </div>

        {{-- Pengguna Terverifikasi --}}
        <div class="surface-soft rounded-2xl p-4 shadow-sm ring-1 ring-slate-900/5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Pengguna Terverifikasi</p>
                    <h3 class="mt-1 text-2xl font-bold text-slate-800 dark:text-white">
                        {{ number_format($data['verified_users'] ?? 0) }}
                    </h3>
                </div>
                <div class="grid h-10 w-10 place-items-center rounded-lg bg-emerald-100 text-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-300">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2Zm-1 15-4-4 1.41-1.41L11 13.17l5.59-5.59L18 9l-7 8Z"/></svg>
                </div>
            </div>
        </div>

        {{-- Total Tenant --}}
        <div class="surface-soft rounded-2xl p-4 shadow-sm ring-1 ring-slate-900/5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Total Tenant</p>
                    <h3 class="mt-1 text-2xl font-bold text-slate-800 dark:text-white">
                        {{ number_format($data['total_tenants'] ?? 0) }}
                    </h3>
                </div>
                <div class="grid h-10 w-10 place-items-center rounded-lg bg-brand-100 text-brand-600 dark:bg-brand-500/20 dark:text-brand-300">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M3 21h18v-2H3v2Zm2-4h14V5H5v12Zm2-10h10v8H7V7Z"/></svg>
                </div>
            </div>
        </div>

        {{-- Tenant Aktif --}}
        <div class="surface-soft rounded-2xl p-4 shadow-sm ring-1 ring-slate-900/5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Tenant Aktif</p>
                    <h3 class="mt-1 text-2xl font-bold text-slate-800 dark:text-white">
                        {{ number_format($data['active_tenants'] ?? 0) }}
                    </h3>
                </div>
                <div class="grid h-10 w-10 place-items-center rounded-lg bg-emerald-100 text-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-300">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="m16.2 7.79 1.42 1.42-8.8 8.8-5.6-5.61 1.41-1.41 4.18 4.18 7.39-7.38Z"/></svg>
                </div>
            </div>
        </div>

        {{-- Total Transaksi (Rp) --}}
        <div class="surface-soft rounded-2xl p-4 shadow-sm ring-1 ring-slate-900/5 xl:col-span-2">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Total Transaksi (Rp)</p>
                    <h3 class="mt-1 text-2xl font-bold text-slate-800 dark:text-white">
                        Rp{{ number_format($data['total_transactions'] ?? 0, 0, ',', '.') }}
                    </h3>
                </div>
                <div class="grid h-10 w-10 place-items-center rounded-lg bg-accent-100 text-accent-600 dark:bg-accent-500/20 dark:text-accent-300">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2Z"/></svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Grafik Tren Transaksi (opsional) --}}
    @php
        $txLabels = $txLabels ?? [];
        $txValues = $txValues ?? [];
    @endphp
    @if (!empty($txLabels) && !empty($txValues))
    <x-section.conic variant="default" position="top-right" density="soft">
        <div class="mb-4 flex items-center justify-between">
            <h3 class="text-base md:text-lg font-semibold text-slate-800 dark:text-white">
                Tren Transaksi
            </h3>
        </div>
        <div class="h-72">
            <canvas id="txChart" aria-label="Grafik tren transaksi" role="img"></canvas>
        </div>
    </x-section.conic>
    @endif
</div>
@endsection

@push('scripts')
@if (!empty($txLabels) && !empty($txValues))
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('alpine:init', () => {
    const labels = @json($txLabels);
    const values = @json($txValues);
    const fmt = new Intl.NumberFormat('id-ID');

    let chart;
    function draw(){
        const el = document.getElementById('txChart');
        if (!el) return;
        if (chart) chart.destroy();

        const isDark = Alpine.store('theme')?.isDark ?? false;
        const gridColor = isDark ? 'rgba(255,255,255,.1)' : 'rgba(0,0,0,.06)';
        const textColor = isDark ? '#cbd5e1' : '#475569';

        const g = el.getContext('2d').createLinearGradient(0,0,0,el.offsetHeight);
        g.addColorStop(0, isDark ? 'rgba(245,158,11,.30)' : 'rgba(245,158,11,.15)');
        g.addColorStop(1, 'rgba(245,158,11,0)');

        chart = new Chart(el, {
            type: 'line',
            data: { labels, datasets: [{
                label: 'Transaksi (Rp)',
                data: values, fill:true, tension:.35,
                borderColor: '#f59e0b', backgroundColor: g,
                pointRadius: 0, pointHoverRadius: 5,
            }]},
            options: {
                responsive:true, maintainAspectRatio:false,
                plugins: {
                    legend: { display:false },
                    tooltip: {
                        callbacks: {
                            label: c => `${c.dataset.label}: Rp${fmt.format(c.parsed.y)}`
                        }
                    }
                },
                scales: {
                    y: { ticks:{ color:textColor, callback:v=>'Rp'+fmt.format(v)}, grid:{ color:gridColor, borderDash:[3,3]} },
                    x: { ticks:{ color:textColor }, grid:{ display:false } }
                }
            }
        });
    }
    draw();
    window.addEventListener('theme-changed', () => setTimeout(draw, 80));
});
</script>
@endif
@endpush
