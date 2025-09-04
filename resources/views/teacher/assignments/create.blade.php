{{-- resources/views/teacher/assignments/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Buat Tugas')

@section('hero')
<x-hero.conic
    variant="cool"
    density="soft"
    position="top-left"
    layout="split"
    title="Buat Tugas"
    subtitle="Definisikan tugas, atur tenggat, dan pilih program tujuan."
    class="rounded-3xl"
>
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 sm:gap-3 text-center">
        <div class="p-2 sm:p-0">
            <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">Form</div>
            <div class="text-[11px] sm:text-xs text-slate-600 dark:text-slate-300">Detail Tugas</div>
        </div>
        <div class="p-2 sm:p-0">
            <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">Ringkas</div>
            <div class="text-[11px] sm:text-xs text-slate-600 dark:text-slate-300">Mudah Diisi</div>
        </div>
        <div class="col-span-2 sm:col-span-1">
            @if (Route::has('teacher.assignments.index'))
            <a href="{{ route('teacher.assignments.index') }}"
               class="inline-flex items-center justify-center gap-2 w-full sm:w-auto px-4 py-2.5 rounded-full glass bg-white/70 dark:bg-slate-900/50 ring-1 ring-black/5 dark:ring-white/10 font-semibold text-slate-800 dark:text-slate-100 hover:bg-white/90 dark:hover:bg-slate-900 focus-ring transition">
                Kembali
            </a>
            @endif
        </div>
    </div>
</x-hero.conic>
@endsection

@section('content')
<div class="space-y-6">

    {{-- Form --}}
    <x-section.conic variant="default" density="soft" position="top-right" class="!p-0">
        <form method="post" action="{{ route('teacher.assignments.store') }}" class="p-4 sm:p-6 space-y-6">
            @csrf

            {{-- Grid 2 kolom di md+ --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                {{-- Judul --}}
                <div class="space-y-1">
                    <label for="title" class="text-[11px] sm:text-xs font-medium text-slate-700 dark:text-slate-200">
                        Judul Tugas <span class="text-rose-600">*</span>
                    </label>
                    <input id="title" name="title" type="text" value="{{ old('title') }}"
                           required
                           class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 px-3 py-2.5
                                  text-sm sm:text-base text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500
                                  focus:outline-none focus:ring-2 focus:ring-brand-400">
                    @error('title')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Program --}}
                <div class="space-y-1">
                    <label for="program_id" class="text-[11px] sm:text-xs font-medium text-slate-700 dark:text-slate-200">
                        Program <span class="text-rose-600">*</span>
                    </label>
                    <select id="program_id" name="program_id" required
                            class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 px-3 py-2.5
                                   text-sm sm:text-base text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-brand-400">
                        <option value="">Pilih Program</option>
                        @foreach(($programOptions ?? $programs ?? []) as $pid => $pname)
                            <option value="{{ $pid }}" @selected(old('program_id') == $pid)>{{ $pname }}</option>
                        @endforeach
                    </select>
                    @error('program_id')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tipe Tugas --}}
                <div class="space-y-1">
                    <label for="type" class="text-[11px] sm:text-xs font-medium text-slate-700 dark:text-slate-200">
                        Tipe Tugas <span class="text-rose-600">*</span>
                    </label>
                    @php
                        $typeOptions = [
                            'multiple_choice' => 'Pilihan Ganda',
                            'true_false'      => 'Benar / Salah',
                            'essay'           => 'Esai',
                            'short_answer'    => 'Jawaban Singkat',
                            'file_upload'     => 'Unggah Berkas',
                        ];
                    @endphp
                    <select id="type" name="type" required
                            class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 px-3 py-2.5
                                   text-sm sm:text-base text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-brand-400">
                        @foreach($typeOptions as $val => $label)
                            <option value="{{ $val }}" @selected(old('type') === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('type')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tenggat --}}
                <div class="space-y-1">
                    <label for="due_date" class="text-[11px] sm:text-xs font-medium text-slate-700 dark:text-slate-200">
                        Tenggat <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="due_date"
                        name="due_date"
                        type="text"                 {{-- <- was datetime-local --}}
                        value="{{ old('due_date') }}"  {{-- JS akan normalisasi (support 'Y-m-d H:i' atau 'Y-m-d\TH:i') --}}
                        required
                        class="datetime-picker w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 px-3 py-2.5
                            text-sm sm:text-base text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-brand-400"
                        placeholder="yyyy-mm-dd hh:mm"
                    >
                    @error('due_date')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">
                        Format 24-jam (00:00–23:59), zona waktu: {{ config('app.timezone') }}.
                    </p>
                </div>

                {{-- Bobot --}}
                <div class="space-y-1">
                    <label for="points" class="text-[11px] sm:text-xs font-medium text-slate-700 dark:text-slate-200">
                        Bobot Nilai (opsional)
                    </label>
                    <input id="points" name="points" type="number" min="0" step="1" value="{{ old('points') }}"
                           class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 px-3 py-2.5
                                  text-sm sm:text-base text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-brand-400">
                    @error('points')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status --}}
                <div class="space-y-1">
                    <label for="is_active" class="text-[11px] sm:text-xs font-medium text-slate-700 dark:text-slate-200">Status</label>
                    <select id="is_active" name="is_active"
                            class="w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 px-3 py-2.5
                                   text-sm sm:text-base text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-brand-400">
                        <option value="1" @selected(old('is_active', '1') === '1')>Aktif</option>
                        <option value="0" @selected(old('is_active') === '0')>Nonaktif</option>
                    </select>
                    @error('is_active')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>{{-- /grid --}}

            {{-- Instruksi / Deskripsi (✅ tanpa bug teks) --}}
            <div class="space-y-1">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs text-white bg-gradient-sunrise">
                    <x-icon name="document-text" class="w-4 h-4 text-white" />
                    Instruksi / Deskripsi
                </div>
                <textarea id="instructions" name="instructions" rows="6"
                          class="w-full rounded-2xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 px-3 py-2.5
                                 text-sm sm:text-base text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-brand-400"
                          placeholder="Tulis instruksi atau deskripsi tugas di sini...">{{ old('instructions') }}</textarea>
                @error('instructions')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tugaskan ke Siswa (Opsional) --}}
            <div class="space-y-1">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs text-white bg-gradient-mint">
                    <x-icon name="users" class="w-4 h-4 text-white" />
                    Tugaskan ke Siswa (Opsional)
                </div>

                @php
                    $map = ($studentsMap ?? ($students ?? collect()));
                    $map = $map instanceof \Illuminate\Support\Collection ? $map : collect($map);
                    $pre = collect(old('students', []))->map(fn($v) => (string) $v);
                @endphp

                @if($map->count())
                <div class="flex justify-end gap-2 pb-2">
                    <button type="button" id="select-all"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-emerald-900 dark:text-emerald-100 bg-gradient-success-soft-26 shadow-sm focus-ring hover-lift">
                        <x-icon name="check" class="w-3.5 h-3.5 text-black dark:text-black" />
                        Pilih Semua
                    </button>
                    <button type="button" id="deselect-all"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-rose-900 dark:text-rose-100 bg-gradient-danger-soft-26 shadow-sm focus-ring hover-lift">
                        <x-icon name="x" class="w-3.5 h-3.5" />
                        Hapus Semua
                    </button>
                </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-60 overflow-y-auto p-2 rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10">
                    @forelse($map as $id => $name)
                        <label class="flex items-center gap-2 text-sm text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800/50 rounded-lg px-2 py-1 transition">
                            <input type="checkbox"
                                   name="students[]"
                                   value="{{ $id }}"
                                   @checked($pre->contains((string)$id))
                                   class="rounded border-slate-300 text-brand-600 focus:ring-brand-500 dark:bg-slate-800 dark:border-slate-600">
                            <span class="truncate">{{ $name }}</span>
                        </label>
                    @empty
                        <div class="text-sm text-slate-500 dark:text-slate-400">(Belum ada siswa pada tenant ini)</div>
                    @endforelse
                </div>

                <p class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400 mt-1">
                    Kosongkan semua untuk menugaskan ke <strong>semua siswa</strong> pada program ini.
                </p>
                @error('students')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- ACTIONS --}}
            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                <button type="submit"
                        class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-white font-semibold bg-gradient-brand hover-lift focus-ring transition">
                    Simpan &amp; Lanjut ke Builder
                </button>

                @if (Route::has('teacher.assignments.index'))
                <a href="{{ route('teacher.assignments.index') }}"
                   class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl glass bg-white/70 dark:bg-slate-900/50 ring-1 ring-black/5 dark:ring-white/10
                          text-slate-800 dark:text-slate-100 font-semibold hover:bg-white/90 dark:hover:bg-slate-900 focus-ring transition">
                    Batal
                </a>
                @endif
            </div>

        </form>
    </x-section.conic>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const allBtn  = document.getElementById('select-all');
    const noneBtn = document.getElementById('deselect-all');
    const getBoxes = () => document.querySelectorAll('input[name="students[]"]');

    if (allBtn)  allBtn.addEventListener('click', () => getBoxes().forEach(cb => cb.checked = true));
    if (noneBtn) noneBtn.addEventListener('click', () => getBoxes().forEach(cb => cb.checked = false));
});
</script>
@endpush
