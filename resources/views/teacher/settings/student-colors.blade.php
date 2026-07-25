{{-- Teacher: Student Color Identity Settings --}}
@extends('layouts.app')
@section('title', 'Warna Identitas Siswa')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

 {{-- Header --}}
 <div class="flex items-center justify-between">
  <div>
   <h1 class="text-2xl font-extrabold text-slate-800">🎨 Warna Identitas Siswa</h1>
   <p class="text-sm text-slate-500 mt-1">Atur warna penanda tiap siswa di halaman jadwal. Pilih warna apa saja.</p>
  </div>
  <a href="{{ route('teacher.schedules.index') }}" class="btn btn-secondary btn-sm">← Jadwal</a>
 </div>

 @if(session('success'))
 <div class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-green-50 border border-green-200 text-green-800 text-sm font-semibold">
  <svg class="w-5 h-5 text-green-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
  {{ session('success') }}
 </div>
 @endif

 @if($students->isEmpty())
 <div class="text-center py-16 bg-white rounded-3xl ring-1 ring-slate-900/8">
  <svg class="w-14 h-14 mx-auto text-slate-300 mb-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
  <p class="font-bold text-slate-500">Belum ada siswa</p>
  <p class="text-sm text-slate-400 mt-1">Buat jadwal dengan siswa terlebih dahulu.</p>
 </div>
 @else

 <form method="POST" action="{{ route('teacher.settings.student-colors.update') }}">
  @csrf @method('PUT')

  <div class="bg-white rounded-3xl ring-1 ring-slate-900/8 divide-y divide-slate-100 overflow-hidden">

   @foreach($students as $student)
   @php
    $saved = $savedColors[$student->id] ?? '#3B82F6';
    $initials = collect(explode(' ', $student->name))->map(fn($w) => strtoupper($w[0] ?? ''))->take(2)->join('');
   @endphp

   <div class="flex items-center gap-4 px-5 py-4"
        x-data="{ color: '{{ $saved }}' }">

    {{-- Avatar with live color ring --}}
    <div class="shrink-0 w-11 h-11 rounded-2xl flex items-center justify-center text-sm font-extrabold text-white transition-all"
         :style="`background-color: ${color}`">
     {{ $initials }}
    </div>

    {{-- Name + email --}}
    <div class="flex-1 min-w-0">
     <p class="font-bold text-slate-800 truncate text-sm">{{ $student->name }}</p>
     <p class="text-xs text-slate-400 truncate">{{ $student->email }}</p>
    </div>

    {{-- Live preview strip --}}
    <div class="hidden sm:flex items-center gap-1.5 shrink-0">
     <div class="w-1.5 h-10 rounded-full transition-all" :style="`background-color: ${color}`"></div>
     <div class="w-24 h-10 rounded-xl transition-all flex items-center px-2.5"
          :style="`background-color: ${color}15`">
      <span class="text-[10px] font-bold truncate" :style="`color: ${color}`">{{ Str::words($student->name, 1, '') }}</span>
     </div>
    </div>

    {{-- Color input area --}}
    <div class="flex items-center gap-2 shrink-0">
     {{-- Native color wheel --}}
     <label class="relative cursor-pointer group">
      <input type="color"
             name="colors[{{ $student->id }}]"
             x-model="color"
             value="{{ $saved }}"
             class="sr-only"
             id="color-{{ $student->id }}">
      <span class="flex items-center justify-center w-10 h-10 rounded-2xl border-2 border-slate-200 group-hover:border-slate-300 transition-all shadow-sm cursor-pointer overflow-hidden"
            :style="`background-color: ${color}`"
            @click="$el.previousElementSibling.click()">
       <svg class="w-4 h-4 text-white drop-shadow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 2a10 10 0 1 0 10 10 1 1 0 0 0-1-1h-1a2 2 0 0 1-2-2V7a2 2 0 0 0-2-2H7"/>
        <circle cx="7" cy="12" r="1" fill="currentColor"/>
        <circle cx="10" cy="8" r="1" fill="currentColor"/>
        <circle cx="14" cy="8" r="1" fill="currentColor"/>
       </svg>
      </span>
     </label>

     {{-- Hex text input --}}
     <input type="text"
            x-model="color"
            @input.debounce.300ms="if(/^#[0-9A-Fa-f]{6}$/.test($event.target.value)) color = $event.target.value.toUpperCase()"
            @blur="if(!/^#[0-9A-Fa-f]{6}$/.test(color)) color = '{{ $saved }}'"
            maxlength="7"
            placeholder="#3B82F6"
            class="w-24 rounded-xl border-2 border-slate-200 px-2 py-2 text-xs font-mono font-bold text-slate-700 focus:outline-none focus:border-slate-400 transition uppercase text-center">
    </div>

   </div>
   @endforeach

  </div>

  {{-- Save button --}}
  <div class="mt-4 flex justify-end">
   <button type="submit" class="btn btn-primary">
    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
    Simpan Semua Warna
   </button>
  </div>

 </form>
 @endif

</div>
@endsection
