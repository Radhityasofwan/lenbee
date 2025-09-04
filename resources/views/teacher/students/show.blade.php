{{-- resources/views/teacher/students/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Detail Siswa: ' . ($student->name ?? '—'))

@section('content')
@php
    // Guard & metrik ringan
    $name        = $student->name ?? '—';
    $email       = $student->email ?? '—';
    $joinedAt    = optional($student->created_at)->format('d M Y') ?? '—';

    $programs    = ($enrolledPrograms ?? []) ?: [];
    $programCnt  = is_countable($programs) ? count($programs) : (is_iterable($programs) ? iterator_count((function($it){$c=0;foreach($it as $_)$c++;return new ArrayIterator([$c]);})($programs)) : 0);

    $subs        = $student->assignmentSubmissions ?? collect();
    if (!is_iterable($subs)) { $subs = collect(); }
    $submittedCnt = 0;
    $gradedCnt    = 0;

    foreach ($subs as $s) {
        $hasSubmitted = !empty($s?->submitted_at);
        $hasGrade     = isset($s?->grade) && $s->grade !== null && $s->grade !== '';
        if ($hasSubmitted) $submittedCnt++;
        if ($hasGrade)     $gradedCnt++;
    }
@endphp

<div class="space-y-8">

    {{-- ==================== HERO COLORFUL ==================== --}}
    <x-hero.conic
        variant="cool"
        density="soft"
        position="top-left"
        layout="split"
        :title="'Detail Siswa'"
        :subtitle="'Informasi lengkap untuk siswa: ' . $name"
        class="rounded-3xl"
    >
        {{-- Ringkasan kecil dalam hero --}}
        <div class="grid grid-cols-3 gap-3 text-center">
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($programCnt) }}</div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Program Diikuti</div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($submittedCnt) }}</div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Tugas Terkirim</div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($gradedCnt) }}</div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Sudah Dinilai</div>
            </div>
        </div>

        <x-slot:actions>
            @if (Route::has('teacher.students.index'))
                <a href="{{ route('teacher.students.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 hover:bg-white/60 dark:hover:bg-slate-800/60 transition"
                   aria-label="Kembali ke daftar siswa">
                    Kembali ke Daftar
                </a>
            @endif
        </x-slot:actions>
    </x-hero.conic>

    {{-- ==================== KONTEN ==================== --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Kolom Kiri: Info Dasar --}}
        <x-section.conic variant="default" density="soft" position="top-right" class="lg:col-span-1">
            <h3 class="text-base md:text-lg font-semibold text-slate-800 dark:text-white mb-3">Info Dasar</h3>
            <div class="space-y-4 text-sm">
                <div>
                    <label class="block font-medium text-slate-600 dark:text-slate-300">Nama</label>
                    <p class="text-slate-800 dark:text-slate-100">{{ $name }}</p>
                </div>
                <div>
                    <label class="block font-medium text-slate-600 dark:text-slate-300">Email</label>
                    <p class="text-slate-800 dark:text-slate-100">{{ $email }}</p>
                </div>
                <div>
                    <label class="block font-medium text-slate-600 dark:text-slate-300">Tanggal Bergabung</label>
                    <p class="text-slate-800 dark:text-slate-100">{{ $joinedAt }}</p>
                </div>
            </div>
        </x-section.conic>

        {{-- Kolom Kanan: Detail Akademik --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Program yang Diikuti --}}
            <x-section.conic variant="default" density="soft" position="top-right">
                <h3 class="text-base md:text-lg font-semibold text-slate-800 dark:text-white mb-3">Program yang Diikuti</h3>
                @forelse ($programs as $program)
                    <span class="inline-block surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 text-slate-700 dark:text-slate-200 text-sm font-medium mr-2 mb-2 px-3 py-1 rounded-full">
                        {{ $program->title ?? '—' }}
                    </span>
                @empty
                    <p class="text-sm text-slate-500 dark:text-slate-400">Siswa ini belum terdaftar di program manapun.</p>
                @endforelse
            </x-section.conic>

            {{-- Aktivitas Terbaru (Pengumpulan Tugas) --}}
            <x-section.conic variant="cool" density="soft" position="bottom-left">
                <h3 class="text-base md:text-lg font-semibold text-slate-800 dark:text-white mb-3">Aktivitas Terbaru</h3>

                <div class="overflow-x-auto rounded-xl ring-1 ring-slate-900/10 dark:ring-white/10">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50/80 dark:bg-slate-800/60">
                            <tr class="text-left text-slate-600 dark:text-slate-300">
                                <th scope="col" class="px-3 py-2.5">Tugas</th>
                                <th scope="col" class="px-3 py-2.5">Status</th>
                                <th scope="col" class="px-3 py-2.5 text-right">Waktu</th>
                                <th scope="col" class="px-3 py-2.5 text-right">Nilai</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200/70 dark:divide-slate-700/50 text-slate-800 dark:text-slate-100">
                            @forelse ($subs as $submission)
                                @php
                                    $asgTitle = $submission->assignment->title ?? '-';
                                    $submittedAt = $submission->submitted_at ?? null;
                                    $when = $submittedAt ? \Carbon\Carbon::parse($submittedAt)->timezone(config('app.timezone'))->diffForHumans() : '—';
                                    $hasGrade = isset($submission->grade) && $submission->grade !== null && $submission->grade !== '';
                                    $statusText = $submittedAt ? 'Terkirim' : 'Belum Dikirim';
                                    $badgeCls = $submittedAt
                                        ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300'
                                        : 'bg-slate-100 text-slate-700 dark:bg-slate-700/40 dark:text-slate-200';
                                @endphp
                                <tr class="hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                                    <td class="px-3 py-2.5 truncate">{{ $asgTitle }}</td>
                                    <td class="px-3 py-2.5">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $badgeCls }}">{{ $statusText }}</span>
                                    </td>
                                    <td class="px-3 py-2.5 text-right">{{ $when }}</td>
                                    <td class="px-3 py-2.5 text-right">
                                        @if ($hasGrade)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full
                                                {{ $submission->grade >= 60 ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300'
                                                                            : 'bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300' }}">
                                                {{ number_format((float)$submission->grade, 2) }}
                                            </span>
                                        @else
                                            <span class="text-slate-400 dark:text-slate-500">Belum dinilai</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-3 py-6 text-center text-slate-500 dark:text-slate-400">Tidak ada aktivitas terbaru.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-section.conic>
        </div>
    </div>
</div>
@endsection
