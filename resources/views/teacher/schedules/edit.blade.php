{{-- Edit Schedule — Simple & Practical --}}
@extends('layouts.app')

@section('title', 'Edit Jadwal')

@section('content')
@php
 $students = $students ?? [];
 $s = $schedule;
@endphp

<div class="max-w-xl mx-auto space-y-6">

 <div class="flex items-center justify-between">
  <div>
   <h1 class="text-2xl font-extrabold text-slate-800">✏️ Edit Jadwal</h1>
   <p class="text-sm text-slate-500 mt-1">{{ $s->title }} — {{ $s->student->name ?? '—' }}</p>
  </div>
  <a href="{{ route('teacher.schedules.show', $s) }}" class="px-4 py-2.5 rounded-2xl bg-white border-2 border-[#f0ece6] text-sm font-bold hover:bg-slate-50">← Kembali</a>
 </div>

 <form method="POST" action="{{ route('teacher.schedules.update', $s) }}" class="bg-white rounded-3xl ring-1 ring-slate-900/10 p-6 space-y-5">
  @csrf
  @method('PATCH')

  {{-- Siswa --}}
  <div>
   <label class="block text-sm font-bold text-slate-700 mb-2">👤 Siswa</label>
   @if($students->isNotEmpty())
   <select name="student_id" class="w-full rounded-2xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">
    <option value="">Untuk Grup / Semua Siswa</option>
    @foreach($students as $id => $name)
     <option value="{{ $id }}" @selected(old('student_id', $s->student_id) == $id)>{{ $name }}</option>
    @endforeach
   </select>
   @else
   <p class="text-xs text-slate-400">Tidak ada siswa tersedia.</p>
   @endif
  </div>

  {{-- Tipe: Online / Offline --}}
  <div>
   <label class="block text-sm font-bold text-slate-700 mb-2">📡 Tipe Jadwal</label>
   <div class="flex gap-3">
    @foreach(['online' => '💻 Online', 'offline' => '🏫 Offline'] as $val => $label)
    <label class="flex items-center gap-2 px-4 py-3 rounded-2xl border-2 cursor-pointer transition-all
     {{ old('type', $s->type) === $val ? 'border-indigo-400 bg-indigo-50' : 'border-slate-200 hover:border-slate-300' }}">
     <input type="radio" name="type" value="{{ $val }}" {{ old('type', $s->type) === $val ? 'checked' : '' }}
      class="w-4 h-4 text-indigo-600 focus:ring-indigo-500">
     <span class="text-sm font-semibold">{{ $label }}</span>
    </label>
    @endforeach
   </div>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
   {{-- Tanggal --}}
   <div>
    <label class="block text-sm font-bold text-slate-700 mb-1">📅 Tanggal <span class="text-rose-600">*</span></label>
    <input type="date" name="start_date" value="{{ old('start_date', $s->start_time?->format('Y-m-d')) }}" required
     class="w-full rounded-2xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">
   </div>

   {{-- Jam Mulai --}}
   <div>
    <label class="block text-sm font-bold text-slate-700 mb-1">🕐 Jam Mulai <span class="text-rose-600">*</span></label>
    <input type="time" name="start_time_val" value="{{ old('start_time_val', $s->start_time?->format('H:i')) }}" required
     class="w-full rounded-2xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">
   </div>

   {{-- Jam Selesai --}}
   <div>
    <label class="block text-sm font-bold text-slate-700 mb-1">🕒 Jam Selesai</label>
    <input type="time" name="end_time_val" value="{{ old('end_time_val', $s->end_time?->format('H:i')) }}"
     class="w-full rounded-2xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">
   </div>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
   {{-- Tarif per Jam --}}
   <div>
    <label class="block text-sm font-bold text-slate-700 mb-1">💰 Tarif per Jam (Rp)</label>
    <input type="number" name="hourly_rate" min="0" step="1000" value="{{ old('hourly_rate', $s->hourly_rate) }}" placeholder="80000"
     class="w-full rounded-2xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-400">
    @if($s->duration > 0 && $s->hourly_rate > 0)
    <p class="text-[11px] text-emerald-600 mt-1 font-bold">Total: Rp {{ number_format($s->total_fee, 0, ',', '.') }} ({{ $s->duration }} jam × Rp {{ number_format($s->hourly_rate, 0, ',', '.') }})</p>
    @endif
   </div>

   {{-- Lokasi --}}
   <div>
    <label class="block text-sm font-bold text-slate-700 mb-1">📍 Lokasi / Tautan</label>
    <input type="text" name="location" value="{{ old('location', $s->location) }}" placeholder="Ruang A / Link Zoom"
     class="w-full rounded-2xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">
   </div>
  </div>

  {{-- Catatan --}}
  <div>
   <label class="block text-sm font-bold text-slate-700 mb-1">📝 Catatan</label>
   <textarea name="note" rows="3" placeholder="Tambahan info..."
    class="w-full rounded-2xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400 resize-y">{{ old('note', $s->note) }}</textarea>
  </div>

  <button type="submit" class="w-full px-6 py-3 rounded-2xl text-white font-bold shadow-md hover:shadow-lg transition-all"
   style="background:linear-gradient(135deg,#6366F1,#8B5CF6)">💾 Update Jadwal</button>
 </form>
</div>
@endsection
