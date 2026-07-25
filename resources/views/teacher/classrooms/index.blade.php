{{-- resources/views/teacher/classrooms/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Kelas Saya')

@section('content')
@php
 /** @var \Illuminate\Support\Collection $classrooms */
 $classrooms = $classrooms ?? collect();
 $totalClass = $classrooms->count();
 $totalMembers = (int) $classrooms->sum('users_count');
@endphp

<div class="space-y-8">
 {{-- HERO --}}
 <div class="card-gamify overflow-hidden"
 variant="cool"
 density="soft"
 position="top-left"
 layout="split"
 title="Kelas Saya"
 :subtitle="'Kelola kelas yang Anda ampu sebagai wali. Tambah/kelola anggota dengan cepat.'"
 class="rounded-3xl"
 >
 <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 sm:gap-3 text-center">
  <div class="p-1.5 sm:p-0">
  <div class="text-lg sm:text-2xl font-bold text-slate-900 ">{{ number_format($totalClass) }}</div>
  <div class="text-[11px] sm:text-xs text-slate-500 ">Total Kelas</div>
  </div>
  <div class="p-1.5 sm:p-0">
  <div class="text-lg sm:text-2xl font-bold text-slate-900 ">{{ number_format($totalMembers) }}</div>
  <div class="text-[11px] sm:text-xs text-slate-500 ">Total Anggota</div>
  </div>
  <div class="col-span-2 sm:col-span-1 p-1.5 sm:p-0">
  @if (Route::has('teacher.classrooms.create'))
  <a href="{{ route('teacher.classrooms.create') }}"
   class="inline-flex items-center justify-center gap-2 w-full sm:w-auto px-4 py-2.5 rounded-full bg-brand-500 text-white text-sm font-semibold hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
   <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M11 11V5h2v6h6v2h-6v6h-2v-6H5v-2h6Z"/></svg>
   Buat Kelas
  </a>
  @endif
  </div>
 </div>
 </div>

 {{-- LIST --}}
 <div class="card-soft" variant="default" density="soft" position="top-right" class="rounded-3xl">
 @if($classrooms->isEmpty())
  <div class="text-sm text-slate-500 ">
  Belum ada kelas. Klik <span class="font-semibold">Buat Kelas</span> untuk memulai.
  </div>
 @else
  <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 sm:gap-5">
  @foreach ($classrooms as $c)
   <article class="bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 rounded-2xl p-4 sm:p-5 hover:bg-slate-100 transition-colors transition">
   <div class="flex items-start justify-between gap-3">
    <div class="min-w-0">
    <h3 class="font-semibold text-slate-900 truncate" title="{{ $c->name }}">{{ $c->name }}</h3>
    <p class="mt-0.5 text-xs text-slate-500 ">
     {{ number_format($c->users_count ?? ($c->users()->count() ?? 0)) }} anggota • ID #{{ $c->id }}
    </p>
    </div>

    <div class="shrink-0 flex items-center gap-2">
    @if (Route::has('teacher.classrooms.edit'))
    <a href="{{ route('teacher.classrooms.edit', $c) }}"
     class="inline-flex items-center px-4 py-2.5 text-xs font-semibold rounded-full bg-brand-600 text-white hover:bg-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-400">
     Kelola
    </a>
    @endif

    @if (Route::has('teacher.classrooms.manage-members'))
    <a href="{{ route('teacher.classrooms.manage-members', $c) }}"
     class="inline-flex items-center px-4 py-2.5 text-xs font-semibold rounded-full bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 hover:bg-slate-100 transition-colors ">
     Anggota
    </a>
    @endif
    </div>
   </div>

   @if (Route::has('teacher.classrooms.destroy'))
   <div class="mt-3">
    <form method="post" action="{{ route('teacher.classrooms.destroy', $c) }}"
     onsubmit="return confirm('Hapus kelas “{{ $c->name }}”? Tindakan ini tidak dapat dibatalkan.')">
    @csrf @method('DELETE')
    <button type="submit"
     class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg bg-[#B08050] text-white text-xs font-semibold hover:bg-[#C49A72] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#C49A72]">
     Hapus
    </button>
    </form>
   </div>
   @endif
   </article>
  @endforeach
  </div>
 @endif
 </div>
</div>
@endsection
