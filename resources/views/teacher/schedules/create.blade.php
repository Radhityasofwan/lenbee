{{-- Create Schedule — Simple & Practical --}}
@extends('layouts.app')

@section('title', 'Buat Jadwal Baru')

@section('content')
@php $students = $students ?? []; @endphp

<div class="max-w-xl mx-auto space-y-6">

 <div class="flex items-center justify-between">
  <div>
   <h1 class="text-2xl font-extrabold text-slate-800">📅 Buat Jadwal Baru</h1>
   <p class="text-sm text-slate-500 mt-1">Pilih siswa, tentukan waktu & tarif. Judul dibuat otomatis.</p>
  </div>
  <a href="{{ route('teacher.schedules.index') }}" class="px-4 py-2.5 rounded-2xl bg-white border-2 border-[#f0ece6] text-sm font-bold hover:bg-slate-50">← Kembali</a>
 </div>

 <form method="POST" action="{{ route('teacher.schedules.store') }}" class="bg-white rounded-3xl ring-1 ring-slate-900/10 p-6 space-y-5">
  @csrf

  {{-- Siswa --}}
  <div>
   <div class="flex items-center justify-between mb-2">
    <label class="text-sm font-bold text-slate-700">👤 Pilih Siswa</label>
    @if($students->isNotEmpty())
    <div class="flex gap-2">
     <button type="button" id="select-all" class="text-[11px] font-bold text-emerald-600 hover:text-emerald-800">Pilih Semua</button>
     <button type="button" id="deselect-all" class="text-[11px] font-bold text-rose-500 hover:text-rose-700">Hapus Semua</button>
    </div>
    @endif
   </div>
   @if($students->isNotEmpty())
   <div class="grid grid-cols-2 sm:grid-cols-3 gap-1.5 max-h-48 overflow-y-auto p-2 rounded-2xl border-2 border-[#f0ece6]">
    @foreach($students as $id => $name)
    <label class="flex items-center gap-2 text-sm text-slate-700 hover:bg-slate-50 rounded-lg px-2 py-1 cursor-pointer transition">
     <input type="checkbox" name="students[]" value="{{ $id }}"
      @checked(in_array((string)$id, old('students', [])))
      class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
     <span class="truncate text-xs">{{ $name }}</span>
    </label>
    @endforeach
   </div>
   @else
   <p class="text-xs text-slate-400 py-4 text-center bg-slate-50 rounded-2xl">Tidak ada siswa. Tambahkan siswa terlebih dahulu.</p>
   @endif
   <p class="text-[11px] text-slate-400 mt-1">Centang = satu jadwal per siswa. Judul dibuat otomatis: "Sesi: [Nama] — [Tanggal]".</p>
  </div>

  {{-- Tipe Jadwal --}}
  <div>
   <label class="block text-sm font-bold text-slate-700 mb-2">📡 Tipe Jadwal</label>
   <div class="flex gap-3">
    @foreach(['online' => '💻 Online', 'offline' => '🏫 Offline'] as $val => $label)
    <label class="flex items-center gap-2 px-4 py-3 rounded-2xl border-2 cursor-pointer transition-all
     {{ old('type', 'online') === $val ? 'border-indigo-400 bg-indigo-50' : 'border-slate-200 hover:border-slate-300' }}">
     <input type="radio" name="type" value="{{ $val }}" {{ old('type', 'online') === $val ? 'checked' : '' }}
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
    <input type="date" name="start_date" value="{{ old('start_date') }}" required
     class="w-full rounded-2xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">
   </div>

   {{-- Jam Mulai --}}
   <div>
    <label class="block text-sm font-bold text-slate-700 mb-1">🕐 Jam Mulai <span class="text-rose-600">*</span></label>
    <input type="time" name="start_time_val" value="{{ old('start_time_val') }}" required
     class="w-full rounded-2xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">
   </div>

   {{-- Jam Selesai --}}
   <div>
    <label class="block text-sm font-bold text-slate-700 mb-1">🕒 Jam Selesai</label>
    <input type="time" name="end_time_val" value="{{ old('end_time_val') }}"
     class="w-full rounded-2xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">
   </div>
  </div>

   {{-- Tarif per Jam --}}
   <div>
    <label class="block text-sm font-bold text-slate-700 mb-1">💰 Tarif per Jam (Rp)</label>
    <input type="number" name="hourly_rate" min="0" step="1000" value="{{ old('hourly_rate') }}" placeholder="80000"
     class="w-full rounded-2xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-400">
    <p class="text-[11px] text-slate-400 mt-1">Biaya = durasi × tarif.</p>
   </div>

   {{-- Lokasi --}}
   <div>
    <label class="block text-sm font-bold text-slate-700 mb-1">📍 Lokasi / Tautan</label>
    <input type="text" name="location" value="{{ old('location') }}" placeholder="Ruang A / Link Zoom"
     class="w-full rounded-2xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">
   </div>
  </div>

  {{-- Catatan --}}
  <div>
   <label class="block text-sm font-bold text-slate-700 mb-1">📝 Catatan (Opsional)</label>
   <textarea name="note" rows="3" placeholder="Tambahan info..."
    class="w-full rounded-2xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400 resize-y">{{ old('note') }}</textarea>
  </div>

  <button type="submit" class="w-full px-6 py-3 rounded-2xl text-white font-bold shadow-md hover:shadow-lg transition-all"
   style="background:linear-gradient(135deg,#6366F1,#8B5CF6)">📅 Buat Jadwal</button>
 </form>
</div>
@endsection

@push('scripts')
<script>
(function() {
 var all = document.getElementById('select-all'), none = document.getElementById('deselect-all');
 var boxes = function() { return document.querySelectorAll('input[name="students[]"]'); };
 if(all) all.addEventListener('click', function(){ boxes().forEach(function(c){c.checked=true}); });
 if(none) none.addEventListener('click', function(){ boxes().forEach(function(c){c.checked=false}); });
})();
</script>
@endpush
