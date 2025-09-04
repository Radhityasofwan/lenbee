{{-- resources/views/teacher/assignments/show_submission.blade.php --}}
@php
    use Illuminate\Support\Facades\Storage;

    // Koleksi aman
    $questions        = collect($assignment->questions ?? []);
    $answers          = collect($submission->answers ?? []);
    $objectiveTypes   = ['multiple_choice','true_false','matching'];
    $objectiveQs      = $questions->filter(fn($q) => in_array($q->type, $objectiveTypes, true));

    // Hitung benar/salah untuk soal objektif
    $calcCorrect = function($q) use ($answers) {
        $ans = $answers->firstWhere('question_id', $q->id);
        $picked = collect($ans?->selected_option_ids ?? []);
        $correct= collect($q->options ?? [])->where('is_correct', true)->pluck('id');
        // equal set?
        return $picked->diff($correct)->isEmpty() && $correct->diff($picked)->isEmpty();
    };

    $correctCount = $objectiveQs->reduce(fn($carry,$q)=> $carry + ($calcCorrect($q) ? 1 : 0), 0);
    $objectiveCount = $objectiveQs->count();
    $totalCount  = $questions->count();

    // Status submission
    $submittedAt = $submission->submitted_at ? \Illuminate\Support\Carbon::parse($submission->submitted_at) : null;
    $isGraded    = filled($submission->grade ?? null);
@endphp

@extends('layouts.app')

@section('title', 'Jawaban ' . ($submission->student->name ?? 'Siswa'))

{{-- ==================== HERO (brand) ==================== --}}
@section('hero')
<x-hero.conic
    variant="cool"
    density="soft"
    position="top-left"
    layout="split"
    title="Detail Jawaban"
    subtitle="Tugas: {{ $assignment->title }}"
    class="rounded-3xl"
>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
        <div>
            <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">{{ $submission->student->name ?? '—' }}</div>
            <div class="text-xs text-slate-500 dark:text-slate-400">Siswa</div>
        </div>
        <div>
            <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($totalCount) }}</div>
            <div class="text-xs text-slate-500 dark:text-slate-400">Total Soal</div>
        </div>
        <div>
            <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($correctCount) }}</div>
            <div class="text-xs text-slate-500 dark:text-slate-400">Benar (Objektif)</div>
        </div>
        <div>
            <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                @if($objectiveCount > 0)
                    {{ number_format(($correctCount / max(1,$objectiveCount)) * 100, 0) }}%
                @else
                    —
                @endif
            </div>
            <div class="text-xs text-slate-500 dark:text-slate-400">Skor Objektif</div>
        </div>
    </div>

    <x-slot:actions>
        <div class="flex items-center gap-3">
            @if (Route::has('teacher.assignments.submissions'))
            <a href="{{ route('teacher.assignments.submissions', $assignment->id) }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                      text-slate-800 dark:text-slate-100 font-semibold hover:bg-white/60 dark:hover:bg-slate-800/60
                      focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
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

    {{-- ==================== RINGKASAN SUBMISSION ==================== --}}
    <x-section.conic variant="default" density="soft" position="top-right" class="!p-0">
        <div class="p-4 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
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
                <div class="surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 rounded-xl p-4">
                    <h3 class="text-sm font-semibold text-slate-600 dark:text-slate-300">Status</h3>
                    <div class="mt-1 flex items-center gap-2">
                        @if($submittedAt)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] bg-sky-100 text-sky-700 dark:bg-sky-500/20 dark:text-sky-300">
                                Dikirim: {{ $submittedAt->format('d M Y, H:i') }}
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300">
                                Belum mengumpulkan
                            </span>
                        @endif

                        @if($isGraded)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300">
                                Nilai: {{ $submission->grade }}
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] bg-slate-100 text-slate-700 dark:bg-slate-700/30 dark:text-slate-200">
                                Belum dinilai
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </x-section.conic>

    {{-- ==================== DAFTAR SOAL & JAWABAN ==================== --}}
    <x-section.conic variant="default" density="soft" position="bottom-left" class="!p-0">
        <div class="p-4 sm:p-6">
            @forelse($questions as $idx => $q)
                @php
                    $ans = $answers->firstWhere('question_id', $q->id);
                    $pickedOptionIds  = collect($ans?->selected_option_ids ?? []);
                    $options          = collect($q->options ?? []);
                    $correctOptionIds = $options->where('is_correct', true)->pluck('id');
                    $isObjective      = in_array($q->type, $objectiveTypes, true);
                    $isCorrect        = $isObjective
                        ? ($pickedOptionIds->diff($correctOptionIds)->isEmpty() && $correctOptionIds->diff($pickedOptionIds)->isEmpty())
                        : null;

                    $badgeOk   = 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300';
                    $badgeWarn = 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300';
                    $badgeErr  = 'bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300';
                    $badgeInfo = 'bg-sky-100 text-sky-700 dark:bg-sky-500/20 dark:text-sky-300';
                @endphp

                <div class="rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 p-4 sm:p-5 mb-4">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="font-semibold text-slate-800 dark:text-slate-100">
                                Soal {{ $idx + 1 }}
                            </div>
                            <div class="prose prose-sm max-w-none mt-2 text-slate-800 dark:text-slate-100">
                                {!! $q->prompt !!}
                            </div>
                        </div>

                        {{-- Badge status soal --}}
                        <div class="shrink-0">
                            @if($isObjective)
                                @if($isCorrect === true)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $badgeOk }}">
                                        Benar
                                    </span>
                                @elseif($isCorrect === false)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $badgeErr }}">
                                        Salah
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $badgeWarn }}">
                                        Tidak dijawab
                                    </span>
                                @endif
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $badgeInfo }}">
                                    Esai / Jawaban Singkat
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Jawaban Siswa --}}
                    <div class="mt-4">
                        <h4 class="text-sm font-semibold text-slate-600 dark:text-slate-300 mb-2">Jawaban Siswa</h4>

                        @if($isObjective)
                            <div class="space-y-1 text-sm">
                                @if($isCorrect === true)
                                    {{-- Jika benar: tampilkan opsi benar --}}
                                    @foreach($options->where('is_correct', true) as $opt)
                                        <p class="flex items-start gap-2 font-medium text-emerald-700 dark:text-emerald-300">
                                            <span class="mt-0.5">✔</span>
                                            <span class="prose-sm">{!! $opt->text !!}</span>
                                        </p>
                                    @endforeach
                                @else
                                    {{-- Jika salah / tidak dijawab: tampilkan pilihan siswa & koreksi --}}
                                    @foreach($options as $opt)
                                        @if($pickedOptionIds->contains($opt->id) && !$opt->is_correct)
                                            <p class="flex items-start gap-2 text-rose-700 dark:text-rose-300">
                                                <span class="mt-0.5">✖</span>
                                                <span class="prose-sm">{!! $opt->text !!}</span>
                                                <span class="text-[11px] ml-1 opacity-70">(Jawaban Anda)</span>
                                            </p>
                                        @endif
                                    @endforeach
                                    @foreach($options->where('is_correct', true) as $opt)
                                        <p class="flex items-start gap-2 font-medium text-emerald-700 dark:text-emerald-300">
                                            <span class="mt-0.5">✔</span>
                                            <span class="prose-sm">{!! $opt->text !!}</span>
                                            <span class="text-[11px] ml-1 opacity-70">(Jawaban Benar)</span>
                                        </p>
                                    @endforeach
                                    @if(!$pickedOptionIds->count())
                                        <p class="text-sm text-slate-500 dark:text-slate-400">Tidak ada jawaban yang dipilih.</p>
                                    @endif
                                @endif
                            </div>

                        @elseif($q->type === 'file_upload')
                            @if(!empty($ans?->answer_file_path))
                                @php
                                    $exists = Storage::disk('public')->exists($ans->answer_file_path);
                                    $url    = $exists ? Storage::url($ans->answer_file_path) : '#';
                                @endphp
                                <a href="{{ $url }}"
                                   target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-2 px-3 py-2 rounded-lg surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                                          text-sm font-medium hover:bg-white/60 dark:hover:bg-slate-800/60 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400">
                                    <x-icon name="file" class="w-4 h-4" />
                                    <span>Lihat Berkas Jawaban</span>
                                </a>
                                @unless($exists)
                                    <p class="mt-2 text-xs text-amber-600 dark:text-amber-300">Berkas tidak ditemukan di storage.</p>
                                @endunless
                            @else
                                <p class="text-sm text-slate-500 dark:text-slate-400">Siswa tidak mengunggah berkas.</p>
                            @endif

                        @else {{-- essay / short_answer --}}
                            <div class="whitespace-pre-line text-sm text-slate-800 dark:text-slate-100 bg-slate-50 dark:bg-slate-800/40 p-3 rounded">
                                {{ $ans?->answer_text ?? '—' }}
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <p class="p-8 text-center text-sm text-slate-500 dark:text-slate-400">
                    Tidak ada pertanyaan pada tugas ini.
                </p>
            @endforelse

            <div class="mt-6">
                @if (Route::has('teacher.assignments.submissions'))
                <a href="{{ route('teacher.assignments.submissions', $assignment->id) }}"
                   class="inline-flex items-center gap-2 text-sm text-brand-700 dark:text-brand-300 underline-offset-2 hover:underline">
                    <x-icon name="arrow-left" class="w-4 h-4" />
                    <span>Kembali ke Daftar Submission</span>
                </a>
                @endif
            </div>
        </div>
    </x-section.conic>

</div>
@endsection
