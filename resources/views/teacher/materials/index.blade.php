{{-- resources/views/teacher/materials/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Kelola Materi')

@section('content')
@php
    $q         = trim($q ?? request('q', ''));
    $pid       = (int) ($pid ?? request('program_id', 0));
    $programs  = $programs ?? [];
    $materials = $materials ?? collect();

    $total     = method_exists($materials, 'total') ? $materials->total()
                 : (method_exists($materials, 'count') ? $materials->count() : (is_iterable($materials) ? count($materials) : 0));
    $pageCount = method_exists($materials, 'count') ? $materials->count()
                 : (is_iterable($materials) ? count($materials) : 0);
    $hasFilter = ($q !== '') || ($pid !== 0);

    $withFileOnPage = 0;
    foreach ($materials as $m) { if (!empty($m->file_path)) $withFileOnPage++; }
@endphp

<div class="space-y-8">

    {{-- ==================== HERO ==================== --}}
    <x-hero.conic
        variant="cool"
        density="soft"
        position="top-left"
        layout="split"
        title="Kelola Materi"
        :subtitle="$hasFilter
            ? ('Hasil dengan filter' . ($q !== '' ? ' — kata kunci: “'.$q.'”' : '') . ($pid !== 0 ? (' — program: '.($programs[$pid] ?? '—')) : '') . '.')
            : 'Atur semua materi pembelajaran untuk program yang Anda ajar.'"
        class="rounded-3xl"
    >
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 sm:gap-3 text-center">
            <div class="p-1.5 sm:p-0">
                <div class="text-lg sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($total) }}</div>
                <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Total</div>
            </div>
            <div class="p-1.5 sm:p-0">
                <div class="text-lg sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($pageCount) }}</div>
                <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Ditampilkan</div>
            </div>
            <div class="p-1.5 sm:p-0">
                <div class="text-lg sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($withFileOnPage) }}</div>
                <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Dengan File (hal.)</div>
            </div>
            <div class="p-1.5 sm:p-0">
                <div class="text-lg sm:text-2xl font-bold text-slate-900 dark:text-white">{{ $hasFilter ? 'Aktif' : '—' }}</div>
                <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Filter</div>
            </div>
        </div>

        <x-slot:actions>
            <div class="flex flex-wrap gap-2">
                @if ($hasFilter && Route::has('teacher.materials.index'))
                    <a href="{{ route('teacher.materials.index') }}"
                       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 hover:bg-white/60 dark:hover:bg-slate-800/60 transition text-sm"
                       aria-label="Hapus filter materi">
                        Hapus Filter
                    </a>
                @endif
                @if (Route::has('teacher.materials.create'))
                    <a href="{{ route('teacher.materials.create') }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-500 text-white font-semibold hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition text-sm sm:text-base"
                       aria-label="Buat materi baru">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M11 11V5h2v6h6v2h-6v6h-2v-6H5v-2h6Z"/></svg>
                        Materi Baru
                    </a>
                @endif
            </div>
        </x-slot:actions>
    </x-hero.conic>

    {{-- ==================== FILTER ==================== --}}
    <x-section.conic variant="default" density="soft" position="top-right">
        <form method="GET" action="{{ route('teacher.materials.index') }}"
              class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            {{-- Cari --}}
            <div class="sm:col-span-2 lg:col-span-2">
                <label for="q" class="block text-[11px] sm:text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Cari materi</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M15.5 14h-.79l-.28-.27a6.471 6.471 0 0 0 1.57-4.23C16 6.01 13.99 4 11.5 4S7 6.01 7 9.5 9.01 15 11.5 15c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l4.25 4.25L19.75 18 15.5 14Zm-4 0C9.01 14 7 11.99 7 9.5S9.01 5 11.5 5 16 7.01 16 9.5 13.99 14 11.5 14Z"/>
                        </svg>
                    </span>
                    <input
                        id="q" name="q" value="{{ $q }}" placeholder="Cari judul materi…"
                        class="pl-10 pr-3 py-2.5 w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                               focus:outline-none focus:ring-2 focus:ring-brand-400 text-sm sm:text-base text-slate-700 dark:text-slate-200
                               placeholder-slate-400 dark:placeholder-slate-500"
                    />
                </div>
            </div>

            {{-- Program --}}
            <div>
                <label for="program_id" class="block text-[11px] sm:text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Program</label>
                <select
                    id="program_id" name="program_id"
                    class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                           focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2.5 text-sm sm:text-base
                           text-slate-700 dark:text-slate-200"
                >
                    <option value="0" @selected($pid === 0)>Semua Program</option>
                    @foreach($programs as $progId => $progName)
                        <option value="{{ $progId }}" @selected($pid === (int)$progId)>{{ $progName }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Aksi --}}
            <div class="flex gap-2 items-end">
                <button
                    class="flex-1 sm:flex-none inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-brand-500 text-white font-semibold text-sm sm:text-base hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
                    Terapkan
                </button>

                @if ($hasFilter && Route::has('teacher.materials.index'))
                    <a href="{{ route('teacher.materials.index') }}"
                       class="flex-1 sm:flex-none inline-flex items-center justify-center px-4 py-2.5 rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 text-sm font-medium hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                        Reset
                    </a>
                @endif

                @if (Route::has('teacher.materials.create'))
                    <a href="{{ route('teacher.materials.create') }}"
                       class="ml-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-brand-500 text-white font-semibold hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition text-sm sm:text-base">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M11 11V5h2v6h6v2h-6v6h-2v-6H5v-2h6Z"/></svg>
                        Materi Baru
                    </a>
                @endif
            </div>
        </form>
    </x-section.conic>

    {{-- ==================== LIST RESPONSIF ==================== --}}
    <x-section.conic variant="default" density="soft" position="top-right" class="!p-0">
        {{-- MOBILE: Kartu (≤ md) --}}
        <div class="p-4 sm:p-6 md:hidden">
            @forelse ($materials as $m)
                @php $fileUrl = !empty($m->file_path) ? Storage::url($m->file_path) : null; @endphp
                <div class="mb-3 last:mb-0 surface-soft ring-1 ring-slate-900/10 dark:ring-white/10 rounded-2xl p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h4 class="font-semibold text-slate-900 dark:text-white truncate">{{ $m->title }}</h4>
                            <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                                Program: <span class="font-medium text-slate-700 dark:text-slate-200">{{ $m->program->title ?? '—' }}</span>
                            </p>
                        </div>
                        <div class="shrink-0 flex items-center gap-2">
                            @if (Route::has('teacher.materials.edit'))
                                <a href="{{ route('teacher.materials.edit', $m->id) }}"
                                   class="inline-flex items-center px-3 py-1.5 rounded-lg surface-soft ring-1 ring-slate-900/10 dark:ring-white/10 text-xs font-semibold hover:bg-white/60 dark:hover:bg-slate-800/60 focus-ring">
                                    Edit
                                </a>
                            @endif
                            @if (Route::has('teacher.materials.destroy'))
                                <form method="post" action="{{ route('teacher.materials.destroy', $m->id) }}"
                                      onsubmit="return confirm('Anda yakin ingin menghapus materi ini?')">
                                    @csrf @method('DELETE')
                                    <button class="inline-flex items-center px-3 py-1.5 rounded-lg bg-rose-500/90 text-white text-xs font-semibold hover:bg-rose-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-rose-400">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                    <div class="mt-3 flex items-center justify-between">
                        <div class="text-xs text-slate-500 dark:text-slate-400">
                            @if($fileUrl)
                                <a href="{{ $fileUrl }}" target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-1 font-medium text-brand-600 hover:text-brand-700 dark:text-brand-300 dark:hover:text-brand-200 underline-offset-2 hover:underline">
                                    Lihat File
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M14 3h7v7h-2V6.41l-9.29 9.3-1.42-1.42L17.59 5H14V3ZM5 5h7v2H7v10h10v-5h2v7H5V5Z"/></svg>
                                </a>
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-500 dark:text-slate-400 text-center">Tidak ada data materi ditemukan.</p>
            @endforelse

            {{-- Paginasi mobile: rata tengah --}}
            @if (method_exists($materials, 'hasPages') && $materials->hasPages())
                <div class="mt-4 flex justify-center">
                    {{ $materials->withQueryString()->onEachSide(1)->links() }}
                </div>
            @endif
        </div>

        {{-- DESKTOP/TABLET: Tabel (≥ md) --}}
        <div class="p-4 sm:p-6 hidden md:block">
            <div class="overflow-x-auto rounded-xl ring-1 ring-slate-900/10 dark:ring-white/10">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50/80 dark:bg-slate-800/60">
                        <tr class="text-left">
                            <th scope="col" class="p-3 sm:p-3.5 font-semibold text-slate-700 dark:text-slate-200">Judul Materi</th>
                            <th scope="col" class="p-3 sm:p-3.5 font-semibold text-slate-700 dark:text-slate-200">Program</th>
                            <th scope="col" class="p-3 sm:p-3.5 font-semibold text-slate-700 dark:text-slate-200">File</th>
                            <th scope="col" class="p-3 sm:p-3.5 font-semibold text-slate-700 dark:text-slate-200 w-40">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70 dark:divide-slate-700/50">
                        @forelse ($materials as $m)
                            @php $fileUrl = !empty($m->file_path) ? Storage::url($m->file_path) : null; @endphp
                            <tr class="bg-white/70 dark:bg-slate-900/40 hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                                <td class="p-3 sm:p-3.5 text-slate-800 dark:text-slate-100">{{ $m->title }}</td>
                                <td class="p-3 sm:p-3.5 text-slate-600 dark:text-slate-300">{{ $m->program->title ?? '—' }}</td>
                                <td class="p-3 sm:p-3.5">
                                    @if($fileUrl)
                                        <a class="inline-flex items-center gap-1 font-medium text-brand-600 hover:text-brand-700 dark:text-brand-300 dark:hover:text-brand-200 underline-offset-2 hover:underline" href="{{ $fileUrl }}" target="_blank" rel="noopener">
                                            Lihat File
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M14 3h7v7h-2V6.41l-9.29 9.3-1.42-1.42L17.59 5H14V3ZM5 5h7v2H7v10h10v-5h2v7H5V5Z"/></svg>
                                        </a>
                                    @else
                                        <span class="text-slate-400 dark:text-slate-500">—</span>
                                    @endif
                                </td>
                                <td class="p-3 sm:p-3.5">
                                    <div class="flex items-center gap-2">
                                        @if (Route::has('teacher.materials.edit'))
                                            <a href="{{ route('teacher.materials.edit', $m->id) }}"
                                               class="inline-flex items-center px-3 py-1.5 rounded-lg surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 text-xs font-semibold hover:bg-white/60 dark:hover:bg-slate-800/60 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
                                                Edit
                                            </a>
                                        @endif
                                        @if (Route::has('teacher.materials.destroy'))
                                            <form method="post" action="{{ route('teacher.materials.destroy', $m->id) }}"
                                                  onsubmit="return confirm('Anda yakin ingin menghapus materi ini?')">
                                                @csrf @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="inline-flex items-center px-3 py-1.5 rounded-lg bg-rose-500/90 text-white text-xs font-semibold hover:bg-rose-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-rose-400 transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-6 text-center text-slate-500 dark:text-slate-400">
                                    Tidak ada data materi ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Paginasi desktop --}}
            @if (method_exists($materials, 'hasPages') && $materials->hasPages())
                <div class="mt-6">
                    {{ $materials->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </x-section.conic>
</div>
@endsection
