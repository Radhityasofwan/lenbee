@extends('layouts.app')

@section('title', 'Builder Soal: ' . $assignment->title)

@push('styles')
    {{-- Tambahkan style jika diperlukan, misalnya untuk drag handle --}}
    <style>
        .sortable-ghost {
            background-color: #e0e7ff; /* bg-indigo-100 */
            opacity: 0.5;
        }
    </style>
@endpush

@section('content')
<div class="space-y-6" x-data>
    {{-- Header Halaman --}}
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">
                Builder Soal
            </h2>
            <p class="text-sm text-slate-500">
                Tugas: {{ $assignment->title }}
            </p>
        </div>
        <a href="{{ route('teacher.assignments.index') }}" class="mt-2 sm:mt-0 px-4 py-2 border border-slate-300 text-slate-700 font-semibold rounded-lg hover:bg-slate-50 transition">
            Selesai & Kembali
        </a>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 p-3 rounded-lg">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded p-3 text-sm">
            <ul class="list-disc ml-5 space-y-1">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Buat Soal Baru --}}
    <form method="post" action="{{ route('teacher.assignments.questions.store', $assignment->id) }}" x-data="createForm()" class="p-4 sm:p-6 bg-white shadow sm:rounded-lg border border-slate-200 grid md:grid-cols-2 gap-4">
        @csrf
        <h3 class="md:col-span-2 text-lg font-semibold text-slate-800 border-b pb-2">Tambah Soal Baru</h3>

        <div>
            <label class="text-sm font-medium text-slate-700">Tipe Soal</label>
            <select class="mt-1 w-full border-slate-300 rounded-lg p-2 focus:ring-slate-400" name="type" x-model="type">
                <option value="multiple_choice">Pilihan Ganda</option>
                <option value="true_false">Benar / Salah</option>
                <option value="short_answer">Jawaban Singkat</option>
                <option value="essay">Esai</option>
                <option value="file_upload">Unggah File</option>
            </select>
        </div>
        <div>
            <label class="text-sm font-medium text-slate-700">Penilaian</label>
            <select class="mt-1 w-full border-slate-300 rounded-lg p-2 focus:ring-slate-400" name="grading">
                <option value="auto">Otomatis</option>
                <option value="manual">Manual</option>
            </select>
        </div>
        <div>
            <label class="text-sm font-medium text-slate-700">Poin</label>
            <input type="number" min="1" value="1" name="points" class="mt-1 w-full border-slate-300 rounded-lg p-2 focus:ring-slate-400">
        </div>
        <div class="md:col-span-2">
            <label class="text-sm font-medium text-slate-700">Pertanyaan / Perintah</label>
            <textarea name="prompt" rows="3" class="mt-1 w-full border-slate-300 rounded-lg p-2 focus:ring-slate-400" required></textarea>
        </div>

        {{-- Opsi untuk Pilihan Ganda/Benar-Salah --}}
        <template x-if="type==='multiple_choice' || type==='true_false'">
            <div class="md:col-span-2 space-y-2 p-3 border rounded-lg bg-slate-50">
                <div class="flex justify-between items-center">
                    <span class="text-sm font-medium text-slate-700">Opsi Jawaban</span>
                    <button type="button" class="px-2 py-1 border rounded-md text-xs font-semibold" @click="add()">+ Tambah Opsi</button>
                </div>
                <template x-for="(opt,i) in options" :key="i">
                    <div class="flex items-center gap-2">
                        <input class="w-20 border-slate-300 rounded-lg p-2" placeholder="Label" :name="`options[${i}][label]`">
                        <input class="flex-1 border-slate-300 rounded-lg p-2" placeholder="Teks Opsi" :required="type==='multiple_choice'" :name="`options[${i}][text]`">
                        <label class="text-sm flex items-center gap-1.5">
                            <input type="checkbox" value="1" :name="`options[${i}][is_correct]`" class="rounded"> Benar
                        </label>
                        <button type="button" class="px-2 border rounded-md text-xs font-semibold" @click="remove(i)">Hapus</button>
                    </div>
                </template>
            </div>
        </template>

        <div class="md:col-span-2 pt-2 border-t">
            <button class="px-5 py-2 bg-slate-800 text-white font-semibold rounded-lg hover:bg-slate-700 transition">Simpan Soal</button>
        </div>
    </form>

    {{-- Daftar Soal yang Sudah Ada --}}
    <div class="p-4 sm:p-6 bg-white shadow sm:rounded-lg border border-slate-200">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-lg font-semibold text-slate-800">Daftar Soal ({{ $assignment->questions->count() }})</h3>
            <p class="text-sm text-gray-500 hidden md:block">Drag ⠿ untuk mengubah urutan</p>
        </div>

        <ol id="q-list" class="space-y-3">
            @forelse($assignment->questions as $q)
                <li class="border rounded-lg p-3" data-id="{{ $q->id }}">
                    <div class="flex items-start gap-3">
                        <button type="button" class="drag cursor-grab mt-1 text-slate-400" title="Drag to reorder">⠿</button>
                        <div class="flex-1">
                            <div class="text-xs text-slate-500">
                                [#{{ $q->order }}] {{ strtoupper(str_replace('_',' ', $q->type)) }} • {{ $q->points }} poin • {{ $q->grading }}
                            </div>
                            <div class="font-medium text-slate-800">{{ $q->prompt }}</div>

                            @if($q->options->count())
                                <ul class="list-disc ml-6 mt-2 text-sm">
                                    @foreach($q->options as $opt)
                                        <li class="{{ $opt->is_correct ? 'text-green-700 font-semibold' : 'text-slate-600' }}">
                                            {{ $opt->label ? $opt->label.'. ' : '' }}{{ $opt->text }}
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                            {{-- Form Edit Inline --}}
                            <details class="mt-3">
                                <summary class="cursor-pointer text-sm text-blue-600 hover:underline">Edit</summary>
                                {{-- Form edit bisa ditambahkan di sini jika diperlukan --}}
                            </details>
                        </div>
                        {{-- Form Hapus --}}
                        <form method="post" action="{{ route('teacher.assignments.questions.destroy', [$assignment->id, $q->id]) }}" onsubmit="return confirm('Anda yakin ingin menghapus soal ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-500 hover:text-red-700 font-semibold text-sm">Hapus</button>
                        </form>
                    </div>
                </li>
            @empty
                <p class="text-slate-500 text-sm p-3">Belum ada soal yang ditambahkan untuk tugas ini.</p>
            @endforelse
        </ol>
    </div>
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const el = document.getElementById('q-list');
            if (!el) return;
            new Sortable(el, {
                handle: '.drag',
                animation: 150,
                ghostClass: 'sortable-ghost',
                onEnd: async () => {
                    const ids = [...el.querySelectorAll('[data-id]')].map(li => li.getAttribute('data-id'));
                    try {
                        await fetch("{{ route('teacher.assignments.questions.reorder', $assignment->id) }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({ ids })
                        });
                    } catch (e) { alert('Gagal mengubah urutan. Silakan refresh halaman.'); }
                }
            });
        });

        // AlpineJS helpers
        function createForm(){
            return {
                type: 'multiple_choice',
                options: [{}, {}],
                add(){ this.options.push({}); },
                remove(i){ this.options.splice(i,1); },
            }
        }
    </script>
@endpush
@endsection
