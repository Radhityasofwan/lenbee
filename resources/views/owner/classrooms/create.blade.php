@extends('layouts.app')

@section('title', 'Buat Kelas (Owner)')

@section('content')
@php
 $teachers = $teachers ?? collect();
@endphp

<div class="space-y-8">
 <x-hero.conic
 variant="cool"
 density="soft"
 position="top-left"
 layout="split"
 title="Buat Kelas Baru"
 subtitle="Pilih wali kelas (guru penanggung jawab) dan nama kelas."
 class="rounded-3xl"
 >
 <x-slot:actions>
  @if (Route::has('owner.classrooms.index'))
  <a href="{{ route('owner.classrooms.index') }}"
   class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] text-sm font-semibold hover:bg-slate-100 transition-colors transition">
   Kembali ke Daftar
  </a>
  @endif
 </x-slot:actions>
 </x-hero.conic>

 <x-section.conic variant="default" density="soft" position="top-right">
 <form method="post" action="{{ route('owner.classrooms.store') }}" class="space-y-6">
  @csrf

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <div class="lg:col-span-1 space-y-6">
   {{-- Nama kelas --}}
   <div>
   <label class="block text-sm font-semibold mb-1">Nama Kelas <span class="text-rose-500">*</span></label>
   <input type="text" name="name" required
    value="{{ old('name') }}"
    class="w-full rounded-2xl border-slate-300700 bg-white/80 focus:ring-brand-400 focus:border-brand-400">
   @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
   </div>

   {{-- Dropdown fallback sederhana --}}
   <div x-data="{ t: '{{ old('homeroom_teacher_id') }}' }">
   <label class="block text-sm font-semibold mb-1">Wali Kelas <span class="text-rose-500">*</span></label>
   <select name="homeroom_teacher_id" x-model="t"
    class="w-full rounded-2xl border-slate-300700 bg-white/80 focus:ring-brand-400 focus:border-brand-400">
    <option value="">— Pilih Guru —</option>
    @foreach ($teachers as $u)
    <option value="{{ $u->id }}">{{ $u->name ?? ('User #'.$u->id) }}</option>
    @endforeach
   </select>
   @error('homeroom_teacher_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
   <p class="text-xs text-slate-500 mt-1">Anda juga bisa memilih lewat kartu di samping (otomatis mengisi dropdown ini).</p>
   </div>

   <div class="flex items-center gap-2">
   <button type="submit"
    class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-brand-500 text-white font-semibold hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400">
    Simpan
   </button>
   <a href="{{ route('owner.classrooms.index') }}"
    class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] hover:bg-slate-100 transition-colors ">
    Batal
   </a>
   </div>
  </div>

  {{-- Grid guru dengan avatar (klik untuk memilih) --}}
  <div class="lg:col-span-2">
   <h3 class="font-semibold mb-3">Pilih Wali Kelas</h3>
   @if($teachers->count())
   <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4"
    x-data="{ pick(id){ const sel=document.querySelector('select[name=homeroom_teacher_id]'); sel.value=id; sel.dispatchEvent(new Event('change')) } }">
    @foreach($teachers as $t)
    @php
     $avatarUrl = $t->avatar_url ?? null;
     $initials = collect(explode(' ', trim((string)($t->name ?? ''))))->filter()->map(fn($p)=>mb_substr($p,0,1))->take(2)->implode('');
    @endphp
    <button type="button"
     @click="pick('{{ $t->id }}')"
     class="text-left bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] rounded-2xl p-4 hover:bg-slate-100 transition-colors transition w-full">
     <div class="flex items-center gap-3">
     <div class="h-10 w-10 rounded-full bg-slate-200700 overflow-hidden ring-2 ring-white flex-shrink-0">
      @if($avatarUrl)
      <img src="{{ $avatarUrl }}" alt="{{ $t->name }}" class="h-full w-full object-cover"/>
      @else
      <div class="h-full w-full flex items-center justify-center text-slate-600 text-xs">
       {{ $initials ?: 'T' }}
      </div>
      @endif
     </div>
     <div class="min-w-0">
      <div class="font-semibold truncate">{{ $t->name ?? ('User #'.$t->id) }}</div>
      <div class="text-xs text-slate-500 ">ID: {{ $t->id }}</div>
     </div>
     </div>
    </button>
    @endforeach
   </div>
   @else
   <p class="text-sm text-slate-500 ">Belum ada guru di tenant ini.</p>
   @endif
  </div>
  </div>
 </form>
 </x-section.conic>
</div>
@endsection
