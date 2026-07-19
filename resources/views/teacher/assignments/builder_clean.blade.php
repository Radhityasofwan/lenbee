{{-- This is a clean version of the builder file with fixed edit modal --}}
@extends('layouts.app')

@section('title', 'Builder Soal: ' . ($assignment->title ?? 'Tugas'))

@section('hero')
@php
 $qs = collect($assignment->questions ?? []);
 $totalQ = $qs->count();
 $autoCount = $qs->where('grading', 'auto')->count();
 $manualCnt = $qs->where('grading', 'manual')->count();
 $sumPoints = (int) $qs->sum('points');
 $asgTitle = (string) ($assignment->title ?? '—');

 // KONTEKS FILTER GLOBAL (dibawa dari toolbar)
 $ctx = request()->only(['classroom_id','student_id','program_id']);

 // Pre-compute questions data for JS (arrow functions break @json directive)
 $questionsJson = json_encode($qs->mapWithKeys(fn($q) => [
     $q->id => [
         'id' => $q->id,
         'type' => $q->type,
         'grading' => $q->grading,
         'points' => (int)$q->points,
         'prompt' => $q->prompt,
         'options' => $q->options->map(fn($o) => ['text' => $o->text, 'is_correct' => $o->is_correct])->values(),
     ]
 ]));
@endphp

@once
<style>
 .menu-item{display:flex;align-items:center;gap:.65rem;padding:.55rem .75rem;border-radius:.75rem;font-size:.9rem;line-height:1.2}
 .menu-item:hover{background:rgba(15,23,42,.06)}
 .dark .menu-item:hover{background:rgba(148,163,184,.14)}
 .mi-divider{margin:.4rem .25rem;border-top:1px solid rgba(148,163,184,.28)}
 .dropdown-layer{position:fixed;inset:0;pointer-events:none;z-index:70}
 .dropdown-menu{pointer-events:auto;min-width:18rem;max-width:22rem;border-radius:1rem; box-shadow:0 10px 20px rgba(2,6,23,.12),0 6px 12px rgba(2,6,23,.10)}
 .modal-backdrop{position:fixed;inset:0;background:rgba(15,23,42,.45);backdrop-filter:blur(2px);z-index:60}
 .chip{display:inline-flex;align-items:center;height:1.5rem;padding:0 .5rem;border-radius:9999px;font-size:.68rem;font-weight:700}
 .acc-excel{color:#146C43;background:#E8F5EE}
 .acc-word{color:#185ABD;background:#E8F0FE}
 .acc-pdf{color:#C62828;background:#FEECEC}
 .acc-key{color:#7C3AED;background:#F3E8FF}
 .acc-tpl{color:#0EA5E9;background:#EAF6FE}
</style>
@endonce

<div class="card-gamify overflow-hidden" variant="cool" density="soft" position="top-left" layout="split"
 title="Builder Soal" subtitle="{{ $asgTitle }}" class="rounded-3xl">
 <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 text-center">
 <div>
  <div class="text-xs text-slate-500 ">Total Soal</div>
  <div class="mt-0.5 text-xl font-bold text-slate-900 ">{{ $totalQ }}</div>
 </div>
 <div>
  <div class="text-xs text-slate-500 ">Otomatis</div>
  <div class="mt-0.5 text-xl font-bold text-emerald-600 ">{{ $autoCount }}</div>
 </div>
 <div>
  <div class="text-xs text-slate-500 ">Manual</div>
  <div class="mt-0.5 text-xl font-bold text-amber-600 ">{{ $manualCnt }}</div>
 </div>
 <div>
  <div class="text-xs text-slate-500 ">Total Poin</div>
  <div class="mt-0.5 text-xl font-bold text-slate-900 ">{{ $sumPoints }}</div>
 </div>

 <div class="flex items-center justify-center gap-1.5">
  @if(!empty($ctx['classroom_id']))
  <span class="chip acc-tpl">Kelas #{{ (int)$ctx['classroom_id'] }}</span>
  @endif
  @if(!empty($ctx['student_id']))
  <span class="chip acc-excel">Siswa #{{ (int)$ctx['student_id'] }}</span>
  @endif
 </div>
 </div>

 {{-- Include the hero section actions from the original file --}}
 {{-- (This would include the import, export, and other action buttons) --}}
</div>
@endsection

@section('content')
<div class="space-y-6">

 {{-- FLASH --}}
 @if (session('status'))
 <div class="bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px-12px rgba(0,0,0,.04)] rounded-2xl px-4 py-3 text-sm text-sky-700300">
  {{ session('status') }}
 </div>
 @endif
 @if (session('success'))
 <div class="bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px-12px rgba(0,0,0,.04)] ring-1 ring-emerald-600/20400/20 rounded-2xl px-4 py-3 text-sm text-emerald-700 ">
  {{ session('success') }}
 </div>
 @endif

 {{-- DAFTAR SOAL --}}
 <div class="card-soft" variant="default" density="soft" position="bottom-left" class="!p-0">
 <div class="p-4 sm:p-6">
 <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-4">
 <div class="flex items-center gap-3">
 <h3 class="text-base sm:text-lg font-semibold text-slate-900 ">
  Daftar Soal <span class="font-normal text-slate-500 ">({{ $totalQ }})</span>
 </h3>
 </div>
 <p class="hidden md:block text-[12px] text-slate-500 ">Drag ⠿ untuk mengubah urutan</p>
 </div>

 <ol id="q-list" class="space-y-3">
  @forelse($assignment->questions as $q)
  <li class="rounded-2xl ring-1 ring-slate-900/10 bg-white/80 backdrop-blur-sm"
  data-id="{{ $q->id }}"
  data-type="{{ $q->type }}"
  data-grading="{{ $q->grading }}"
  data-points="{{ (int)$q->points }}"
  data-prompt="{{ e($q->prompt) }}">
  <div class="relative p-3 sm:p-4 grid grid-cols-[auto,auto,1fr] gap-3">
  <div class="shrink-0">
  <span class="inline-flex items-center justify-center h-8 w-8 sm:h-9 sm:w-9 rounded-full text-[12px] sm:text-[13px] font-bold bg-slate-200 text-slate-800700 ">{{ $loop->iteration }}</span>
  </div>
  <div class="min-w-0">
  <span class="handle absolute top-2 right-2 cursor-move text-slate-400 hover:text-slate-600 text-lg select-none">⠿</span>

  <div class="text-[15px] leading-[1.6] text-slate-900 ">{!! nl2br(e($q->prompt)) !!}</div>

  <div class="mt-2 flex flex-wrap items-center gap-2">
   <span class="inline-flex h-6 items-center px-2 rounded-full bg-slate-100 text-slate-700 text-[11px]">{{ $q->points }} Poin</span>
   <span class="inline-flex h-6 items-center px-2 rounded-full bg-sky-100 text-sky-700500/20300 text-[11px]">{{ strtoupper(str_replace('_',' ', $q->type)) }}</span>
   <span class="inline-flex h-6 items-center px-2 rounded-full text-[11px] {{ $q->grading === 'auto' ? 'bg-emerald-100 text-emerald-700500/20 ' : 'bg-amber-100 text-amber-700500/20 ' }}">{{ $q->grading === 'auto' ? 'Otomatis' : 'Manual' }}</span>
  </div>

  @if($q->options->isNotEmpty())
  <ul class="mt-2 space-y-1.5">
   @foreach($q->options as $opt)
   <li class="flex items-start gap-2 text-[15px] leading-6 {{ $opt->is_correct ? 'font-semibold text-emerald-700 ' : 'text-slate-700 ' }}">
   @if($opt->is_correct)
    <svg class="mt-[5px] w-[14px] h-[14px] shrink-0" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
   @else
    <span class="mt-[6px] block w-[12px] h-[12px] rounded-full ring-2 ring-slate-300600"></span>
   @endif
   <span class="break-words">{{ $opt->text }}</span>
   </li>
   @endforeach
  </ul>
  @endif

  {{-- CRUD Actions: Edit & Hapus --}}
  <div class="mt-3 flex flex-wrap gap-2">
   <button
   type="button"
   class="px-4 py-2.5 rounded-lg text-xs font-semibold bg-white ring-1 ring-slate-900/10 hover:bg-slate-50 "
   onclick="editQuestionById({{ $q->id }})">
   Edit
   </button>

   <form method="POST"
   action="{{ route('teacher.assignments.questions.destroy', array_merge(['assignment'=>$assignment->id,'question'=>$q->id], $ctx)) }}"
   onsubmit="return confirm('Hapus soal ini? Tindakan ini tidak bisa dibatalkan.')">
   @csrf
   @method('DELETE')
   <button class="px-4 py-2.5 rounded-lg text-xs font-semibold bg-rose-600 text-white hover:bg-rose-500">
   Hapus
   </button>
   </form>
  </div>
  </div>
  </div>
  </li>
  @empty
  <p class="text-slate-500 text-sm p-4 text-center">Belum ada soal.</p>
  @endforelse
 </ol>
 </div>
 </div>
</div>

{{-- ===== CLEAN EDIT MODAL ===== --}}
<div id="edit-question-modal" class="hidden">
    <div class="fixed inset-0 z-[80] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeEditModal()"></div>
        <div class="relative w-full max-w-2xl rounded-2xl bg-white ring-1 ring-slate-900/10 overflow-hidden">
            <div class="px-5 py-3 border-b border-slate-900/10 flex items-center justify-between">
                <h3 class="text-base font-semibold">Edit Soal</h3>
                <button onclick="closeEditModal()" class="p-2 rounded-lg hover:bg-slate-100">✕</button>
            </div>

            <form id="edit-question-form" onsubmit="submitEditForm(event)">
                <div class="p-5 space-y-4">
                    <div>
                        <label class="text-sm font-semibold">Pertanyaan / Perintah</label>
                        <textarea id="edit-prompt" rows="4" class="mt-1 w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px-12px rgba(0,0,0,.04)] ring-1 ring-slate-900/10 p-2 text-sm" required></textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="text-sm font-semibold">Poin</label>
                            <input type="number" id="edit-points" min="1" class="mt-1 w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px-12px rgba(0,0,0,.04)] ring-1 ring-slate-900/10 p-2 text-sm" required>
                        </div>
                        <div>
                            <label class="text-sm font-semibold">Penilaian</label>
                            <select id="edit-grading" class="mt-1 w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px-12px rgba(0,0,0,.04)] ring-1 ring-slate-900/10 p-2 text-sm">
                                <option value="auto">Otomatis</option>
                                <option value="manual">Manual</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-sm font-semibold">Tipe Soal</label>
                            <input id="edit-type" class="mt-1 w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px-12px rgba(0,0,0,.04)] ring-1 ring-slate-900/10 p-2 text-sm bg-slate-50" disabled>
                        </div>
                    </div>

                    <div id="edit-options-wrapper" class="hidden p-3 rounded-2xl bg-slate-50 ring-1 ring-slate-900/5">
                        <div class="flex items-center justify-between">
                            <div class="text-sm font-semibold">Opsi Jawaban</div>
                            <button type="button" onclick="addEditOption()" class="px-2 py-1 rounded-md text-xs bg-indigo-600 text-white hover:bg-indigo-500">+ Opsi</button>
                        </div>
                        <div id="edit-options" class="mt-2 space-y-2"></div>
                    </div>

                    <div id="edit-error" class="rounded-lg border border-rose-300 bg-rose-50 text-rose-700 text-sm px-3 py-2 hidden"></div>
                </div>

                <div class="px-5 py-4 border-t border-slate-900/10 flex justify-end gap-2">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2.5 rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px-12px rgba(0,0,0,.04)] ring-1 ring-slate-900/10 text-sm font-semibold">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-2xl bg-brand-600 text-white font-semibold hover:bg-brand-500">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Edit Question Modal - Clean JavaScript approach
let currentEditQuestion = null;

// Store all question data as a JS object (pre-computed in PHP)
const questionsData = {!! $questionsJson !!};

function editQuestionById(id) {
    const q = questionsData[id];
    if (q) {
        window.dispatchEvent(new CustomEvent('edit-question', {
            detail: q
        }));
    }
}

function dispatchEditEvent(id, type, grading, points, prompt, options) {
    window.dispatchEvent(new CustomEvent('edit-question', {
        detail: { id, type, grading, points, prompt, options }
    }));
}

function openEditModal(payload) {
    currentEditQuestion = payload;

    document.getElementById('edit-prompt').value = payload.prompt || '';
    document.getElementById('edit-points').value = payload.points || 1;
    document.getElementById('edit-grading').value = payload.grading || 'auto';
    document.getElementById('edit-type').value = payload.type || '';

    const optWrap = document.getElementById('edit-options-wrapper');
    const optBox = document.getElementById('edit-options');

    if (payload.type === 'multiple_choice' || payload.type === 'true_false') {
        optWrap.classList.remove('hidden');
        optBox.innerHTML = '';

        const opts = Array.isArray(payload.options) && payload.options.length
            ? payload.options
            : (payload.type === 'true_false'
                ? [{text:'True', is_correct:false},{text:'False', is_correct:false}]
                : [{text:''},{text:''}]);

        opts.forEach(o => {
            optBox.appendChild(createEditOptionRow(o.text || '', !!o.is_correct));
        });
    } else {
        optWrap.classList.add('hidden');
        optBox.innerHTML = '';
    }

    document.getElementById('edit-question-modal').classList.remove('hidden');
}

function closeEditModal() {
    document.getElementById('edit-question-modal').classList.add('hidden');
    currentEditQuestion = null;
}

function createEditOptionRow(text, checked) {
    const div = document.createElement('div');
    div.className = 'flex items-center gap-2';

    const safeText = (text || '').replace(/"/g, '&quot;');

    div.innerHTML = `
        <input type="text" class="flex-1 rounded-lg bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px-12px rgba(0,0,0,.04)] ring-1 ring-slate-900/10 p-2 text-sm"
               placeholder="Teks opsi" value="${safeText}">
        <label class="text-sm flex items-center gap-1.5">
            <input type="radio" name="edit_correct" ${checked ? 'checked' : ''}> Benar
        </label>
        <button type="button" onclick="this.closest('.flex.items-center.gap-2').remove()" class="px-2 rounded-lg text-xs ring-1 ring-slate-900/10">Hapus</button>
    `;
    return div;
}

function addEditOption() {
    if (currentEditQuestion && currentEditQuestion.type === 'multiple_choice') {
        document.getElementById('edit-options').appendChild(createEditOptionRow('', false));
    }
}

async function submitEditForm(e) {
    e.preventDefault();

    const errBox = document.getElementById('edit-error');
    errBox.classList.add('hidden');
    errBox.textContent = '';

    const prompt = document.getElementById('edit-prompt').value.trim();
    const points = parseInt(document.getElementById('edit-points').value || '1', 10);
    const grading = document.getElementById('edit-grading').value;

    if (!prompt) {
        errBox.textContent = 'Prompt tidak boleh kosong.';
        errBox.classList.remove('hidden');
        return;
    }
    if (points < 1) {
        errBox.textContent = 'Poin minimal 1.';
        errBox.classList.remove('hidden');
        return;
    }

    const fd = new FormData();
    fd.append('_method', 'PATCH');
    fd.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
    fd.append('prompt', prompt);
    fd.append('points', String(points));
    fd.append('grading', grading);

    if (currentEditQuestion.type === 'multiple_choice' || currentEditQuestion.type === 'true_false') {
        const rows = Array.from(document.querySelectorAll('#edit-options .flex.items-center.gap-2'));
        if (rows.length < 2) {
            errBox.textContent = 'Minimal 2 opsi.';
            errBox.classList.remove('hidden');
            return;
        }

        let correct = -1;
        rows.forEach((row, i) => {
            const text = row.querySelector('input[type="text"]').value.trim();
            const isC = row.querySelector('input[type="radio"]').checked;
            if (!text) correct = -2;
            fd.append(`options[${i}][text]`, text);
            fd.append(`options[${i}][is_correct]`, Number(isC));
            if (isC) correct = i;
        });

        if (correct === -2) {
            errBox.textContent = 'Masih ada opsi kosong.';
            errBox.classList.remove('hidden');
            return;
        }
        if (correct < 0) {
            errBox.textContent = 'Pilih opsi benar.';
            errBox.classList.remove('hidden');
            return;
        }
    }

    const assignmentId = {{ $assignment->id }};
    const url = new URL('/teacher/assignments/' + assignmentId + '/questions/' + currentEditQuestion.id);

    @php $ctx = request()->only(['classroom_id','student_id','program_id']); @endphp
    @php foreach (($ctx ?? []) as $k => $v): @endphp
        url.searchParams.set('{{ $k }}', '{{ $v }}');
    @php endforeach; @endphp

    try {
        const res = await fetch(url, { method: 'POST', body: fd });
        if (!res.ok) throw new Error(await res.text() || 'Gagal menyimpan perubahan.');
        window.location.reload();
    } catch (error) {
        errBox.textContent = error?.message || 'Gagal menyimpan perubahan.';
        errBox.classList.remove('hidden');
    }
}

// Listen for edit-question event
window.addEventListener('edit-question', (e) => {
    openEditModal(e.detail);
});
</script>
@endsection
