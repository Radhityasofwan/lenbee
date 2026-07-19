{{-- resources/views/parent/children/progress.blade.php --}}
@extends('layouts.app')

@section('title', 'Progress - '.$student->name)

@section('content')
<div class="space-y-6">

 <x-section.conic variant="cool" density="soft" position="top-left" class="p-5 sm:p-6">
 <div class="flex items-start justify-between gap-4">
  <div>
  <h1 class="text-2xl font-semibold tracking-tight text-slate-900 ">
   Progress: {{ $student->name }}
  </h1>
  <p class="mt-1 text-sm text-slate-600 ">Rangkuman skor per program.</p>
  </div>
  <div class="flex gap-2">
  @if (Route::has('parent.children.show'))
  <a href="{{ route('parent.children.show', $student) }}"
   class="inline-flex items-center gap-2 rounded-full px-4 py-2.5 text-sm bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] hover:bg-slate-100 transition-colors ">
   Ringkasan
  </a>
  @endif
  </div>
 </div>
 </x-section.conic>

 <div class="glass bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] rounded-2xl p-0 overflow-hidden">
 <div class="overflow-x-auto">
  <table class="table-clean w-full text-sm">
  <thead class="bg-white/60 text-slate-600 ">
   <tr>
   <th class="px-4 py-3 text-left">Program</th>
   <th class="px-4 py-3 text-left">Rata-rata Skor</th>
   <th class="px-4 py-3 text-left">Percobaan</th>
   </tr>
  </thead>
  <tbody class="divide-y divide-slate-200/70 bg-white/40 ">
   @forelse ($stats as $row)
   <tr class="hover:bg-slate-100 transition-colors transition-colors">
   <td class="px-4 py-3">{{ $row->program_id ?? '-' }}</td>
   <td class="px-4 py-3">{{ number_format($row->avg_score, 1) }}</td>
   <td class="px-4 py-3">{{ $row->attempts }}</td>
   </tr>
   @empty
   <tr>
   <td colspan="3" class="px-4 py-8 text-center text-slate-500 ">
    Belum ada data nilai.
   </td>
   </tr>
   @endforelse
  </tbody>
  </table>
 </div>
 </div>
</div>
@endsection
