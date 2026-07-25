{{-- resources/views/teacher/programs/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Program')

@section('content')
@php
 $title = old('title', $program->title ?? '');
 $description = old('description', $program->description ?? '');
 $isActiveOld = (int) old('is_active', isset($program->is_active) ? (int) $program->is_active : 1);

 $classroomId = (int) old('classroom_id', (int) ($program->classroom_id ?? request()->query('classroom_id', 0)));
 $levelOld = old('level', $program->level ?? '');
 $levels = $levels ?? ['basic' => 'Basic', 'intermediate' => 'Intermediate', 'advance' => 'Advance'];

 $createdAt = optional($program->created_at)->format('d M Y') ?? '—';
 $updatedAt = optional($program->updated_at)->format('d M Y') ?? '—';

 // konteks filter untuk kembali/submit
 $ctx = request()->only(['classroom_id','student_id','program_id']);
@endphp

<div class="space-y-8">

 {{-- ==================== HERO COLORFUL ==================== --}}
 <div class="card-gamify overflow-hidden"
 variant="cool"
 density="soft"
 position="top-left"
 layout="split"
 :title="'Edit Program'"
 :subtitle="'Perbarui detail program: ' . ($program->title ?? '—')"
 class="rounded-3xl"
 >
 <div class="grid grid-cols-3 gap-3 text-center">
  <div>
  <div class="text-xl sm:text-2xl font-bold text-slate-900 ">
   {{ $isActiveOld === 1 ? 'Aktif' : 'Tidak Aktif' }}
  </div>
  <div class="text-xs text-slate-500 ">Status</div>
  </div>
  <div>
  <div class="text-xl sm:text-2xl font-bold text-slate-900 ">{{ $createdAt }}</div>
  <div class="text-xs text-slate-500 ">Dibuat</div>
  </div>
  <div>
  <div class="text-xl sm:text-2xl font-bold text-slate-900 ">{{ $updatedAt }}</div>
  <div class="text-xs text-slate-500 ">Diperbarui</div>
  </div>
 </div>

 @section('actions')
  @if (Route::has('teacher.programs.index'))
  <a href="{{ route('teacher.programs.index', $ctx) }}"
   class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] hover:bg-slate-100 transition-colors transition">
   Kembali ke Daftar
  </a>
  @endif
 @endsection
 </div>

 {{-- ==================== FORM ==================== --}}
 <div class="card-soft" variant="default" density="soft" position="top-right">
 <div class="max-w-2xl">
  {{-- Validasi global --}}
  @if ($errors->any())
  <div class="mb-4 rounded-2xl ring-1 ring-[#D4C4B0] bg-[#F5EEE5]500/10500/40 p-3 text-sm text-[#C49A72]">
   <ul class="list-disc pl-5 space-y-1">
   @foreach ($errors->all() as $e)
    <li>{{ $e }}</li>
   @endforeach
   </ul>
  </div>
  @endif

  <form method="POST" action="{{ route('teacher.programs.update', array_merge($ctx, ['program' => $program->id])) }}" class="space-y-5">
  @csrf
  @method('PUT')

  {{-- Kelas (opsional) --}}
  <div>
   <label for="classroom_id" class="block text-xs font-semibold text-slate-500 mb-1">Kelas</label>
   <select
   id="classroom_id"
   name="classroom_id"
   class="w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] 
    focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2 text-sm
    text-slate-700 "
   >
   <option value="">— Pilih Kelas —</option>
   @foreach($classrooms as $id => $name)
    <option value="{{ $id }}" @selected($classroomId == (int) $id)>{{ $name }}</option>
   @endforeach
   </select>
   @error('classroom_id')
   <p class="mt-1 text-sm text-[#C49A72]400">{{ $message }}</p>
   @enderror
  </div>

  {{-- Nama Program --}}
  <div>
   <label for="title" class="block text-xs font-semibold text-slate-500 mb-1">Nama Program <span class="text-[#C49A72]">*</span></label>
   <input
   id="title"
   name="title"
   type="text"
   value="{{ $title }}"
   required
   class="w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] 
    focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2
    text-slate-700 placeholder-slate-400500"
   placeholder="Contoh: Matematika Dasar"
   />
   @error('title')
   <p class="mt-1 text-sm text-[#C49A72]400">{{ $message }}</p>
   @enderror
  </div>

  {{-- Level Program (opsional) --}}
  <div>
   <label for="level" class="block text-xs font-semibold text-slate-500 mb-1">Level</label>
   <select
   id="level"
   name="level"
   class="w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] 
    focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2 text-sm
    text-slate-700 "
   >
   <option value="">— Pilih Level —</option>
   @foreach($levels as $key => $label)
    <option value="{{ $key }}" @selected($levelOld === $key)>{{ $label }}</option>
   @endforeach
   </select>
   @error('level')
   <p class="mt-1 text-sm text-[#C49A72]400">{{ $message }}</p>
   @enderror
  </div>

  {{-- Deskripsi --}}
  <div>
   <label for="description" class="block text-xs font-semibold text-slate-500 mb-1">Deskripsi</label>
   <textarea
   id="description"
   name="description"
   rows="4"
   class="w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] 
    focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2
    text-slate-700 "
   >{{ $description }}</textarea>
   @error('description')
   <p class="mt-1 text-sm text-[#C49A72]400">{{ $message }}</p>
   @enderror
  </div>

  {{-- Status Aktif --}}
  <div>
   <label for="is_active" class="block text-xs font-semibold text-slate-500 mb-1">Status</label>
   <select
   id="is_active"
   name="is_active"
   class="w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] 
    focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2 text-sm
    text-slate-700 "
   >
   <option value="1" @selected($isActiveOld === 1)>Aktif</option>
   <option value="0" @selected($isActiveOld === 0)>Tidak Aktif</option>
   </select>
  </div>

  {{-- Tombol Aksi --}}
  <div class="flex flex-wrap gap-3 pt-2">
   <button
   type="submit"
   class="inline-flex items-center justify-center px-5 py-2 rounded-2xl
    bg-brand-500 text-white font-semibold text-sm
    hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400
    transition"
   >
   Update Program
   </button>

   @if (Route::has('teacher.programs.index'))
   <a href="{{ route('teacher.programs.index', $ctx) }}"
    class="inline-flex items-center justify-center px-5 py-2 rounded-2xl
     bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] 
     text-sm font-semibold hover:bg-slate-100 transition-colors 
     focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
    Kembali
   </a>
   @endif
  </div>
  </form>
 </div>
 </div>
</div>
@endsection
