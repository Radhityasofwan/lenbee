@extends('layouts.app')

@section('title', 'Kelola Audiens — ' . ($assignment->title ?? 'Tugas'))

@section('hero')
@php
 $ctx = request()->only(['classroom_id','student_id','program_id']);
@endphp
<div class="card-gamify overflow-hidden"
 variant="cool"
 density="soft"
 position="top-left"
 layout="split"
 title="Kelola Audiens"
 subtitle="Tugas: {{ $assignment->title }}"
 class="rounded-3xl"
>
 <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-center">
 <div>
  <div class="text-[11px] text-slate-600 ">Program</div>
  <div class="mt-0.5 font-bold text-slate-900 ">
  {{ $assignment->program->title ?? $assignment->program->name ?? '—' }}
  </div>
 </div>
 <div>
  <div class="text-[11px] text-slate-600 ">Tenggat</div>
  <div class="mt-0.5 font-bold text-slate-900 ">
  {{ $assignment->due_date ? \Illuminate\Support\Carbon::parse($assignment->due_date)->format('d M Y, H:i') : '—' }}
  </div>
 </div>
 <div class="col-span-2 flex items-center justify-center gap-2">
  @if (Route::has('teacher.assignments.submissions'))
  <a href="{{ route('teacher.assignments.submissions', array_merge(['assignment'=>$assignment->id], $ctx)) }}"
  class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 hover:bg-slate-100 transition-colors ">
  <x-icon name="arrow-left" class="w-5 h-5" />
  Kembali ke Submissions
  </a>
  @endif
 </div>
 </div>
</div>
@endsection

@section('content')
@php
 $map = $studentsMap instanceof \Illuminate\Support\Collection ? $studentsMap : collect($studentsMap);
 $pre = collect($assignedStudentIds ?? [])->map(fn($v)=>(string)$v);
@endphp

<div class="space-y-6">
 @if (session('success'))
 <div class="bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-emerald-600/20400/20 rounded-2xl px-4 py-3 text-sm text-emerald-700 ">
  {{ session('success') }}
 </div>
 @endif

 <div class="card-soft" variant="default" density="soft" position="top-right" class="!p-0">
 <form method="post" action="{{ route('teacher.assignments.audience.update', $assignment->id) }}" class="p-4 sm:p-6 space-y-4">
  @csrf

  <div class="flex items-center justify-between">
  <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs text-white bg-gradient-mint">
   <x-icon name="users" class="w-4 h-4 text-white" />
   Pilih Siswa
  </div>
  <div class="flex items-center gap-2">
   <button type="button" id="sel-all"
   class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg text-xs font-semibold text-emerald-900 bg-emerald-100500/20">
   Pilih Semua
   </button>
   <button type="button" id="sel-none"
   class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg text-xs font-semibold text-rose-900100 bg-rose-100500/20">
   Hapus Semua
   </button>
  </div>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-72 overflow-y-auto p-2 rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ">
  @forelse($map as $id => $name)
   <label class="flex items-center gap-2 text-sm text-slate-700 hover:bg-slate-50 rounded-lg px-2 py-1 transition">
   <input type="checkbox" name="students[]" value="{{ $id }}"
    @checked($pre->contains((string)$id))
    class="rounded border-slate-300 text-brand-600 focus:ring-brand-500800600">
   <span class="truncate">{{ $name }}</span>
   </label>
  @empty
   <div class="text-sm text-slate-500 ">(Tidak ada siswa terdata untuk program ini)</div>
  @endforelse
  </div>

  <p class="text-[11px] sm:text-xs text-slate-500 ">
  Kosongkan semua untuk menugaskan ke <strong>semua siswa</strong> pada program ini (jika logika aplikasi mendukung).
  </p>

  <div class="pt-2 flex justify-end">
  <button class="inline-flex items-center justify-center px-5 py-2.5 rounded-2xl bg-brand-600 text-white font-semibold shadow-[0_2px_12px_rgba(0,0,0,.04)] hover:bg-brand-500">
   Simpan Audiens
  </button>
  </div>
 </form>
 </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('app:page-load', () => {
 const allBtn = document.getElementById('sel-all');
 const noneBtn = document.getElementById('sel-none');
 const boxes = () => document.querySelectorAll('input[name="students[]"]');
 if (allBtn) allBtn.addEventListener('click', () => boxes().forEach(cb => cb.checked = true));
 if (noneBtn) noneBtn.addEventListener('click', () => boxes().forEach(cb => cb.checked = false));
});
</script>
@endpush
