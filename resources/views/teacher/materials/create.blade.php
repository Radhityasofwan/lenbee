{{-- resources/views/teacher/materials/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Buat Materi Baru')

@section('content')
@php
    $programs = $programs ?? [];
    $progOld  = (string) old('program_id', '');
    $titleOld = old('title', '');
    $bodyOld  = old('body', '');
@endphp

<div class="space-y-6 sm:space-y-8">

    {{-- ==================== HERO COLORFUL ==================== --}}
    <x-hero.conic
        variant="cool"
        density="soft"
        position="top-left"
        layout="split"
        title="Buat Materi Baru"
        subtitle="Lengkapi formulir di bawah ini untuk menambahkan materi pembelajaran baru."
        class="rounded-3xl"
    >
        {{-- KPI ringkas: 2 kolom di mobile, 3 di sm+ --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 sm:gap-3 text-center">
            <div class="p-2 sm:p-0">
                <div class="text-base sm:text-2xl font-bold text-slate-900 dark:text-white truncate">
                    {{ $progOld !== '' ? ($programs[$progOld] ?? '—') : 'Belum Dipilih' }}
                </div>
                <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Program</div>
            </div>
            <div class="p-2 sm:p-0">
                <div class="text-base sm:text-2xl font-bold text-slate-900 dark:text-white">
                    {{ $titleOld !== '' ? 'Judul Diisi' : 'Judul Kosong' }}
                </div>
                <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Status Judul</div>
            </div>
            <div class="col-span-2 sm:col-span-1 p-2 sm:p-0">
                <div class="text-base sm:text-2xl font-bold text-slate-900 dark:text-white">Opsional</div>
                <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Lampiran File</div>
            </div>
        </div>

        <x-slot:actions>
            @if (Route::has('teacher.materials.index'))
                <a href="{{ route('teacher.materials.index') }}"
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 hover:bg-white/60 dark:hover:bg-slate-800/60 transition text-sm">
                    Kembali ke Daftar
                </a>
            @endif
        </x-slot:actions>
    </x-hero.conic>

    {{-- ==================== FORM ==================== --}}
    <x-section.conic variant="default" density="soft" position="top-right" class="rounded-3xl">
        <div class="max-w-2xl mx-auto">

            {{-- ⚠️ Global error list DIHAPUS agar tidak duplikat dengan toast. Pakai error per-field di bawah input. --}}

            <form method="POST"
                  action="{{ route('teacher.materials.store') }}"
                  enctype="multipart/form-data"
                  class="space-y-4 sm:space-y-5">
                @csrf

                {{-- Program --}}
                <div>
                    <label for="program_id" class="block text-[11px] sm:text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">
                        Program <span class="text-rose-600">*</span>
                    </label>
                    <select
                        id="program_id"
                        name="program_id"
                        required
                        class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                               focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2.5 text-sm sm:text-base
                               text-slate-700 dark:text-slate-200"
                    >
                        <option value="" disabled {{ $progOld === '' ? 'selected' : '' }}>Pilih program</option>
                        @forelse($programs as $id => $name)
                            <option value="{{ $id }}" @selected((string)$progOld === (string)$id)>{{ $name }}</option>
                        @empty
                            <option value="" disabled>Anda belum membuat program</option>
                        @endforelse
                    </select>
                    @error('program_id')
                        <p class="mt-1 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Judul Materi --}}
                <div>
                    <label for="title" class="block text-[11px] sm:text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">
                        Judul Materi <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="title"
                        name="title"
                        type="text"
                        value="{{ $titleOld }}"
                        maxlength="255"
                        required
                        class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                               focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2.5
                               text-sm sm:text-base text-slate-700 dark:text-slate-200
                               placeholder-slate-400 dark:placeholder-slate-500"
                        placeholder="Contoh: Pengenalan Aljabar"
                    />
                    @error('title')
                        <p class="mt-1 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Isi Materi --}}
                <div>
                    <label for="body" class="block text-[11px] sm:text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">
                        Isi Materi (Teks)
                    </label>
                    <textarea
                        id="body"
                        name="body"
                        rows="7"
                        class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                               focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2.5
                               text-sm sm:text-base text-slate-700 dark:text-slate-200"
                    >{{ $bodyOld }}</textarea>
                    @error('body')
                        <p class="mt-1 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Unggah File (Opsional) --}}
                <div>
                    <label for="file" class="block text-[11px] sm:text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">
                        Unggah File (Opsional)
                    </label>
                    <input
                        id="file"
                        type="file"
                        name="file"
                        class="block w-full text-sm sm:text-base text-slate-600 dark:text-slate-300
                               file:mr-3 file:py-2.5 file:px-4 file:rounded-full file:border-0 file:font-semibold
                               file:bg-slate-50 file:text-slate-700 hover:file:bg-slate-100"
                    >
                    <p class="mt-1 text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Maksimal ukuran file: 10MB.</p>
                    @error('file')
                        <p class="mt-1 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tombol Aksi --}}
                <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3 pt-1 sm:pt-2">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center px-4 sm:px-5 py-2.5 rounded-xl
                               bg-brand-500 text-white font-semibold text-sm sm:text-base
                               hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400
                               transition"
                    >
                        Simpan Materi
                    </button>

                    @if (Route::has('teacher.materials.index'))
                        <a href="{{ route('teacher.materials.index') }}"
                           class="inline-flex items-center justify-center px-4 sm:px-5 py-2.5 rounded-xl
                                  surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                                  text-sm sm:text-base font-medium hover:bg-white/60 dark:hover:bg-slate-800/60
                                  focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
                            Batal
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </x-section.conic>
</div>
@endsection
