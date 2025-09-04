@extends('layouts.app')

@section('title', 'Kelola Kehadiran')

@section('hero')
<x-hero.conic variant="cool" density="soft" position="top-left" layout="split"
    title="Kelola Kehadiran"
    :subtitle="($schedule->program->title ?? '—').' • '.$schedule->title"
    class="rounded-3xl">
    <div class="grid grid-cols-3 gap-2 text-center">
        <div>
            <div class="text-lg sm:text-2xl font-bold text-slate-900 dark:text-white">
                {{ optional($schedule->start_time)->format('d M Y, H:i') ?? '—' }}
            </div>
            <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Waktu</div>
        </div>
        <div>
            <div class="text-lg sm:text-2xl font-bold text-slate-900 dark:text-white">
                {{ $schedule->student?->name ?? 'Grup' }}
            </div>
            <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Siswa/Grup</div>
        </div>
        <div>
            <div class="text-lg sm:text-2xl font-bold text-slate-900 dark:text-white">
                {{ $schedule->attendances->count() }}
            </div>
            <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Data Tersimpan</div>
        </div>
    </div>

    <x-slot:actions>
        @if (Route::has('teacher.schedules.index'))
        <a href="{{ route('teacher.schedules.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
            Kembali ke Jadwal
        </a>
        @endif
    </x-slot:actions>
</x-hero.conic>
@endsection

@section('content')
@php
    $statusOptions = [
        'booked'    => 'Booked',
        'present'   => 'Hadir',
        'late'      => 'Terlambat',
        'absent'    => 'Tidak Hadir',
        'cancelled' => 'Dibatalkan',
    ];
@endphp

@if (session('success'))
    <div class="surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 rounded-2xl px-4 py-3 text-sm text-emerald-700 dark:text-emerald-300 mb-4">
        {{ session('success') }}
    </div>
@endif

<x-section.conic variant="default" density="soft" position="top-right" class="rounded-3xl">
    <form method="POST" action="{{ route('teacher.attendance.update', $schedule->id) }}" class="space-y-4">
        @csrf
        <div class="overflow-x-auto rounded-xl ring-1 ring-slate-900/10 dark:ring-white/10">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50/80 dark:bg-slate-800/60">
                    <tr class="text-left text-xs uppercase tracking-wide text-slate-600 dark:text-slate-300">
                        <th class="py-2.5 px-3 sm:px-3.5 min-w-[260px]">Siswa</th>
                        <th class="py-2.5 px-3 sm:px-3.5 w-[220px]">Status</th>
                        <th class="py-2.5 px-3 sm:px-3.5">Terakhir Dicatat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/70 dark:divide-slate-700/50 text-slate-800 dark:text-slate-100">
                    @if($schedule->student_id)
                        @php $sid = $schedule->student_id; $att = $attMap->get($sid); @endphp
                        <tr>
                            <td class="py-2.5 px-3 sm:px-3.5">{{ $schedule->student?->name ?? 'Siswa' }}</td>
                            <td class="py-2.5 px-3 sm:px-3.5">
                                <select name="statuses[{{ $sid }}]" class="rounded-lg surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 px-2.5 py-2 w-full">
                                    @foreach($statusOptions as $val=>$label)
                                        <option value="{{ $val }}" @selected(($att->status ?? '') === $val)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="py-2.5 px-3 sm:px-3.5 text-slate-500">
                                {{ optional($att?->recorded_at)->format('d M Y H:i') ?? '—' }}
                            </td>
                        </tr>
                    @else
                        @forelse(($allStudents ?? collect()) as $stu)
                            @php $att = $attMap->get($stu->id); @endphp
                            <tr>
                                <td class="py-2.5 px-3 sm:px-3.5">{{ $stu->name }}</td>
                                <td class="py-2.5 px-3 sm:px-3.5">
                                    <select name="statuses[{{ $stu->id }}]" class="rounded-lg surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 px-2.5 py-2 w-full">
                                        <option value="">(Lewati)</option>
                                        @foreach($statusOptions as $val=>$label)
                                            <option value="{{ $val }}" @selected(($att->status ?? '') === $val)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="py-2.5 px-3 sm:px-3.5 text-slate-500">
                                    {{ optional($att?->recorded_at)->format('d M Y H:i') ?? '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-6 text-center text-slate-500 dark:text-slate-400">Belum ada data siswa pada tenant ini.</td>
                            </tr>
                        @endforelse
                    @endif
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap gap-2">
            <button type="submit"
                    class="inline-flex items-center px-5 py-2.5 rounded-xl bg-brand-600 text-white font-semibold hover:bg-brand-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
                Simpan Kehadiran
            </button>
            @if (Route::has('teacher.schedules.index'))
            <a href="{{ route('teacher.schedules.index') }}"
               class="inline-flex items-center px-5 py-2.5 rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 font-semibold hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                Batal
            </a>
            @endif
        </div>
    </form>
</x-section.conic>
@endsection
