{{-- resources/views/teacher/programs/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Program')

@section('content')
@php
    $title       = old('title', $program->title ?? '');
    $description = old('description', $program->description ?? '');
    $isActiveOld = old('is_active', isset($program->is_active) ? (int)$program->is_active : 1);
    $createdAt   = optional($program->created_at)->format('d M Y') ?? '—';
    $updatedAt   = optional($program->updated_at)->format('d M Y') ?? '—';
@endphp

<div class="space-y-8">

    {{-- ==================== HERO COLORFUL ==================== --}}
    <x-hero.conic
        variant="cool"
        density="soft"
        position="top-left"
        layout="split"
        :title="'Edit Program'"
        :subtitle="'Perbarui detail program: ' . ($program->title ?? '—')"
        class="rounded-3xl"
    >
        <div class="grid grid-cols-3 gap-3 text-center">
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                    {{ $isActiveOld ? 'Aktif' : 'Tidak Aktif' }}
                </div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Status</div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">{{ $createdAt }}</div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Dibuat</div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">{{ $updatedAt }}</div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Diperbarui</div>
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

            <form method="POST" action="{{ route('teacher.programs.update', $program->id) }}" class="space-y-5">
                @csrf
                @method('PUT')

                {{-- Nama Program --}}
                <div>
                    <label for="title" class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Nama Program <span class="text-rose-600">*</span></label>
                    <input
                        id="title"
                        name="title"
                        type="text"
                        value="{{ $title }}"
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
                    >{{ $description }}</textarea>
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
                        <option value="1" @selected((int)$isActiveOld === 1)>Aktif</option>
                        <option value="0" @selected((int)$isActiveOld === 0)>Tidak Aktif</option>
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
                        Update Program
                    </button>

                    @if (Route::has('teacher.programs.index'))
                        <a href="{{ route('teacher.programs.index') }}"
                           class="inline-flex items-center justify-center px-5 py-2 rounded-xl
                                  surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                                  text-sm font-medium hover:bg-white/60 dark:hover:bg-slate-800/60
                                  focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
                            Kembali
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </x-section.conic>
</div>
@endsection
