{{-- resources/views/parent/children/progress.blade.php --}}
@extends('layouts.app')

@section('title', 'Progress - '.$student->name)

@section('content')
<div class="space-y-6">

    <x-section.conic variant="cool" density="soft" position="top-left" class="p-5 sm:p-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">
                    Progress: {{ $student->name }}
                </h1>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">Rangkuman skor per program.</p>
            </div>
            <div class="flex gap-2">
                @if (Route::has('parent.children.show'))
                <a href="{{ route('parent.children.show', $student) }}"
                   class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-sm surface-soft ring-1 ring-slate-900/5 hover:bg-white/60 dark:hover:bg-slate-800/60">
                    Ringkasan
                </a>
                @endif
            </div>
        </div>
    </x-section.conic>

    <div class="glass surface-soft ring-1 ring-slate-900/5 rounded-2xl p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-white/60 dark:bg-slate-900/40 text-slate-600 dark:text-slate-300">
                    <tr>
                        <th class="px-4 py-3 text-left">Program</th>
                        <th class="px-4 py-3 text-left">Rata-rata Skor</th>
                        <th class="px-4 py-3 text-left">Percobaan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/70 dark:divide-slate-700/50 bg-white/40 dark:bg-slate-900/30">
                    @forelse ($stats as $row)
                    <tr class="hover:bg-white/60 dark:hover:bg-slate-800/40 transition-colors">
                        <td class="px-4 py-3">{{ $row->program_id ?? '-' }}</td>
                        <td class="px-4 py-3">{{ number_format($row->avg_score, 1) }}</td>
                        <td class="px-4 py-3">{{ $row->attempts }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-4 py-8 text-center text-slate-500 dark:text-slate-400">
                            Belum ada data nilai.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
