@extends('layouts.app')

@section('title', $material->title ?? 'Material')

@section('content')
@php
    // Fallback & util
    $filters        = $filters ?? [];
    $q              = trim($filters['q'] ?? request('q', ''));
    $programId      = (string)($filters['program_id'] ?? request('program_id', ''));
    $programOptions = $programOptions ?? [];
    $materials      = $materials ?? collect();
    $comments       = $comments ?? collect();

    $materialsTotal = method_exists($materials, 'total') ? $materials->total()
                     : (method_exists($materials,'count') ? $materials->count() : (is_iterable($materials) ? count($materials) : 0));
    $commentsTotal  = method_exists($comments, 'total') ? $comments->total()
                     : (method_exists($comments,'count') ? $comments->count() : (is_iterable($comments) ? count($comments) : 0));

    $hasFilter = filled($q) || filled($programId);

    $queryStr = http_build_query(array_filter([
        'q' => $q ?: null,
        'program_id' => $programId ?: null,
    ]));
@endphp

<div class="space-y-8">

    {{-- ==================== HERO COLORFUL ==================== --}}
    <x-hero.conic
        variant="cool"
        density="soft"
        position="top-left"
        layout="split"
        :title="$material->title ?? 'Material'"
        :subtitle="($material->program->title ?? 'Umum') . ' • oleh ' . ($material->creator->name ?? 'N/A') . ' • ' . optional($material->created_at)->format('d M Y')"
        class="rounded-3xl"
    >
        {{-- Ringkasan kecil dalam hero --}}
        <div class="grid grid-cols-2 gap-3 text-center">
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                    {{ number_format($materialsTotal) }}
                </div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Total Materi</div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                    {{ number_format($commentsTotal) }}
                </div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Total Komentar</div>
            </div>
        </div>

        <x-slot:actions>
            <div class="flex flex-wrap gap-2">
                @if (Route::has('student.materials.index'))
                    <a href="{{ route('student.materials.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                        Semua Materi
                    </a>
                @endif
                @if ($hasFilter && Route::has('student.materials.show'))
                    <a href="{{ route('student.materials.show', ['materialId' => $material->id]) }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                        Hapus Filter
                    </a>
                @endif
            </div>
        </x-slot:actions>
    </x-hero.conic>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        {{-- ==================== KIRI: FILTER & DAFTAR ==================== --}}
        <aside class="lg:col-span-4 space-y-6">

            {{-- Filter --}}
            <x-section.conic variant="default" density="soft" position="top-right">
                <form method="get" class="space-y-4">
                    <div>
                        <label for="q" class="sr-only">Cari materi</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M15.5 14h-.79l-.28-.27a6.471 6.471 0 0 0 1.57-4.23C16 6.01 13.99 4 11.5 4S7 6.01 7 9.5 9.01 15 11.5 15c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l4.25 4.25L19.75 18 15.5 14Zm-4 0C9.01 14 7 11.99 7 9.5S9.01 5 11.5 5 16 7.01 16 9.5 13.99 14 11.5 14Z"/>
                                </svg>
                            </span>
                            <input
                                id="q"
                                name="q"
                                value="{{ $q }}"
                                placeholder="Cari materi…"
                                class="pl-10 pr-3 py-2 w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 focus:outline-none focus:ring-2 focus:ring-brand-400 text-sm text-slate-700 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500"
                            />
                        </div>
                    </div>

                    <div>
                        <label for="program_id" class="sr-only">Pilih program</label>
                        <select
                            id="program_id"
                            name="program_id"
                            class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 focus:outline-none focus:ring-2 focus:ring-brand-400 text-sm text-slate-700 dark:text-slate-200"
                            onchange="this.form.submit()"
                        >
                            <option value="">Semua Program Anda</option>
                            @foreach ($programOptions as $id => $title)
                                <option value="{{ $id }}" @selected((string)$programId === (string)$id)>{{ $title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="submit"
                                class="px-4 py-2 rounded-xl bg-brand-500 text-white text-sm font-semibold hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
                            Filter
                        </button>

                        {{-- Reset tanpa query --}}
                        <a href="{{ route('student.materials.show', ['materialId' => $material->id]) }}"
                           class="text-sm font-medium text-slate-600 dark:text-slate-300 underline-offset-2 hover:underline">
                            Reset
                        </a>
                    </div>
                </form>
            </x-section.conic>

            {{-- Daftar materi --}}
            <x-section.conic variant="cool" density="soft" position="bottom-left" class="p-0">
                @if ($materialsTotal > 0)
                    <div class="divide-y divide-slate-200/70 dark:divide-slate-700/50 surface-soft ring-0 rounded-3xl overflow-hidden">
                        @foreach($materials as $item)
                            @php
                                $itemUrl = route('student.materials.show', ['materialId' => $item->id]);
                                if ($queryStr) { $itemUrl .= '?' . $queryStr; }
                                $isActive = (string)$item->id === (string)($material->id ?? null);
                            @endphp
                            <a href="{{ $itemUrl }}"
                               class="block p-3 transition hover:bg-white/60 dark:hover:bg-slate-800/60 {{ $isActive ? 'bg-brand-50 dark:bg-brand-500/10' : '' }}">
                                <p class="font-medium text-sm text-slate-800 dark:text-slate-100 truncate">
                                    {{ $item->title ?? 'Materi' }}
                                </p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                    {{ $item->program->title ?? 'Umum' }}
                                </p>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="p-4 text-sm text-center text-slate-500 dark:text-slate-400">Materi tidak ditemukan.</p>
                @endif
            </x-section.conic>

            @if(method_exists($materials, 'hasPages') && $materials->hasPages())
                <div class="px-2">
                    {{ $materials->withQueryString()->links() }}
                </div>
            @endif
        </aside>

      {{-- ==================== KANAN: DETAIL & KOMENTAR ==================== --}}
        <section class="lg:col-span-8 space-y-8">

            {{-- Detail materi --}}
            <x-section.conic variant="default" density="soft" position="top-right">
                <h1 class="text-xl sm:text-2xl font-semibold text-slate-800 dark:text-white">
                    {{ $material->title ?? 'Material' }}
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                    Oleh {{ $material->creator->name ?? 'N/A' }}
                    @if(!empty($material->created_at)) • {{ $material->created_at->format('d M Y') }} @endif
                </p>

                @if(!empty($material->has_file) && !empty($material->file_url))
                    <div class="mt-4 glass surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 rounded-xl p-3">
                        <a href="{{ $material->file_url }}" target="_blank"
                           class="inline-flex items-center gap-2 text-sm font-medium text-brand-600 hover:text-brand-700 dark:text-brand-300 dark:hover:text-brand-200 underline-offset-2 hover:underline">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 3H6a2 2 0 0 0-2 2v14l4-4h8a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2Z"/></svg>
                            Lihat/Unduh Lampiran
                        </a>
                    </div>
                @endif

                <hr class="my-4 border-slate-200/70 dark:border-slate-700/50">

                <div class="prose prose-sm max-w-none dark:prose-invert">
                    @if(filled($material->content))
                        {!! nl2br(e($material->content)) !!}
                    @else
                        <p class="text-slate-500 dark:text-slate-400">Belum ada konten pada materi ini.</p>
                    @endif
                </div>
            </x-section.conic>

            {{-- Komentar --}}
            <x-section.conic variant="warm" density="soft" position="bottom-left">
                <h3 class="text-base md:text-lg font-semibold text-slate-800 dark:text-white mb-3">
                    Komentar ({{ number_format($commentsTotal) }})
                </h3>

                <form method="post" action="{{ route('student.materials.comment', ['materialId' => $material->id]) }}" class="space-y-3">
                    @csrf
                    <label for="comment-content" class="sr-only">Tulis komentar</label>
                    <textarea
                        id="comment-content"
                        name="content"
                        rows="3"
                        class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 focus:outline-none focus:ring-2 focus:ring-brand-400 text-sm text-slate-700 dark:text-slate-200"
                        placeholder="Tulis komentar Anda..."
                        required
                    ></textarea>
                    <button class="px-4 py-2 rounded-xl bg-brand-500 text-white text-sm font-semibold hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
                        Kirim
                    </button>
                </form>

                <div class="mt-6 divide-y divide-slate-200/70 dark:divide-slate-700/50">
                    @forelse($comments as $comment)
                        <div class="pt-4">
                            <p class="font-semibold text-sm text-slate-800 dark:text-slate-100">
                                {{ $comment->user->name ?? 'Anonim' }}
                            </p>
                            <p class="text-xs text-slate-400 dark:text-slate-500">
                                {{ $comment->created_at?->diffForHumans() }}
                            </p>
                            <p class="text-sm text-slate-700 dark:text-slate-300 mt-1 whitespace-pre-wrap">
                                {{ $comment->content }}
                            </p>
                        </div>
                    @empty
                        <p class="pt-4 text-sm text-center text-slate-500 dark:text-slate-400">Belum ada komentar.</p>
                    @endforelse
                </div>

                @if(method_exists($comments, 'hasPages') && $comments->hasPages())
                    <div class="mt-4">
                        {{ $comments->withQueryString()->links() }}
                    </div>
                @endif
            </x-section.conic>

        </section>
    </div>
</div>
@endsection
