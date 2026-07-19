{{-- resources/views/student/progress/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Progres Siswa')

@section('content')
@php
 // Normalisasi & guard nilai
 $progressPercent = max(0, min(100, (float)($progressPercent ?? 0)));
 $programsEnrolled = (int)($programsEnrolled ?? 0);
 $assignmentsTotal = (int)($assignmentsTotal ?? 0);
 $assignmentsCompleted = (int)($assignmentsCompleted ?? 0);
 $avgScore  = (float)($avgScore ?? 0);
 $materialsRead = (int)($materialsRead ?? 0);
 $lastActivity  = $lastActivity ?? null;
 $recentScores  = $recentScores ?? [];
 $upcoming  = $upcoming ?? [];

 $fmtAvg  = number_format($avgScore, 2);
 $fmtLastActivity = $lastActivity ? \Carbon\Carbon::parse($lastActivity)->diffForHumans() : '—';
@endphp

<div class="space-y-8">

 {{-- ==================== HERO COLORFUL ==================== --}}
 <div class="card-gamify overflow-hidden"
 variant="cool"
 density="soft"
 position="top-left"
 layout="split"
 title="Progres Belajar"
 subtitle="Ikhtisar progres keseluruhan dan aktivitas terbaru Anda."
 class="rounded-3xl"
 >
 {{-- Ringkasan kecil dalam hero --}}
 <div class="grid grid-cols-4 gap-3 text-center">
  <div>
  <div class="text-xl sm:text-2xl font-bold text-slate-900 ">{{ $progressPercent }}%</div>
  <div class="text-xs text-slate-500 ">Overall</div>
  </div>
  <div>
  <div class="text-xl sm:text-2xl font-bold text-slate-900 ">{{ $assignmentsCompleted }} / {{ $assignmentsTotal }}</div>
  <div class="text-xs text-slate-500 ">Tugas Selesai</div>
  </div>
  <div>
  <div class="text-xl sm:text-2xl font-bold text-slate-900 ">{{ $fmtAvg }}</div>
  <div class="text-xs text-slate-500 ">Rata-rata Nilai</div>
  </div>
  <div>
  <div class="text-xl sm:text-2xl font-bold text-slate-900 ">{{ number_format($materialsRead) }}</div>
  <div class="text-xs text-slate-500 ">Materi Dibaca</div>
  </div>
 </div>

 <x-slot:actions>
  <div class="w-full md:w-[440px]">
  {{-- Progress bar di hero --}}
  <div class="h-3 w-full rounded-full bg-slate-200/70 overflow-hidden ring-1 ring-slate-900/5 ">
   <div
   class="h-full rounded-full bg-brand-500 transition-[width] duration-700 ease-out"
   style="width: {{ $progressPercent }}%"></div>
  </div>
  <div class="mt-2 flex items-center justify-between text-[11px] text-slate-500 ">
   <span>0%</span><span>100%</span>
  </div>
  </div>
 </x-slot:actions>
 </div>

 {{-- ==================== STATS GRID ==================== --}}
 <div class="card-soft" variant="default" density="soft" position="top-right" class="!p-0">
 @php
  $stats = [
  ['label'=>'Program Diikuti','value'=>$programsEnrolled,'icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="m3 7 9-4 9 4-9 4-9-4Zm0 5 9 4 9-4M3 17l9 4 9-4"/>' ],
  ['label'=>'Total Tugas','value'=>$assignmentsTotal,'icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M9 3h6a2 2 0 0 1 2 2v1H7V5a2 2 0 0 1 2-2Zm8 5H7v11a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V8Z"/>' ],
  ['label'=>'Selesai','value'=>$assignmentsCompleted,'icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/>' ],
  ['label'=>'Rata-rata Nilai','value'=>$fmtAvg,'icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M12 13V6m0 0-3 3m3-3 3 3m-9.657.343a8 8 0 1 0 11.314 0M12 13l5 5"/>' ],
  ['label'=>'Materi Dibaca','value'=>$materialsRead,'icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M3 6a2 2 0 0 1 2-2h6v16H5a2 2 0 0 1-2-2V6Zm16-2h-6v16h6a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Z"/>' ],
  ['label'=>'Aktivitas Terakhir','value'=>$fmtLastActivity,'icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M12 8v5l3 2m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>' ],
  ];
 @endphp

 <div class="p-4 sm:p-6">
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
  @foreach ($stats as $s)
   <div class="bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_2px_12px_rgba(0,0,0,.04)] rounded-2xl p-5 h-[128px] flex items-center justify-between">
   <div>
    <p class="text-[13px] text-slate-500 ">{{ $s['label'] }}</p>
    <p class="mt-1 text-2xl font-semibold text-slate-900 ">{{ $s['value'] }}</p>
   </div>
   <div class="p-3 rounded-xl bg-slate-100 text-slate-700 ">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">{!! $s['icon'] !!}</svg>
   </div>
   </div>
  @endforeach
  </div>
 </div>
 </div>

 {{-- ==================== TABLES ==================== --}}
 <section class="grid grid-cols-1 xl:grid-cols-2 gap-6">
 {{-- Nilai Terbaru --}}
 <div class="card-soft" variant="default" density="soft" position="top-right">
  <header class="mb-4 flex items-center justify-between">
  <div>
   <h3 class="font-semibold text-slate-900 ">Nilai Terbaru</h3>
   <p class="text-xs text-slate-500 mt-1">10 penilaian terakhir</p>
  </div>
  </header>

  <div class="overflow-x-auto rounded-2xl ring-1 ring-slate-900/10 ">
  <table class="table-clean bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_3px_16px_rgba(0,0,0,.03)] overflow-hidden w-full text-sm">
   <thead class="bg-slate-50/80 ">
   <tr class="text-left text-slate-600 ">
    <th scope="col" class="py-2.5 px-3">Tugas</th>
    <th scope="col" class="py-2.5 px-3 text-right">Nilai</th>
    <th scope="col" class="py-2.5 px-3 text-right">Dinilai Pada</th>
   </tr>
   </thead>
   <tbody class="divide-y divide-slate-200/70 text-slate-800 ">
   @forelse ($recentScores as $row)
    @php
    $aId = is_array($row) ? ($row['assignment_id'] ?? null) : ($row->assignment_id ?? null);
    $title = is_array($row) ? ($row['title'] ?? null)  : ($row->title ?? null);
    $score = is_array($row) ? ($row['score'] ?? '-')  : ($row->score ?? '-');
    $graded = is_array($row) ? ($row['graded_at'] ?? null) : ($row->graded_at ?? null);
    $isNum = is_numeric($score);
    $badge = $isNum && $score >= 80 ? 'bg-emerald-100 text-emerald-700500/20 '
     : ($isNum && $score >= 60 ? 'bg-amber-100 text-amber-700500/20 '
     : 'bg-rose-100 text-rose-700500/20300');
    $scoreText = $isNum ? number_format((float)$score, 2) : $score;
    $titleText = $title ?: ($aId ? ('#' . $aId) : 'Tugas');
    $statusText = $isNum ? ($score >= 60 ? 'Lulus' : 'Tidak') : '—';
    $gradedHuman = $graded ? \Carbon\Carbon::parse($graded)->format('d M Y, H:i') : '—';
    @endphp
    <tr class="hover:bg-slate-100 transition-colors transition">
    <td class="py-2.5 px-3">
     <div class="font-semibold">{{ $titleText }}</div>
     @if ($title && $aId)
     <div class="text-xs text-slate-500 ">#{{ $aId }}</div>
     @endif
    </td>
    <td class="py-2.5 px-3 text-right">
     <div class="inline-flex flex-col items-end gap-1">
     <span class="inline-flex items-center px-2.5 py-0.5 rounded-full {{ $badge }}">
     {{ $scoreText }}
     </span>
     <span class="text-[11px] text-slate-500 ">{{ $statusText }}</span>
     </div>
    </td>
    <td class="py-2.5 px-3 text-right">{{ $gradedHuman }}</td>
    </tr>
   @empty
    <tr>
    <td colspan="3" class="py-7 text-center text-slate-500 ">Belum ada nilai.</td>
    </tr>
   @endforelse
   </tbody>
  </table>
  </div>
 </div>

 {{-- Jatuh Tempo 7 Hari --}}
 <div class="card-soft" variant="cool" density="soft" position="bottom-left">
  <header class="mb-4">
  <h3 class="font-semibold text-slate-900 ">Jadwal (7 Hari)</h3>
  <p class="text-xs text-slate-500 mt-1">Batas waktu dalam 1 minggu ke depan</p>
  </header>

  <div class="overflow-x-auto rounded-2xl ring-1 ring-slate-900/10 ">
  <table class="table-clean bg-white shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:shadow-[0_10px_30px_rgba(0,0,0,.05)] transition-all duration-250 shadow-[0_3px_16px_rgba(0,0,0,.03)] overflow-hidden w-full text-sm">
   <thead class="bg-slate-50/80 ">
   <tr class="text-left text-slate-600 ">
    <th scope="col" class="py-2.5 px-3">Tugas</th>
    <th scope="col" class="py-2.5 px-3">Judul</th>
    <th scope="col" class="py-2.5 px-3 text-right">Tenggat</th>
   </tr>
   </thead>
   <tbody class="divide-y divide-slate-200/70 text-slate-800 ">
   @forelse ($upcoming as $u)
    @php
    $uId = is_array($u) ? ($u['assignment_id'] ?? '-') : ($u->assignment_id ?? '-');
    $title = is_array($u) ? ($u['title'] ?? '-') : ($u->title ?? '-');
    $deadline = is_array($u) ? ($u['deadline'] ?? null) : ($u->deadline ?? null);
    @endphp
    <tr class="hover:bg-slate-100 transition-colors transition">
    <td class="py-2.5 px-3">#{{ $uId }}</td>
    <td class="py-2.5 px-3">{{ $title }}</td>
    <td class="py-2.5 px-3 text-right">
     @if ($deadline)
     <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-brand-100 text-brand-700500/20300">
      {{ $deadline }}
     </span>
     @else
     —
     @endif
    </td>
    </tr>
   @empty
    <tr>
    <td colspan="3" class="py-7 text-center text-slate-500 ">Tidak ada tenggat yang akan datang.</td>
    </tr>
   @endforelse
   </tbody>
  </table>
  </div>
 </div>
 </section>

</div>
@endsection
