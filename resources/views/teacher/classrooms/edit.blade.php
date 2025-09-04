{{-- resources/views/teacher/classrooms/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Edit Kelas: ' . ($classroom->name ?? ''))

@section('content')
<div class="space-y-8">
  <x-hero.conic
      variant="cool" density="soft" position="top-left" layout="split"
      title="Edit Kelas"
      :subtitle="$classroom->name ?? '—'"
      class="rounded-3xl">
      <x-slot:actions>
        @if (Route::has('teacher.classrooms.index'))
          <a href="{{ route('teacher.classrooms.index') }}"
             class="inline-flex items-center gap-2 px-4 py-2 rounded-full surface-soft ring-1 ring-slate-900/10 dark:ring-white/10 hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
            Kembali ke Kelas
          </a>
        @endif
      </x-slot:actions>
  </x-hero.conic>

  <x-section.conic variant="default" density="soft" position="top-right" class="rounded-3xl max-w-3xl">
    @if ($errors->any())
      <div class="mb-4 rounded-xl ring-1 ring-rose-300/60 bg-rose-50 dark:bg-rose-500/10 dark:ring-rose-500/40 p-3 text-sm text-rose-700 dark:text-rose-300">
        <ul class="list-disc pl-5 space-y-1">
          @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
      </div>
    @endif

    @include('teacher.classrooms._form', [
      'classroom' => $classroom,
      'students'  => $students ?? collect(),
      'selected'  => $selected ?? collect(), // map id => ['level'=>..,'role_in_class'=>..]
      'levels'    => $levels ?? ['basic','intermediate','advance'],
      'action'    => route('teacher.classrooms.update', $classroom),
      'method'    => 'PUT',
    ])
  </x-section.conic>
</div>
@endsection
