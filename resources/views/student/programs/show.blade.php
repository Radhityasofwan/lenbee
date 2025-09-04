@extends('layouts.app')

@section('title', 'Program: ' . ($program->title ?? 'Tanpa Judul'))

@section('content')
@php
    $title        = $program->title ?? 'Program Tanpa Judul';
    $description  = $program->description ?? null;
    $materials    = $materials ?? collect();
    $assignments  = $assignments ?? collect();
    $materialCount   = method_exists($materials, 'total') ? $materials->total() : (method_exists($materials, 'count') ? $materials->count() : (is_iterable($materials) ? count($materials) : 0));
    $assignmentCount = method_exists($assignments, 'total') ? $assignments->total() : (method_exists($assignments, 'count') ? $assignments->count() : (is_iterable($assignments) ? count($assignments) : 0));
@endphp

<div class="space-y-8">

    {{-- ==================== HERO COLORFUL ==================== --}}
    <x-hero.conic
        variant="cool"
        density="soft"
        position="top-left"
        layout="split"
        :title="$title"
        :subtitle="$description ? \Illuminate\Support\Str::limit(strip_tags($description), 140) : 'Detail program dan materi/tugas Anda.'"
        class="rounded-3xl"
    >
        {{-- Ringkasan kecil dalam hero --}}
        <div class="grid grid-cols-2 gap-3 text-center">
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                    {{ number_format($materialCount) }}
                </div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Materi</div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                    {{ number_format($assignmentCount) }}
                </div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Tugas</div>
            </div>
        </div>

        <x-slot:actions>
            <div class="flex flex-wrap gap-2">
                @if (Route::has('student.programs.index'))
                <a href="{{ route('student.programs.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                    Kembali ke Daftar
                </a>
                @endif
            </div>
        </x-slot:actions>
    </x-hero.conic>

    {{-- ==================== GRID UTAMA ==================== --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

        {{-- ===== Materi ===== --}}
        <x-section.conic variant="default" density="soft" position="top-right">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-base md:text-lg font-semibold text-slate-800 dark:text-white">Materi</h3>
                @if (Route::has('student.materials.index'))
                <a href="{{ route('student.materials.index', ['programId' => $program->id]) }}"
                   class="text-sm text-brand-600 hover:text-brand-700 dark:text-brand-300 dark:hover:text-brand-200 underline-offset-2 hover:underline">
                    Lihat semua
                </a>
                @endif
            </div>

            <ul class="divide-y divide-slate-200/70 dark:divide-slate-700/50">
                @forelse($materials as $m)
                    <li class="py-2 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-medium text-slate-800 dark:text-slate-100 truncate">
                                {{ $m->title ?? 'Materi' }}
                            </p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Dibuat: {{ optional($m->created_at)->format('d M Y') ?? '—' }}
                            </p>
                        </div>
                        @if (Route::has('student.materials.show') && !empty($m->id))
                        <a href="{{ route('student.materials.show', ['materialId' => $m->id]) }}"
                           class="shrink-0 inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-full bg-brand-500 text-white hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition whitespace-nowrap">
                            Lihat
                        </a>
                        @endif
                    </li>
                @empty
                    <li class="py-2 text-sm text-slate-500 dark:text-slate-400">Belum ada materi.</li>
                @endforelse
            </ul>

            @if(method_exists($materials, 'hasPages') && $materials->hasPages())
                <div class="mt-4">
                    {{ $materials->withQueryString()->links() }}
                </div>
            @endif
        </x-section.conic>

        {{-- ===== Tugas ===== --}}
        <x-section.conic variant="warm" density="soft" position="bottom-left">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-base md:text-lg font-semibold text-slate-800 dark:text-white">Tugas</h3>
                @if (Route::has('student.assignments.index'))
                <a href="{{ route('student.assignments.index', ['programId' => $program->id]) }}"
                   class="text-sm text-brand-600 hover:text-brand-700 dark:text-brand-300 dark:hover:text-brand-200 underline-offset-2 hover:underline">
                    Lihat semua
                </a>
                @endif
            </div>

            <ul class="divide-y divide-slate-200/70 dark:divide-slate-700/50">
                @forelse($assignments as $assignment)
                    @php
                        $rawDue = data_get($assignment, 'due_date');
                        if ($rawDue instanceof \DateTimeInterface) {
                            $dueText = $rawDue->format('d M Y');
                        } elseif (!empty($rawDue)) {
                            try { $dueText = \Illuminate\Support\Carbon::parse($rawDue)->format('d M Y'); }
                            catch (\Exception $e) { $dueText = (string) $rawDue; }
                        } else {
                            $dueText = '—';
                        }
                    @endphp
                    <li class="py-2 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-medium text-slate-800 dark:text-slate-100 truncate">
                                {{ $assignment->title ?? 'Tugas' }}
                            </p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Tenggat: {{ $dueText }}</p>
                        </div>
                        @if (Route::has('student.assignments.show') && !empty($assignment->id))
                        <a href="{{ route('student.assignments.show', $assignment->id) }}"
                           class="shrink-0 inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 hover:bg-white/60 dark:hover:bg-slate-800/60 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition whitespace-nowrap">
                            Lihat
                        </a>
                        @endif
                    </li>
                @empty
                    <li class="py-2 text-sm text-slate-500 dark:text-slate-400">Belum ada tugas.</li>
                @endforelse
            </ul>

            @if(method_exists($assignments, 'hasPages') && $assignments->hasPages())
                <div class="mt-4">
                    {{ $assignments->withQueryString()->links() }}
                </div>
            @endif
        </x-section.conic>

    </div>
</div>
@endsection
