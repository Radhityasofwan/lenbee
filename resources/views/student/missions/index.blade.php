@extends('layouts.app')
@section('title', 'Syarat Kenaikan & Misi Saya')

@section('content')
<div class="space-y-8">

 <div class="card-gamify overflow-hidden"
 variant="cool" density="soft" position="top-left" layout="split"
 title="Syarat Kenaikan & Misi Saya"
 subtitle="Selesaikan misi berikut sesuai ketentuan kelas."
 class="rounded-3xl" />

 @forelse ($grouped as $level => $items)
 <div class="card-soft" variant="default" density="soft" position="top-right" class="rounded-3xl">
 <div class="flex items-center justify-between mb-3">
 <h2 class="text-sm font-semibold text-slate-800 ">
  {{ $level === 'umum' ? 'Misi Umum' : 'Syarat Kenaikan: ' . ucfirst($level) }}
 </h2>
 </div>

 <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
 @foreach ($items as $c)
  <div class="rounded-2xl bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 p-4 flex flex-col gap-3">
  <div class="flex items-start justify-between gap-3">
  <div>
  <div class="text-sm font-semibold text-slate-900 ">{{ $c->name }}</div>
  <p class="text-xs text-slate-600 mt-0.5">{{ $c->scope_text }}</p>
  </div>
  @if ($c->completed)
  <span class="inline-flex items-center text-xs px-2 py-1 rounded-full bg-emerald-100 text-emerald-700 px-3 py-1 text-xs font-bold500/15 ">
   Selesai
  </span>
  @else
  <span class="inline-flex items-center text-xs px-2 py-1 rounded-full bg-amber-100 text-amber-700 px-3 py-1 text-xs font-bold500/15 ">
   Berjalan
  </span>
  @endif
  </div>

  @if($c->desc)
  <p class="text-sm text-slate-700/90 /90">{{ $c->desc }}</p>
  @endif

  @if($c->rewards->isNotEmpty())
  <div class="text-[11px] text-slate-600 ">
  Hadiah: {{ $c->rewards->implode(', ') }}
  </div>
  @endif

  <div class="flex items-center gap-3 mt-auto">
  <a href="{{ route('student.missions.show', $c->id) }}"
   class="inline-flex items-center justify-center px-4 py-1.5 rounded-2xl bg-brand-600 text-white text-sm font-semibold hover:bg-brand-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
  Lihat Detail
  </a>
  </div>
  </div>
 @endforeach
 </div>
 </div>
 @empty
 <div class="card-soft" variant="default" density="soft" position="top-right" class="rounded-3xl">
 <p class="text-sm text-slate-600 ">Belum ada misi untuk ditampilkan.</p>
 </div>
 @endforelse
</div>
@endsection
