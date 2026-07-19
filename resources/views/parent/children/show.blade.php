{{-- resources/views/parent/children/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Child Overview')

@section('content')
<div class="space-y-8">

 <x-hero.conic
 variant="cool" density="soft" position="top-left" layout="split"
 :title="$student->name"
 :subtitle="$student->email"
 class="rounded-3xl"
 >
 <div class="grid grid-cols-3 gap-3 text-center">
  <div>
  <div class="text-xl sm:text-2xl font-bold text-slate-900 ">
   {{ number_format($metrics['upcoming_count'] ?? 0) }}
  </div>
  <div class="text-xs text-slate-500 ">Jadwal Dekat</div>
  </div>
  <div>
  <div class="text-xl sm:text-2xl font-bold text-slate-900 ">
   {{ number_format($metrics['recent_scores'] ?? 0) }}
  </div>
  <div class="text-xs text-slate-500 ">Nilai Terbaru</div>
  </div>
  <div>
  <div class="text-xl sm:text-2xl font-bold text-slate-900 ">
   {{ number_format($metrics['certificates_cnt'] ?? 0) }}
  </div>
  <div class="text-xs text-slate-500 ">Sertifikat</div>
  </div>
 </div>

 <x-slot:actions>
  <div class="flex flex-wrap gap-2">
  @if (Route::has('parent.children.progress'))
  <a href="{{ route('parent.children.progress', $student) }}"
   class="inline-flex items-center gap-2 rounded-full bg-brand-500 text-white px-4 py-2 text-sm font-semibold hover:bg-brand-600">
   Progress
  </a>
  @endif
  @if (Route::has('parent.children.scores'))
  <a href="{{ route('parent.children.scores', $student) }}"
   class="inline-flex items-center gap-2 rounded-full bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] px-4 py-2 text-sm hover:bg-slate-100 transition-colors ">
   Scores
  </a>
  @endif
  @if (Route::has('parent.children.schedules'))
  <a href="{{ route('parent.children.schedules', $student) }}"
   class="inline-flex items-center gap-2 rounded-full bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] px-4 py-2 text-sm hover:bg-slate-100 transition-colors ">
   Schedules
  </a>
  @endif
  </div>
 </x-slot:actions>
 </x-hero.conic>

 <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
 <x-section.conic variant="default" density="soft" position="top-right">
  <h2 class="text-base md:text-lg font-semibold text-slate-800 mb-3">Jadwal Terdekat</h2>
  <ul class="divide-y divide-slate-200/70 text-sm">
  @forelse($upcomingSchedules as $s)
   <li class="py-2.5">
   <div class="font-semibold text-slate-800 ">{{ $s->title ?? 'Schedule' }}</div>
   <div class="text-slate-500 text-xs">
    {{ \Illuminate\Support\Carbon::parse($s->start_time)->format('d M Y H:i') }}
   </div>
   </li>
  @empty
   <li class="text-slate-500 py-2.5">Tidak ada jadwal mendatang.</li>
  @endforelse
  </ul>
 </x-section.conic>

 <x-section.conic variant="warm" density="soft" position="bottom-left">
  <h2 class="text-base md:text-lg font-semibold text-slate-800 mb-3">Nilai Terbaru</h2>
  <ul class="divide-y divide-slate-200/70 text-sm">
  @forelse($recentScores as $sc)
   <li class="py-2.5">
   <div class="font-semibold text-slate-800 ">Skor: {{ $sc->score ?? '-' }}</div>
   <div class="text-slate-500 text-xs">{{ $sc->created_at?->format('d M Y') }}</div>
   </li>
  @empty
   <li class="text-slate-500 py-2.5">Belum ada nilai.</li>
  @endforelse
  </ul>
 </x-section.conic>
 </div>

 <x-section.conic variant="cool" density="soft" position="center">
 <h2 class="text-base md:text-lg font-semibold text-slate-800 mb-3">Sertifikat Terbaru</h2>
 <ul class="divide-y divide-slate-200/70 text-sm">
  @forelse($recentCertificates as $c)
  <li class="py-2.5">
   <div class="font-semibold text-slate-800 ">Certificate #{{ $c->certificate_number }}</div>
   <div class="text-slate-500 text-xs">
   {{ \Illuminate\Support\Carbon::parse($c->issued_date)->format('d M Y') }}
   </div>
  </li>
  @empty
  <li class="text-slate-500 py-2.5">Belum ada sertifikat.</li>
  @endforelse
 </ul>
 </x-section.conic>
</div>
@endsection
