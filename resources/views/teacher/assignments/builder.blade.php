{{-- resources/views/teacher/assignments/builder.blade.php --}}
@php use Illuminate\Support\Facades\Storage; @endphp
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
 /* dropdown via fixed layer to avoid clipping */
 .dropdown-layer{position:fixed;inset:0;pointer-events:none;z-index:70}
 .dropdown-menu{pointer-events:auto;min-width:18rem;max-width:22rem;border-radius:1rem;
 box-shadow:0 10px 20px rgba(2,6,23,.12),0 6px 12px rgba(2,6,23,.10)}
 .modal-backdrop{position:fixed;inset:0;background:rgba(15,23,42,.45);backdrop-filter:blur(2px);z-index:60}
 .chip{display:inline-flex;align-items:center;height:1.5rem;padding:0 .5rem;border-radius:9999px;font-size:.68rem;font-weight:700}
 .acc-excel{color:#146C43;background:#E8F5EE}
 .acc-word{color:#185ABD;background:#E8F0FE}
 .acc-pdf{color:#C62828;background:#FEECEC}
 .acc-key{color:#BEA58A;background:#F0EAE4}
 .acc-tpl{color:#8BAA8B;background:#EDE6DC}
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
  <div class="mt-0.5 text-xl font-bold text-[#6B8A6B] ">{{ $autoCount }}</div>
 </div>
 <div>
  <div class="text-xs text-slate-500 ">Manual</div>
  <div class="mt-0.5 text-xl font-bold text-[#B8A080] ">{{ $manualCnt }}</div>
 </div>
 <div>
  <div class="text-xs text-slate-500 ">Total Poin</div>
  <div class="mt-0.5 text-xl font-bold text-slate-900 ">{{ $sumPoints }}</div>
 </div>

 {{-- Badge konteks di hero (jika ada) --}}
 <div class="flex items-center justify-center gap-1.5">
  @if(!empty($ctx['classroom_id']))
  <span class="chip acc-tpl">Kelas #{{ (int)$ctx['classroom_id'] }}</span>
  @endif
  @if(!empty($ctx['student_id']))
  <span class="chip acc-excel">Siswa #{{ (int)$ctx['student_id'] }}</span>
  @endif
 </div>
 </div>

 @section('actions')
 <div x-data="{
  openImp:false, openAiken:false, openExp:false,
  expPos:{top:0,left:0,width:0},
  toggleExp($refs){
   this.openExp = !this.openExp;
   if(this.openExp){
   const r = $refs.expBtn.getBoundingClientRect();
   this.expPos = { top: r.bottom + window.scrollY + 8, left: r.left + window.scrollX, width: r.width };
   }
  }
  }"
  class="flex flex-wrap gap-2 justify-end items-center">

  {{-- NEW: Kelola Audiens --}}
  @if (Route::has('teacher.assignments.audience.edit'))
  <a href="{{ route('teacher.assignments.audience.edit', $assignment->id) }}"
  class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl text-white font-semibold shadow-sm transition" style="background:var(--grad-oak-walnut)">
  <svg viewBox="0 0 24 24" class="w-5 h-5"><path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2M9 7a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
  Kelola Audiens
  </a>
  @endif

  {{-- AUTO-GRADE --}}
  @if($qs->where('grading','auto')->isNotEmpty() && Route::has('teacher.assignments.autograde'))
  <form method="post" action="{{ route('teacher.assignments.autograde', array_merge(['assignment'=>$assignment->id], $ctx)) }}">
  @csrf
  <button class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl text-white font-semibold shadow-sm transition" style="background:var(--grad-maple-cherry)">
   <x-icon name="clipboard-check" class="w-5 h-5" /> Nilai Otomatis Semua
  </button>
  </form>
  @endif

	 {{-- IMPORT EXCEL --}}
	 @if(Route::has('teacher.assignments.import'))
	 <form method="POST" action="{{ route('teacher.assignments.import', array_merge(['assignment'=>$assignment->id], $ctx)) }}" enctype="multipart/form-data" class="inline-flex">
	  @csrf
	  <label class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl text-white font-semibold shadow-sm transition cursor-pointer" style="background:var(--grad-maple-cherry)">
	   <svg viewBox="0 0 24 24" class="w-5 h-5"><path d="M7 3h7l5 5v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1zm7 1v4h4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M12 11v6M9 14l3-3 3 3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
	   Import Excel
	   <input type="file" name="file" accept=".xlsx,.xls,.csv" class="hidden" onchange="this.form.submit()">
	  </label>
	 </form>
	 @endif

  {{-- IMPORT (Aiken) --}}
  @php $hasAiken = Route::has('teacher.assignments.import.aiken'); @endphp
  <button type="button"
  @click="openAiken = true"
  class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl text-white font-semibold shadow-sm transition" style="background:var(--grad-teak-elm)">
  <svg viewBox="0 0 24 24" class="w-5 h-5"><path d="M7 3h7l5 5v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1zm7 1v4h4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
  Paste Aiken
  @unless($hasAiken)
  <span class="ml-2 text-[11px] px-2 py-0.5 rounded-full bg-[#F5EEE5] text-[#B8A080] px-3 py-1 text-xs font-bold">route missing</span>
  @endunless
  </button>

  {{-- MODAL: Paste Aiken --}}
  <template x-if="openAiken">
  <div class="fixed inset-0 z-[70] flex items-center justify-center p-5 sm:p-6" @keydown.escape.window="openAiken=false">
  <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="openAiken=false"></div>
  <div class="relative w-full max-w-screen-lg my-6 rounded-2xl bg-white ring-1 ring-slate-900/10 overflow-hidden"
   x-data="{
   ex: {
    mcq: `Question: Ibu kota Indonesia adalah ...?
A. Bandung
B. Jakarta
C. Surabaya
Answer: B`,
    tf_true: `Question: Air membeku pada 0 derajat Celcius.
Answer: TRUE`,
    tf_false: `Question: Matahari terbit dari barat.
Answer: FALSE`,
    short_exact: `Type: short_answer
Mode: exact
Question: 2 + 2 = ?
Answers: 4, empat`,
    essay: `Question: Jelaskan proses terjadinya hujan.`,
    upload: `Type: file_upload
Question: Unggah laporan praktikum dalam format PDF.`,
    matching: `Type: matching
Question: Jodohkan pasangan berikut.
Pairs: Ibu=Mother; Ayah=Father; Kakek=Grandfather`
   },
   fill(key){ const ta=$refs.aikenTA; if(ta){ ta.value=this.ex[key]; ta.focus(); }
    const mode=$refs.modeSel; if(mode){ mode.value='append'; }}
   }"
   style="max-height:88vh;">
   <div class="flex items-center justify-between px-6 py-4 border-b border-slate-900/10">
   <h3 class="text-base font-semibold">Import dengan Paste (Format Aiken)</h3>
   <button @click="openAiken=false" class="p-2 rounded-lg hover:bg-slate-100:bg-slate-800">
   <svg viewBox="0 0 24 24" class="w-5 h-5"><path d="M6 6l12 12M18 6L6 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
   </button>
   </div>

   <form method="POST"
   action="{{ $hasAiken ? route('teacher.assignments.import.aiken', array_merge(['assignment'=>$assignment->id], $ctx)) : '#' }}"
   class="overflow-y-auto" style="max-height: calc(88vh - 56px - 64px);">
   @csrf
   <div class="grid grid-cols-1 md:grid-cols-2 gap-5 px-6 py-5">
   <div class="flex flex-col">
   <label class="text-sm font-semibold">Teks Aiken</label>
   <div class="mt-1">
    <textarea x-ref="aikenTA" name="aiken" required
     class="w-full h-[46vh] md:h-[56vh] p-3 bg-white/70 text-sm font-mono outline-none rounded-2xl ring-1 ring-slate-900/5 "
     placeholder="Question: ....&#10;A. ....&#10;B. ....&#10;Answer: A"></textarea>
   </div>

   <div class="mt-3">
    <label class="block text-sm font-semibold">Mode</label>
    <select x-ref="modeSel" name="mode"
     class="mt-1 w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] bg-white/70 p-2 text-sm">
    <option value="append">Append (tambah baru)</option>
    <option value="replace">Replace (hapus semua lalu isi dari teks)</option>
    </select>
   </div>
   </div>

   <div class="flex flex-col">
   <div class="text-sm font-semibold mb-2">
    Contoh cepat <span class="text-slate-500 ">(klik tombol untuk mengisi)</span>
   </div>

   <div class="space-y-3 overflow-auto pr-1" style="max-height: 64vh;">
    @php
    $card='p-3 rounded-lg bg-slate-50 ring-1 ring-slate-900/5 ';
    $btn='text-xs px-2 py-1 rounded-md bg-brand-600 text-white hover:bg-brand-500';
    $pre='text-[12.5px] font-mono leading-relaxed text-slate-700 whitespace-pre-wrap';
    $head='flex items-center justify-between mb-1';
    $title='text-[13px] font-semibold';
    @endphp

    <div class="{{ $card }}">
    <div class="{{ $head }}">
    <div class="{{ $title }}">Pilihan Ganda</div>
    <button type="button" @click="fill('mcq')" class="{{ $btn }}">Gunakan</button>
    </div>
<pre class="{{ $pre }}">Question: Ibu kota Indonesia adalah ...?
A. Bandung
B. Jakarta
C. Surabaya
Answer: B</pre>
    </div>

    <div class="{{ $card }}"><div class="{{ $head }}"><div class="{{ $title }}">True</div><button type="button" @click="fill('tf_true')" class="{{ $btn }}">Gunakan</button></div>
<pre class="{{ $pre }}">Question: Air membeku pada 0 derajat Celcius.
Answer: TRUE</pre></div>

    <div class="{{ $card }}"><div class="{{ $head }}"><div class="{{ $title }}">False</div><button type="button" @click="fill('tf_false')" class="{{ $btn }}">Gunakan</button></div>
<pre class="{{ $pre }}">Question: Matahari terbit dari barat.
Answer: FALSE</pre></div>

    <div class="{{ $card }}"><div class="{{ $head }}"><div class="{{ $title }}">Jawaban Singkat</div><button type="button" @click="fill('short_exact')" class="{{ $btn }}">Gunakan</button></div>
<pre class="{{ $pre }}">Type: short_answer
Mode: exact
Question: 2 + 2 = ?
Answers: 4, empat</pre></div>

    <div class="{{ $card }}"><div class="{{ $head }}"><div class="{{ $title }}">Esai</div><button type="button" @click="fill('essay')" class="{{ $btn }}">Gunakan</button></div>
<pre class="{{ $pre }}">Question: Jelaskan proses terjadinya hujan.</pre></div>

    <div class="{{ $card }}"><div class="{{ $head }}"><div class="{{ $title }}">Unggah File</div><button type="button" @click="fill('upload')" class="{{ $btn }}">Gunakan</button></div>
<pre class="{{ $pre }}">Type: file_upload
Question: Unggah laporan praktikum dalam format PDF.</pre></div>

    <div class="{{ $card }}"><div class="{{ $head }}"><div class="{{ $title }}">Menjodohkan</div><button type="button" @click="fill('matching')" class="{{ $btn }}">Gunakan</button></div>
<pre class="{{ $pre }}">Type: matching
Question: Jodohkan pasangan berikut.
Pairs: Ibu=Mother; Ayah=Father; Kakek=Grandfather</pre></div>
   </div>
   </div>
   </div>

   <div class="px-6 py-4 border-t border-slate-900/10 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
   <button type="button" @click="openAiken=false"
    class="px-4 py-2.5 rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] text-sm font-semibold hover:bg-slate-100 transition-colors ">Batal</button>
   <button type="submit"
    class="px-5 py-2.5 rounded-2xl text-white font-semibold shadow-sm transition" style="background:var(--grad-oak-walnut)"
    @if(!$hasAiken) disabled title="Route belum ada" @endif>Import</button>
   </div>
   </form>
  </div>
  </div>
  </template>

  {{-- EXPORT --}}
  @if (
  Route::has('teacher.assignments.export.excel') ||
  Route::has('teacher.assignments.export.word') ||
  Route::has('teacher.assignments.export.pdf') ||
  Route::has('teacher.assignments.export.key') ||
  Route::has('teacher.assignments.export.template') ||
  Route::has('teacher.assignments.export.template.type')
  )
  <button type="button" x-ref="expBtn" @click="toggleExp($refs)"
  class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl text-white font-semibold shadow-sm transition" style="background:var(--grad-walnut-maple)">
  <svg viewBox="0 0 24 24" class="w-5 h-5"><path d="M12 3v12m0 0l4-4m-4 4l-4-4M4 21h16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
  Export
  <svg class="w-4 h-4 opacity-80" viewBox="0 0 20 20" fill="currentColor"><path d="M5.23 7.21a.75.75 0 011.06.02L10 11.29l3.71-4.06a.75.75 0 111.1 1.02l-4.25 4.65a.75.75 0 01-1.1 0L5.21 8.27a.75.75 0 01.02-1.06z"/></svg>
  </button>

  <div class="dropdown-layer bg-black/30 backdrop-blur-sm" x-show="openExp" x-transition.opacity @click="openExp=false" aria-hidden="true"></div>
  <div class="dropdown-layer bg-black/30 backdrop-blur-sm" x-show="openExp" x-transition @keydown.escape.window="openExp=false" style="z-index:75;">
  <div class="dropdown-menu bg-white ring-1 ring-slate-900/10 p-2"
   :style="`top:${expPos.top}px;left:${expPos.left}px;min-width:${Math.max(260, expPos.width)}px`"
   @click.outside="openExp=false">
   @if (Route::has('teacher.assignments.export.excel'))
   <a class="menu-item" href="{{ route('teacher.assignments.export.excel', array_merge(['assignment'=>$assignment->id], $ctx)) }}">
   <svg viewBox="0 0 24 24" class="w-5 h-5"><path d="M4 4h9a1 1 0 0 1 1 1v2h6v12a1 1 0 0 1-1 1H4V4z" fill="currentColor" opacity=".08"/><path d="M8 9l4 6m0-6l-4 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
   Excel (Questions) <span class="ml-auto chip acc-excel">.xlsx</span>
   </a>
   @endif
   @if (Route::has('teacher.assignments.export.word'))
   <a class="menu-item" href="{{ route('teacher.assignments.export.word', array_merge(['assignment'=>$assignment->id], $ctx)) }}">
   <svg viewBox="0 0 24 24" class="w-5 h-5"><path d="M4 5a1 1 0 0 1 1-1h9l5 5v10a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V5z" fill="currentColor" opacity=".08"/><path d="M7 9l1.5 6L11 9l2.5 6L17 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
   Word (Docx) <span class="ml-auto chip acc-word">.docx</span>
   </a>
   @endif
   @if (Route::has('teacher.assignments.export.pdf'))
   <a class="menu-item" href="{{ route('teacher.assignments.export.pdf', array_merge(['assignment'=>$assignment->id], $ctx)) }}">
   <svg viewBox="0 0 24 24" class="w-5 h-5"><path d="M6 4h12a2 2 0 0 1 2 2v5H6V4zM6 13h16v5a2 2 0 0 1-2 2H6v-7z" fill="currentColor" opacity=".08"/><path d="M8 8h4m-4 8h8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
   PDF Naskah <span class="ml-auto chip acc-pdf">PDF</span>
   </a>
   @endif
   @if (Route::has('teacher.assignments.export.key'))
   <a class="menu-item" href="{{ route('teacher.assignments.export.key', array_merge(['assignment'=>$assignment->id], $ctx)) }}">
   <svg viewBox="0 0 24 24" class="w-5 h-5"><path d="M15 7a4 4 0 1 0-3.464 3.95L16 16h2l2 2 2-2-2-2v-2l-3.05-3.05A3.99 3.99 0 0 0 15 7z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
   PDF Kunci Jawaban <span class="ml-auto chip acc-key">Kunci</span>
   </a>
   @endif

   <div class="mi-divider"></div>

   @if (Route::has('teacher.assignments.export.template'))
   <a class="menu-item" href="{{ route('teacher.assignments.export.template', array_merge(['assignment'=>$assignment->id], $ctx)) }}">
   <svg viewBox="0 0 24 24" class="w-5 h-5"><path d="M4 6h16M4 12h10M4 18h7" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M18 10l3 3-3 3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
   Template (Semua Tipe) <span class="ml-auto chip acc-tpl">Guide</span>
   </a>
   @endif

   @if (Route::has('teacher.assignments.export.template.type'))
   <div class="mt-1 px-2 text-[11px] uppercase tracking-wide text-slate-400">Template per Tipe</div>
   <div class="grid grid-cols-2 gap-1 p-2">
   @foreach (['multiple_choice'=>'Pilihan Ganda','true_false'=>'Benar/Salah','short_answer'=>'Jawaban Singkat','essay'=>'Esai','file_upload'=>'Unggah File','matching'=>'Menjodohkan'] as $t => $label)
    <a class="menu-item" href="{{ route('teacher.assignments.export.template.type', array_merge(['assignment'=>$assignment->id,'type'=>$t], $ctx)) }}">
    <svg viewBox="0 0 24 24" class="w-4 h-4"><path d="M12 6.5a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm0 5a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm0 5a1.5 1.5 0 110 3 1.5 1.5 0 010-3z" fill="currentColor"/></svg>
    {{ $label }}
    </a>
   @endforeach
   </div>
   @endif
  </div>
  </div>
  @endif

  @if (Route::has('teacher.assignments.index'))
  <a href="{{ route('teacher.assignments.index', $ctx) }}"
  class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl text-white font-semibold shadow-sm transition" style="background:var(--grad-walnut-maple)">
  <svg viewBox="0 0 24 24" class="w-5 h-5"><path d="M5 13l4 4L19 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
  Selesai
  </a>
  @endif
 </div>
 @endsection
</div>
@endsection

@section('content')
<div class="space-y-6">

 {{-- ===== SOAL KERTAS ===== --}}
 <div x-data="{ showUpload: {{ $assignment->paper_file_path ? 'false' : 'true' }} }"
  class="bg-white rounded-3xl ring-1 ring-slate-900/10 p-5 border-l-4 border-l-amber-400">
  <div class="flex flex-wrap items-start justify-between gap-3 mb-3">
   <div>
    <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
     <span class="text-base">📄</span> Soal Kertas
     <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-[#F5EEE5] text-[#B8A080]">Opsional</span>
    </h3>
    <p class="text-xs text-slate-400 mt-0.5">Upload PDF/gambar soal agar siswa bisa download & jawab secara manual, lalu upload foto/scan jawaban mereka.</p>
   </div>
   @if($assignment->paper_file_path)
   <div class="flex items-center gap-2 shrink-0">
    <a href="{{ Storage::url($assignment->paper_file_path) }}" target="_blank"
     class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold bg-[#F5EEE5] text-[#7A6548] border border-[#D4C4B0] hover:bg-[#F5EEE5] transition-colors">
     <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
     Preview
    </a>
    <button @click="showUpload = !showUpload" type="button"
     class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 transition-colors">
     Ganti File
    </button>
    <form method="POST" action="{{ route('teacher.assignments.paper.delete', $assignment->id) }}"
     onsubmit="return confirm('Hapus file soal kertas ini?')">
     @csrf @method('DELETE')
     <button class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold bg-[#F5EEE5] text-[#C49A72] border border-[#E8DFD0] hover:bg-[#F5EEE5] transition-colors">
      <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>
      Hapus
     </button>
    </form>
   </div>
   @endif
  </div>

  {{-- Current file info --}}
  @if($assignment->paper_file_path)
  <div class="flex items-center gap-3 p-3 rounded-2xl bg-[#F5EEE5] border border-[#D4C4B0] mb-3">
   @php
    $ext = pathinfo($assignment->paper_file_path, PATHINFO_EXTENSION);
    $isPdf = strtolower($ext) === 'pdf';
   @endphp
   <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ $isPdf ? 'bg-[#F5EEE5]' : 'bg-[#EDE6DC]' }}">
    <span class="text-lg">{{ $isPdf ? '📋' : '🖼️' }}</span>
   </div>
   <div class="min-w-0 flex-1">
    <p class="text-sm font-bold text-slate-800">File soal aktif</p>
    <p class="text-xs text-slate-500 truncate">{{ basename($assignment->paper_file_path) }}</p>
   </div>
   <span class="text-xs font-bold px-2 py-1 rounded-lg bg-[#EDE6DC] text-[#6B8A6B]">✓ Aktif</span>
  </div>
  @endif

  {{-- Upload form --}}
  <div x-show="showUpload" x-cloak>
   <form method="POST" action="{{ route('teacher.assignments.paper.upload', $assignment->id) }}"
    enctype="multipart/form-data"
    x-data="{ dragging: false, fileName: '' }"
    @dragover.prevent="dragging = true"
    @dragleave.prevent="dragging = false"
    @drop.prevent="dragging = false; const f = $event.dataTransfer.files[0]; if(f){ fileName = f.name; $refs.fileInput.files = $event.dataTransfer.files; }">
    @csrf
    <label
     class="flex flex-col items-center justify-center w-full h-32 rounded-2xl border-2 border-dashed cursor-pointer transition-colors"
     :class="dragging ? 'border-amber-400 bg-[#F5EEE5]' : 'border-slate-200 bg-slate-50 hover:border-amber-300 hover:bg-[#F5EEE5]/50'">
     <div class="text-center">
      <p class="text-2xl mb-1">📁</p>
      <p x-show="!fileName" class="text-sm font-semibold text-slate-600">Klik atau drag file soal di sini</p>
      <p x-show="fileName" class="text-sm font-bold text-[#7A6548]" x-text="fileName"></p>
      <p class="text-xs text-slate-400 mt-0.5">PDF, JPG, PNG — maks 20 MB</p>
     </div>
     <input type="file" name="paper_file" x-ref="fileInput" accept=".pdf,.jpg,.jpeg,.png,.webp" class="hidden"
      @change="fileName = $event.target.files[0]?.name || ''">
    </label>
    <button type="submit"
     class="mt-3 w-full px-4 py-2.5 rounded-2xl text-white text-sm font-bold transition-all"
     style="background:var(--grad-oak-walnut)"
     x-bind:disabled="!fileName" :class="fileName ? 'opacity-100' : 'opacity-40 cursor-not-allowed'">
     Upload Soal Kertas
    </button>
   </form>
  </div>

  @if(!$assignment->paper_file_path)
  <p class="mt-2 text-xs text-slate-400">Jika tidak diupload, tugas ini tetap bisa dikerjakan secara digital (soal builder di bawah).</p>
  @endif
 </div>

 {{-- FLASH --}}
 @if (session('status'))
 <div class="bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] rounded-2xl px-4 py-3 text-sm text-[#6B5B4A]300">
  {{ session('status') }}
 </div>
 @endif
 @if (session('success'))
 <div class="bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-[#D4C4B0] rounded-2xl px-4 py-3 text-sm text-[#6B8A6B] ">
  {{ session('success') }}
 </div>
 @endif
 @if (session('import_errors') && is_array(session('import_errors')) && count(session('import_errors')))
 <div class="bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-[#D4C4B0] rounded-2xl px-4 py-3 text-sm text-[#7A6548] ">
  <div class="font-semibold mb-1">Catatan Import:</div>
  <ul class="list-disc ml-5">
  @foreach (session('import_errors') as $err)
   <li>Baris/Blok {{ $err['row'] ?? $err['block'] ?? '?' }}: {{ $err['message'] ?? '' }}</li>
  @endforeach
  </ul>
 </div>
 @endif

 {{-- ==================== BATCH CREATOR PER-TIPE ==================== --}}
 <div class="card-soft" variant="default" density="soft" position="top-right" class="!p-0">
 <form id="batch-form" x-data="batchForm()" class="p-4 sm:p-6 space-y-4">
  @csrf

  {{-- Baris pengaturan batch --}}
  <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
  <div>
   <label class="text-sm font-semibold text-slate-700 ">Tipe Soal (1 batch)</label>
   <select class="mt-1 w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] bg-white/70 p-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400"
    x-model="type" @change="confirmResetIfNeeded()" aria-label="Pilih tipe soal">
   <option value="multiple_choice">Pilihan Ganda</option>
   <option value="true_false">Benar / Salah</option>
   <option value="short_answer">Jawaban Singkat</option>
   <option value="essay">Esai</option>
   <option value="file_upload">Unggah File</option>
	   <option value="matching">Menjodohkan</option>
   </select>
  </div>

  <div>
   <label class="text-sm font-semibold text-slate-700 ">Penilaian</label>
   <select class="mt-1 w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] bg-white/70 p-2 text-sm"
    x-model="grading">
   <option value="auto">Otomatis</option>
   <option value="manual">Manual</option>
   </select>
  </div>

  <div>
   <label class="text-sm font-semibold text-slate-700 ">Poin (tiap pertanyaan)</label>
   <input type="number" min="1" x-model.number="points"
    class="mt-1 w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] bg-white/70 p-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">
  </div>
  </div>

  {{-- Toolbar --}}
  <div class="flex flex-wrap items-center justify-between gap-2">
  <p class="text-[12px] text-slate-500 ">
   Tambah beberapa pertanyaan dengan <strong>tipe yang sama</strong>, lalu simpan sekali.
  </p>
  <div class="flex gap-2">
   <button type="button" @click="addQuestion()"
   class="inline-flex items-center gap-2 px-3 py-2 rounded-2xl text-white font-semibold shadow-sm transition" style="background:var(--grad-teak-elm)">
   + Tambah Pertanyaan
   </button>
   <button type="button" @click="submitBatch()"
   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl text-white font-semibold shadow-sm transition" style="background:var(--grad-oak-walnut)">
   Simpan Batch
   </button>
  </div>
  </div>

  {{-- Pesan error kecil --}}
  <template x-if="error">
  <div class="rounded-2xl border border-[#D4C4B0] bg-[#F5EEE5] text-[#C49A72] text-sm px-3 py-2500/10500/40300" x-text="error"></div>
  </template>

  {{-- REPEATER PERTANYAAN --}}
  <template x-for="(q, qi) in questions" :key="q.key">
  <div class="rounded-2xl p-3 sm:p-4 bg-white/80 ring-1 ring-slate-900/10 ">
   <div class="flex items-center justify-between gap-2">
   <div class="flex items-center gap-2">
    <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-slate-200 text-slate-800700 text-xs font-bold" x-text="qi+1"></span>
    <div class="text-sm font-semibold text-slate-900 ">Pertanyaan</div>
   </div>
   <button type="button" @click="removeQuestion(qi)"
    class="px-2.5 py-1.5 rounded-lg text-[12px] font-semibold ring-1 ring-[#D4C4B0] text-[#C49A72] hover:bg-[#F5EEE5]:bg-[#C49A72]/10"
    x-show="questions.length > 1">
    Hapus
   </button>
   </div>

   <div class="mt-3 space-y-3">
   <div>
    <label class="text-sm font-semibold text-slate-700 ">Pertanyaan / Perintah</label>
    <textarea rows="3" class="mt-1 w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] bg-white/70 p-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400"
     x-model="q.prompt" placeholder="Tulis pertanyaan di sini..." required></textarea>
   </div>

   {{-- OPSI untuk PG/TF --}}
   <template x-if="type==='multiple_choice' || type==='true_false'">
    <div class="space-y-2 p-3 rounded-2xl bg-slate-50 ring-1 ring-slate-900/5 ">
    <div class="flex items-center justify-between">
     <span class="text-sm font-semibold text-slate-700 ">Opsi Jawaban</span>
     <button type="button" x-show="type==='multiple_choice'" @click="addOption(qi)"
     class="inline-flex items-center gap-1.5 px-2 py-1 rounded-lg bg-[#C4A882] text-white text-xs font-semibold hover:bg-[#EDE6DC]">
     + Tambah Opsi
     </button>
    </div>

    <template x-for="(opt, oi) in q.options" :key="opt.key">
     <div class="flex items-center gap-2">
     <input class="flex-1 rounded-lg bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] bg-white/80 p-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400"
      placeholder="Teks Opsi Jawaban"
      :required="type==='multiple_choice'"
      x-model="opt.text">
     <label class="text-sm flex items-center gap-1.5 whitespace-nowrap">
      <input type="radio" :name="'correct_'+qi" :value="oi" x-model="q.correctIndex" class="rounded-full">
      Benar
     </label>
     <button type="button" x-show="type==='multiple_choice' && q.options.length > 2"
      @click="removeOption(qi,oi)"
      class="px-2 rounded-lg text-xs font-semibold bg-white ring-1 ring-slate-900/5 text-[#C49A72] hover:bg-[#F5EEE5]:bg-[#C49A72]/10">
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
   class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl text-white font-semibold shadow-sm transition" style="background:var(--grad-teak-elm)">
   + Tambah Pertanyaan
  </button>
  <button type="button" @click="submitBatch()" class="inline-flex items-center justify-center px-5 py-2.5 rounded-2xl text-white font-semibold shadow-sm transition" style="background:var(--grad-oak-walnut)">
   Simpan Batch
  </button>
  </div>
 </form>
 </div>

 {{-- ==================== DAFTAR SOAL ==================== --}}
 <div class="card-soft" variant="default" density="soft" position="bottom-left" class="!p-0">
 <div class="p-4 sm:p-6">
 <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-4">
 <div class="flex items-center gap-3">
 <h3 class="text-base sm:text-lg font-semibold text-slate-900 ">
  Daftar Soal <span class="font-normal text-slate-500 ">({{ $totalQ }})</span>
 </h3>
 {{-- Master checkbox --}}
 <label class="inline-flex items-center gap-2 text-[12px] text-slate-600 ">
  <input id="chk-all" type="checkbox" class="rounded">
  Pilih semua
 </label>
 </div>
 <p class="hidden md:block text-[12px] text-slate-500 ">Drag ⠿ untuk mengubah urutan</p>
 </div>
 
 {{-- Bulk Action Bar (hidden secara default) --}}
 <div id="bulk-bar" class="hidden mb-3 p-3 rounded-2xl bg-slate-50 ring-1 ring-slate-900/10 ">
 <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 sm:gap-4">
 <div class="text-sm">
  <span id="bulk-count" class="font-semibold">0</span> dipilih
 </div>
 <div class="flex flex-wrap items-center gap-2">
  <button id="bulk-auto" type="button" class="px-4 py-2.5 rounded-lg text-xs font-semibold bg-[#6B8A6B] text-white hover:bg-[#EDE6DC]">Set Otomatis</button>
  <button id="bulk-manual" type="button" class="px-4 py-2.5 rounded-lg text-xs font-semibold bg-[#B8A080] text-white hover:bg-[#C49A72]">Set Manual</button>
  <div class="flex items-center gap-2">
  <input id="bulk-points" type="number" min="1" placeholder="Poin" class="w-24 rounded-lg bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 p-1.5 text-xs">
  <button id="bulk-apply-points" type="button" class="px-4 py-2.5 rounded-lg text-xs font-semibold bg-[#88A8B8] text-white hover:bg-[#6B8A6B]">Terapkan Poin</button>
  </div>
  <button id="bulk-delete" type="button" class="px-4 py-2.5 rounded-lg text-xs font-semibold bg-[#B08050] text-white hover:bg-[#C49A72]">Hapus Terpilih</button>
 </div>
 </div>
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
  {{-- Checkbox seleksi --}}
  <div class="pt-1">
  <input type="checkbox" class="chk-row rounded">
  </div>
  <div class="shrink-0">
  <span class="inline-flex items-center justify-center h-8 w-8 sm:h-9 sm:w-9 rounded-full text-[12px] sm:text-[13px] font-bold bg-slate-200 text-slate-800700 ">{{ $loop->iteration }}</span>
  </div>
  <div class="min-w-0">
  <span class="handle absolute top-2 right-2 cursor-move text-slate-400 hover:text-slate-600 text-lg select-none">⠿</span>

  <div class="text-[15px] leading-[1.6] text-slate-900 ">{!! nl2br(e($q->prompt)) !!}</div>

  <div class="mt-2 flex flex-wrap items-center gap-2">
   <span class="inline-flex h-6 items-center px-2 rounded-full bg-slate-100 text-slate-700 text-[11px]">{{ $q->points }} Poin</span>
   <span class="inline-flex h-6 items-center px-2 rounded-full bg-[#EDE6DC] text-[#6B5B4A]500/20300 text-[11px]">{{ strtoupper(str_replace('_',' ', $q->type)) }}</span>
   <span class="inline-flex h-6 items-center px-2 rounded-full text-[11px] {{ $q->grading === 'auto' ? 'bg-[#EDE6DC] text-[#6B8A6B]500/20 ' : 'bg-[#F5EEE5] text-[#B8A080]500/20 ' }}">{{ $q->grading === 'auto' ? 'Otomatis' : 'Manual' }}</span>
  </div>

  @if($q->options->isNotEmpty())
  <ul class="mt-2 space-y-1.5">
   @foreach($q->options as $opt)
   <li class="flex items-start gap-2 text-[15px] leading-6 {{ $opt->is_correct ? 'font-semibold text-[#6B8A6B] ' : 'text-slate-700 ' }}">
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
   <button class="px-4 py-2.5 rounded-lg text-xs font-semibold bg-[#B08050] text-white hover:bg-[#C49A72]">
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

{{-- ===== Simple Edit Modal ===== --}}
<div id="edit-modal-container"></div>

<script>
// Simple Edit Modal - No complex Alpine.js
let currentEditData = null;

// Store all question data as a JS object (pre-computed in PHP)
const questionsData = {!! $questionsJson !!};

function editQuestionById(id) {
    const q = questionsData[id];
    if (q) {
        openEditModalDirect(q.id, q.type, q.grading, q.points, q.prompt, q.options);
    }
}

function openEditModalDirect(id, type, grading, points, prompt, options) {
    currentEditData = { id, type, grading, points, prompt, options };

    const modalHtml = `
    <div id="edit-question-modal" class="fixed inset-0 z-[80] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeEditModal()"></div>
        <div class="relative w-full max-w-2xl rounded-2xl bg-white ring-1 ring-slate-900/10 overflow-hidden">
            <div class="px-5 py-3 border-b border-slate-900/10 flex items-center justify-between">
                <h3 class="text-base font-semibold">Edit Soal</h3>
                <button onclick="closeEditModal()" class="p-2 rounded-lg hover:bg-slate-100">✕</button>
            </div>
            <form onsubmit="submitEditForm(event)">
                <div class="p-5 space-y-4">
                    <div>
                        <label class="text-sm font-semibold">Pertanyaan / Perintah</label>
                        <textarea id="edit-prompt" rows="4" class="mt-1 w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px-12px rgba(0,0,0,.04)] ring-1 ring-slate-900/10 p-2 text-sm" required></textarea>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="text-sm font-semibold">Poin</label>
                            <input type="number" id="edit-points" min="1" class="mt-1 w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0-2px-12px rgba(0,0,0,.04)] ring-1 ring-slate-900/10 p-2 text-sm" required>
                        </div>
                        <div>
                            <label class="text-sm font-semibold">Penilaian</label>
                            <select id="edit-grading" class="mt-1 w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0-2px-12px rgba(0,0,0,.04)] ring-1 ring-slate-900/10 p-2 text-sm">
                                <option value="auto">Otomatis</option>
                                <option value="manual">Manual</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-sm font-semibold">Tipe Soal</label>
                            <input id="edit-type" class="mt-1 w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0-2px-12px rgba(0,0,0,.04)] ring-1 ring-slate-900/10 p-2 text-sm bg-slate-50" disabled>
                        </div>
                    </div>
                    <div id="edit-options-wrapper" class="hidden p-3 rounded-2xl bg-slate-50 ring-1 ring-slate-900/5">
                        <div class="flex items-center justify-between">
                            <div class="text-sm font-semibold">Opsi Jawaban</div>
                            <button type="button" onclick="addEditOption()" class="px-2 py-1 rounded-md text-xs bg-[#C4A882] text-white hover:bg-[#EDE6DC]">+ Opsi</button>
                        </div>
                        <div id="edit-options" class="mt-2 space-y-2"></div>
                    </div>
                    <div id="edit-error" class="rounded-lg border border-[#D4C4B0] bg-[#F5EEE5] text-[#C49A72] text-sm px-3 py-2 hidden"></div>
                </div>
                <div class="px-5 py-4 border-t border-slate-900/10 flex justify-end gap-2">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2.5 rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0-2px-12px rgba(0,0,0,.04)] ring-1 ring-slate-900/10 text-sm font-semibold">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-2xl text-white font-semibold shadow-sm transition" style="background:var(--grad-oak-walnut)">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>`;

    document.getElementById('edit-modal-container').innerHTML = modalHtml;

    // Populate form
    document.getElementById('edit-prompt').value = prompt || '';
    document.getElementById('edit-points').value = points || 1;
    document.getElementById('edit-grading').value = grading || 'auto';
    document.getElementById('edit-type').value = type || '';

    const optWrap = document.getElementById('edit-options-wrapper');
    const optBox = document.getElementById('edit-options');

    if (type === 'multiple_choice' || type === 'true_false') {
        optWrap.classList.remove('hidden');
        optBox.innerHTML = '';

        const opts = Array.isArray(options) && options.length
            ? options
            : (type === 'true_false'
                ? [{text:'True', is_correct:false},{text:'False', is_correct:false}]
                : [{text:''},{text:''}]);

        opts.forEach(o => {
            optBox.appendChild(createEditOptionRow(o.text || '', !!o.is_correct));
        });
    } else {
        optWrap.classList.add('hidden');
        optBox.innerHTML = '';
    }
}

function closeEditModal() {
    document.getElementById('edit-modal-container').innerHTML = '';
    currentEditData = null;
}

function createEditOptionRow(text, checked) {
    const div = document.createElement('div');
    div.className = 'flex items-center gap-2';
    const safeText = (text || '').replace(/"/g, '&quot;');
    div.innerHTML = `
        <input type="text" class="flex-1 rounded-lg bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0-2px-12px rgba(0,0,0,.04)] ring-1 ring-slate-900/10 p-2 text-sm"
               placeholder="Teks opsi" value="${safeText}">
        <label class="text-sm flex items-center gap-1.5">
            <input type="radio" name="edit_correct" ${checked ? 'checked' : ''}> Benar
        </label>
        <button type="button" onclick="this.closest('.flex.items-center.gap-2').remove()" class="px-2 rounded-lg text-xs ring-1 ring-slate-900/10">Hapus</button>
    `;
    return div;
}

function addEditOption() {
    if (currentEditData && currentEditData.type === 'multiple_choice') {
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

    if (currentEditData.type === 'multiple_choice' || currentEditData.type === 'true_false') {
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

    try {
        const assignmentId = {{ $assignment->id }};
        const url = '/teacher/assignments/' + assignmentId + '/questions/' + currentEditData.id;

        // Add context parameters
        const urlObj = new URL(url, window.location.origin);

        @php $ctx = request()->only(['classroom_id','student_id','program_id']); @endphp
        @php foreach (($ctx ?? []) as $k => $v): @endphp
            if ('{{ $v }}') urlObj.searchParams.set('{{ $k }}', '{{ $v }}');
        @php endforeach; @endphp

        const res = await fetch(urlObj, { method: 'POST', body: fd });
        if (!res.ok) throw new Error(await res.text() || 'Gagal menyimpan perubahan.');
        window.location.reload();
    } catch (error) {
        errBox.textContent = error?.message || 'Gagal menyimpan perubahan.';
        errBox.classList.remove('hidden');
    }
}
</script>

{{-- AI Generate Soal Modal --}}
<div id="aiGenModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 hidden">
 <div class="bg-white rounded-3xl border-2 border-slate-100 shadow-xl p-6 w-full max-w-lg mx-4 max-h-[90vh] overflow-y-auto">
  <div class="flex items-center justify-between mb-4">
   <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">🤖 Generate Soal AI <span id="aiQuotaBadge" class="text-[10px] font-normal px-2 py-0.5 rounded-full bg-[#EDE6DC] text-[#8B7355]">cek kuota...</span></h3>
   <button onclick="document.getElementById('aiGenModal').classList.add('hidden')" class="w-8 h-8 rounded-xl grid place-items-center text-slate-400 hover:bg-slate-100">&times;</button>
  </div>
  <div class="space-y-3">
   <div>
    <label class="block text-xs font-bold text-slate-600 mb-1">Topik / Materi</label>
    <textarea id="aiTopic" rows="3" placeholder="Cth: Sistem pernapasan manusia, fungsi alveolus, mekanisme pertukaran O2 dan CO2..." class="w-full rounded-xl border-2 border-slate-200 p-3 text-sm"></textarea>
   </div>
   <div class="grid grid-cols-2 gap-2">
    <div>
     <label class="block text-xs font-bold text-slate-600 mb-1">Jumlah Soal</label>
     <select id="aiCount" class="w-full rounded-xl border-2 border-slate-200 p-2 text-sm"><option>3</option><option selected>5</option><option>10</option><option>15</option><option>20</option></select>
    </div>
    <div>
     <label class="block text-xs font-bold text-slate-600 mb-1">Tipe Soal</label>
     <select id="aiType" class="w-full rounded-xl border-2 border-slate-200 p-2 text-sm"><option value="mixed" selected>Campur (Semua)</option><option value="multiple_choice">Pilihan Ganda</option><option value="true_false">Benar/Salah</option><option value="short_answer">Isian Singkat</option><option value="essay">Essay</option><option value="matching">Menjodohkan</option></select>
    </div>
t   <p class="text-[11px] text-slate-400">Level: <strong>{{ $assignment->program->level ?? 'intermediate' }}</strong> (auto dari program)</p>
   </div>
   <div id="aiGenResult" class="hidden p-3 bg-slate-50 rounded-xl text-xs max-h-60 overflow-y-auto"></div>
   <div class="flex gap-2 pt-2">
    <button onclick="aiGenerateQuestions()" id="aiGenBtn" class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-full text-sm font-bold text-white shadow-md" style="background:var(--grad-oak-walnut)">✨ Generate</button>
    <button onclick="aiInsertToBuilder()" id="aiInsertBtn" class="hidden inline-flex items-center gap-2 px-4 py-2.5 rounded-full text-sm font-bold bg-[#D4C4B0] text-white shadow-md">📥 Masukkan ke Builder</button>
   </div>
  </div>
 </div>
</div>

<script>
var aiGeneratedQuestions = [];
async function checkAiQuota(){try{var r=await fetch('/teacher/ai/quota',{headers:{'Accept':'application/json'}});var d=await r.json();var b=document.getElementById('aiQuotaBadge');if(d.success){var rem=d.remaining??'∞';var limit=d.limit??'∞';b.textContent='Kuota: '+rem+'/'+limit;b.className=rem<=2?'text-[10px] font-normal px-2 py-0.5 rounded-full bg-[#F5EEE5] text-[#C49A72]':'text-[10px] font-normal px-2 py-0.5 rounded-full bg-[#EDE6DC] text-[#6B8A6B]';}else{b.textContent='kuota OK';b.className='text-[10px] font-normal px-2 py-0.5 rounded-full bg-[#EDE6DC] text-[#8B7355]';}}catch(e){}}
async function aiGenerateQuestions(){ checkAiQuota();
 var t=document.getElementById('aiTopic').value.trim();
 if(!t){alert('Isi topik/materi terlebih dahulu.');return;}
 var b=document.getElementById('aiGenBtn'),r=document.getElementById('aiGenResult'),ins=document.getElementById('aiInsertBtn');
 b.disabled=true;b.textContent='⏳ Generating...';
 r.className='p-3 bg-[#EDE6DC] rounded-xl text-xs max-h-60 overflow-y-auto';r.textContent='AI sedang membuat soal...';r.classList.remove('hidden');ins.classList.add('hidden');
 try{
  var fd=new FormData();fd.append('topic',t);fd.append('count',document.getElementById('aiCount').value);fd.append('type',document.getElementById('aiType').value);
  fd.append('level','{{ $assignment->program->level ?? "intermediate" }}');
  fd.append('_token','{{ csrf_token() }}');
  var resp=await fetch('{{ route("teacher.ai.generate-questions") }}',{method:'POST',headers:{'Accept':'application/json'},body:fd});
  var d=await resp.json();
  if(d.success&&d.data&&d.data.questions){
   aiGeneratedQuestions=d.data.questions;
   r.className='p-3 bg-[#EDE6DC] rounded-xl text-xs max-h-60 overflow-y-auto space-y-2';
   var html='<div class="font-bold text-[#6B8A6B]">✅ '+d.data.questions.length+' soal berhasil!</div>';
   d.data.questions.forEach(function(q,i){ html+='<div class="p-2 bg-white rounded-lg"><span class="font-bold text-xs">'+(i+1)+'. ['+q.type+']</span> '+q.question_text.substring(0,80)+'...</div>'; });
   r.innerHTML=html;ins.classList.remove('hidden');
  }else{ r.className='p-3 bg-[#F5EEE5] rounded-xl text-xs';r.textContent='Gagal: '+(d.error||'Unknown'); }
 }catch(e){ r.className='p-3 bg-[#F5EEE5] rounded-xl text-xs';r.textContent='Error: '+e.message; }
 finally{ b.disabled=false;b.textContent='✨ Generate';r.classList.remove('hidden'); }
}
async function aiInsertToBuilder(){
 if(!aiGeneratedQuestions.length) return;
 var storeUrl='{{ route("teacher.assignments.questions.store", $assignment->id) }}';
 var inserted=0;
 for(var i=0;i<aiGeneratedQuestions.length;i++){
  var q=aiGeneratedQuestions[i];
  var type=q.type||'multiple_choice';
  var pts=q.points||q.max_points||5;
  var grading=(type==='multiple_choice'||type==='true_false')?'auto':'manual';
  var fd=new FormData();fd.append('_token','{{ csrf_token() }}');fd.append('type',type);fd.append('grading',grading);fd.append('points',String(pts));fd.append('prompt',q.question_text||'');
  // Options: MC / TF
  if(type==='multiple_choice'&&q.options&&Array.isArray(q.options)){
   var correctIdx=parseInt(q.correct_answer)||0;
   q.options.forEach(function(o,j){
    var text=typeof o==='string'?o:(o.text||'');
    if(text) fd.append('options['+j+'][text]',text);
    fd.append('options['+j+'][is_correct]',String(j===correctIdx?1:0));
   });
  }
  if(type==='true_false'){
   var isTrue=!!q.correct_answer;
   fd.append('options[0][text]','True');fd.append('options[0][is_correct]',isTrue?'1':'0');
   fd.append('options[1][text]','False');fd.append('options[1][is_correct]',isTrue?'0':'1');
  }
  // Matching
  if(type==='matching'&&q.pairs&&Array.isArray(q.pairs)){
   q.pairs.forEach(function(p,j){ fd.append('options['+j+'][text]',(p.left||'')+':'+(p.right||''));fd.append('options['+j+'][is_correct]','1'); });
   fd.set('type','multiple_choice'); // matching disimpan sbg mcq dengan opsi pasangan
  }
  try{ var resp=await fetch(storeUrl,{method:'POST',body:fd}); if(resp.ok) inserted++; }catch(e){}
 }
 aiGeneratedQuestions=[];document.getElementById('aiInsertBtn').classList.add('hidden');
 document.getElementById('aiGenModal').classList.add('hidden');
 document.getElementById('aiGenResult').classList.add('hidden');
 if(inserted>0) window.location.reload();
 else alert('Gagal menyimpan soal. Coba generate ulang.');
}
</script>

{{-- Trigger button --}}
<div class="mb-4">
 <button onclick="document.getElementById('aiGenModal').classList.remove('hidden');checkAiQuota()"
  class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-sm font-bold text-white shadow-md hover:shadow-lg transition-all"
  style="background:var(--grad-oak-walnut)">
  🤖 Generate Soal AI
 </button>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script>
window.softRefresh = function(){ location.reload(); };
window.patchQuestion = null;
window.deleteQuestion = null;
function batchForm(){
 const makeKey = () => `${Date.now()}-${Math.random().toString(36).slice(2,8)}`;

 return {
 type: 'multiple_choice',
 grading: 'auto',
 points: 1,
 questions: [],
 error: '',

 baseOptionsFor(type){
  if(type === 'true_false'){
  return [{ key: makeKey(), text: 'True' }, { key: makeKey(), text: 'False' }];
  }
  if(type === 'multiple_choice'){
  return [{ key: makeKey(), text: '' }, { key: makeKey(), text: '' }];
  }
  return [];
 },

 addQuestion(){ this.questions.push({ key: makeKey(), prompt: '', options: this.baseOptionsFor(this.type), correctIndex: null }); },
 removeQuestion(i){ if(this.questions.length > 1) this.questions.splice(i,1); },
 addOption(qi){ if(this.type === 'multiple_choice') this.questions[qi].options.push({ key: makeKey(), text: '' }); },
 removeOption(qi,oi){
  const q = this.questions[qi];
  if(this.type !== 'multiple_choice' || q.options.length <= 2) return;
  if(q.correctIndex === oi) q.correctIndex = null;
  q.options.splice(oi,1);
 },

 confirmResetIfNeeded(){
  const hasContent = this.questions.some(q => (q.prompt||'').trim().length || (q.options||[]).some(o => (o.text||'').trim().length));
  if(hasContent && !confirm('Mengganti tipe akan menghapus batch yang belum disimpan. Lanjutkan?')) return;
  this.questions = []; this.addQuestion();
 },

 async submitBatch(){
  this.error = '';
  const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
  if(!token){ this.error = 'CSRF token tidak ditemukan.'; return; }

  for(const [idx, q] of this.questions.entries()){
  if(!(q.prompt||'').trim()){ this.error = `Pertanyaan #${idx+1} belum diisi.`; return; }
  if(this.type === 'multiple_choice' || this.type === 'true_false'){
   if(q.options.length < 2){ this.error = `Pertanyaan #${idx+1}: minimal 2 opsi.`; return; }
   if(q.correctIndex === null || q.correctIndex === undefined){ this.error = `Pertanyaan #${idx+1}: pilih opsi benar.`; return; }
   if(q.options.some(o => !(o.text||'').trim())){ this.error = `Pertanyaan #${idx+1}: masih ada opsi kosong.`; return; }
  }
  }

  const routeUrl = @json(route('teacher.assignments.questions.store', array_merge(['assignment'=>$assignment->id], $ctx)));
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
   const res = await fetch(routeUrl, { method: 'POST', body: fd });
   if(!res.ok){ throw new Error(await res.text() || 'Gagal menyimpan salah satu pertanyaan.'); }
  }
  window.softRefresh();
  }catch(e){ this.error = 'Gagal menyimpan batch: ' + (e?.message ?? 'Unknown error'); }
 },

 init(){ this.addQuestion(); window.patchQuestion = patchQuestion; window.deleteQuestion = deleteQuestion; }
 }
}


document.addEventListener('app:page-load', () => {
 const list = document.getElementById('q-list');
 if(list){
 new Sortable(list, {
 animation: 150,
 handle: '.handle',
 onEnd: function(evt){
 const ids = Array.from(evt.from.children)
  .filter(el => el.dataset && el.dataset.id)
  .map((el) => parseInt(el.dataset.id, 10));
 fetch(@json(route('teacher.assignments.questions.reorder', array_merge(['assignment'=>$assignment->id], $ctx))), {
  method: 'POST',
  headers: {
  'Content-Type': 'application/json',
  'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
  },
  body: JSON.stringify({ ids })
 }).catch(()=>{});
 }
 });
 }

 // ===== Bulk selection & actions =====
 const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
 const chkAll = document.getElementById('chk-all');
 const bulkBar = document.getElementById('bulk-bar');
 const bulkCnt = document.getElementById('bulk-count');
 const btnAuto = document.getElementById('bulk-auto');
 const btnManual= document.getElementById('bulk-manual');
 const inpPts = document.getElementById('bulk-points');
 const btnPts = document.getElementById('bulk-apply-points');
 const btnDel = document.getElementById('bulk-delete');

 const selected = new Set();

 const rows = Array.from(document.querySelectorAll('#q-list > li'));
 const rowCheckboxes = rows.map(r => {
 const c = r.querySelector('.chk-row');
 if(!c) return null;
 c.addEventListener('change', () => toggleRow(r, c.checked));
 return c;
 }).filter(Boolean);

 function toggleRow(row, checked){
 const id = parseInt(row.dataset.id, 10);
 if(checked) selected.add(id); else selected.delete(id);
 row.classList.toggle('ring-2', checked);
 row.classList.toggle('ring-brand-400', checked);
 updateBulkUI();
 }

 function updateBulkUI(){
 bulkCnt.textContent = selected.size;
 bulkBar.classList.toggle('hidden', selected.size === 0);
 if(selected.size && chkAll){
 const allChecked = rowCheckboxes.every(c => c.checked);
 chkAll.indeterminate = !allChecked && selected.size > 0;
 chkAll.checked = allChecked;
 }
 }

 if(chkAll){
 chkAll.addEventListener('change', () => {
 const v = chkAll.checked;
 rowCheckboxes.forEach((c, idx) => {
 c.checked = v;
 toggleRow(rows[idx], v);
 });
 updateBulkUI();
 });
 }

 // helper kirim PATCH untuk ubah grading/poin (options tidak disentuh -> aman)
 async function patchQuestion(id, payload){
 const url = new URL(
 @json(route('teacher.assignments.questions.update', ['assignment'=>'__A__','question'=>'__Q__']))
 .replace('__A__', {{ $assignment->id }})
 .replace('__Q__', id)
 );
 // merge ctx supaya tetap di konteks view
 @php foreach (($ctx ?? []) as $k => $v): @endphp
 url.searchParams.set(@json($k), @json($v));
 @php endforeach; @endphp

 const fd = new FormData();
 fd.append('_method', 'PATCH');
 fd.append('_token', csrf);
 fd.append('prompt', payload.prompt); // wajib oleh controller
 fd.append('points', String(payload.points));
 fd.append('grading', payload.grading);
 // options TIDAK dikirim → controller tidak mengubah options

 const res = await fetch(url, { method: 'POST', body: fd });
 if(!res.ok){
 const t = await res.text();
 throw new Error(t || 'Gagal update soal #' + id);
 }
 }

 // helper DELETE
 async function deleteQuestion(id){
 const url = new URL(
 @json(route('teacher.assignments.questions.destroy', ['assignment'=>'__A__','question'=>'__Q__']))
 .replace('__A__', {{ $assignment->id }})
 .replace('__Q__', id)
 );
 @php foreach (($ctx ?? []) as $k => $v): @endphp
 url.searchParams.set(@json($k), @json($v));
 @php endforeach; @endphp

 const fd = new FormData();
 fd.append('_method', 'DELETE');
 fd.append('_token', csrf);

 const res = await fetch(url, { method: 'POST', body: fd });
 if(!res.ok){
 const t = await res.text();
 throw new Error(t || 'Gagal hapus soal #' + id);
 }
 }

 // util ambil state saat ini dari <li> (prompt/points/grading/type)
 function getRowState(id){
 const row = rows.find(r => parseInt(r.dataset.id,10) === id);
 if(!row) return null;
 return {
 prompt: row.dataset.prompt || '',
 points: parseInt(row.dataset.points || '1', 10),
 grading: row.dataset.grading || 'auto',
 type: row.dataset.type || 'multiple_choice'
 };
 }

 async function bulkSetGrading(target){
 const ids = Array.from(selected);
 for(const id of ids){
 const st = getRowState(id);
 if(!st) continue;
 await patchQuestion(id, { prompt: st.prompt, points: st.points, grading: target });
 }
 window.softRefresh();
 }

 async function bulkSetPoints(){
 const val = parseInt((inpPts?.value || '').trim(), 10);
 if(!(val >= 1)){ alert('Masukkan poin minimal 1.'); return; }
 const ids = Array.from(selected);
 for(const id of ids){
 const st = getRowState(id);
 if(!st) continue;
 await patchQuestion(id, { prompt: st.prompt, points: val, grading: st.grading });
 }
 window.softRefresh();
 }

 async function bulkDelete(){
 if(!selected.size) return;
 if(!confirm('Hapus '+selected.size+' soal terpilih? Tindakan tidak bisa dibatalkan.')) return;
 const ids = Array.from(selected);
 for(const id of ids){ await deleteQuestion(id); }
 window.softRefresh();
 }

 btnAuto?.addEventListener('click', () => bulkSetGrading('auto'));
 btnManual?.addEventListener('click', () => bulkSetGrading('manual'));
 btnPts?.addEventListener('click', () => bulkSetPoints());
 btnDel?.addEventListener('click', () => bulkDelete());
});
</script>
@endpush
