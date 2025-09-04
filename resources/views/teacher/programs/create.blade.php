{{-- resources/views/teacher/programs/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Buat Program Baru')

@section('content')
@php
    $titleOld       = old('title', '');
    $descriptionOld = old('description', '');
    $isActiveOld    = (string) old('is_active', '1'); // default aktif
@endphp

<div class="space-y-8">

    {{-- ==================== HERO COLORFUL ==================== --}}
    <x-hero.conic
        variant="cool"
        density="soft"
        position="top-left"
        layout="split"
        title="Buat Program Baru"
        subtitle="Lengkapi formulir di bawah ini untuk menambahkan program pembelajaran baru."
        class="rounded-3xl"
    >
        <div class="grid grid-cols-3 gap-3 text-center">
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">Detail</div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Nama & Deskripsi</div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">{{ $isActiveOld === '1' ? 'Aktif' : 'Tidak Aktif' }}</div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Status Awal</div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">Aksi</div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Simpan / Batal</div>
            </div>
        </div>

        <x-slot:actions>
            @if (Route::has('teacher.programs.index'))
                <a href="{{ route('teacher.programs.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                    Kembali ke Daftar
                </a>
            @endif
        </x-slot:actions>
    </x-hero.conic>

    {{-- ==================== FORM ==================== --}}
    <x-section.conic variant="default" density="soft" position="top-right">
        <div class="max-w-2xl">
            {{-- Validasi global --}}
            @if ($errors->any())
                <div class="mb-4 rounded-xl ring-1 ring-rose-300/60 bg-rose-50 dark:bg-rose-500/10 dark:ring-rose-500/40 p-3 text-sm text-rose-700 dark:text-rose-300">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('teacher.programs.store') }}" class="space-y-5">
                @csrf

                {{-- Nama Program --}}
                <div>
                    <label for="title" class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Nama Program <span class="text-rose-600">*</span></label>
                    <input
                        id="title"
                        name="title"
                        type="text"
                        value="{{ $titleOld }}"
                        required
                        class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                               focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2
                               text-slate-700 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500"
                        placeholder="Contoh: Matematika Dasar"
                    />
                    @error('title')
                        <p class="mt-1 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label for="description" class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Deskripsi</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                               focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2
                               text-slate-700 dark:text-slate-200"
                    >{{ $descriptionOld }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status Aktif --}}
                <div>
                    <label for="is_active" class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Status</label>
                    <select
                        id="is_active"
                        name="is_active"
                        class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                               focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2 text-sm
                               text-slate-700 dark:text-slate-200"
                    >
                        <option value="1" @selected($isActiveOld === '1')>Aktif</option>
                        <option value="0" @selected($isActiveOld === '0')>Tidak Aktif</option>
                    </select>
                </div>

                {{-- Tombol Aksi --}}
                <div class="flex flex-wrap gap-3 pt-2">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center px-5 py-2 rounded-xl
                               bg-brand-500 text-white font-semibold text-sm
                               hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400
                               transition"
                    >
                        Simpan Program
                    </button>

                    @if (Route::has('teacher.programs.index'))
                        <a href="{{ route('teacher.programs.index') }}"
                           class="inline-flex items-center justify-center px-5 py-2 rounded-xl
                                  surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                                  text-sm font-medium hover:bg-white/60 dark:hover:bg-slate-800/60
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
