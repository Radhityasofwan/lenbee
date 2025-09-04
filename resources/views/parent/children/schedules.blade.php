{{-- resources/views/parent/children/schedules.blade.php --}}
@extends('layouts.app')

@section('title', 'Schedules - '.$student->name)

@section('content')
<div class="space-y-6">

    <x-section.conic variant="cool" density="soft" position="top-left" class="p-5 sm:p-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">
                    Jadwal: {{ $student->name }}
                </h1>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                    Lihat jadwal mendatang dan riwayat yang telah lewat.
                </p>
            </div>
            @if (Route::has('parent.children.show'))
            <a href="{{ route('parent.children.show', $student) }}"
               class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-sm surface-soft ring-1 ring-slate-900/5 hover:bg-white/60 dark:hover:bg-slate-800/60">
                Ringkasan
            </a>
            @endif
        </div>
    </x-section.conic>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <x-section.conic variant="default" density="soft" position="top-right">
            <h2 class="font-semibold mb-3 text-slate-800 dark:text-white">Mendatang</h2>
            <ul class="space-y-2 text-sm">
                @forelse($upcoming as $s)
                    <li class="glass surface-soft ring-1 ring-slate-900/5 rounded-xl px-3 py-2">
                        <div class="font-medium text-slate-800 dark:text-slate-100">{{ $s->title ?? 'Schedule' }}</div>
                        <div class="text-slate-500 dark:text-slate-400 text-xs">
                            {{ \Illuminate\Support\Carbon::parse($s->start_time)->format('d M Y H:i') }}
                        </div>
                    </li>
                @empty
                    <li class="text-slate-500 dark:text-slate-400">Tidak ada jadwal mendatang.</li>
                @endforelse
            </ul>
            <div class="mt-3">{{ $upcoming->withQueryString()->links('pagination::simple-tailwind') }}</div>
        </x-section.conic>

        <x-section.conic variant="warm" density="soft" position="bottom-left">
            <h2 class="font-semibold mb-3 text-slate-800 dark:text-white">Riwayat</h2>
            <ul class="space-y-2 text-sm">
                @forelse($past as $s)
                    <li class="glass surface-soft ring-1 ring-slate-900/5 rounded-xl px-3 py-2">
                        <div class="font-medium text-slate-800 dark:text-slate-100">{{ $s->title ?? 'Schedule' }}</div>
                        <div class="text-slate-500 dark:text-slate-400 text-xs">
                            {{ \Illuminate\Support\Carbon::parse($s->start_time)->format('d M Y H:i') }}
                        </div>
                    </li>
                @empty
                    <li class="text-slate-500 dark:text-slate-400">Belum ada histori jadwal.</li>
                @endforelse
            </ul>
            <div class="mt-3">{{ $past->withQueryString()->links('pagination::simple-tailwind') }}</div>
        </x-section.conic>
    </div>
</div>
@endsection
