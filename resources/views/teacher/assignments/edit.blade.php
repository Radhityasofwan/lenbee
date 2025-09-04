{{-- resources/views/teacher/assignments/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Tugas')

{{-- ==================== HERO ==================== --}}
@section('hero')
@php
    // Normalisasi & guard objek/waktu
    $asg = $assignment ?? null;

    $titleSafe   = (string) old('title', $asg?->title ?? '—');
    $programName = (string) ($asg?->program?->title ?? ($programs[$asg?->program_id] ?? '—'));

    // due_date bisa instance Carbon/DateTime, string, atau null
    $due = null;
    if ($asg?->due_date instanceof \DateTimeInterface) {
        $due = \Illuminate\Support\Carbon::instance($asg->due_date);
    } elseif (is_string($asg?->due_date) && strlen($asg->due_date)) {
        try { $due = \Illuminate\Support\Carbon::parse($asg->due_date); } catch (\Throwable $e) { $due = null; }
    }

    $dueHuman = $due ? $due->isoFormat('D MMM Y, HH:mm') : '—';
    $typeMap  = [
        'multiple_choice' => 'Pilihan Ganda',
        'essay'           => 'Esai',
        'file_upload'     => 'Unggah File',
    ];
    $typeKey  = (string) old('type', $asg->type ?? '');
    $typeText = $typeMap[$typeKey] ?? '—';
@endphp

<x-hero.conic
    variant="cool"
    density="soft"
    position="top-left"
    layout="split"
    title="Edit Tugas"
    subtitle="Perbarui detail, tenggat, dan penugasan siswa."
    class="rounded-3xl"
>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-3 text-center">
        <div class="p-2 sm:p-0">
            <div class="text-[11px] sm:text-xs text-slate-600 dark:text-slate-300">Judul</div>
            <div class="mt-0.5 text-sm sm:text-base font-extrabold text-gradient-aurora line-clamp-1">{{ $titleSafe }}</div>
        </div>
        <div class="p-2 sm:p-0">
            <div class="text-[11px] sm:text-xs text-slate-600 dark:text-slate-300">Program</div>
            <div class="mt-0.5 text-sm sm:text-base font-extrabold text-gradient-mint line-clamp-1">{{ $programName }}</div>
        </div>
        <div class="p-2 sm:p-0">
            <div class="text-[11px] sm:text-xs text-slate-600 dark:text-slate-300">Tipe</div>
            <div class="mt-0.5 text-sm sm:text-base font-extrabold text-gradient-ocean">{{ $typeText }}</div>
        </div>
        <div class="p-2 sm:p-0">
            <div class="text-[11px] sm:text-xs text-slate-600 dark:text-slate-300">Tenggat</div>
            <div class="mt-0.5 text-sm sm:text-base font-extrabold text-gradient-sunrise">{{ $dueHuman }}</div>
        </div>
    </div>

    <x-slot:actions>
        <div class="flex flex-wrap gap-2 justify-end">
            @if (Route::has('teacher.assignments.builder'))
            <a href="{{ route('teacher.assignments.builder', $asg?->id) }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full text-white font-semibold bg-gradient-brand hover-lift focus-ring transition">
                <x-icon name="clipboard-check" class="w-5 h-5 text-white" />
                <span>Buka Builder Soal</span>
            </a>
            @endif
            @if (Route::has('teacher.assignments.index'))
            <a href="{{ route('teacher.assignments.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full glass bg-white/70 dark:bg-slate-900/50 ring-1 ring-black/5 dark:ring-white/10 font-semibold text-slate-800 dark:text-slate-100 hover:bg-white/90 dark:hover:bg-slate-900 focus-ring transition">
                <x-icon name="squares-2x2" class="w-5 h-5" />
                <span>Kembali</span>
            </a>
            @endif
        </div>
    </x-slot:actions>
</x-hero.conic>
@endsection

@section('content')
@php
    $programOptions = $programs ?? [];
    $studentsMap    = $students ?? collect();
    $assignedIds    = collect($assignedStudentIds ?? [])->map(fn($v)=>(string)$v)->values();
    $dueInputValue  = old('due_date', $due?->format('Y-m-d\TH:i') ?? '');
@endphp

<div class="space-y-6 sm:space-y-8">
    <x-section.conic variant="default" density="soft" position="top-right" class="rounded-3xl !p-0">
        <div class="p-4 sm:p-6">
            <form method="POST"
                  action="{{ route('teacher.assignments.update', $asg?->id) }}"
                  class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                @csrf
                @method('PUT')

                {{-- ======== Kolom Kiri ======== --}}
                <div class="lg:col-span-2 space-y-4 sm:space-y-5">
                    {{-- Program --}}
                    <div>
                        <label for="program_id" class="block mb-1 text-[11px] sm:text-xs font-medium text-slate-700 dark:text-slate-200">
                            Program <span class="text-rose-600">*</span>
                        </label>
                        <select id="program_id" name="program_id" required
                                class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 px-3 py-2.5
                                       text-sm sm:text-base text-slate-700 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-400">
                            @foreach($programOptions as $id => $name)
                                <option value="{{ $id }}" @selected((string)old('program_id', $asg?->program_id) === (string)$id)>{{ $name }}</option>
                            @endforeach
                        </select>
                        @error('program_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    {{-- Judul --}}
                    <div>
                        <label for="title" class="block mb-1 text-[11px] sm:text-xs font-medium text-slate-700 dark:text-slate-200">
                            Judul Tugas <span class="text-rose-600">*</span>
                        </label>
                        <input id="title" name="title" type="text" required autocomplete="off"
                               value="{{ old('title', $asg?->title) }}"
                               class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 px-3 py-2.5
                                      text-sm sm:text-base text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-brand-400">
                        @error('title') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    {{-- Tipe --}}
                    <div>
                        <label for="type" class="block mb-1 text-[11px] sm:text-xs font-medium text-slate-700 dark:text-slate-200">
                            Tipe Tugas Utama <span class="text-rose-600">*</span>
                        </label>
                        @php $currentType = (string) old('type', $asg?->type); @endphp
                        <select id="type" name="type" required
                                class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 px-3 py-2.5
                                       text-sm sm:text-base text-slate-700 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-400">
                            <option value="multiple_choice" @selected($currentType==='multiple_choice')>Pilihan Ganda</option>
                            <option value="essay"           @selected($currentType==='essay')>Esai</option>
                            <option value="file_upload"     @selected($currentType==='file_upload')>Unggah File</option>
                        </select>
                        @error('type') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    {{-- Deskripsi --}}
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs text-white bg-gradient-sunrise">
                            <x-icon name="document-text" class="w-4 h-4 text-white" />
                            Deskripsi / Instruksi
                        </div>
                        <textarea id="description" name="description" rows="8"
                                  class="mt-1 w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 px-3 py-2.5
                                         text-sm sm:text-base text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-brand-400">{{ old('description', $asg?->description) }}</textarea>
                        @error('description') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- ======== Kolom Kanan ======== --}}
                <div class="space-y-4 sm:space-y-5">
                    {{-- Due date --}}
                <div>
                    <label for="due_date" class="block mb-1 text-[11px] sm:text-xs font-medium text-slate-700 dark:text-slate-200">
                        Tenggat Waktu <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="due_date"
                        type="text"                     {{-- <- was datetime-local --}}
                        name="due_date"
                        required
                        value="{{ $dueInputValue }}"     {{-- JS akan normalisasi (support 'Y-m-d H:i' maupun 'Y-m-d\TH:i') --}}
                        class="datetime-picker w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 px-3 py-2.5
                            text-sm sm:text-base text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-brand-400"
                        placeholder="yyyy-mm-dd hh:mm"
                    >
                    @error('due_date') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    <p id="help-due" class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">
                        Format 24-jam (00:00–23:59), zona waktu: {{ config('app.timezone') }}.
                    </p>
                </div>

                    {{-- Tugaskan ke siswa --}}
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs text-white bg-gradient-mint">
                            <x-icon name="users" class="w-4 h-4 text-white" />
                            Tugaskan ke Siswa (Opsional)
                        </div>

                        @php
                            $map = ($studentsMap instanceof \Illuminate\Support\Collection) ? $studentsMap : collect($studentsMap);
                            $pre = $assignedIds ?? collect();
                        @endphp

                        {{-- Toolbar --}}
                        <div class="flex items-center justify-end gap-2 mb-2">
                            <button type="button"
                                x-on:click="$refs.studentList.querySelectorAll('input[type=checkbox]').forEach(c => c.checked = true)"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-emerald-900 dark:text-emerald-100 bg-gradient-success-soft-26 shadow-sm focus-ring hover-lift">
                                <x-icon name="check" class="w-3.5 h-3.5 text-black dark:text-black" />
                                Pilih Semua
                            </button>
                            <button type="button"
                                x-on:click="$refs.studentList.querySelectorAll('input[type=checkbox]').forEach(c => c.checked = false)"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-rose-900 dark:text-rose-100 bg-gradient-danger-soft-26 shadow-sm focus-ring hover-lift">
                                <x-icon name="x" class="w-3.5 h-3.5" />
                                Hapus Semua
                            </button>
                        </div>

                        {{-- List siswa --}}
                        <div x-ref="studentList" class="rounded-2xl p-2 bg-gradient-aurora-soft-12">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-60 overflow-y-auto p-2 rounded-xl glass">
                                @forelse($map as $id => $name)
                                    <label class="flex items-center gap-2 text-sm text-slate-700 dark:text-slate-200 hover:bg-white/50 dark:hover:bg-slate-800/50 rounded-lg px-2 py-1 transition">
                                        <input type="checkbox"
                                            name="students[]"
                                            value="{{ $id }}"
        @checked($pre->contains((string)$id))
                                            class="rounded border-slate-300 text-brand-600 focus:ring-brand-500 dark:bg-slate-800 dark:border-slate-600">
                                        <span class="truncate">{{ $name }}</span>
                                    </label>
                                @empty
                                    <div class="text-sm text-slate-500 dark:text-slate-400">(Belum ada siswa pada program ini)</div>
                                @endforelse
                            </div>
                        </div>

                        <p id="help-students" class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400 mt-1">
                            Kosongkan semua untuk menugaskan ke <strong>semua siswa</strong> pada program ini.
                        </p>

                        @error('students')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Actions --}}
                    <div class="pt-1 sm:pt-2 flex flex-col sm:flex-row flex-wrap gap-2 sm:gap-3">
                        <button type="submit"
                                class="inline-flex items-center justify-center px-4 sm:px-5 py-2.5 rounded-xl text-white font-semibold bg-gradient-brand hover-lift focus-ring transition">
                            Update Tugas
                        </button>

                        @if (Route::has('teacher.assignments.index'))
                        <a href="{{ route('teacher.assignments.index') }}"
                           class="inline-flex items-center justify-center px-4 sm:px-5 py-2.5 rounded-xl glass bg-white/70 dark:bg-slate-900/50 ring-1 ring-black/5 dark:ring-white/10
                                  text-slate-800 dark:text-slate-100 font-semibold hover:bg-white/90 dark:hover:bg-slate-900 focus-ring transition">
                            Kembali
                        </a>
                        @endif

                        @if (Route::has('teacher.assignments.builder'))
                        <a href="{{ route('teacher.assignments.builder', $asg?->id) }}"
                           class="inline-flex items-center justify-center px-4 sm:px-5 py-2.5 rounded-xl bg-slate-900 text-white font-semibold hover:bg-slate-800
                                  dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white transition focus-ring">
                            Buka Builder Soal
                        </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </x-section.conic>
</div>
@endsection
