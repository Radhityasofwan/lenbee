{{-- Teacher Schedule Detail + Attendance + Report + Invoice --}}
@extends('layouts.app')

@section('title', 'Detail Jadwal: ' . ($schedule->title ?? '—'))

@section('content')
@php
 $s = $schedule;
 $student = $s->student ?? null;
 $attendance = $s->attendances->firstWhere('student_id', $s->student_id);
 $isCompleted = $s->isCompleted();
 $isScheduled = $s->isScheduled();
 $hasInvoice = $s->invoices->isNotEmpty();
 $duration = $s->duration;
 $totalFee = $s->total_fee;
 $hourlyRate = (float)($s->hourly_rate ?? 0);
@endphp

<div class="space-y-6 max-w-3xl mx-auto">

 {{-- ===== HEADER ===== --}}
 <div class="flex flex-wrap items-center justify-between gap-3">
  <div>
   <h1 class="text-2xl font-extrabold text-slate-800">📅 {{ $s->title }}</h1>
   <p class="text-sm text-slate-500 mt-1">
    Program: {{ $s->program->title ?? '—' }} · Siswa: {{ $student->name ?? '—' }}
   </p>
  </div>
  <div class="flex gap-2">
   @if(Route::has('teacher.schedules.edit') && $isScheduled)
   <a href="{{ route('teacher.schedules.edit', $s) }}" class="px-4 py-2.5 rounded-2xl bg-white border-2 border-[#f0ece6] text-sm font-bold hover:bg-slate-50">✏️ Edit</a>
   @endif

   {{-- Jadwal belum selesai: Tombol delete saja --}}
   @if($isScheduled)
   <form method="POST" action="{{ route('teacher.schedules.destroy', $s) }}" class="inline"
    onsubmit="return confirm('Hapus jadwal ini? Invoice terkait juga akan ikut dihapus atau diupdate.')">
    @csrf @method('DELETE')
    <button class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-red-500 text-white text-sm font-bold hover:bg-red-600 transition-colors">
     <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
     Hapus
    </button>
   </form>
   @endif

   {{-- Jadwal sudah selesai: Tombol reset + delete --}}
   @if($isCompleted)
   <form method="POST" action="{{ route('teacher.schedules.reset', $s) }}" class="inline"
    onsubmit="return confirm('Reset jadwal ini? Invoice terkait akan ikut dihapus/diupdate. Ketika diselesaikan lagi, invoice baru akan auto-generate.')">
    @csrf
    <button class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-amber-500 text-white text-sm font-bold hover:bg-amber-600 transition-colors">
     <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 12"/></svg>
     Reset
    </button>
   </form>

   <form method="POST" action="{{ route('teacher.schedules.destroy', $s) }}" class="inline"
    onsubmit="return confirm('Hapus jadwal yang sudah selesai? Invoice terkait juga akan ikut dihapus atau diupdate.')">
    @csrf @method('DELETE')
    <button class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-red-500 text-white text-sm font-bold hover:bg-red-600 transition-colors">
     <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
     Hapus
    </button>
   </form>
   @endif

   <a href="{{ route('teacher.schedules.index') }}" class="px-4 py-2.5 rounded-2xl bg-white border-2 border-[#f0ece6] text-sm font-bold hover:bg-slate-50">← Kembali</a>
  </div>
 </div>

 {{-- ===== STATUS & INFO ===== --}}
 <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
  <div class="bg-white rounded-2xl ring-1 ring-slate-900/10 p-4 text-center">
   <div class="text-xs text-slate-500">Status</div>
   <span class="inline-flex mt-1 px-2.5 py-0.5 rounded-full text-xs font-bold
    {{ $isCompleted ? 'bg-emerald-100 text-emerald-700' : ($isScheduled ? 'bg-sky-100 text-sky-700' : 'bg-slate-100 text-slate-500') }}">
    {{ $s->status_label }}
   </span>
  </div>
  <div class="bg-white rounded-2xl ring-1 ring-slate-900/10 p-4 text-center">
   <div class="text-xs text-slate-500">Waktu</div>
   <div class="mt-1 text-sm font-bold text-slate-800">{{ $s->start_time?->format('d M Y H:i') ?? '—' }}</div>
  </div>
  <div class="bg-white rounded-2xl ring-1 ring-slate-900/10 p-4 text-center">
   <div class="text-xs text-slate-500">Durasi</div>
   <div class="mt-1 text-sm font-bold text-slate-800">{{ $duration }} jam</div>
  </div>
  <div class="bg-white rounded-2xl ring-1 ring-slate-900/10 p-4 text-center">
   <div class="text-xs text-slate-500">Tarif / Jam</div>
   <div class="mt-1 text-sm font-bold text-slate-800">{{ $hourlyRate > 0 ? 'Rp '.number_format($hourlyRate, 0, ',', '.') : '—' }}</div>
  </div>
 </div>

 {{-- ===== ABSENSI & REPORT — hanya untuk jadwal scheduled ===== --}}
 @if($isScheduled && $s->student_id)
 <div class="bg-white rounded-3xl ring-1 ring-slate-900/10 p-6">
  <h3 class="text-base font-extrabold text-slate-800 mb-4">✅ Selesaikan Sesi & Catat Absensi</h3>
  <form method="POST" action="{{ route('teacher.schedules.complete', $s) }}" class="space-y-4">
   @csrf
   <input type="hidden" name="student_id" value="{{ $s->student_id }}">

   {{-- Absensi --}}
   <div>
    <label class="block text-sm font-semibold text-slate-700 mb-2">Kehadiran Siswa</label>
    <div class="flex gap-2 flex-wrap">
     @foreach(['present' => '✅ Hadir', 'late' => '⏰ Terlambat', 'absent' => '❌ Tidak Hadir'] as $val => $label)
     <label class="flex items-center gap-2 px-4 py-3 rounded-2xl border-2 cursor-pointer transition-all
      {{ old('attendance') === $val ? 'border-emerald-400 bg-emerald-50' : 'border-slate-200 hover:border-slate-300' }}">
      <input type="radio" name="attendance" value="{{ $val }}" {{ old('attendance') === $val ? 'checked' : '' }}
       class="w-4 h-4 text-emerald-600 focus:ring-emerald-500">
      <span class="text-sm font-semibold">{{ $label }}</span>
     </label>
     @endforeach
    </div>
   </div>

   {{-- Session Report --}}
   <div>
    <label class="block text-sm font-semibold text-slate-700 mb-2">📝 Laporan Sesi (Apa yang dipelajari?)</label>
    <textarea name="session_report" rows="4" placeholder="Contoh: Hari ini membahas integral dasar, siswa sudah paham konsep substitusi. PR: latihan soal nomor 5-10."
     class="w-full rounded-2xl border-2 border-[#f0ece6] p-4 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400 resize-y">{{ old('session_report') }}</textarea>
   </div>

   @if($hourlyRate > 0 && $duration > 0)
   <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200">
    <p class="text-sm font-bold text-amber-800">💰 Invoice akan auto-generate:</p>
    <p class="text-lg font-extrabold text-amber-900 mt-1">
     Rp {{ number_format($totalFee, 0, ',', '.') }}
     <span class="text-xs font-normal text-amber-600">({{ $duration }} jam × Rp {{ number_format($hourlyRate, 0, ',', '.') }})</span>
    </p>
   </div>
   @endif

   <button type="submit" class="px-6 py-3 rounded-2xl text-white font-bold shadow-md hover:shadow-lg transition-all text-sm"
    style="background:linear-gradient(135deg,#10B981,#34D399)">
    ✅ Selesaikan & Simpan Absensi
   </button>
  </form>
 </div>
 @endif

 {{-- ===== REPORT (jika sudah completed) ===== --}}
 @if($isCompleted && $s->session_report)
 <div class="bg-white rounded-3xl ring-1 ring-slate-900/10 p-6">
  <h3 class="text-base font-extrabold text-slate-800 mb-3">📝 Laporan Sesi</h3>
  <div class="prose prose-sm max-w-none text-slate-700 bg-slate-50 rounded-2xl p-4">{{ $s->session_report }}</div>
  @if($attendance)
  <div class="mt-3 flex items-center gap-2">
   <span class="text-sm text-slate-500">Absensi:</span>
   <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold
    {{ $attendance->isPresent() ? 'bg-emerald-100 text-emerald-700' : ($attendance->isLate() ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700') }}">
    {{ $attendance->status_display_name }}
   </span>
  </div>
  @endif
 </div>
 @endif

 {{-- ===== INVOICE (auto-generated saat complete) ===== --}}
 @if($isCompleted && $hasInvoice)
 <div class="bg-white rounded-3xl ring-1 ring-slate-900/10 p-6">
  <h3 class="text-base font-extrabold text-slate-800 mb-4">💰 Invoice (Auto-generated)</h3>
  <div class="space-y-2">
   @foreach($s->invoices as $inv)
   <a href="{{ route('teacher.invoices.show', $inv->id) }}"
    class="flex items-center justify-between p-4 rounded-2xl bg-slate-50 hover:bg-slate-100 transition-colors">
    <div>
     <p class="text-sm font-bold text-slate-800">{{ $inv->invoice_number }}</p>
     <p class="text-xs text-slate-500">{{ $inv->description }}</p>
    </div>
    <div class="text-right">
     <p class="text-sm font-bold text-slate-800">{{ $inv->formatted_amount }}</p>
     <span class="text-xs px-2 py-0.5 rounded-full font-bold
      {{ $inv->isPaid() ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
      {{ $inv->status_display_name }}
     </span>
    </div>
   </a>
   @endforeach
  </div>
 </div>
 @endif

</div>
@endsection
