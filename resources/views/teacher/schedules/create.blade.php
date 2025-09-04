{{-- resources/views/teacher/schedules/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Buat Jadwal Baru')

@section('content')
@php
    $programs = $programs ?? [];
    $students = $students ?? [];
@endphp

<div class="space-y-8">

    {{-- ==================== HERO COLORFUL ==================== --}}
    <x-hero.conic
        variant="cool"
        density="soft"
        position="top-left"
        layout="split"
        title="Buat Jadwal Baru"
        subtitle="Lengkapi formulir di bawah untuk menambahkan jadwal kelas."
        class="rounded-3xl"
    >
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 sm:gap-3 text-center">
            <div class="p-1.5 sm:p-0">
                <div class="text-lg sm:text-2xl font-bold text-slate-900 dark:text-white">Form</div>
                <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Detail Jadwal</div>
            </div>
            <div class="p-1.5 sm:p-0">
                <div class="text-lg sm:text-2xl font-bold text-slate-900 dark:text-white">Waktu</div>
                <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Mulai &amp; Selesai</div>
            </div>
            <div class="col-span-2 sm:col-span-1 p-1.5 sm:p-0">
                @if (Route::has('teacher.schedules.index'))
                <a href="{{ route('teacher.schedules.index') }}"
                   class="inline-flex items-center justify-center gap-2 w-full sm:w-auto px-4 py-2.5 rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 font-semibold hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                    Kembali ke Jadwal
                </a>
                @endif
            </div>
        </div>
    </x-hero.conic>

    {{-- ==================== FORM ==================== --}}
    <x-section.conic variant="default" density="soft" position="top-right" class="!p-0">
        <div class="p-4 sm:p-6">
            {{-- Errors --}}
            @if ($errors->any())
                <div class="mb-4 rounded-xl ring-1 ring-rose-300/60 bg-rose-50 dark:bg-rose-500/10 dark:ring-rose-500/40 p-3 text-sm text-rose-700 dark:text-rose-300">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('teacher.schedules.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf

                {{-- Judul Jadwal --}}
                <div class="space-y-1">
                    <label for="title" class="text-sm font-medium text-slate-700 dark:text-slate-200">
                        Judul Jadwal <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="title"
                        name="title"
                        type="text"
                        value="{{ old('title') }}"
                        placeholder="Contoh: Kelas Matematika Sesi Pagi"
                        required
                        autofocus
                        class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                               focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2.5
                               text-sm text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500"
                    />
                    @error('title')<p class="text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                {{-- Program --}}
                <div class="space-y-1">
                    <label for="program_id" class="text-sm font-medium text-slate-700 dark:text-slate-200">
                        Program <span class="text-rose-600">*</span>
                    </label>
                    <select
                        id="program_id"
                        name="program_id"
                        required
                        class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                               focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2.5 text-sm
                               text-slate-800 dark:text-slate-100 bg-white/70 dark:bg-slate-900/50"
                    >
                        <option value="" disabled {{ old('program_id') ? '' : 'selected' }}>Pilih program</option>
                        @foreach($programs as $id => $name)
                            <option value="{{ $id }}" @selected(old('program_id') == $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                    @error('program_id')<p class="text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                {{-- Siswa (Opsional) --}}
                <div class="space-y-1">
                    <label for="student_id" class="text-sm font-medium text-slate-700 dark:text-slate-200">
                        Siswa (Opsional)
                    </label>
                    <select
                        id="student_id"
                        name="student_id"
                        class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                               focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2.5 text-sm
                               text-slate-800 dark:text-slate-100 bg-white/70 dark:bg-slate-900/50"
                    >
                        <option value="" {{ old('student_id') ? '' : 'selected' }}>Untuk Grup / Semua Siswa</option>
                        @foreach($students as $id => $name)
                            <option value="{{ $id }}" @selected(old('student_id') == $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">
                        Kosongkan jika jadwal untuk seluruh siswa pada program.
                    </p>
                    @error('student_id')<p class="text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                {{-- Waktu Mulai --}}
                <div class="space-y-1">
                    <label for="start_time" class="text-sm font-medium text-slate-700 dark:text-slate-200">
                        Waktu Mulai <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="start_time"
                        type="datetime-local"
                        name="start_time"
                        step="60"
                        value="{{ old('start_time') }}"
                        required
                        class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                               focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2.5
                               text-sm text-slate-800 dark:text-slate-100 bg-white/70 dark:bg-slate-900/50"
                    />
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">
                        Zona waktu aplikasi: {{ config('app.timezone') ?? 'Asia/Jakarta' }} (format 24-jam).
                    </p>
                    @error('start_time')<p class="text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                {{-- Waktu Selesai (Opsional) --}}
                <div class="space-y-1">
                    <label for="end_time" class="text-sm font-medium text-slate-700 dark:text-slate-200">
                        Waktu Selesai (Opsional)
                    </label>
                    <input
                        id="end_time"
                        type="datetime-local"
                        name="end_time"
                        step="60"
                        value="{{ old('end_time') }}"
                        class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                               focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2.5
                               text-sm text-slate-800 dark:text-slate-100 bg-white/70 dark:bg-slate-900/50"
                    />
                    @error('end_time')<p class="text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                {{-- Lokasi / Tautan --}}
                <div class="md:col-span-2 space-y-1">
                    <label for="location" class="text-sm font-medium text-slate-700 dark:text-slate-200">
                        Lokasi / Tautan
                    </label>
                    <input
                        id="location"
                        name="location"
                        type="text"
                        value="{{ old('location') }}"
                        placeholder="Contoh: Ruang A / Link Zoom"
                        class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                               focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2.5
                               text-sm text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500"
                    />
                    @error('location')<p class="text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                {{-- Catatan --}}
                <div class="md:col-span-2 space-y-1">
                    <label for="note" class="text-sm font-medium text-slate-700 dark:text-slate-200">
                        Catatan (Opsional)
                    </label>
                    <textarea
                        id="note"
                        name="note"
                        rows="4"
                        class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                               focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2.5
                               text-sm text-slate-800 dark:text-slate-100 bg-white/70 dark:bg-slate-900/50"
                    >{{ old('note') }}</textarea>
                    @error('note')<p class="text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                {{-- Tombol Aksi --}}
                <div class="md:col-span-2 flex flex-col sm:flex-row gap-3 pt-1">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl
                               bg-brand-600 text-white font-semibold
                               hover:bg-brand-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400
                               transition"
                    >
                        Simpan Jadwal
                    </button>

                    @if (Route::has('teacher.schedules.index'))
                        <a href="{{ route('teacher.schedules.index') }}"
                           class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl
                                  surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 font-semibold
                                  hover:bg-white/60 dark:hover:bg-slate-800/60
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
