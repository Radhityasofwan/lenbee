{{-- resources/views/parent/children/scores.blade.php --}}
@extends('layouts.app')

@section('title', 'Scores - '.$student->name)

@section('content')
<div class="space-y-6">

    <x-section.conic variant="cool" density="soft" position="top-left" class="p-5 sm:p-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">
                    Nilai: {{ $student->name }}
                </h1>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">Riwayat penilaian terkini.</p>
            </div>
            @if (Route::has('parent.children.show'))
            <a href="{{ route('parent.children.show', $student) }}"
               class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-sm surface-soft ring-1 ring-slate-900/5 hover:bg-white/60 dark:hover:bg-slate-800/60">
                Ringkasan
            </a>
            @endif
        </div>
    </x-section.conic>

    <div class="glass surface-soft ring-1 ring-slate-900/5 rounded-2xl p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-white/60 dark:bg-slate-900/40 text-slate-600 dark:text-slate-300">
                    <tr>
                        <th class="px-4 py-3 text-left">Program</th>
                        <th class="px-4 py-3 text-left">Skor</th>
                        <th class="px-4 py-3 text-left">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/70 dark:divide-slate-700/50 bg-white/40 dark:bg-slate-900/30">
                    @forelse ($scores as $sc)
                    <tr class="hover:bg-white/60 dark:hover:bg-slate-800/40 transition-colors">
                        <td class="px-4 py-3">{{ $sc->program_id ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $sc->score ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $sc->created_at?->format('d M Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-4 py-8 text-center text-slate-500 dark:text-slate-400">
                            Belum ada nilai.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4">
            {{ $scores->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
