{{-- resources/views/student/invoices/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Invoices')

@section('content')
@php
    $q      = $q      ?? request('q');
    $status = $status ?? request('status');
    $from   = $from   ?? request('from');
    $to     = $to     ?? request('to');

    $fmt = fn($n) => 'Rp' . number_format((float)$n, 0, ',', '.');

    $statusBadge = function ($s) {
        $s = \Illuminate\Support\Str::of((string)$s)->lower()->value();
        return match ($s) {
            'paid', 'lunas'        => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300',
            'pending', 'menunggu'  => 'bg-amber-100 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300',
            'defaulted', 'overdue','gagal bayar','terlambat'
                                   => 'bg-rose-100 text-rose-700 dark:bg-rose-500/15 dark:text-rose-300',
            default                => 'bg-slate-100 text-slate-700 dark:bg-slate-500/15 dark:text-slate-300',
        };
    };
@endphp

<div class="space-y-6">

    {{-- ===== HERO COLORFUL (stat ringan) ===== --}}
    <x-hero.conic variant="cool" density="soft" position="top-left" class="rounded-3xl">
        <h1 class="text-xl md:text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">
            Tagihan Saya
        </h1>
        <p class="text-sm text-slate-600 dark:text-slate-300">Kelola dan pantau status pembayaran Anda.</p>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-4">
            <div class="rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 p-3 text-center">
                <div class="text-xs text-slate-500 dark:text-slate-400">Jumlah Tagihan</div>
                <div class="text-lg font-bold text-slate-900 dark:text-white">{{ number_format($stats['count'] ?? 0) }}</div>
            </div>
            <div class="rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 p-3 text-center">
                <div class="text-xs text-slate-500 dark:text-slate-400">Total Nominal</div>
                <div class="text-lg font-bold">{{ $fmt($stats['total_nominal'] ?? 0) }}</div>
            </div>
            <div class="rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 p-3 text-center">
                <div class="text-xs text-slate-500 dark:text-slate-400">Sudah Dibayar</div>
                <div class="text-lg font-bold text-emerald-600 dark:text-emerald-300">{{ $fmt($stats['total_paid'] ?? 0) }}</div>
            </div>
            <div class="rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 p-3 text-center">
                <div class="text-xs text-slate-500 dark:text-slate-400">Sisa Tagihan</div>
                <div class="text-lg font-bold {{ ($stats['total_due'] ?? 0) > 0 ? 'text-rose-600 dark:text-rose-300' : '' }}">
                    {{ $fmt($stats['total_due'] ?? 0) }}
                </div>
            </div>
        </div>

        <x-slot:actions>
            {{-- Filter bar --}}
            <form method="GET" class="flex flex-wrap items-end gap-2">
                <div>
                    <label for="q" class="block text-xs font-medium text-slate-600 dark:text-slate-300">Cari</label>
                    <input id="q" name="q" value="{{ $q }}" placeholder="Nomor / deskripsi"
                           class="rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/50
                                  px-3 py-2 text-sm focus:ring-2 focus:ring-brand-400 focus:outline-none"/>
                </div>
                <div>
                    <label for="status" class="block text-xs font-medium text-slate-600 dark:text-slate-300">Status</label>
                    <select id="status" name="status"
                            class="rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/50
                                   px-3 py-2 text-sm focus:ring-2 focus:ring-brand-400">
                        <option value="">Semua</option>
                        <option value="pending"   @selected($status==='pending')>Pending</option>
                        <option value="paid"      @selected($status==='paid')>Lunas</option>
                        <option value="defaulted" @selected($status==='defaulted')>Gagal Bayar</option>
                    </select>
                </div>
                <div>
                    <label for="from" class="block text-xs font-medium text-slate-600 dark:text-slate-300">Dari</label>
                    <input type="date" id="from" name="from" value="{{ $from }}"
                           class="rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/50
                                  px-3 py-2 text-sm focus:ring-2 focus:ring-brand-400"/>
                </div>
                <div>
                    <label for="to" class="block text-xs font-medium text-slate-600 dark:text-slate-300">Sampai</label>
                    <input type="date" id="to" name="to" value="{{ $to }}"
                           class="rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/50
                                  px-3 py-2 text-sm focus:ring-2 focus:ring-brand-400"/>
                </div>
                <div class="mb-0.5">
                    <button class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-500 text-white text-sm font-semibold hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
                        Terapkan
                    </button>
                </div>
            </form>
        </x-slot:actions>
    </x-hero.conic>

    {{-- ===== TABEL LIST ===== --}}
    <div class="surface-soft rounded-2xl ring-1 ring-slate-900/5 dark:ring-white/10 shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-left sticky top-0 bg-white/70 dark:bg-slate-900/70 backdrop-blur border-b border-slate-200/70 dark:border-slate-700/60">
                    <tr>
                        <th class="py-3 px-4 font-medium text-slate-600 dark:text-slate-300">Invoice #</th>
                        <th class="px-4 font-medium text-slate-600 dark:text-slate-300 whitespace-nowrap">Tanggal</th>
                        <th class="px-4 font-medium text-slate-600 dark:text-slate-300">Total</th>
                        <th class="px-4 font-medium text-slate-600 dark:text-slate-300">Status</th>
                        <th class="px-4"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/70 dark:divide-slate-700/60">
                @forelse($invoices as $inv)
                    <tr class="hover:bg-white/60 dark:hover:bg-slate-800/40 transition-colors">
                        <td class="py-3 px-4 font-semibold text-slate-800 dark:text-slate-100">
                            {{ $inv->invoice_number ?? ('INV-'.$inv->id) }}
                        </td>
                        <td class="px-4 text-slate-600 dark:text-slate-300 whitespace-nowrap">
                            {{ optional($inv->issue_date ?? $inv->created_at)->format('d M Y') ?? '—' }}
                        </td>
                        <td class="px-4 text-slate-800 dark:text-slate-100 font-semibold whitespace-nowrap">
                            {{ $fmt($inv->amount ?? 0) }}
                        </td>
                        <td class="px-4">
                            <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-medium {{ $statusBadge($inv->status) }}">
                                {{ \Illuminate\Support\Str::title($inv->status ?? '-') }}
                            </span>
                        </td>
                        <td class="px-4 text-right whitespace-nowrap">
                            <a href="{{ route('student.invoices.show', $inv->id) }}"
                               class="inline-flex items-center gap-1 rounded-lg border border-slate-200 dark:border-slate-700
                                      bg-white dark:bg-slate-900/40 px-3 py-1.5 text-xs font-medium text-slate-700 dark:text-slate-200
                                      hover:bg-slate-50 dark:hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-400">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-10">
                            <div class="text-center text-slate-500 dark:text-slate-400">
                                Tidak ada invoice.
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="flex justify-between items-center gap-3">
        <p class="text-xs text-slate-500 dark:text-slate-400">
            Menampilkan {{ $invoices->firstItem() ?? 0 }}–{{ $invoices->lastItem() ?? 0 }}
            dari {{ $invoices->total() }} data
        </p>
        <div class="shrink-0">
            {{ $invoices->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
