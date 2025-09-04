@extends('layouts.app')

@section('title', 'Edit Jadwal')

@section('content')
@php
    $programs = $programs ?? [];
    $students = $students ?? [];
@endphp

<div class="space-y-6 sm:space-y-8">

    {{-- ==================== HERO ==================== --}}
    <x-hero.conic
        variant="cool"
        density="soft"
        position="top-left"
        layout="split"
        title="Edit Jadwal"
        :subtitle="'Perbarui detail jadwal kelas #' . ($schedule->id ?? '—')"
        class="rounded-3xl"
    >
        {{-- KPI ringkas --}}
        <div class="grid grid-cols-3 gap-2 sm:gap-3 text-center">
            <div class="p-1.5 sm:p-0">
                <div class="text-sm sm:text-xl font-bold text-slate-900 dark:text-white truncate">
                    {{ $schedule->program->title ?? '—' }}
                </div>
                <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Program</div>
            </div>
            <div class="p-1.5 sm:p-0">
                <div class="text-sm sm:text-xl font-bold text-slate-900 dark:text-white truncate">
                    {{ optional($schedule->start_time)->format('d M Y, H:i') ?? '—' }}
                </div>
                <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Waktu Mulai</div>
            </div>
            <div class="p-1.5 sm:p-0">
                <div class="text-sm sm:text-xl font-bold text-slate-900 dark:text-white truncate">
                    {{ $schedule->student?->name ?? 'Grup/Umum' }}
                </div>
                <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Untuk</div>
            </div>
        </div>

        <x-slot:actions>
            @if (Route::has('teacher.schedules.index'))
                <a href="{{ route('teacher.schedules.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 text-sm sm:text-base hover:bg-white/60 dark:hover:bg-slate-800/60 transition"
                   aria-label="Kembali ke daftar jadwal">
                    Kembali ke Jadwal
                </a>
            @endif
        </x-slot:actions>
    </x-hero.conic>

    {{-- ==================== FORM ==================== --}}
    <x-section.conic variant="default" density="soft" position="top-right" class="rounded-3xl">
        <form method="POST" action="{{ route('teacher.schedules.update', $schedule->id) }}" class="max-w-2xl space-y-5">
            @csrf
            @method('PATCH')

            {{-- Judul Jadwal --}}
            <div>
                <label for="title" class="block text-[11px] sm:text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">
                    Judul Jadwal <span class="text-rose-600">*</span>
                </label>
                <input
                    id="title"
                    name="title"
                    type="text"
                    value="{{ old('title', $schedule->title) }}"
                    placeholder="Contoh: Kelas Matematika Sesi Pagi"
                    required
                    class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                           focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2.5
                           text-sm sm:text-base text-slate-700 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500"
                />
            </div>

            {{-- Program & Siswa --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="program_id" class="block text-[11px] sm:text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">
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
                        @foreach($programs as $id => $name)
                            <option value="{{ $id }}" @selected(old('program_id', $schedule->program_id) == $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="student_id" class="block text-[11px] sm:text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">
                        Siswa (Opsional)
                    </label>
                    <select
                        id="student_id"
                        name="student_id"
                        class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                               focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2.5 text-sm sm:text-base
                               text-slate-700 dark:text-slate-200"
                    >
                        <option value="" @selected(old('student_id', $schedule->student_id) == null)>Untuk Grup / Semua Siswa</option>
                        @foreach($students as $id => $name)
                            <option value="{{ $id }}" @selected(old('student_id', $schedule->student_id) == $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Waktu Mulai & Selesai --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="start_time" class="block text-[11px] sm:text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">
                        Waktu Mulai <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="start_time"
                        type="datetime-local"
                        name="start_time"
                        step="60"
                        value="{{ old('start_time', optional($schedule->start_time)->format('Y-m-d\TH:i')) }}"
                        required
                        class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                               focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2.5
                               text-sm sm:text-base text-slate-700 dark:text-slate-200"
                    />
                    <p class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">
                        Zona waktu: {{ config('app.timezone') ?? 'Asia/Jakarta' }} (format 24-jam).
                    </p>
                </div>

                <div>
                    <label for="end_time" class="block text-[11px] sm:text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">
                        Waktu Selesai (Opsional)
                    </label>
                    <input
                        id="end_time"
                        type="datetime-local"
                        name="end_time"
                        step="60"
                        value="{{ old('end_time', optional($schedule->end_time)->format('Y-m-d\TH:i')) }}"
                        class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                               focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2.5
                               text-sm sm:text-base text-slate-700 dark:text-slate-200"
                    />
                </div>
            </div>

            {{-- Lokasi --}}
            <div>
                <label for="location" class="block text-[11px] sm:text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">
                    Lokasi / Tautan
                </label>
                <input
                    id="location"
                    name="location"
                    type="text"
                    value="{{ old('location', $schedule->location) }}"
                    placeholder="Contoh: Ruang A / Link Zoom"
                    class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                           focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2.5
                           text-sm sm:text-base text-slate-700 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500"
                />
            </div>

            {{-- Catatan --}}
            <div>
                <label for="note" class="block text-[11px] sm:text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">
                    Catatan (Opsional)
                </label>
                <textarea
                    id="note"
                    name="note"
                    rows="4"
                    class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                           focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2.5
                           text-sm sm:text-base text-slate-700 dark:text-slate-200"
                >{{ old('note', $schedule->note) }}</textarea>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex flex-wrap gap-2 sm:gap-3 pt-1">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center px-5 py-2.5 rounded-full
                           bg-brand-500 text-white font-semibold text-sm sm:text-base
                           hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400
                           transition"
                >
                    Update Jadwal
                </button>

                @if (Route::has('teacher.schedules.index'))
                    <a href="{{ route('teacher.schedules.index') }}"
                       class="inline-flex items-center justify-center px-5 py-2.5 rounded-full
                              surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                              text-sm sm:text-base font-medium hover:bg-white/60 dark:hover:bg-slate-800/60
                              focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
                        Kembali
                    </a>
                @endif
            </div>
        </form>
    </x-section.conic>
</div>
@endsection
