@php use Illuminate\Support\Facades\Storage; @endphp

@extends('layouts.app')

@section('title', 'Kerjakan: ' . ($assignment->title ?? 'Tugas'))

@section('content')
@php
    $title       = $assignment->title ?? 'Tugas';
    $programName = $assignment->program->title ?? '—';
    $dueText     = optional($assignment->due_date)->format('d M Y H:i') ?? '—';

    $questions   = $assignment->questions ?? collect();
    $qTotal      = method_exists($questions, 'count') ? $questions->count() : (is_iterable($questions) ? count($questions) : 0);

    // Status submission ringkas
    $isSubmitted = filled($submission?->submitted_at) || in_array($submission?->status, ['submitted','graded'], true);
@endphp

<div class="space-y-8">

    {{-- ==================== HERO COLORFUL ==================== --}}
    <x-hero.conic
        variant="cool"
        density="soft"
        position="top-left"
        layout="split"
        :title="'Kerjakan: ' . $title"
        :subtitle="'Program: ' . $programName . ' • Jatuh tempo: ' . $dueText"
        class="rounded-3xl"
    >
        <div class="grid grid-cols-2 gap-3 text-center">
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($qTotal) }}</div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Total Soal</div>
            </div>
            <div>
                <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-xs font-medium
                    {{ $isSubmitted
                        ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300'
                        : 'bg-sky-100 text-sky-700 dark:bg-sky-500/20 dark:text-sky-300' }}">
                    {{ $isSubmitted ? 'Sudah Dikirim' : 'Draft' }}
                </span>
                <div class="mt-1 text-xs text-slate-500 dark:text-slate-400">Status</div>
            </div>
        </div>

        <x-slot:actions>
            <a href="{{ route('student.assignments.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                Kembali ke Daftar
            </a>
        </x-slot:actions>
    </x-hero.conic>

    {{-- ==================== FORM JAWABAN ==================== --}}
    <x-section.conic variant="default" density="soft" position="top-right">
        <form method="post"
              action="{{ route('student.assignments.submit', $assignment->id) }}"
              enctype="multipart/form-data"
              class="space-y-6">
            @csrf

            @forelse($questions as $idx => $q)
                @php
                    // Jawaban yang sudah tersimpan
                    $ans            = $submission->answers->firstWhere('question_id', $q->id);
                    $existingOpts   = $ans ? (array)($ans->selected_option_ids ?? []) : [];
                    $selected       = collect(old("q.{$q->id}.options", $existingOpts));
                    $textVal        = old("q.{$q->id}.text", $ans->answer_text ?? '');
                    $filePath       = $ans->answer_file_path ?? null;

                    $qType          = $q->type; // 'multiple_choice' | 'true_false' | 'matching' | 'file_upload' | 'short_answer' | 'essay' | ...
                    $options        = collect($q->options ?? []);
                    $fieldNameBase  = "q.{$q->id}";
                @endphp

                <article class="rounded-2xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 p-4 sm:p-5">
                    <header class="mb-3 flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h3 class="font-semibold text-slate-800 dark:text-slate-100">
                                Soal {{ $idx + 1 }} <span class="text-xs font-normal text-slate-500 dark:text-slate-400">({{ $qType }})</span>
                            </h3>
                        </div>
                    </header>

                    <div class="prose prose-sm max-w-none dark:prose-invert mb-4">{!! $q->prompt !!}</div>

                    {{-- ====== Pilihan Ganda / Benar-Salah / Menjodohkan (fallback checkbox) ====== --}}
                    @if(in_array($qType, ['multiple_choice', 'true_false', 'matching']))
                        <fieldset class="space-y-2">
                            <legend class="sr-only">Pilihan jawaban</legend>

                            @forelse($options as $k => $opt)
                                @php
                                    // Untuk true_false, gunakan radio agar eksklusif
                                    $isRadio  = ($qType === 'true_false');
                                    $inputId  = "q-{$q->id}-opt-{$opt->id}";
                                    $nameAttr = $isRadio ? "q[{$q->id}][options]" : "q[{$q->id}][options][]";
                                    $checked  = $isRadio
                                        ? (string)old("q.{$q->id}.options", $existingOpts[0] ?? '') === (string)$opt->id
                                        : $selected->contains($opt->id);
                                @endphp
                                <label for="{{ $inputId }}" class="flex items-start gap-3 rounded-xl px-3 py-2 hover:bg-white/60 dark:hover:bg-slate-800/60 transition cursor-pointer">
                                    <input
                                        id="{{ $inputId }}"
                                        type="{{ $isRadio ? 'radio' : 'checkbox' }}"
                                        name="{{ $nameAttr }}"
                                        value="{{ $opt->id }}"
                                        class="mt-1 rounded border-slate-300 text-brand-600 focus:ring-brand-400"
                                        @checked($checked)
                                    >
                                    <span class="text-sm text-slate-700 dark:text-slate-200">{!! $opt->text !!}</span>
                                </label>
                            @empty
                                <div class="text-xs text-slate-500 dark:text-slate-400">Tidak ada opsi.</div>
                            @endforelse
                        </fieldset>

                    {{-- ====== Unggah Berkas ====== --}}
                    @elseif($qType === 'file_upload')
                        @if($filePath)
                            <div class="mb-3 glass surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 rounded-xl p-3">
                                <a href="{{ Storage::url($filePath) }}"
                                   class="inline-flex items-center gap-2 text-sm font-medium text-brand-600 hover:text-brand-700 dark:text-brand-300 dark:hover:text-brand-200 underline-offset-2 hover:underline"
                                   target="_blank" rel="noopener">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 3H6a2 2 0 0 0-2 2v14l4-4h8a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2Z"/></svg>
                                    Lihat berkas jawaban saat ini
                                </a>
                            </div>
                        @endif

                        <label for="q-{{ $q->id }}-file" class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-1">
                            Unggah berkas
                        </label>
                        <input
                            id="q-{{ $q->id }}-file"
                            type="file"
                            name="q[{{ $q->id }}][file]"
                            class="block w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 focus:outline-none focus:ring-2 focus:ring-brand-400 text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-brand-500 file:text-white file:px-3 file:py-2 hover:file:bg-brand-600"
                        />
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Unggah lagi jika ingin mengganti berkas sebelumnya.</p>

                    {{-- ====== Esai / Jawaban Singkat (default) ====== --}}
                    @else
                        <label for="q-{{ $q->id }}-text" class="sr-only">Jawaban</label>
                        <textarea
                            id="q-{{ $q->id }}-text"
                            name="q[{{ $q->id }}][text]"
                            rows="4"
                            class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 focus:outline-none focus:ring-2 focus:ring-brand-400 text-sm text-slate-700 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500"
                            placeholder="Tulis jawaban..."
                        >{{ $textVal }}</textarea>
                    @endif

                    {{-- Error per soal (jika ada) --}}
                    @error("q.{$q->id}.text")
                        <p class="mt-2 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                    @error("q.{$q->id}.file")
                        <p class="mt-2 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                    @error("q.{$q->id}.options")
                        <p class="mt-2 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </article>
            @empty
                <div class="text-sm text-slate-500 dark:text-slate-400">Belum ada pertanyaan.</div>
            @endforelse

            <div class="flex flex-wrap items-center gap-3 pt-2">
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-brand-500 text-white font-semibold text-sm hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
                    Kirim Jawaban
                </button>
                <a href="{{ route('student.assignments.index') }}"
                   class="text-sm font-medium text-slate-600 dark:text-slate-300 underline-offset-2 hover:underline">
                    Kembali ke daftar
                </a>
            </div>
        </form>
    </x-section.conic>
</div>
@endsection
