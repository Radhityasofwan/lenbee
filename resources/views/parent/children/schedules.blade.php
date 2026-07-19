{{-- resources/views/parent/children/schedules.blade.php --}}
@extends('layouts.app')

@section('title', 'Schedules - '.$student->name)

@section('content')
<div class="space-y-6">

 <x-section.conic variant="cool" density="soft" position="top-left" class="p-5 sm:p-6">
 <div class="flex items-start justify-between gap-4">
  <div>
  <h1 class="text-2xl font-semibold tracking-tight text-slate-900 ">
   Jadwal: {{ $student->name }}
  </h1>
  <p class="mt-1 text-sm text-slate-600 ">
   Lihat jadwal mendatang dan riwayat yang telah lewat.
  </p>
  </div>
  @if (Route::has('parent.children.show'))
  <a href="{{ route('parent.children.show', $student) }}"
  class="inline-flex items-center gap-2 rounded-full px-4 py-2.5 text-sm bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] hover:bg-slate-100 transition-colors ">
  Ringkasan
  </a>
  @endif
 </div>
 </x-section.conic>

 <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
 <x-section.conic variant="default" density="soft" position="top-right">
  <h2 class="font-semibold mb-3 text-slate-800 ">Mendatang</h2>
  <ul class="space-y-2 text-sm">
  @forelse($upcoming as $s)
   <li class="glass bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] rounded-2xl px-3 py-2">
   <div class="font-semibold text-slate-800 ">{{ $s->title ?? 'Schedule' }}</div>
   <div class="text-slate-500 text-xs">
    {{ \Illuminate\Support\Carbon::parse($s->start_time)->format('d M Y H:i') }}
   </div>
   </li>
  @empty
   <li class="text-slate-500 ">Tidak ada jadwal mendatang.</li>
  @endforelse
  </ul>
  <div class="mt-3">{{ $upcoming->withQueryString()->links('pagination::simple-tailwind') }}</div>
 </x-section.conic>

 <x-section.conic variant="warm" density="soft" position="bottom-left">
  <h2 class="font-semibold mb-3 text-slate-800 ">Riwayat</h2>
  <ul class="space-y-2 text-sm">
  @forelse($past as $s)
   <li class="glass bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] rounded-2xl px-3 py-2">
   <div class="font-semibold text-slate-800 ">{{ $s->title ?? 'Schedule' }}</div>
   <div class="text-slate-500 text-xs">
    {{ \Illuminate\Support\Carbon::parse($s->start_time)->format('d M Y H:i') }}
   </div>
   </li>
  @empty
   <li class="text-slate-500 ">Belum ada histori jadwal.</li>
  @endforelse
  </ul>
  <div class="mt-3">{{ $past->withQueryString()->links('pagination::simple-tailwind') }}</div>
 </x-section.conic>
 </div>
</div>
@endsection
