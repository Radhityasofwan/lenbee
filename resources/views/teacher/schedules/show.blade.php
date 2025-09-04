{{-- resources/views/teacher/students/show.blade.php (ganti dengan path file kamu) --}}
@extends('layouts.app')

@section('title', 'Detail Siswa: ' . ($student->name ?? '—'))

@section('content')
@php
    $name  = $student->name  ?? '—';
    $email = $student->email ?? '—';
@endphp

<div class="space-y-8">

    {{-- ==================== HERO COLORFUL ==================== --}}
    <x-hero.conic
        variant="cool"
        density="soft"
        position="top-left"
        layout="split"
        :title="'Detail Siswa'"
        :subtitle="'Informasi ringkas untuk siswa: ' . $name"
        class="rounded-3xl"
    >
        <div class="grid grid-cols-2 gap-3 text-center">
            <div>
                <div class="text-sm text-slate-500 dark:text-slate-400">Nama</div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white truncate">{{ $name }}</div>
            </div>
            <div>
                <div class="text-sm text-slate-500 dark:text-slate-400">Email</div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white truncate">{{ $email }}</div>
            </div>
        </div>

        <x-slot:actions>
            @if (Route::has('teacher.students.index'))
                <a href="{{ route('teacher.students.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                    Kembali
                </a>
            @endif
        </x-slot:actions>
    </x-hero.conic>

    {{-- ==================== CARD DETAIL ==================== --}}
    <x-section.conic variant="default" density="soft" position="top-right" class="max-w-2xl">
        <div class="grid gap-4">
            <div class="surface-soft ring-1 ring-slate-900/10 dark:ring-white/10 rounded-xl p-4">
                <div class="text-[13px] text-slate-500 dark:text-slate-400">Nama</div>
                <div class="text-lg font-semibold text-slate-900 dark:text-white">{{ $name }}</div>
            </div>
            <div class="surface-soft ring-1 ring-slate-900/10 dark:ring-white/10 rounded-xl p-4">
                <div class="text-[13px] text-slate-500 dark:text-slate-400">Email</div>
                <div class="text-lg text-slate-900 dark:text-white">{{ $email }}</div>
            </div>
        </div>

        <div class="mt-5">
            @if (Route::has('teacher.students.index'))
                <a href="{{ route('teacher.students.index') }}"
                   class="inline-flex items-center px-5 py-2 rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                          text-sm font-medium hover:bg-white/60 dark:hover:bg-slate-800/60
                          focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
                    Kembali ke Daftar
                </a>
            @endif
        </div>
    </x-section.conic>

</div>
@endsection
