{{-- resources/views/teacher/students/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Daftar Siswa')

@section('content')
@php
 $q = trim(request('q', ''));
 $students = $students ?? collect();
 $total = method_exists($students, 'total') ? $students->total() : count($students);
 $hasFilter = ($q !== '');
@endphp

{{-- ==================== HEADER ==================== --}}
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
 <h1 class="text-2xl font-extrabold text-slate-800">👤 Daftar Siswa</h1>
 @if (Route::has('teacher.students.create'))
 <a href="{{ route('teacher.students.create') }}"
  class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl text-white font-bold shadow-md hover:shadow-lg transition-all text-sm"
  style="background:linear-gradient(135deg,#FBBF24,#F59E0B)">
  <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M11 11V5h2v6h6v2h-6v6h-2v-6H5v-2h6Z"/></svg>
  Siswa Baru
 </a>
 @endif
</div>

{{-- ==================== STATS + FILTER ROW ==================== --}}
<div class="flex flex-wrap items-center gap-3 mb-5">
 <div class="flex items-center gap-3 px-4 py-2 rounded-2xl bg-white border-2 border-[#f0ece6] shadow-sm">
  <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total</span>
  <span class="text-lg font-extrabold text-slate-800">{{ number_format($total) }}</span>
  <span class="text-xs text-slate-400">siswa</span>
 </div>

 <form method="get" class="flex-1 min-w-[200px]">
  <div class="relative">
   <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M15.5 14h-.79l-.28-.27a6.471 6.471 0 0 0 1.57-4.23C16 6.01 13.99 4 11.5 4S7 6.01 7 9.5 9.01 15 11.5 15c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l4.25 4.25L19.75 18 15.5 14Z"/></svg>
   </span>
   <input name="q" value="{{ $q }}" placeholder="Cari nama siswa..."
    class="pl-10 pr-4 py-2.5 w-full rounded-2xl border-2 border-[#f0ece6] bg-white text-sm font-semibold outline-none focus:border-amber-300 text-slate-700">
  </div>
 </form>

 @if($hasFilter)
 <a href="{{ route('teacher.students.index') }}"
  class="inline-flex items-center px-4 py-2.5 rounded-2xl bg-white border-2 border-[#f0ece6] text-sm font-bold text-slate-500 hover:bg-slate-50 transition-colors">
  ✕ Hapus Filter
 </a>
 @endif
</div>

{{-- ==================== STUDENT LIST (unified) ==================== --}}
@if($students->isEmpty())
 <div class="text-center py-16 bg-white rounded-3xl border-2 border-[#f0ece6]">
  <p class="text-slate-400 font-semibold">Tidak ada data siswa ditemukan.</p>
  @if(Route::has('teacher.students.create'))
  <a href="{{ route('teacher.students.create') }}" class="text-amber-500 font-bold text-sm mt-2 inline-block">+ Tambah siswa baru</a>
  @endif
 </div>
@else
 <div class="bg-white rounded-3xl border-2 border-[#f0ece6] shadow-sm overflow-hidden">
  <table class="w-full text-sm">
   <thead class="bg-slate-50/80">
    <tr class="text-left text-xs uppercase tracking-wide text-slate-500">
     <th class="p-4 font-bold">Nama</th>
     <th class="p-4 font-bold hidden sm:table-cell">Email</th>
     <th class="p-4 font-bold hidden md:table-cell">WhatsApp</th>
     <th class="p-4 text-right font-bold">Aksi</th>
    </tr>
   </thead>
   <tbody class="divide-y divide-slate-100">
    @foreach($students as $s)
    <tr class="hover:bg-amber-50/40 transition-colors">
     <td class="p-4">
      <div class="font-bold text-slate-800">{{ $s->name }}</div>
      <div class="text-xs text-slate-400 sm:hidden">{{ $s->email }}</div>
     </td>
     <td class="p-4 text-slate-600 hidden sm:table-cell">{{ $s->email }}</td>
     <td class="p-4 text-slate-600 hidden md:table-cell">{{ $s->whatsapp ?? '—' }}</td>
     <td class="p-4">
      <div class="flex items-center justify-end gap-2">
       @if(Route::has('teacher.students.show'))
       <a href="{{ route('teacher.students.show', $s->id) }}"
        class="px-3.5 py-2 rounded-2xl bg-amber-50 text-amber-700 text-xs font-bold hover:bg-amber-100 transition-colors">Detail</a>
       @endif
       @if(Route::has('teacher.students.edit'))
       <a href="{{ route('teacher.students.edit', $s->id) }}"
        class="px-3.5 py-2 rounded-2xl bg-slate-50 text-slate-600 text-xs font-bold hover:bg-slate-100 transition-colors">Edit</a>
       @endif
      </div>
     </td>
    </tr>
    @endforeach
   </tbody>
  </table>
 </div>

 @if(method_exists($students, 'hasPages') && $students->hasPages())
 <div class="mt-6">{{ $students->withQueryString()->onEachSide(1)->links() }}</div>
 @endif
@endif
</div>
@endsection
