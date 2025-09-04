@extends('layouts.app')

@section('title', 'Jadwal Kelas')

@section('content')
@php
    $filters        = $filters ?? [];
    $from           = $filters['from'] ?? request('from');
    $to             = $filters['to'] ?? request('to');
    $type           = $filters['type'] ?? request('type');
    $programId      = (string)($filters['program_id'] ?? request('program_id', ''));
    $q              = trim($filters['q'] ?? request('q', ''));

    $programOptions = $programOptions ?? [];
    /** @var \Illuminate\Contracts\Pagination\LengthAwarePaginator|\Illuminate\Support\Collection $schedules */
    $schedules      = $schedules ?? collect();

    // myBookings = array_flip(schedule_id) dari attendance non-cancelled
    $myBookings     = is_array($myBookings ?? null) ? $myBookings : [];

    // Pemetaan status untuk badge
    $statusMap = [
        'booked'    => ['txt' => 'Booked',        'cls' => 'bg-sky-100 text-sky-700 dark:bg-sky-500/20 dark:text-sky-300'],
        'present'   => ['txt' => 'Hadir',         'cls' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300'],
        'attended'  => ['txt' => 'Hadir',         'cls' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300'],
        'late'      => ['txt' => 'Terlambat',     'cls' => 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300'],
        'absent'    => ['txt' => 'Tidak Hadir',   'cls' => 'bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300'],
        'cancelled' => ['txt' => 'Dibatalkan',    'cls' => 'bg-slate-200 text-slate-700 dark:bg-slate-600/40 dark:text-slate-300'],
    ];
    $renderBadge = function (?string $status) use ($statusMap) {
        $key = strtolower((string) $status);
        if (!isset($statusMap[$key])) return '';
        $m = $statusMap[$key];
        return '<span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium '.$m['cls'].'">'.$m['txt'].'</span>';
    };

    // Metrik ringkas
    $total      = method_exists($schedules, 'total') ? $schedules->total()
                  : (method_exists($schedules,'count') ? $schedules->count() : (is_iterable($schedules) ? count($schedules) : 0));
    $pageCount  = method_exists($schedules,'count') ? $schedules->count() : (is_iterable($schedules) ? count($schedules) : 0);
    $bookedPage = 0; $upcomingPage = 0;
    foreach ($schedules as $sc) {
        if (isset($myBookings[$sc->id])) $bookedPage++;
        if (!empty($sc->start_time) && $sc->start_time->isFuture()) $upcomingPage++;
    }

    $hasFilter = filled($from) || filled($to) || filled($type) || filled($programId) || filled($q);
@endphp

<div class="space-y-8">

    {{-- ==================== HERO COLORFUL ==================== --}}
    <x-hero.conic
        variant="cool"
        density="soft"
        position="top-left"
        layout="split"
        title="Jadwal Kelas"
        :subtitle="$hasFilter ? 'Lihat & booking jadwal sesuai filter yang dipilih.' : 'Lihat dan booking jadwal kelas yang tersedia.'"
        class="rounded-3xl"
    >
        {{-- Ringkasan metrik --}}
        <div class="grid grid-cols-4 gap-3 text-center">
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($total) }}</div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Total</div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($pageCount) }}</div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Ditampilkan</div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($upcomingPage) }}</div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Mendatang (hal.)</div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($bookedPage) }}</div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Booked (hal.)</div>
            </div>
        </div>

        <x-slot:actions>
            <div class="flex flex-wrap gap-2">
                @if ($hasFilter && Route::has('student.schedules.index'))
                    <a href="{{ route('student.schedules.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                        Hapus Filter
                    </a>
                @endif
            </div>
        </x-slot:actions>
    </x-hero.conic>

    {{-- ==================== NOTIFIKASI ==================== --}}
    @if (session('success'))
        <div class="surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 rounded-2xl px-4 py-3 text-sm text-emerald-700 dark:text-emerald-300">
            {{ session('success') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 rounded-2xl px-4 py-3 text-sm text-rose-700 dark:text-rose-300">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- ==================== FILTER ==================== --}}
    <x-section.conic variant="default" density="soft" position="top-right">
        <form method="get" class="grid gap-4 md:grid-cols-6 items-end">
            <div>
                <label for="from" class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Dari Tanggal</label>
                <input type="date" id="from" name="from" value="{{ $from }}"
                       class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 focus:outline-none focus:ring-2 focus:ring-brand-400 text-sm">
            </div>
            <div>
                <label for="to" class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Sampai Tanggal</label>
                <input type="date" id="to" name="to" value="{{ $to }}"
                       class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 focus:outline-none focus:ring-2 focus:ring-brand-400 text-sm">
            </div>
            <div>
                <label for="type" class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Tipe</label>
                <select id="type" name="type"
                        class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 focus:outline-none focus:ring-2 focus:ring-brand-400 text-sm">
                    <option value="">Semua Tipe</option>
                    <option value="online"  @selected(($type ?? '') === 'online')>Online</option>
                    <option value="offline" @selected(($type ?? '') === 'offline')>Offline</option>
                </select>
            </div>
            <div>
                <label for="program_id" class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Program</label>
                <select id="program_id" name="program_id"
                        class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 focus:outline-none focus:ring-2 focus:ring-brand-400 text-sm">
                    <option value="">Semua Program</option>
                    @foreach($programOptions as $id => $title)
                        <option value="{{ $id }}" @selected($programId === (string)$id)>{{ $title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label for="q" class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Cari</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M15.5 14h-.79l-.28-.27a6.471 6.471 0 0 0 1.57-4.23C16 6.01 13.99 4 11.5 4S7 6.01 7 9.5 9.01 15 11.5 15c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l4.25 4.25L19.75 18 15.5 14Zm-4 0C9.01 14 7 11.99 7 9.5S9.01 5 11.5 5 16 7.01 16 9.5 13.99 14 11.5 14Z"/></svg>
                    </span>
                    <input type="text" id="q" name="q" value="{{ $q }}" placeholder="Cari judul jadwal…"
                           class="pl-10 pr-3 py-2 w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 focus:outline-none focus:ring-2 focus:ring-brand-400 text-sm text-slate-700 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500">
                </div>
            </div>
            <div class="md:col-span-6 flex gap-2">
                <button class="px-4 py-2 rounded-xl bg-brand-500 text-white font-semibold text-sm hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
                    Filter
                </button>
                @if (Route::has('student.schedules.index'))
                <a href="{{ route('student.schedules.index') }}"
                   class="px-4 py-2 rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 text-sm font-semibold hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                    Reset
                </a>
                @endif
            </div>
        </form>
    </x-section.conic>

    {{-- ==================== DAFTAR JADWAL ==================== --}}
    <x-section.conic variant="cool" density="soft" position="bottom-left" class="p-0">
        @forelse($schedules as $schedule)
            @php
                $isBooked   = isset($myBookings[$schedule->id]);
                $isPast     = !empty($schedule->start_time) && $schedule->start_time->isPast();
                $isOnline   = strtolower($schedule->type ?? '') === 'online';
                $typeBadge  = $isOnline
                                ? 'bg-sky-100 text-sky-700 dark:bg-sky-500/20 dark:text-sky-300'
                                : 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300';
                $typeText   = $isOnline ? 'Online' : 'Offline';
                $teacher    = $schedule->teacher->name ?? 'N/A';
                $program    = $schedule->program->title ?? 'Umum';

                // Tanggal & jam 24h
                $startD     = optional($schedule->start_time)->format('d M Y');
                $timeRange  = (optional($schedule->start_time)->format('H:i') ?? '—') . ' - ' . (optional($schedule->end_time)->format('H:i') ?? '—');

                // Jika controller mengirim 'my_status' (disarankan), gunakan;
                // jika tidak ada, fallback: status = 'booked' bila ada di myBookings.
                $myStatus   = $schedule->my_status ?? ($isBooked ? 'booked' : null);
                $badgeHtml  = $myStatus ? $renderBadge($myStatus) : '';
            @endphp

            <div class="p-4 sm:p-5 transition hover:bg-white/60 dark:hover:bg-slate-800/60 grid md:grid-cols-12 gap-4 items-center">
                <div class="md:col-span-2">
                    <div class="font-semibold text-slate-800 dark:text-slate-100">{{ $startD }}</div>
                    <div class="text-xs text-slate-600 dark:text-slate-300">{{ $timeRange }}</div>
                </div>

                <div class="md:col-span-7 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <p class="font-semibold text-slate-800 dark:text-slate-100 truncate">{{ $schedule->title }}</p>
                        <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium {{ $typeBadge }}">
                            {{ $typeText }}
                        </span>
                        @if ($isPast)
                            <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-slate-200 text-slate-700 dark:bg-slate-600/40 dark:text-slate-300">
                                Lewat
                            </span>
                        @endif
                        {!! $badgeHtml !!}
                    </div>
                    <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-0.5">
                        {{ $program }} • Guru: {{ $teacher }}
                    </p>
                    @if (!empty($schedule->location))
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Lokasi/Link: {{ $schedule->location }}</p>
                    @endif

                    @if ($isPast && $isBooked && empty($schedule->my_status))
                        <p class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">
                            Menunggu penandaan kehadiran oleh guru.
                        </p>
                    @endif
                </div>

                <div class="md:col-span-3 md:text-right">
                @if($status)
                    @php
                    $statusMap = [
                        'booked'    => ['label' => 'Booked',   'class' => 'bg-sky-100 text-sky-700 dark:bg-sky-500/20 dark:text-sky-300'],
                        'present'   => ['label' => 'Hadir',    'class' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300'],
                        'late'      => ['label' => 'Terlambat','class' => 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300'],
                        'absent'    => ['label' => 'Tidak Hadir','class' => 'bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300'],
                        'cancelled' => ['label' => 'Dibatalkan','class' => 'bg-slate-200 text-slate-700 dark:bg-slate-600/40 dark:text-slate-300'],
                    ];
                    $meta = $statusMap[$status] ?? ['label' => strtoupper($status), 'class' => 'bg-slate-200 text-slate-700 dark:bg-slate-600/40 dark:text-slate-300'];
                    @endphp

                    <div class="flex items-center md:justify-end gap-2">
                    <span class="inline-flex items-center gap-1 text-xs px-3 py-1 rounded-full font-medium {{ $meta['class'] }}">
                        {{ $meta['label'] }}
                    </span>

                    {{-- tombol Batal hanya saat booked & jadwal belum lewat --}}
                    @if($status === 'booked' && !$isPast && Route::has('student.schedules.cancel'))
                        <form method="POST" action="{{ route('student.schedules.cancel', $schedule) }}"
                            onsubmit="return confirm('Anda yakin ingin membatalkan booking ini?')">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="px-3 py-1.5 text-xs sm:text-sm rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10
                                        text-rose-700 dark:text-rose-300 hover:bg-rose-50/60 dark:hover:bg-rose-500/10 transition">
                            Batal
                        </button>
                        </form>
                    @endif
                    </div>
                @else
                    {{-- Belum ada attendance: tampilkan tombol Book (lama) --}}
                    @if(Route::has('student.schedules.book'))
                    <form method="POST" action="{{ route('student.schedules.book', $schedule) }}">
                    @csrf
                    <button type="submit" @disabled($isPast)
                            class="px-4 py-2 text-sm rounded-xl font-semibold w-full md:w-auto
                                {{ $isPast
                                ? 'opacity-60 cursor-not-allowed surface-soft ring-1 ring-slate-900/5 dark:ring-white/10'
                                : 'bg-brand-500 text-white hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition' }}">
                        Book Jadwal
                    </button>
                    </form>
                    @endif
                @endif
                </div>
            </div>
            <hr class="border-slate-200/70 dark:border-slate-700/50 last:hidden">
        @empty
            <p class="p-8 text-center text-sm text-slate-500 dark:text-slate-400">Tidak ada jadwal yang sesuai dengan filter Anda.</p>
        @endforelse
    </x-section.conic>

    {{-- ==================== PAGINATION ==================== --}}
    @if (method_exists($schedules, 'hasPages') && $schedules->hasPages())
        <div class="mt-4">
            {{ $schedules->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection
