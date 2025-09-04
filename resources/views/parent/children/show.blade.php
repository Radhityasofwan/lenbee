{{-- resources/views/parent/children/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Child Overview')

@section('content')
<div class="space-y-8">

    <x-hero.conic
        variant="cool" density="soft" position="top-left" layout="split"
        :title="$student->name"
        :subtitle="$student->email"
        class="rounded-3xl"
    >
        <div class="grid grid-cols-3 gap-3 text-center">
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                    {{ number_format($metrics['upcoming_count'] ?? 0) }}
                </div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Jadwal Dekat</div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                    {{ number_format($metrics['recent_scores'] ?? 0) }}
                </div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Nilai Terbaru</div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                    {{ number_format($metrics['certificates_cnt'] ?? 0) }}
                </div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Sertifikat</div>
            </div>
        </div>

        <x-slot:actions>
            <div class="flex flex-wrap gap-2">
                @if (Route::has('parent.children.progress'))
                <a href="{{ route('parent.children.progress', $student) }}"
                   class="inline-flex items-center gap-2 rounded-full bg-brand-500 text-white px-4 py-2 text-sm font-medium hover:bg-brand-600">
                    Progress
                </a>
                @endif
                @if (Route::has('parent.children.scores'))
                <a href="{{ route('parent.children.scores', $student) }}"
                   class="inline-flex items-center gap-2 rounded-full surface-soft ring-1 ring-slate-900/5 px-4 py-2 text-sm hover:bg-white/60 dark:hover:bg-slate-800/60">
                    Scores
                </a>
                @endif
                @if (Route::has('parent.children.schedules'))
                <a href="{{ route('parent.children.schedules', $student) }}"
                   class="inline-flex items-center gap-2 rounded-full surface-soft ring-1 ring-slate-900/5 px-4 py-2 text-sm hover:bg-white/60 dark:hover:bg-slate-800/60">
                    Schedules
                </a>
                @endif
            </div>
        </x-slot:actions>
    </x-hero.conic>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <x-section.conic variant="default" density="soft" position="top-right">
            <h2 class="text-base md:text-lg font-semibold text-slate-800 dark:text-white mb-3">Jadwal Terdekat</h2>
            <ul class="divide-y divide-slate-200/70 dark:divide-slate-700/50 text-sm">
                @forelse($upcomingSchedules as $s)
                    <li class="py-2.5">
                        <div class="font-medium text-slate-800 dark:text-slate-100">{{ $s->title ?? 'Schedule' }}</div>
                        <div class="text-slate-500 dark:text-slate-400 text-xs">
                            {{ \Illuminate\Support\Carbon::parse($s->start_time)->format('d M Y H:i') }}
                        </div>
                    </li>
                @empty
                    <li class="text-slate-500 dark:text-slate-400 py-2.5">Tidak ada jadwal mendatang.</li>
                @endforelse
            </ul>
        </x-section.conic>

        <x-section.conic variant="warm" density="soft" position="bottom-left">
            <h2 class="text-base md:text-lg font-semibold text-slate-800 dark:text-white mb-3">Nilai Terbaru</h2>
            <ul class="divide-y divide-slate-200/70 dark:divide-slate-700/50 text-sm">
                @forelse($recentScores as $sc)
                    <li class="py-2.5">
                        <div class="font-medium text-slate-800 dark:text-slate-100">Skor: {{ $sc->score ?? '-' }}</div>
                        <div class="text-slate-500 dark:text-slate-400 text-xs">{{ $sc->created_at?->format('d M Y') }}</div>
                    </li>
                @empty
                    <li class="text-slate-500 dark:text-slate-400 py-2.5">Belum ada nilai.</li>
                @endforelse
            </ul>
        </x-section.conic>
    </div>

    <x-section.conic variant="cool" density="soft" position="center">
        <h2 class="text-base md:text-lg font-semibold text-slate-800 dark:text-white mb-3">Sertifikat Terbaru</h2>
        <ul class="divide-y divide-slate-200/70 dark:divide-slate-700/50 text-sm">
            @forelse($recentCertificates as $c)
                <li class="py-2.5">
                    <div class="font-medium text-slate-800 dark:text-slate-100">Certificate #{{ $c->certificate_number }}</div>
                    <div class="text-slate-500 dark:text-slate-400 text-xs">
                        {{ \Illuminate\Support\Carbon::parse($c->issued_date)->format('d M Y') }}
                    </div>
                </li>
            @empty
                <li class="text-slate-500 dark:text-slate-400 py-2.5">Belum ada sertifikat.</li>
            @endforelse
        </ul>
    </x-section.conic>
</div>
@endsection
