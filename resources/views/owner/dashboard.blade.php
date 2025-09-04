{{-- resources/views/owner/dashboard.blade.php --}}
@extends('layouts.app')

@section('content')
@php
    $stats            = $stats ?? [];
    $recentStudents   = $recentStudents ?? collect();
    $upcomingSchedules= $upcomingSchedules ?? collect();
    $revenueTrend     = $revenueTrend ?? collect();
    $programStats     = $programStats ?? collect();

    function rupiah($v) {
        try { return 'Rp ' . number_format((float)$v, 0, ',', '.'); }
        catch (\Throwable $e) { return 'Rp 0'; }
    }
@endphp

<div class="mb-6">
    <h1 class="text-2xl font-bold">Dasbor Pemilik</h1>
    <p class="text-sm text-gray-500">Ringkasan aktivitas, keuangan, dan program.</p>
</div>

{{-- STAT CARDS --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-gray-200 p-5">
        <div class="text-sm text-gray-500">Total Pengajar</div>
        <div class="text-2xl font-semibold mt-1">{{ $stats['total_teachers'] ?? 0 }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 p-5">
        <div class="text-sm text-gray-500">Total Siswa</div>
        <div class="text-2xl font-semibold mt-1">{{ $stats['total_students'] ?? 0 }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 p-5">
        <div class="text-sm text-gray-500">Program Aktif</div>
        <div class="text-2xl font-semibold mt-1">{{ $stats['active_programs'] ?? 0 }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 p-5">
        <div class="text-sm text-gray-500">Faktur Tertunda</div>
        <div class="text-2xl font-semibold mt-1">{{ $stats['pending_invoices'] ?? 0 }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 p-5">
        <div class="text-sm text-gray-500">Pendapatan Bulan Ini</div>
        <div class="text-2xl font-semibold mt-1">{{ rupiah($stats['monthly_revenue'] ?? 0) }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 p-5">
        <div class="text-sm text-gray-500">Total Pendapatan</div>
        <div class="text-2xl font-semibold mt-1">{{ rupiah($stats['total_revenue'] ?? 0) }}</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- RECENT STUDENTS --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-5 lg:col-span-1">
        <div class="flex items-center justify-between mb-3">
            <h2 class="font-semibold">Siswa Terbaru</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500">
                        <th class="py-2 pr-3">Nama</th>
                        <th class="py-2 pr-3">Email</th>
                        <th class="py-2">Bergabung</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($recentStudents as $s)
                        <tr class="hover:bg-gray-50">
                            <td class="py-2 pr-3 font-medium">{{ $s->name }}</td>
                            <td class="py-2 pr-3">{{ $s->email }}</td>
                            <td class="py-2 text-gray-500">{{ optional($s->created_at)->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-4 text-center text-gray-500">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- UPCOMING SCHEDULES --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-5 lg:col-span-2">
        <div class="flex items-center justify-between mb-3">
            <h2 class="font-semibold">Jadwal Mendatang</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500">
                        <th class="py-2 pr-3">Program</th>
                        <th class="py-2 pr-3">Guru</th>
                        <th class="py-2 pr-3">Siswa</th>
                        <th class="py-2">Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($upcomingSchedules as $sc)
                        <tr class="hover:bg-gray-50">
                            <td class="py-2 pr-3">{{ $sc->program->title ?? '-' }}</td>
                            <td class="py-2 pr-3">{{ $sc->teacher->name ?? '-' }}</td>
                            <td class="py-2 pr-3">{{ $sc->student->name ?? '-' }}</td>
                            <td class="py-2 text-gray-500">{{ optional($sc->scheduled_at)->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-4 text-center text-gray-500">Tidak ada jadwal dalam waktu dekat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- REVENUE TREND + TOP PROGRAMS --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
    <div class="bg-white rounded-2xl border border-gray-200 p-5">
        <div class="flex items-center justify-between mb-3">
            <h2 class="font-semibold">Tren Pendapatan (30 hari)</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500">
                        <th class="py-2 pr-3">Tanggal</th>
                        <th class="py-2">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($revenueTrend as $row)
                        <tr class="hover:bg-gray-50">
                            <td class="py-2 pr-3">
                                {{ isset($row->date) ? \Illuminate\Support\Str::of($row->date)->replace('-', '/')->__toString() : '-' }}
                            </td>
                            <td class="py-2">{{ rupiah($row->total ?? 0) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="py-4 text-center text-gray-500">Belum ada transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-5">
        <div class="flex items-center justify-between mb-3">
            <h2 class="font-semibold">Program Teratas (by Enrollments)</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500">
                        <th class="py-2 pr-3">Program</th>
                        <th class="py-2">Jumlah Siswa</th>
                    </tr>
                </thead>
        <tbody class="divide-y">
            @forelse ($programStats as $p)
                <tr class="hover:bg-gray-50">
                    <td class="py-2 pr-3">{{ $p->title ?? '-' }}</td>
                    <td class="py-2">{{ $p->enrollments_count ?? 0 }}</td>
                </tr>
            @empty
                <tr><td colspan="2" class="py-4 text-center text-gray-500">Belum ada data program.</td></tr>
            @endforelse
        </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
