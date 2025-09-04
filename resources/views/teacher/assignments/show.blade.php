{{-- resources/views/teacher/assignments/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Assignment Detail — ' . ($assignment->title ?? ''))

{{-- ==================== HERO (brand) ==================== --}}
@section('hero')
@php
    // Normalisasi metrik dari paginator/koleksi submissions
    $totalAll  = method_exists($subs, 'total') ? (int) $subs->total()
              : (method_exists($subs, 'count') ? (int) $subs->count()
              : (is_iterable($subs) ? count($subs) : 0));

    $pageItems = method_exists($subs, 'getCollection') ? $subs->getCollection()
              : (is_iterable($subs) ? collect($subs) : collect());

    $gradedCount   = $pageItems->filter(fn($s) => filled($s->grade))->count();
    $ungradedCount = max(0, $pageItems->count() - $gradedCount);
@endphp

<x-hero.conic
    variant="cool"
    density="soft"
    position="top-left"
    layout="split"
    title="Assignment Detail"
    subtitle="{{ $assignment->title }}"
    class="rounded-3xl"
>
    <div class="grid grid-cols-3 gap-3 text-center">
        <div>
            <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($totalAll) }}</div>
            <div class="text-xs text-slate-500 dark:text-slate-400">Total Submissions</div>
        </div>
        <div>
            <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($gradedCount) }}</div>
            <div class="text-xs text-slate-500 dark:text-slate-400">Sudah Dinilai (halaman)</div>
        </div>
        <div>
            <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($ungradedCount) }}</div>
            <div class="text-xs text-slate-500 dark:text-slate-400">Belum Dinilai (halaman)</div>
        </div>
    </div>

    <x-slot:actions>
        <div class="flex items-center gap-3">
            @if (Route::has('teacher.assignments.index'))
            <a href="{{ route('teacher.assignments.index') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                      text-slate-800 dark:text-slate-100 font-semibold hover:bg-white/60 dark:hover:bg-slate-800/60
                      focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition"
               aria-label="Kembali ke daftar tugas">
                <x-icon name="arrow-left" class="w-5 h-5" />
                <span>Kembali</span>
            </a>
            @endif
        </div>
    </x-slot:actions>
</x-hero.conic>
@endsection

@section('content')
<div class="space-y-6">

    {{-- ==================== FLASH MESSAGES ==================== --}}
    @if (session('success'))
        <div class="rounded-lg border border-green-300 bg-green-100 p-4 text-sm text-green-800 shadow-sm
                    dark:bg-green-900/30 dark:border-green-600 dark:text-green-200" role="status" aria-live="polite">
            {{ session('success') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="rounded-lg border border-rose-300 bg-rose-100 p-4 text-sm text-rose-800 shadow-sm
                    dark:bg-rose-900/30 dark:border-rose-600 dark:text-rose-200">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ==================== DETAIL ASSIGNMENT ==================== --}}
    <x-section.conic variant="default" density="soft" position="top-right" class="!p-0">
        <div class="p-4 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 rounded-xl p-4">
                    <h3 class="text-sm font-semibold text-slate-600 dark:text-slate-300">Program</h3>
                    <p class="mt-1 text-slate-900 dark:text-white">{{ $assignment->program->name ?? '—' }}</p>
                </div>
                <div class="surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 rounded-xl p-4">
                    <h3 class="text-sm font-semibold text-slate-600 dark:text-slate-300">Tenggat</h3>
                    <p class="mt-1 text-slate-900 dark:text-white">
                        {{ $assignment->due_at ? \Illuminate\Support\Carbon::parse($assignment->due_at)->format('d M Y, H:i') : '—' }}
                    </p>
                </div>
                <div class="md:col-span-2 surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 rounded-xl p-4">
                    <h3 class="text-sm font-semibold text-slate-600 dark:text-slate-300">Instruksi</h3>
                    <div class="prose max-w-none mt-1 text-slate-800 dark:text-slate-100">
                        {!! nl2br(e($assignment->instructions)) !!}
                    </div>
                </div>
            </div>
        </div>
    </x-section.conic>

    {{-- ==================== FILTER BAR ==================== --}}
    <x-section.conic variant="default" density="soft" position="top-left" class="!p-0">
        <div class="p-4 sm:p-6">
            <form method="get" action="{{ route('teacher.assignments.show', $assignment->id) }}"
                  class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
                {{-- Cari siswa --}}
                <label class="block lg:col-span-3">
                    <span class="sr-only">Cari siswa</span>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M15.5 14h-.79l-.28-.27a6.471 6.471 0 0 0 1.57-4.23C16 6.01 13.99 4 11.5 4S7 6.01 7 9.5 9.01 15 11.5 15c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l4.25 4.25L19.75 18 15.5 14Z"/></svg>
                        </span>
                        <input type="text" name="student_name" value="{{ request('student_name') }}"
                               placeholder="Cari siswa…"
                               class="pl-10 pr-3 py-2 w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                                      bg-white/70 dark:bg-slate-900/50 text-sm text-slate-700 dark:text-slate-200
                                      placeholder-slate-400 dark:placeholder-slate-500
                                      focus:outline-none focus:ring-2 focus:ring-brand-400">
                    </div>
                </label>

                {{-- Status penilaian --}}
                @php $gradedFilter = request('graded'); @endphp
                <label class="block lg:col-span-2">
                    <span class="sr-only">Status nilai</span>
                    <select name="graded"
                            class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                                   bg-white/70 dark:bg-slate-900/50 text-sm text-slate-700 dark:text-slate-200
                                   focus:outline-none focus:ring-2 focus:ring-brand-400">
                        <option value="">Semua</option>
                        <option value="1" @selected($gradedFilter==='1')>Sudah dinilai</option>
                        <option value="0" @selected($gradedFilter==='0')>Belum dinilai</option>
                    </select>
                </label>

                {{-- Tombol --}}
                <div class="flex items-center gap-2">
                    <button
                        class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-brand-500 text-white font-semibold
                               hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
                        Filter
                    </button>
                    @if(request()->hasAny(['student_name','graded']))
                        <a href="{{ route('teacher.assignments.show', $assignment->id) }}"
                           class="text-sm font-medium text-slate-600 dark:text-slate-300 underline-offset-2 hover:underline">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </x-section.conic>

    {{-- ==================== SUBMISSIONS: MOBILE (CARD) ==================== --}}
    <x-section.conic variant="cool" density="soft" position="bottom-left" class="md:hidden !p-0">
        <header class="px-4 sm:px-6 pt-4">
            <h3 class="font-semibold text-slate-900 dark:text-white">Submissions</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Mode kartu untuk layar kecil</p>
        </header>

        @forelse ($subs as $s)
            @php
                $submittedAt = $s->submitted_at ? \Illuminate\Support\Carbon::parse($s->submitted_at) : null;
                $isGraded    = filled($s->grade);
                $badgeClass  = $isGraded
                    ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300'
                    : 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300';
            @endphp

            <div class="p-4 sm:p-5 transition hover:bg-white/60 dark:hover:bg-slate-800/60">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-semibold text-slate-800 dark:text-slate-100 truncate">
                            {{ $s->student->name ?? '—' }}
                        </p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                            {{ $submittedAt ? $submittedAt->format('d M Y, H:i') : 'Belum mengumpulkan' }}
                        </p>
                    </div>
                    <span class="shrink-0 inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $badgeClass }}">
                        {{ $isGraded ? 'Sudah dinilai' : 'Belum dinilai' }}
                    </span>
                </div>

                <div class="mt-3">
                    <form method="post" action="{{ route('teacher.assignments.grade', $assignment->id) }}" class="flex items-center gap-2">
                        @csrf
                        <input type="hidden" name="submission_id" value="{{ $s->id }}">
                        <input type="number" name="grade" min="0" max="100" step="1" value="{{ $s->grade }}"
                               class="w-28 rounded-lg surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                                      bg-white/70 dark:bg-slate-900/50 text-sm text-slate-800 dark:text-slate-100
                                      focus:outline-none focus:ring-2 focus:ring-brand-400"
                               placeholder="Nilai">
                        <button class="inline-flex items-center px-3 py-2 rounded-lg surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                                       font-medium hover:bg-white/60 dark:hover:bg-slate-800/60 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400">
                            Simpan
                        </button>
                    </form>
                </div>
            </div>

            <hr class="border-slate-200/70 dark:border-slate-700/50 last:hidden">
        @empty
            <p class="p-8 text-center text-sm text-slate-500 dark:text-slate-400">No submissions found.</p>
        @endforelse

        @if (method_exists($subs, 'hasPages') && $subs->hasPages())
            <div class="px-4 py-3">
                {{ $subs->withQueryString()->onEachSide(1)->links() }}
            </div>
        @endif
    </x-section.conic>

    {{-- ==================== SUBMISSIONS: DESKTOP (TABLE) ==================== --}}
    <x-section.conic variant="default" density="soft" position="bottom-right" class="hidden md:block !p-0">
        <header class="px-4 sm:px-6 pt-4 mb-2">
            <h3 class="font-semibold text-slate-900 dark:text-white">Submissions</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Kelola penilaian dengan cepat</p>
        </header>

        <div class="overflow-x-auto rounded-xl ring-1 ring-slate-900/10 dark:ring-white/10">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50/80 dark:bg-slate-800/60">
                    <tr class="text-left text-slate-600 dark:text-slate-300">
                        <th class="py-2.5 px-3">Siswa</th>
                        <th class="py-2.5 px-3">Submitted</th>
                        <th class="py-2.5 px-3">Nilai</th>
                        <th class="py-2.5 px-3 w-[280px] text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/70 dark:divide-slate-700/50 text-slate-800 dark:text-slate-100 bg-white dark:bg-slate-900">
                    @forelse ($subs as $s)
                        @php
                            $submittedAt = $s->submitted_at ? \Illuminate\Support\Carbon::parse($s->submitted_at) : null;
                            $isGraded    = filled($s->grade);
                            $badgeClass  = $isGraded
                                ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300'
                                : 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300';
                        @endphp
                        <tr class="hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                            <td class="py-2.5 px-3">
                                <div class="font-medium">{{ $s->student->name ?? '—' }}</div>
                            </td>
                            <td class="py-2.5 px-3">
                                <div>{{ $submittedAt ? $submittedAt->format('d M Y, H:i') : 'Belum mengumpulkan' }}</div>
                            </td>
                            <td class="py-2.5 px-3">
                                @if($isGraded)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] {{ $badgeClass }}">
                                        {{ $s->grade }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] {{ $badgeClass }}">
                                        Belum dinilai
                                    </span>
                                @endif
                            </td>
                            <td class="py-2.5 px-3">
                                <form method="post" action="{{ route('teacher.assignments.grade', $assignment->id) }}"
                                      class="flex items-center justify-end gap-2">
                                    @csrf
                                    <input type="hidden" name="submission_id" value="{{ $s->id }}">
                                    <input type="number" name="grade" min="0" max="100" step="1" value="{{ $s->grade }}"
                                           class="w-28 rounded-lg surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                                                  bg-white/70 dark:bg-slate-900/50 text-sm text-slate-800 dark:text-slate-100
                                                  focus:outline-none focus:ring-2 focus:ring-brand-400"
                                           placeholder="Nilai">
                                    <button class="inline-flex items-center px-3 py-2 rounded-lg surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                                                   font-medium hover:bg-white/60 dark:hover:bg-slate-800/60 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-7 text-center text-slate-500 dark:text-slate-400">
                                No submissions found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($subs, 'hasPages') && $subs->hasPages())
            <div class="p-4 sm:p-6">
                {{ $subs->withQueryString()->onEachSide(1)->links() }}
            </div>
        @endif
    </x-section.conic>

</div>
@endsection
