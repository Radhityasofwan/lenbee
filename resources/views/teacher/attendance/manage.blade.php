@extends('layouts.app')

@section('title', 'Kelola Kehadiran')

@section('hero')
@php
 use Illuminate\Support\Carbon;

 // Normalisasi start_time agar aman dipanggil ->format()
 $startAt = null;
 if ($schedule->start_time instanceof \DateTimeInterface) {
 $startAt = Carbon::instance($schedule->start_time);
 } elseif (is_string($schedule->start_time) && strlen($schedule->start_time)) {
 try { $startAt = Carbon::parse($schedule->start_time); } catch (\Throwable $e) { $startAt = null; }
 }
@endphp

<div class="card-gamify overflow-hidden" variant="cool" density="soft" position="top-left" layout="split"
 title="Kelola Kehadiran"
 :subtitle="($schedule->program->title ?? '—').' • '.$schedule->title"
 class="rounded-3xl">
 <div class="grid grid-cols-3 gap-2 text-center">
 <div>
  <div class="text-lg sm:text-2xl font-bold text-slate-900 ">
  {{ $startAt ? $startAt->format('d M Y, H:i') : '—' }}
  </div>
  <div class="text-[11px] sm:text-xs text-slate-500 ">Waktu</div>
 </div>
 <div>
  <div class="text-lg sm:text-2xl font-bold text-slate-900 ">
  {{ $schedule->student?->name ?? 'Grup' }}
  </div>
  <div class="text-[11px] sm:text-xs text-slate-500 ">Siswa/Grup</div>
 </div>
 <div>
  <div class="text-lg sm:text-2xl font-bold text-slate-900 ">
  {{ $schedule->attendances->count() }}
  </div>
  <div class="text-[11px] sm:text-xs text-slate-500 ">Data Tersimpan</div>
 </div>
 </div>

 @section('actions')
 @if (Route::has('teacher.schedules.index'))
 <a href="{{ route('teacher.schedules.index') }}"
  class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] hover:bg-slate-100 transition-colors transition">
  Kembali ke Jadwal
 </a>
 @endif
 @endsection
</div>
@endsection

@section('content')
@php
 // Ambil langsung dari model agar selalu sinkron
 /** @var array<string,string> $statusOptions */
 $statusOptions = \App\Models\Attendance::STATUSES;
@endphp

@if (session('success'))
 <div class="bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] rounded-2xl px-4 py-3 text-sm text-emerald-700 mb-4">
 {{ session('success') }}
 </div>
@endif

<div class="card-soft" variant="default" density="soft" position="top-right" class="rounded-3xl">
 <form method="POST"
  action="{{ route('teacher.schedules.attendance.update', $schedule) }}"
  class="space-y-4">
 @csrf

 <div class="overflow-x-auto rounded-2xl ring-1 ring-slate-900/10 ">
  <table class="table-clean bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] overflow-hidden min-w-full text-sm">
  <thead class="bg-slate-50/80 ">
   <tr class="text-left text-xs uppercase tracking-wide text-slate-600 ">
   <th class="py-2.5 px-3 sm:px-3.5 min-w-[260px]">Siswa</th>
   <th class="py-2.5 px-3 sm:px-3.5 w-[220px]">Status</th>
   <th class="py-2.5 px-3 sm:px-3.5">Terakhir Dicatat</th>
   </tr>
  </thead>
  <tbody class="divide-y divide-slate-200/70 text-slate-800 ">
   @if($schedule->student_id)
   @php $sid = $schedule->student_id; $att = $attMap->get($sid); @endphp
   <tr>
    <td class="py-2.5 px-3 sm:px-3.5">{{ $schedule->student?->name ?? 'Siswa' }}</td>
    <td class="py-2.5 px-3 sm:px-3.5">
    <select name="statuses[{{ $sid }}]" class="rounded-lg bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] px-2.5 py-2 w-full">
     @foreach($statusOptions as $val => $label)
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
     <select name="statuses[{{ $stu->id }}]" class="rounded-lg bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] px-2.5 py-2 w-full">
     <option value="">(Lewati)</option>
     @foreach($statusOptions as $val => $label)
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
    <td colspan="3" class="py-6 text-center text-slate-500 ">Belum ada data siswa pada tenant ini.</td>
    </tr>
   @endforelse
   @endif
  </tbody>
  </table>
 </div>

 <div class="flex flex-wrap gap-2">
  <button type="submit"
   class="inline-flex items-center px-5 py-2.5 rounded-2xl bg-brand-600 text-white font-semibold hover:bg-brand-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
  Simpan Kehadiran
  </button>
  @if (Route::has('teacher.schedules.index'))
  <a href="{{ route('teacher.schedules.index') }}"
  class="inline-flex items-center px-5 py-2.5 rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] font-semibold hover:bg-slate-100 transition-colors transition">
  Batal
  </a>
  @endif
 </div>
 </form>
</div>
@endsection
