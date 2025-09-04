{{-- resources/views/student/invoices/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Invoice #'.($invoice->invoice_number ?? $invoice->id))

@section('content')
@php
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

    $total   = (float) ($invoice->amount ?? 0);
    $paid    = (float) ($invoice->total_paid ?? 0);
    $balance = max($total - $paid, 0);
@endphp

<div class="space-y-6">

    {{-- ===== HERO COLORFUL ===== --}}
    <x-hero.conic variant="default" density="soft" position="top-right" class="rounded-3xl">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h1 class="text-xl md:text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">
                    Invoice #{{ $invoice->invoice_number ?? $invoice->id }}
                </h1>
                <p class="text-sm text-slate-600 dark:text-slate-300">
                    Diterbitkan: {{ optional($invoice->issue_date ?? $invoice->created_at)->format('d M Y') ?? '—' }}
                    @if($invoice->due_date)
                        • Jatuh Tempo: {{ $invoice->due_date->format('d M Y') }}
                    @endif
                </p>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium {{ $statusBadge($invoice->status) }}">
                    {{ \Illuminate\Support\Str::title($invoice->status ?? '-') }}
                </span>
                @if (Route::has('student.invoices.index'))
                    <a href="{{ route('student.invoices.index') }}"
                       class="inline-flex items-center rounded-lg border border-slate-200 dark:border-slate-700
                              bg-white dark:bg-slate-900/40 px-3 py-1.5 text-xs font-medium text-slate-700 dark:text-slate-200
                              hover:bg-slate-50 dark:hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-400">
                        Kembali
                    </a>
                @endif
            </div>
        </div>

        <x-slot:actions>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <div class="rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 p-3 text-center">
                    <div class="text-xs text-slate-500 dark:text-slate-400">Total</div>
                    <div class="text-lg font-bold text-slate-900 dark:text-white">{{ $fmt($total) }}</div>
                </div>
                <div class="rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 p-3 text-center">
                    <div class="text-xs text-slate-500 dark:text-slate-400">Terbayar</div>
                    <div class="text-lg font-bold text-emerald-600 dark:text-emerald-300">{{ $fmt($paid) }}</div>
                </div>
                <div class="rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 p-3 text-center">
                    <div class="text-xs text-slate-500 dark:text-slate-400">Sisa</div>
                    <div class="text-lg font-bold {{ $balance>0 ? 'text-rose-600 dark:text-rose-300' : '' }}">{{ $fmt($balance) }}</div>
                </div>
                <div class="rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 p-3 text-center">
                    <div class="text-xs text-slate-500 dark:text-slate-400">Status</div>
                    <div class="text-lg font-bold">{{ \Illuminate\Support\Str::title($invoice->status ?? '-') }}</div>
                </div>
            </div>
        </x-slot:actions>
    </x-hero.conic>

    {{-- ===== DESKRIPSI / ITEM ===== --}}
    <div class="surface-soft rounded-2xl ring-1 ring-slate-900/5 dark:ring-white/10 shadow-sm p-4 sm:p-6">
        @php
            $hasLines = method_exists($invoice, 'lines') && ($invoice->lines?->count() ?? 0) > 0;
        @endphp
        @if($hasLines)
            <h3 class="font-semibold text-slate-800 dark:text-slate-100 mb-3">Item</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-left border-b border-slate-200/70 dark:border-slate-700/60">
                        <tr>
                            <th class="py-2.5 pr-4 text-slate-600 dark:text-slate-300">Produk / Deskripsi</th>
                            <th class="px-4 text-slate-600 dark:text-slate-300">Qty</th>
                            <th class="px-4 text-slate-600 dark:text-slate-300">Harga</th>
                            <th class="pl-4 text-slate-600 dark:text-slate-300">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70 dark:divide-slate-700/60">
                        @foreach($invoice->lines as $ln)
                            <tr class="hover:bg-white/60 dark:hover:bg-slate-800/40 transition-colors">
                                <td class="py-2.5 pr-4 text-slate-800 dark:text-slate-100">
                                    {{ $ln->product->name ?? $ln->description ?? '—' }}
                                </td>
                                <td class="px-4 text-slate-600 dark:text-slate-300 whitespace-nowrap">{{ $ln->qty ?? 0 }}</td>
                                <td class="px-4 text-slate-800 dark:text-slate-100 whitespace-nowrap">{{ $fmt($ln->price ?? 0) }}</td>
                                <td class="pl-4 text-slate-800 dark:text-slate-100 font-semibold whitespace-nowrap">{{ $fmt($ln->subtotal ?? 0) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <h3 class="font-semibold text-slate-800 dark:text-slate-100 mb-1">Deskripsi</h3>
            <p class="text-sm text-slate-600 dark:text-slate-300">
                {{ $invoice->description ?: '—' }}
            </p>
        @endif
    </div>

    {{-- ===== PEMBAYARAN ===== --}}
    <div class="surface-soft rounded-2xl ring-1 ring-slate-900/5 dark:ring-white/10 shadow-sm p-4 sm:p-6">
        <h3 class="font-semibold text-slate-800 dark:text-slate-100 mb-3">Pembayaran</h3>
        @forelse($invoice->transactions as $t)
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 py-2 border-b last:border-0 border-slate-200/70 dark:border-slate-700/60 text-sm">
                <div class="text-slate-600 dark:text-slate-300">
                    {{ optional($t->created_at)->format('d M Y H:i') ?? '—' }}
                </div>
                <div class="text-slate-600 dark:text-slate-300 uppercase">
                    {{ $t->method ?? ($t->channel ?? '-') }}
                </div>
                <div class="font-semibold text-emerald-600 dark:text-emerald-300 sm:text-right">
                    {{ $fmt($t->amount ?? 0) }}
                </div>
            </div>
        @empty
            <div class="text-sm text-slate-500 dark:text-slate-400">Belum ada pembayaran.</div>
        @endforelse
    </div>
</div>
@endsection
