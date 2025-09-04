{{-- resources/views/teacher/schedules/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Kelola Jadwal')

{{-- ==================== HERO ==================== --}}
@section('hero')
@php
    $totalAll   = method_exists($schedules, 'total') ? (int) $schedules->total()
                : (method_exists($schedules, 'count') ? (int) $schedules->count()
                : (is_iterable($schedules) ? count($schedules) : 0));

    $pageItems  = method_exists($schedules, 'getCollection') ? $schedules->getCollection()
                : (is_iterable($schedules) ? collect($schedules) : collect());

    $todayCount = $pageItems->filter(function ($it) {
        if (empty($it->start_time)) return false;
        $st = $it->start_time instanceof \DateTimeInterface
            ? \Illuminate\Support\Carbon::instance($it->start_time)
            : (is_string($it->start_time) ? \Illuminate\Support\Carbon::parse($it->start_time) : null);
        return $st?->isToday();
    })->count();
@endphp

<x-hero.conic
    variant="cool"
    density="soft"
    position="top-left"
    layout="split"
    title="Kelola Jadwal"
    subtitle="Atur kelas, sesi pembelajaran, dan pertemuan Anda dengan mudah."
    class="rounded-3xl"
>
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 sm:gap-3 text-center">
        <div class="p-1.5 sm:p-0">
            <div class="text-lg sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($totalAll) }}</div>
            <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Total Jadwal</div>
        </div>
        <div class="p-1.5 sm:p-0">
            <div class="text-lg sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($todayCount) }}</div>
            <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">Hari Ini (hal.)</div>
        </div>
        <div class="col-span-2 sm:col-span-1 p-1.5 sm:p-0">
            @if (Route::has('teacher.schedules.create'))
            <a href="{{ route('teacher.schedules.create') }}"
               class="inline-flex items-center justify-center gap-2 w-full sm:w-auto px-4 py-2.5 rounded-full bg-brand-500 text-white font-semibold hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition text-sm sm:text-base"
               aria-label="Buat jadwal baru">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M11 11V5h2v6h6v2h-6v6h-2v-6H5v-2h6Z"/></svg>
                <span>Jadwal Baru</span>
            </a>
            @endif
        </div>
    </div>
</x-hero.conic>
@endsection

@section('content')
@php
    $filters   = $filters ?? [];
    $q         = (string)($filters['q'] ?? request('q', ''));
    $program   = (string)($filters['program_id'] ?? request('program_id', ''));
    $date      = (string)($filters['date'] ?? request('date', ''));
    $hasFilter = $q !== '' || $program !== '' || $date !== '';

    $statusMap = [
        'booked'    => ['txt' => 'Booked',    'cls' => 'bg-sky-100 text-sky-700 dark:bg-sky-500/20 dark:text-sky-300'],
        'present'   => ['txt' => 'Hadir',     'cls' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300'],
        'attended'  => ['txt' => 'Hadir',     'cls' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300'],
        'late'      => ['txt' => 'Terlambat', 'cls' => 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300'],
        'absent'    => ['txt' => 'Tidak Hadir','cls' => 'bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300'],
        'cancelled' => ['txt' => 'Dibatalkan','cls' => 'bg-slate-200 text-slate-700 dark:bg-slate-600/20 dark:text-slate-300'],
    ];

    $badge = function(string $label, string $class) {
        return '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium '.$class.'">'.$label.'</span>';
    };
@endphp

<div class="space-y-6 sm:space-y-8">
    {{-- ==================== FILTER ==================== --}}
    <x-section.conic variant="default" density="soft" position="top-right" class="rounded-3xl">
        <form method="get" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3" aria-label="Filter jadwal">
            <div class="lg:col-span-2">
                <label for="q" class="block text-[11px] sm:text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Cari judul</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" aria-hidden="true">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M15.5 14h-.79l-.28-.27a6.471 6.471 0 0 0 1.57-4.23C16 6.01 13.99 4 11.5 4S7 6.01 7 9.5 9.01 15 11.5 15c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l4.25 4.25L19.75 18 15.5 14Z"/></svg>
                    </span>
                    <input id="q" type="search" name="q" value="{{ $q }}" placeholder="Cari judul jadwal…"
                           class="pl-10 pr-3 py-2.5 w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 text-sm sm:text-base text-slate-700 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-brand-400"/>
                </div>
            </div>

            <div>
                <label for="program_id" class="block text-[11px] sm:text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Program</label>
                <select id="program_id" name="program_id"
                        class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 px-3 py-2.5 text-sm sm:text-base focus:outline-none focus:ring-2 focus:ring-brand-400 text-slate-700 dark:text-slate-200">
                    <option value="">Semua Program</option>
                    @foreach(($programs ?? []) as $id => $title)
                        <option value="{{ $id }}" @selected($program === (string)$id)>{{ $title }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="date" class="block text-[11px] sm:text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Tanggal</label>
                <input id="date" type="date" name="date" value="{{ $date }}"
                       class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 px-3 py-2.5 text-sm sm:text-base focus:outline-none focus:ring-2 focus:ring-brand-400 text-slate-700 dark:text-slate-200"/>
            </div>

            <div class="lg:col-span-2 flex flex-wrap items-end gap-2">
                <button class="flex-1 sm:flex-none inline-flex items-center justify-center px-4 py-2.5 rounded-full bg-brand-500 text-white font-semibold text-sm sm:text-base hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
                    Terapkan
                </button>

                @if($hasFilter)
                    <a href="{{ route('teacher.schedules.index') }}"
                       class="flex-1 sm:flex-none inline-flex items-center justify-center px-3.5 py-2.5 rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 text-sm font-medium hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </x-section.conic>

    {{-- ==================== LIST MOBILE (CARD) ==================== --}}
    <x-section.conic variant="default" density="soft" position="bottom-left" class="md:hidden !p-0 rounded-3xl">
        @forelse ($schedules as $sc)
            @php
                $start = null; $end = null;
                if ($sc->start_time instanceof \DateTimeInterface) {
                    $start = \Illuminate\Support\Carbon::instance($sc->start_time);
                } elseif (is_string($sc->start_time) && strlen($sc->start_time)) {
                    try { $start = \Illuminate\Support\Carbon::parse($sc->start_time); } catch (\Throwable $e) { $start = null; }
                }
                if ($sc->end_time instanceof \DateTimeInterface) {
                    $end = \Illuminate\Support\Carbon::instance($sc->end_time);
                } elseif (is_string($sc->end_time) && strlen($sc->end_time)) {
                    try { $end = \Illuminate\Support\Carbon::parse($sc->end_time); } catch (\Throwable $e) { $end = null; }
                }

                $isUpcoming = $start && $start->between(now(), now()->addHours(24));
                $isOnline   = strtolower((string)($sc->type ?? '')) === 'online';
                $typeBadge  = $isOnline
                    ? 'bg-sky-100 text-sky-700 dark:bg-sky-500/20 dark:text-sky-300'
                    : 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300';
                $typeText   = $isOnline ? 'Online' : 'Offline';

                $atts = collect($sc->attendances ?? [])->filter(fn($a) => ($a->status ?? null) !== 'cancelled');
                $isPrivate = !empty($sc->student_id);
                $privAtt = $isPrivate ? $atts->firstWhere('student_id', $sc->student_id) : null;

                $sum = [
                    'booked' => (int) $atts->where('status','booked')->count(),
                    'present'=> (int) $atts->whereIn('status',['present','attended'])->count(),
                    'late'   => (int) $atts->where('status','late')->count(),
                    'absent' => (int) $atts->where('status','absent')->count(),
                ];
            @endphp

            <article class="p-3 sm:p-4 surface-soft ring-1 ring-slate-900/10 dark:ring-white/10 rounded-2xl transition">
                <div class="grid grid-cols-[1fr_auto] items-start gap-2">
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5 min-w-0">
                            <h3 class="text-[15px] font-semibold text-slate-800 dark:text-slate-100 truncate" title="{{ $sc->title }}">
                                {{ $sc->title }}
                            </h3>
                            <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium {{ $typeBadge }}">{{ $typeText }}</span>
                        </div>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 line-clamp-2 break-words" title="{{ $sc->program->title ?? '—' }}">
                            {{ $sc->program->title ?? '—' }}
                        </p>

                        <div class="mt-2 flex flex-wrap items-center gap-1.5">
                            @if ($isPrivate)
                                @php
                                    $st = strtolower((string)($privAtt->status ?? ''));
                                    $map = $statusMap[$st] ?? null;
                                @endphp
                                <span class="text-xs text-slate-600 dark:text-slate-300 truncate">{{ $sc->student->name ?? 'Siswa' }}</span>
                                @if($map){!! $badge($map['txt'], $map['cls']) !!}@endif
                            @else
                                @if($sum['booked']>0){!! $badge($sum['booked'].' Booked', $statusMap['booked']['cls']) !!}@endif
                                @if($sum['present']>0){!! $badge($sum['present'].' Hadir', $statusMap['present']['cls']) !!}@endif
                                @if($sum['late']>0){!! $badge($sum['late'].' Terlambat', $statusMap['late']['cls']) !!}@endif
                                @if($sum['absent']>0){!! $badge($sum['absent'].' Absen', $statusMap['absent']['cls']) !!}@endif
                                @if($sum['booked']+$sum['present']+$sum['late']+$sum['absent']===0)
                                    <span class="text-[11px] text-slate-500 dark:text-slate-400">Belum ada booking</span>
                                @endif
                            @endif
                        </div>

                        @if(!empty($sc->location))
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 break-words" title="{{ $sc->location }}">
                            Lokasi/Link: {{ $sc->location }}
                        </p>
                        @endif
                    </div>

                    <div class="text-right leading-tight">
                        <div class="text-xs font-medium text-slate-700 dark:text-slate-300">
                            {{ $start ? $start->format('d M Y, H:i') : '—' }}
                        </div>
                        <div class="text-[11px] text-slate-500 dark:text-slate-400">
                            {{ $end ? $end->format('H:i') : '—' }}
                        </div>
                        @if($isUpcoming)
                            <span class="mt-1 inline-flex items-center px-2 py-0.5 rounded-full text-[11px] {{ $typeBadge }}">
                                Dalam 24 jam
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Aksi --}}
                <div class="mt-3 grid grid-cols-2 gap-2">
                    @if (Route::has('teacher.schedules.edit'))
                    <a href="{{ route('teacher.schedules.edit', $sc->id) }}"
                       class="inline-flex items-center justify-center h-9 px-3 rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 text-xs font-semibold hover:bg-white/60 dark:hover:bg-slate-800/60 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400">
                        Edit
                    </a>
                    @endif

                    {{-- TIDAK bergantung pada Route::has agar selalu tampil --}}
                    <a href="{{ url('teacher/schedules/'.$sc->id.'/attendance') }}"
                       class="inline-flex items-center justify-center h-9 px-3 rounded-full bg-slate-900 text-white text-xs font-semibold hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white transition">
                        Kelola Kehadiran
                    </a>

                    @if (Route::has('teacher.schedules.destroy'))
                    <form method="post" action="{{ route('teacher.schedules.destroy', $sc->id) }}"
                          onsubmit="return confirm('Anda yakin ingin menghapus jadwal ini?')" class="contents">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center justify-center h-9 px-3 rounded-full bg-rose-600 text-white text-xs font-semibold hover:bg-rose-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-rose-400 transition">
                            Hapus
                        </button>
                    </form>
                    @endif
                </div>
            </article>

            <hr class="border-transparent last:hidden">
        @empty
            <p class="p-8 text-center text-sm text-slate-500 dark:text-slate-400">Tidak ada data jadwal ditemukan.</p>
        @endforelse

        @if (method_exists($schedules, 'hasPages') && $schedules->hasPages())
            <div class="px-4 py-3 flex justify-center">
                {{ $schedules->withQueryString()->onEachSide(1)->links() }}
            </div>
        @endif
    </x-section.conic>

    {{-- ==================== TABEL DESKTOP (>= md) ==================== --}}
    <x-section.conic variant="default" density="soft" position="bottom-left" class="hidden md:block rounded-3xl">
        <header class="mb-4">
            <h3 class="text-base md:text-lg font-semibold text-slate-900 dark:text-white">Daftar Jadwal</h3>
            <p class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400 mt-1">Jadwal ditampilkan berdasarkan filter yang dipilih.</p>
        </header>

        <div class="overflow-x-auto rounded-xl ring-1 ring-slate-900/10 dark:ring-white/10">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50/80 dark:bg-slate-800/60">
                    <tr class="text-left text-xs uppercase tracking-wide text-slate-600 dark:text-slate-300">
                        <th class="py-2.5 px-3 sm:px-3.5 whitespace-nowrap w-[220px]">Waktu</th>
                        <th class="py-2.5 px-3 sm:px-3.5 min-w-[260px]">Judul &amp; Program</th>
                        <th class="py-2.5 px-3 sm:px-3.5 w-[280px]">Siswa / Status</th>
                        <th class="py-2.5 px-3 sm:px-3.5 w-[240px]">Lokasi</th>
                        <th class="py-2.5 px-3 sm:px-3.5 w-64 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/70 dark:divide-slate-700/50 text-slate-800 dark:text-slate-100">
                    @forelse ($schedules as $sc)
                        @php
                            $start = null; $end = null;
                            if ($sc->start_time instanceof \DateTimeInterface) {
                                $start = \Illuminate\Support\Carbon::instance($sc->start_time);
                            } elseif (is_string($sc->start_time) && strlen($sc->start_time)) {
                                try { $start = \Illuminate\Support\Carbon::parse($sc->start_time); } catch (\Throwable $e) { $start = null; }
                            }
                            if ($sc->end_time instanceof \DateTimeInterface) {
                                $end = \Illuminate\Support\Carbon::instance($sc->end_time);
                            } elseif (is_string($sc->end_time) && strlen($sc->end_time)) {
                                try { $end = \Illuminate\Support\Carbon::parse($sc->end_time); } catch (\Throwable $e) { $end = null; }
                            }

                            $isUpcoming = $start && $start->between(now(), now()->addHours(24));
                            $isOnline   = strtolower((string)($sc->type ?? '')) === 'online';
                            $typeBadge  = $isOnline
                                ? 'bg-sky-100 text-sky-700 dark:bg-sky-500/20 dark:text-sky-300'
                                : 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300';
                            $typeText   = $isOnline ? 'Online' : 'Offline';

                            $atts = collect($sc->attendances ?? [])->filter(fn($a) => ($a->status ?? null) !== 'cancelled');
                            $isPrivate = !empty($sc->student_id);
                            $privAtt   = $isPrivate ? $atts->firstWhere('student_id', $sc->student_id) : null;

                            $sum = [
                                'booked' => (int) $atts->where('status','booked')->count(),
                                'present'=> (int) $atts->whereIn('status',['present','attended'])->count(),
                                'late'   => (int) $atts->where('status','late')->count(),
                                'absent' => (int) $atts->where('status','absent')->count(),
                            ];
                        @endphp
                        <tr class="hover:bg-white/60 dark:hover:bg-slate-800/60 transition align-top">
                            <td class="py-2.5 px-3 sm:px-3.5 whitespace-nowrap">
                                <div class="font-medium">{{ $start ? $start->format('d M Y, H:i') : '—' }}</div>
                                <div class="text-xs text-slate-500 dark:text-slate-400">{{ $end ? $end->format('H:i') : '—' }}</div>
                                @if($isUpcoming)
                                    <span class="mt-1 inline-flex items-center px-2 py-0.5 text-[11px] rounded-full {{ $typeBadge }}">
                                        Dalam 24 jam • {{ $typeText }}
                                    </span>
                                @endif
                            </td>

                            <td class="py-2.5 px-3 sm:px-3.5">
                                <div class="min-w-0">
                                    <div class="font-semibold text-slate-900 dark:text-white truncate" title="{{ $sc->title }}">{{ $sc->title }}</div>
                                    <div class="text-xs text-slate-500 dark:text-slate-400 truncate" title="{{ $sc->program->title ?? '—' }}">{{ $sc->program->title ?? '—' }}</div>
                                </div>
                            </td>

                            <td class="py-2.5 px-3 sm:px-3.5">
                                @if ($isPrivate)
                                    @php
                                        $st  = strtolower((string)($privAtt->status ?? ''));
                                        $map = $statusMap[$st] ?? null;
                                    @endphp
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="truncate" title="{{ $sc->student->name ?? 'Siswa' }}">{{ $sc->student->name ?? 'Siswa' }}</span>
                                        @if($map){!! $badge($map['txt'], $map['cls']) !!}@endif
                                    </div>
                                @else
                                    @php
                                        $first = $atts->take(3);
                                        $more  = max(0, $atts->count() - $first->count());
                                    @endphp
                                    <div class="flex flex-col gap-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            @if($sum['booked']>0){!! $badge($sum['booked'].' Booked', $statusMap['booked']['cls']) !!}@endif
                                            @if($sum['present']>0){!! $badge($sum['present'].' Hadir', $statusMap['present']['cls']) !!}@endif
                                            @if($sum['late']>0){!! $badge($sum['late'].' Terlambat', $statusMap['late']['cls']) !!}@endif
                                            @if($sum['absent']>0){!! $badge($sum['absent'].' Absen', $statusMap['absent']['cls']) !!}@endif
                                            @if($sum['booked']+$sum['present']+$sum['late']+$sum['absent']===0)
                                                <span class="text-xs text-slate-500 dark:text-slate-400">Belum ada booking</span>
                                            @endif
                                        </div>
                                        @if($first->count())
                                            <div class="flex flex-wrap gap-1.5">
                                                @foreach($first as $a)
                                                    @php
                                                        $m  = $statusMap[strtolower((string)$a->status)] ?? null;
                                                        $nm = $a->student->name ?? ('Siswa #'.$a->student_id);
                                                    @endphp
                                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] ring-1 ring-slate-900/5 dark:ring-white/10">
                                                        <span class="truncate max-w-[16ch]" title="{{ $nm }}">{{ $nm }}</span>
                                                        @if($m)<span class="hidden sm:inline">&middot;</span><span class="hidden sm:inline {{ $m['cls'] }} rounded-full px-1.5 py-0.5">{{ $m['txt'] }}</span>@endif
                                                    </span>
                                                @endforeach
                                                @if($more>0)
                                                    <span class="text-[11px] text-slate-500 dark:text-slate-400">+{{ $more }} lainnya</span>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </td>

                            <td class="py-2.5 px-3 sm:px-3.5">
                                <div class="truncate break-words max-w-[36ch]" title="{{ $sc->location ?? '—' }}">{{ $sc->location ?? '—' }}</div>
                            </td>

                            <td class="py-2.5 px-3 sm:px-3.5">
                                <div class="flex items-center justify-end flex-wrap gap-2">
                                    @if (Route::has('teacher.schedules.edit'))
                                    <a href="{{ route('teacher.schedules.edit', $sc->id) }}"
                                       class="inline-flex items-center px-3 py-1.5 rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 text-xs font-semibold hover:bg-white/60 dark:hover:bg-slate-800/60 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400">
                                        Edit
                                    </a>
                                    @endif

                                    {{-- TIDAK bergantung pada Route::has agar selalu tampil --}}
                                    <a href="{{ url('teacher/schedules/'.$sc->id.'/attendance') }}"
                                       class="inline-flex items-center px-3 py-1.5 rounded-full bg-slate-900 text-white text-xs font-semibold hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white transition">
                                        Kelola Kehadiran
                                    </a>

                                    @if (Route::has('teacher.schedules.destroy'))
                                    <form method="post" action="{{ route('teacher.schedules.destroy', $sc->id) }}" onsubmit="return confirm('Anda yakin ingin menghapus jadwal ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center px-3 py-1.5 rounded-full bg-rose-600 text-white text-xs font-semibold hover:bg-rose-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-rose-400 transition">
                                            Hapus
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-7 text-center text-slate-500 dark:text-slate-400">
                                Tidak ada data jadwal ditemukan.
                                @if (Route::has('teacher.schedules.index'))
                                <a href="{{ route('teacher.schedules.index') }}" class="text-brand-700 dark:text-brand-300 underline-offset-2 hover:underline">Reset filter</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($schedules, 'hasPages') && $schedules->hasPages())
            <div class="mt-6">
                {{ $schedules->withQueryString()->onEachSide(1)->links() }}
            </div>
        @endif
    </x-section.conic>
</div>
@endsection
