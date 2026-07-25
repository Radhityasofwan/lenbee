{{-- resources/views/teacher/classrooms/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Buat Kelas Baru')

@section('content')
<div class="space-y-8">
 <div class="card-gamify overflow-hidden"
 variant="cool" density="soft" position="top-left" layout="split"
 title="Buat Kelas Baru"
 subtitle="Isi nama kelas, pilih anggota (opsional), lalu pilih misi dari template dan sesuaikan syaratnya."
 class="rounded-3xl">
 @section('actions')
 @if (Route::has('teacher.classrooms.index'))
  <a href="{{ route('teacher.classrooms.index') }}"
  class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 hover:bg-slate-100 transition-colors transition">
  Kembali ke Kelas
  </a>
 @endif
 @endsection
 </div>

 <div class="card-soft" variant="default" density="soft" position="top-right" class="rounded-3xl max-w-4xl">
 @if ($errors->any())
 <div class="mb-4 rounded-2xl ring-1 ring-[#D4C4B0] bg-[#F5EEE5]500/10500/40 p-3 text-sm text-[#C49A72]">
 <ul class="list-disc pl-5 space-y-1">
  @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
 </ul>
 </div>
 @endif

 @include('teacher.classrooms._form', [
 'classroom' => null,
 'students'  => $students ?? collect(),
 'selected'  => collect(), // map id => ['level'=>..,'role_in_class'=>..]
 'levels'  => $levels ?? ['basic','intermediate','advance'],
 'missionTemplates' => $missionTemplates ?? array_keys((array) config('missions.templates', [])),
 'action'  => route('teacher.classrooms.store'),
 'method'  => 'POST',
 ])
 </div>
</div>
@endsection
