{{-- resources/views/teacher/assignments/builder.blade.php --}}
@extends('layouts.app')

@section('title', 'Builder Soal: ' . ($assignment->title ?? 'Tugas'))

@section('hero')
@php
    $qs        = collect($assignment->questions ?? []);
    $totalQ    = $qs->count();
    $autoCount = $qs->where('grading', 'auto')->count();
    $manualCnt = $qs->where('grading', 'manual')->count();
    $sumPoints = (int) $qs->sum('points');
    $asgTitle  = (string) ($assignment->title ?? '—');
@endphp

@once
<style>
    .menu-item{display:flex;align-items:center;gap:.5rem;padding:.5rem .75rem;border-radius:.5rem;font-size:.875rem}
    .menu-item:hover{background:rgba(15,23,42,.04)}
    .dark .menu-item:hover{background:rgba(148,163,184,.12)}
    .mi-ico{width:1rem;height:1rem}
    .mi-divider{margin:.25rem .25rem;border-top:1px solid rgba(148,163,184,.3)}
</style>
@endonce

<x-hero.conic variant="cool" density="soft" position="top-left" layout="split"
    title="Builder Soal" subtitle="{{ $asgTitle }}" class="rounded-3xl">
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
        <div><div class="text-xs text-slate-500 dark:text-slate-400">Total Soal</div><div class="mt-0.5 text-xl font-bold text-slate-900 dark:text-white">{{ $totalQ }}</div></div>
        <div><div class="text-xs text-slate-500 dark:text-slate-400">Otomatis</div><div class="mt-0.5 text-xl font-bold text-emerald-600 dark:text-emerald-300">{{ $autoCount }}</div></div>
        <div><div class="text-xs text-slate-500 dark:text-slate-400">Manual</div><div class="mt-0.5 text-xl font-bold text-amber-600 dark:text-amber-300">{{ $manualCnt }}</div></div>
        <div><div class="text-xs text-slate-500 dark:text-slate-400">Total Poin</div><div class="mt-0.5 text-xl font-bold text-slate-900 dark:text-white">{{ $sumPoints }}</div></div>
    </div>

    <x-slot:actions>
        <div class="flex flex-wrap gap-2 justify-end items-center">
            @if($qs->where('grading','auto')->isNotEmpty() && Route::has('teacher.assignments.autograde'))
            <form method="post" action="{{ route('teacher.assignments.autograde', $assignment->id) }}">
                @csrf
                <button class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 font-semibold hover:bg-white/60 dark:hover:bg-slate-800/60">
                    <x-icon name="clipboard-check" class="w-5 h-5" /> Nilai Otomatis Semua
                </button>
            </form>
            @endif

            @if (Route::has('teacher.assignments.index'))
            <a href="{{ route('teacher.assignments.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-900 text-white font-semibold hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
                <x-icon name="check" class="w-5 h-5" /> Selesai
            </a>
            @endif
        </div>
    </x-slot:actions>
</x-hero.conic>
@endsection

@section('content')
<div class="space-y-6">

    {{-- STATUS --}}
    @if (session('status'))
        <div class="surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 rounded-2xl px-4 py-3 text-sm text-sky-700 dark:text-sky-300">
            {{ session('status') }}
        </div>
    @endif

    {{-- ==================== BATCH CREATOR PER-TIPE ==================== --}}
    <x-section.conic variant="default" density="soft" position="top-right" class="!p-0">
        <form id="batch-form" x-data="batchForm()" class="p-4 sm:p-6 space-y-4">
            @csrf

            {{-- Baris pengaturan batch --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div>
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-200">Tipe Soal (1 batch)</label>
                    <select class="mt-1 w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 bg-white/70 dark:bg-slate-900/50 p-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400"
                            x-model="type" @change="confirmResetIfNeeded()" aria-label="Pilih tipe soal">
                        <option value="multiple_choice">Pilihan Ganda</option>
                        <option value="true_false">Benar / Salah</option>
                        <option value="short_answer">Jawaban Singkat</option>
                        <option value="essay">Esai</option>
                        <option value="file_upload">Unggah File</option>
                    </select>
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-200">Penilaian</label>
                    <select class="mt-1 w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 bg-white/70 dark:bg-slate-900/50 p-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400"
                            x-model="grading">
                        <option value="auto">Otomatis</option>
                        <option value="manual">Manual</option>
                    </select>
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-200">Poin (tiap pertanyaan)</label>
                    <input type="number" min="1" x-model.number="points"
                           class="mt-1 w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 bg-white/70 dark:bg-slate-900/50 p-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">
                </div>
            </div>

            {{-- Toolbar --}}
            <div class="flex flex-wrap items-center justify-between gap-2">
                <p class="text-[12px] text-slate-500 dark:text-slate-400">
                    Tambah beberapa pertanyaan dengan <strong>tipe yang sama</strong>, lalu simpan sekali.
                </p>
                <div class="flex gap-2">
                    <button type="button" @click="addQuestion()"
                        class="inline-flex items-center gap-2 px-3 py-2 rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 text-sm font-semibold hover:bg-white/60 dark:hover:bg-slate-800/60">
                        + Tambah Pertanyaan
                    </button>
                    <button type="button" @click="submitBatch()"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-brand-600 text-white font-semibold shadow-sm hover:bg-brand-500">
                        Simpan Batch
                    </button>
                </div>
            </div>

            {{-- Pesan error kecil --}}
            <template x-if="error">
                <div class="rounded-xl border border-rose-300 bg-rose-50 text-rose-700 text-sm px-3 py-2 dark:bg-rose-500/10 dark:border-rose-500/40 dark:text-rose-300" x-text="error"></div>
            </template>

            {{-- REPEATER PERTANYAAN --}}
            <template x-for="(q, qi) in questions" :key="q.key">
                <div class="rounded-2xl p-3 sm:p-4 bg-white/80 dark:bg-slate-900/50 ring-1 ring-slate-900/10 dark:ring-white/10">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-slate-200 text-slate-800 dark:bg-slate-700 dark:text-white text-xs font-bold" x-text="qi+1"></span>
                            <div class="text-sm font-semibold text-slate-900 dark:text-white">Pertanyaan</div>
                        </div>
                        <button type="button" @click="removeQuestion(qi)"
                            class="px-2.5 py-1.5 rounded-lg text-[12px] font-medium ring-1 ring-rose-200/60 dark:ring-rose-400/30 text-rose-600 dark:text-rose-300 hover:bg-rose-50 dark:hover:bg-rose-500/10"
                            x-show="questions.length > 1">
                            <x-icon name="x" class="w-4 h-4" /> Hapus
                        </button>
                    </div>

                    <div class="mt-3 space-y-3">
                        {{-- Prompt --}}
                        <div>
                            <label class="text-sm font-medium text-slate-700 dark:text-slate-200">Pertanyaan / Perintah</label>
                            <textarea rows="3" class="mt-1 w-full rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 bg-white/70 dark:bg-slate-900/50 p-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400"
                                      x-model="q.prompt" placeholder="Tulis pertanyaan di sini..." required></textarea>
                        </div>

                        {{-- OPSI untuk PG/TF --}}
                        <template x-if="type==='multiple_choice' || type==='true_false'">
                            <div class="space-y-2 p-3 rounded-xl bg-slate-50 dark:bg-slate-800/40 ring-1 ring-slate-900/5 dark:ring-white/10">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-medium text-slate-700 dark:text-slate-200">Opsi Jawaban</span>
                                    <button type="button" x-show="type==='multiple_choice'" @click="addOption(qi)"
                                        class="inline-flex items-center gap-1.5 px-2 py-1 rounded-lg surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 text-xs font-semibold hover:bg-white/60 dark:hover:bg-slate-800/60">
                                        + Tambah Opsi
                                    </button>
                                </div>

                                <template x-for="(opt, oi) in q.options" :key="opt.key">
                                    <div class="flex items-center gap-2">
                                        <input class="flex-1 rounded-lg surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 bg-white/80 dark:bg-slate-900/50 p-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400"
                                               placeholder="Teks Opsi Jawaban"
                                               :required="type==='multiple_choice'"
                                               x-model="opt.text">
                                        <label class="text-sm flex items-center gap-1.5 whitespace-nowrap">
                                            <input type="radio" :name="'correct_'+qi" :value="oi" x-model="q.correctIndex" class="rounded-full">
                                            Benar
                                        </label>
                                        <button type="button" x-show="type==='multiple_choice' && q.options.length > 2"
                                            @click="removeOption(qi,oi)"
                                            class="px-2 rounded-lg text-xs font-semibold bg-white dark:bg-slate-900/50 ring-1 ring-slate-900/5 dark:ring-white/10 text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-500/10">
                                            Hapus
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>
            </template>

            {{-- Footer actions --}}
            <div class="pt-1 flex flex-col sm:flex-row gap-2 justify-end">
                <button type="button" @click="addQuestion()"
                        class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 text-sm font-semibold hover:bg-white/60 dark:hover:bg-slate-800/60">
                    + Tambah Pertanyaan
                </button>
                <button type="button" @click="submitBatch()"
                        class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-brand-600 text-white font-semibold shadow-sm hover:bg-brand-500">
                    Simpan Batch
                </button>
            </div>
        </form>
    </x-section.conic>

    {{-- ==================== DAFTAR SOAL ==================== --}}
    <x-section.conic variant="default" density="soft" position="bottom-left" class="!p-0">
      <div class="p-4 sm:p-6">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-4">
          <h3 class="text-base sm:text-lg font-semibold text-slate-900 dark:text-white">
            Daftar Soal <span class="font-normal text-slate-500 dark:text-slate-400">({{ $totalQ }})</span>
          </h3>
          <p class="hidden md:block text-[12px] text-slate-500 dark:text-slate-400">Drag ⠿ untuk mengubah urutan</p>
        </div>

        <ol id="q-list" class="space-y-3">
          @forelse($assignment->questions as $q)
          <li class="rounded-2xl ring-1 ring-slate-900/10 dark:ring-white/10 bg-white/80 dark:bg-slate-900/50 backdrop-blur-sm"
              data-id="{{ $q->id }}">
            <div class="relative p-3 sm:p-4 grid grid-cols-[auto,1fr] gap-3">
              <div class="shrink-0">
                <span class="inline-flex items-center justify-center h-8 w-8 sm:h-9 sm:w-9 rounded-full text-[12px] sm:text-[13px] font-bold bg-slate-200 text-slate-800 dark:bg-slate-700 dark:text-white">{{ $loop->iteration }}</span>
              </div>
              <div class="min-w-0">
                <span class="handle absolute top-2 right-2 cursor-move text-slate-400 hover:text-slate-600 text-lg select-none">⠿</span>
                <div class="text-[15px] leading-[1.6] text-slate-900 dark:text-slate-100">{!! nl2br(e($q->prompt)) !!}</div>
                <div class="mt-2 flex flex-wrap items-center gap-2">
                  <span class="inline-flex h-6 items-center px-2 rounded-full bg-slate-100 text-slate-700 dark:bg-slate-700/40 dark:text-slate-200 text-[11px]">{{ $q->points }} Poin</span>
                  <span class="inline-flex h-6 items-center px-2 rounded-full bg-sky-100 text-sky-700 dark:bg-sky-500/20 dark:text-sky-300 text-[11px]">{{ strtoupper(str_replace('_',' ', $q->type)) }}</span>
                  <span class="inline-flex h-6 items-center px-2 rounded-full text-[11px] {{ $q->grading === 'auto' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300' : 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300' }}">{{ $q->grading === 'auto' ? 'Otomatis' : 'Manual' }}</span>
                </div>

                @if($q->options->isNotEmpty())
                <ul class="mt-2 space-y-1.5">
                    @foreach($q->options as $opt)
                    <li class="flex items-start gap-2 text-[15px] leading-6 {{ $opt->is_correct ? 'font-semibold text-emerald-700 dark:text-emerald-300' : 'text-slate-700 dark:text-slate-300' }}">
                        @if($opt->is_correct)
                            <svg class="mt-[5px] w-[14px] h-[14px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        @else
                            <span class="mt-[6px] block w-[12px] h-[12px] rounded-full ring-2 ring-slate-300 dark:ring-slate-600"></span>
                        @endif
                        <span class="break-words">{{ $opt->text }}</span>
                    </li>
                    @endforeach
                </ul>
                @endif
              </div>
            </div>
          </li>
          @empty
            <p class="text-slate-500 dark:text-slate-400 text-sm p-4 text-center">Belum ada soal.</p>
          @endforelse
        </ol>
      </div>
    </x-section.conic>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script>
function batchForm(){
    const makeKey = () => `${Date.now()}-${Math.random().toString(36).slice(2,8)}`;

    return {
        // State batch
        type: 'multiple_choice',
        grading: 'auto',
        points: 1,
        questions: [],
        error: '',

        // Helpers
        baseOptionsFor(type){
            if(type === 'true_false'){
                return [{ key: makeKey(), text: 'Benar' }, { key: makeKey(), text: 'Salah' }];
            }
            if(type === 'multiple_choice'){
                return [{ key: makeKey(), text: '' }, { key: makeKey(), text: '' }];
            }
            return [];
        },

        addQuestion(){
            this.questions.push({
                key: makeKey(),
                prompt: '',
                options: this.baseOptionsFor(this.type),
                correctIndex: null
            });
        },

        removeQuestion(i){
            if(this.questions.length > 1) this.questions.splice(i,1);
        },

        addOption(qi){
            if(this.type !== 'multiple_choice') return;
            this.questions[qi].options.push({ key: makeKey(), text: '' });
        },

        removeOption(qi, oi){
            const q = this.questions[qi];
            if(this.type !== 'multiple_choice') return;
            if(q.options.length <= 2) return;
            if(q.correctIndex === oi) q.correctIndex = null;
            q.options.splice(oi,1);
        },

        confirmResetIfNeeded(){
            const hasContent = this.questions.some(q => (q.prompt||'').trim().length || (q.options||[]).some(o => (o.text||'').trim().length));
            if(hasContent){
                if(!confirm('Mengganti tipe akan menghapus batch yang belum disimpan. Lanjutkan?')){
                    // batal: reset dropdown ke tipe lama dengan memicu re-render kecil
                    this.$nextTick(()=>{});
                    return;
                }
            }
            // reset batch untuk tipe baru
            this.questions = [];
            this.addQuestion();
        },

        async submitBatch(){
            this.error = '';

            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if(!token){ this.error = 'CSRF token tidak ditemukan.'; return; }

            // Validasi minimal
            for(const [idx, q] of this.questions.entries()){
                if(!(q.prompt||'').trim()){ this.error = `Pertanyaan #${idx+1} belum diisi.`; return; }
                if(this.type === 'multiple_choice' || this.type === 'true_false'){
                    if(q.options.length < 2){ this.error = `Pertanyaan #${idx+1}: minimal 2 opsi.`; return; }
                    if(q.correctIndex === null || q.correctIndex === undefined){
                        this.error = `Pertanyaan #${idx+1}: pilih opsi benar.`;
                        return;
                    }
                    const empty = q.options.some(o => !(o.text||'').trim());
                    if(empty){ this.error = `Pertanyaan #${idx+1}: masih ada opsi kosong.`; return; }
                }
            }

            const route = @json(route('teacher.assignments.questions.store', $assignment->id));
            try{
                for(const q of this.questions){
                    const fd = new FormData();
                    fd.append('_token', token);
                    fd.append('type', this.type);
                    fd.append('grading', this.grading);
                    fd.append('points', String(this.points));
                    fd.append('prompt', q.prompt);

                    if(this.type === 'multiple_choice' || this.type === 'true_false'){
                        q.options.forEach((opt, i) => {
                            fd.append(`options[${i}][text]`, opt.text);
                            fd.append(`options[${i}][is_correct]`, Number(q.correctIndex == i));
                        });
                    }

                    const res = await fetch(route, { method: 'POST', body: fd });
                    if(!res.ok){
                        const t = await res.text();
                        throw new Error(t || 'Gagal menyimpan salah satu pertanyaan.');
                    }
                }
                // selesai
                window.location.reload();
            }catch(e){
                this.error = 'Gagal menyimpan batch: ' + (e?.message ?? 'Unknown error');
            }
        },

        init(){ this.addQuestion(); }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const list = document.getElementById('q-list');
    if(!list) return;
    new Sortable(list, {
        animation: 150,
        handle: '.handle',
        onEnd: function(evt){
            const order = Array.from(evt.from.children)
                .filter(el => el.dataset && el.dataset.id)
                .map((el, idx) => ({ id: el.dataset.id, order: idx + 1 }));
            fetch(@json(route('teacher.assignments.questions.reorder', $assignment->id)), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ order })
            }).catch(()=>{});
        }
    });
});
</script>
@endpush
