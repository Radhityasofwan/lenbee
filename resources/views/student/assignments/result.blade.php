{{-- resources/views/student/assignments/result.blade.php --}}
@php use Illuminate\Support\Facades\Storage; @endphp
@extends('layouts.app')

@section('title', 'Hasil: ' . ($assignment->title ?? 'Tugas'))

@section('content')
@php
    use Carbon\Carbon;

    $title = $assignment->title ?? 'Tugas';

    /** =========================
     *  Normalisasi tanggal → Carbon|null
     *  ========================= */
    $submittedAt = $submission->submitted_at
        ? ($submission->submitted_at instanceof Carbon
            ? $submission->submitted_at
            : Carbon::parse($submission->submitted_at))
        : null;

    $dueAt = $assignment->due_date
        ? ($assignment->due_date instanceof Carbon
            ? $assignment->due_date
            : Carbon::parse($assignment->due_date))
        : null;

    $isLate = ($submittedAt && $dueAt) ? $submittedAt->gt($dueAt) : false;

    /** =========================
     *  Pertanyaan (aman N+1/null)
     *  ========================= */
    $questions = $assignment->relationLoaded('questions')
        ? $assignment->questions
        : ($assignment->questions ?? collect());

    $qTotal = $questions instanceof \Illuminate\Support\Collection
        ? $questions->count()
        : (method_exists($questions, 'count') ? $questions->count() : (is_iterable($questions) ? count($questions) : 0));

    /** =========================
     *  Skor/grade fallback
     *  ========================= */
    $score = $submission->score
        ?? $submission->final_score
        ?? $submission->grade
        ?? null;

    $tz = config('app.timezone', 'Asia/Jakarta');

    $statusBadge = $isLate
        ? ['bg' => 'bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300', 'text' => 'Terlambat']
        : ['bg' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300', 'text' => 'Tepat waktu'];

@endphp

<div class="space-y-6">
    <x-section.conic variant="default" density="soft" position="top-right">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold text-slate-800 dark:text-slate-100">{{ $title }}</h2>
            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold {{ $statusBadge['bg'] }}">
                {{ $statusBadge['text'] }}
            </span>
        </div>

        <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <dt class="text-slate-500 dark:text-slate-400">Dikumpulkan</dt>
                <dd class="font-medium text-slate-800 dark:text-slate-100">
                    {{ $submittedAt ? $submittedAt->timezone($tz)->format('d M Y, H:i') : '—' }}
                </dd>
            </div>
            <div>
                <dt class="text-slate-500 dark:text-slate-400">Tenggat</dt>
                <dd class="font-medium text-slate-800 dark:text-slate-100">
                    {{ $dueAt ? $dueAt->timezone($tz)->format('d M Y, H:i') : '—' }}
                </dd>
            </div>
            <div>
                <dt class="text-slate-500 dark:text-slate-400">Jumlah Soal</dt>
                <dd class="font-medium text-slate-800 dark:text-slate-100">{{ $qTotal }}</dd>
            </div>
            <div>
                <dt class="text-slate-500 dark:text-slate-400">Nilai</dt>
                <dd class="font-medium text-slate-800 dark:text-slate-100">
                    {{ is_numeric($score) ? number_format((float)$score, 2) : 'Belum dinilai' }}
                </dd>
            </div>
        </dl>
    </x-section.conic>

    {{-- Rincian jawaban (opsional) --}}
    @isset($submission->feedback)
        <x-section.conic variant="cool" density="soft" position="bottom-left">
            <h3 class="text-sm font-semibold mb-2">Feedback</h3>
            <div class="prose dark:prose-invert max-w-none text-sm">
                {!! nl2br(e($submission->feedback)) !!}
            </div>
        </x-section.conic>
    @endisset

    {{-- Lampiran hasil / file dinilai (opsional) --}}
    @if(!empty($submission->result_file_path))
        <x-section.conic variant="default" density="soft" position="top-left">
            <h3 class="text-sm font-semibold mb-2">Lampiran Hasil</h3>
            <a class="inline-flex items-center px-3 py-1.5 rounded-md text-sm font-medium surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 hover:bg-white/60 dark:hover:bg-slate-800/60"
               href="{{ Storage::disk('public')->url($submission->result_file_path) }}" target="_blank" rel="noopener">
                Unduh Lampiran
            </a>
        </x-section.conic>
    @endif
</div>
@endsection
