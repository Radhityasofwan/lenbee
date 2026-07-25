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
  <div class="flex gap-2 flex-wrap">
   @if(Route::has('teacher.schedules.edit') && $isScheduled)
   <a href="{{ route('teacher.schedules.edit', $s) }}" class="px-4 py-2.5 rounded-2xl bg-white border-2 border-[#f0ece6] text-sm font-bold hover:bg-slate-50">✏️ Edit</a>
   @endif

   {{-- Tombol Salin Jadwal --}}
   <div x-data="{ open: false, newDate: '{{ now()->addDay()->format('Y-m-d') }}' }">
    <button @click="open = true" type="button"
     class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-[#F5F0EA] border-2 border-[#EDE6DC] text-[#7A6548] text-sm font-bold hover:bg-[#EDE6DC] transition-colors">
     <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/></svg>
     Salin
    </button>

    <div x-show="open" x-cloak @keydown.escape.window="open = false"
     class="fixed inset-0 z-50 flex items-center justify-center p-4"
     style="background:rgba(0,0,0,0.4)">
     <div @click.outside="open = false"
      class="bg-white rounded-3xl shadow-2xl w-full max-w-sm p-6 space-y-4">
      <div class="flex items-center justify-between">
       <h3 class="text-base font-extrabold text-slate-800">Salin Jadwal</h3>
       <button @click="open = false" class="text-slate-400 hover:text-slate-600">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
       </button>
      </div>

      <div class="bg-slate-50 rounded-2xl p-3 text-xs text-slate-600 space-y-1">
       <p><span class="font-semibold">Siswa:</span> {{ $student->name ?? '—' }}</p>
       <p><span class="font-semibold">Program:</span> {{ $s->program->title ?? '—' }}</p>
       <p><span class="font-semibold">Jam:</span> {{ $s->start_time?->format('H:i') ?? '—' }} – {{ $s->end_time?->format('H:i') ?? '—' }}</p>
       @if($hourlyRate > 0)
       <p><span class="font-semibold">Tarif:</span> Rp {{ number_format($hourlyRate, 0, ',', '.') }}/jam</p>
       @endif
      </div>

      <form method="POST" action="{{ route('teacher.schedules.copy', $s) }}">
       @csrf
       <div class="space-y-3">
        <div>
         <label class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Baru</label>
         <input type="date" name="new_date" x-model="newDate"
          min="{{ now()->format('Y-m-d') }}"
          class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#C4A882]" required>
        </div>
        <button type="submit"
         class="w-full px-4 py-3 rounded-2xl text-white text-sm font-bold shadow-md hover:shadow-lg transition-all"
         style="background:var(--grad-teak-elm)">
         Salin Jadwal
        </button>
       </div>
      </form>
     </div>
    </div>
   </div>

   {{-- Jadwal belum selesai: Tombol delete saja --}}
   @if($isScheduled)
   <form method="POST" action="{{ route('teacher.schedules.destroy', $s) }}" class="inline"
    onsubmit="return confirm('Hapus jadwal ini? Invoice terkait juga akan ikut dihapus atau diupdate.')">
    @csrf @method('DELETE')
    <button class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-[#C49A72] text-white text-sm font-bold hover:bg-[#B08050] transition-colors">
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
    <button class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-[#C49A72] text-white text-sm font-bold hover:bg-[#B8A080] transition-colors">
     <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 12"/></svg>
     Reset
    </button>
   </form>

   <form method="POST" action="{{ route('teacher.schedules.destroy', $s) }}" class="inline"
    onsubmit="return confirm('Hapus jadwal yang sudah selesai? Invoice terkait juga akan ikut dihapus atau diupdate.')">
    @csrf @method('DELETE')
    <button class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-[#C49A72] text-white text-sm font-bold hover:bg-[#B08050] transition-colors">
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
    {{ $isCompleted ? 'bg-[#EDE6DC] text-[#6B5B4A]' : ($isScheduled ? 'bg-[#EDE6DC] text-[#7A6548]' : 'bg-[#EDE6DC] text-[#8B7355]') }}">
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
      {{ old('attendance') === $val ? 'border-[#8BAA8B] bg-[#EDE6DC]' : 'border-slate-200 hover:border-slate-300' }}">
      <input type="radio" name="attendance" value="{{ $val }}" {{ old('attendance') === $val ? 'checked' : '' }}
       class="w-4 h-4 text-[#6B8A6B] focus:ring-[#8BAA8B]">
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
   <div class="p-4 rounded-2xl bg-[#F8F3EC] border border-[#EDE6DC]">
    <p class="text-sm font-bold text-[#6B5B4A]">💰 Invoice akan auto-generate:</p>
    <p class="text-lg font-extrabold text-[#4A3728] mt-1">
     Rp {{ number_format($totalFee, 0, ',', '.') }}
     <span class="text-xs font-normal text-[#8B7355]">({{ $duration }} jam × Rp {{ number_format($hourlyRate, 0, ',', '.') }})</span>
    </p>
   </div>
   @endif

   <button type="submit" class="px-6 py-3 rounded-2xl text-white font-bold shadow-md hover:shadow-lg transition-all text-sm"
    style="background:var(--grad-maple-cherry)">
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
    {{ $attendance->isPresent() ? 'bg-[#EDE6DC] text-[#6B5B4A]' : ($attendance->isLate() ? 'bg-[#F5EEE5] text-[#7A6548]' : 'bg-[#F5EEE5] text-[#B08050]') }}">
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
      {{ $inv->isPaid() ? 'bg-[#EDE6DC] text-[#6B5B4A]' : 'bg-[#F5EEE5] text-[#7A6548]' }}">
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
