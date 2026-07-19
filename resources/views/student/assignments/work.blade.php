@php use Illuminate\Support\Facades\Storage; @endphp

@extends('layouts.app')

@section('title', 'Quiz: ' . ($assignment->title ?? 'Tugas'))

@section('content')
@php
 $title = $assignment->title ?? 'Tugas';
 $programName = $assignment->program->title ?? '—';
 $questions = $assignment->questions ?? collect();
 $qTotal = $questions->count();
 $submitUrl = route('student.assignments.submit', $assignment->id);
 $backUrl = route('student.assignments.index');

 // Pre-fill existing answers
 $savedAnswers = [];
 foreach ($questions as $q) {
     $ans = $submission->answers->firstWhere('question_id', $q->id);
     if ($ans) {
         $savedAnswers[$q->id] = [
             'options' => $ans->selected_option_ids ?? [],
             'text' => $ans->answer_text ?? '',
         ];
     }
 }

 // Pre-compute JSON untuk Alpine.js (arrow function tidak kompatibel dengan @json)
 $questionsJson = json_encode($questions->map(fn($q) => [
     'id' => $q->id,
     'type' => $q->type,
     'prompt' => $q->prompt,
     'options' => $q->options->map(fn($o) => ['id' => $o->id, 'text' => $o->text])->values(),
 ])->values());

 $answersJson = json_encode($savedAnswers);
@endphp

{{-- ==================== FULLSCREEN QUIZ OVERLAY ==================== --}}
<div id="quiz-app" class="fixed inset-0 z-[100] flex items-center justify-center"
     x-data="quizApp()" x-init="init()" x-cloak>

 {{-- Animated background --}}
 <div class="absolute inset-0 bg-gradient-to-br from-indigo-900 via-violet-800 to-purple-900">
  <div class="absolute inset-0 opacity-20"
       style="background-image: radial-gradient(circle at 20% 80%, rgba(168,85,247,.3) 0%, transparent 50%),
                          radial-gradient(circle at 80% 20%, rgba(99,102,241,.3) 0%, transparent 50%),
                          radial-gradient(circle at 50% 50%, rgba(236,72,153,.2) 0%, transparent 50%);">
  </div>
  {{-- Floating particles --}}
  <div id="quiz-particles" class="absolute inset-0 overflow-hidden pointer-events-none"></div>
 </div>

 {{-- Modal card --}}
 <div class="relative w-full max-w-2xl mx-4 max-h-[90vh] flex flex-col"
      x-show="show" x-transition:enter="transition ease-out duration-500"
      x-transition:enter-start="opacity-0 translate-y-8 scale-95"
      x-transition:enter-end="opacity-100 translate-y-0 scale-100">

  {{-- ===== HEADER ===== --}}
  <div class="shrink-0 rounded-t-3xl px-6 sm:px-8 pt-6 pb-4"
       style="background:linear-gradient(135deg,#6366F1,#8B5CF6,#A855F7)">
   <div class="flex items-center justify-between mb-1">
    <div class="min-w-0 flex-1">
     <p class="text-white/60 text-[11px] font-bold tracking-wider uppercase">{{ $programName }}</p>
     <h1 class="text-white font-extrabold text-lg sm:text-xl truncate">{{ $title }}</h1>
    </div>
    <a href="{{ $backUrl }}"
       onclick="return confirm('Yakin ingin keluar? Jawaban yang belum dikirim akan hilang.')"
       class="shrink-0 ml-3 w-9 h-9 rounded-full grid place-items-center text-white/60 hover:text-white hover:bg-white/10 transition-colors text-lg leading-none">✕</a>
   </div>

   {{-- Progress bar --}}
   <div class="flex items-center gap-3 mt-3">
    <div class="flex-1 h-2 rounded-full bg-white/20 overflow-hidden">
     <div class="h-full rounded-full bg-white transition-all duration-500 ease-out"
          :style="{width: ((currentIdx + 1) / total) * 100 + '%'}"></div>
    </div>
    <span class="text-white/80 text-xs font-bold tabular-nums" x-text="`${currentIdx + 1} / ${total}`"></span>
   </div>

   {{-- Dot navigation --}}
   <div class="flex justify-center gap-1.5 mt-3 flex-wrap" style="max-height:32px;overflow-y:auto">
    <template x-for="(q, i) in questions" :key="i">
     <button type="button"
             @click="goTo(i)"
             class="w-2.5 h-2.5 rounded-full transition-all duration-300"
             :class="i === currentIdx
                     ? 'bg-white scale-125 shadow-[0_0_10px_rgba(255,255,255,.5)]'
                     : (answers[q.id] !== undefined ? 'bg-emerald-300' : 'bg-white/30 hover:bg-white/50')"
             :title="'Soal ' + (i + 1)"></button>
    </template>
   </div>
  </div>

  {{-- ===== QUESTION AREA ===== --}}
  <div class="flex-1 overflow-y-auto bg-white/95 backdrop-blur-sm rounded-b-3xl"
       @scroll.throttle.50ms="">

   <form id="quiz-form" method="post" action="{{ $submitUrl }}" enctype="multipart/form-data" class="p-6 sm:p-8">
    @csrf

    <div class="relative overflow-hidden" style="min-height:280px">
     <template x-for="(q, i) in questions" :key="q.id">
      <div x-show="i === currentIdx"
           x-transition:enter="transition ease-out duration-400"
           x-transition:enter-start="opacity-0 translate-x-8"
           x-transition:enter-end="opacity-100 translate-x-0"
           x-transition:leave="transition ease-in duration-200"
           x-transition:leave-start="opacity-100 translate-x-0"
           x-transition:leave-end="opacity-0 -translate-x-8"
           class="space-y-5">

       {{-- Question number + text --}}
       <div>
        <div class="flex items-center gap-3 mb-3">
         <span class="shrink-0 w-9 h-9 rounded-2xl grid place-items-center text-sm font-extrabold text-white shadow-lg"
               style="background:linear-gradient(135deg,#6366F1,#8B5CF6)"
               x-text="i + 1"></span>
         <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider"
               :class="{
                'bg-violet-100 text-violet-700': q.type === 'multiple_choice',
                'bg-emerald-100 text-emerald-700': q.type === 'true_false',
                'bg-amber-100 text-amber-700': q.type === 'short_answer',
                'bg-rose-100 text-rose-700': q.type === 'essay',
                'bg-sky-100 text-sky-700': q.type === 'file_upload',
                'bg-pink-100 text-pink-700': q.type === 'matching',
               }"
               x-text="{
                'multiple_choice': 'Pilihan Ganda',
                'true_false': 'Benar / Salah',
                'short_answer': 'Jawaban Singkat',
                'essay': 'Esai',
                'file_upload': 'Unggah File',
                'matching': 'Menjodohkan',
               }[q.type] || q.type"></span>
        </div>
        <div class="text-slate-800 text-[15px] leading-relaxed font-semibold" x-html="q.prompt"></div>
       </div>

       {{-- === MULTIPLE CHOICE / TRUE FALSE / MATCHING === --}}
       <div x-show="['multiple_choice','true_false','matching'].includes(q.type)" class="space-y-2.5">
        <template x-for="(opt, oi) in q.options" :key="opt.id">
         <label class="flex items-center gap-4 p-4 rounded-2xl cursor-pointer transition-all duration-200 border-2 group"
                :class="isSelected(q, opt)
                        ? 'border-indigo-400 bg-indigo-50 shadow-[0_4px_20px_rgba(99,102,241,.15)] scale-[1.01]'
                        : 'border-slate-200 bg-white hover:border-slate-300 hover:shadow-md'">
          <div class="shrink-0 w-10 h-10 rounded-xl grid place-items-center text-sm font-extrabold transition-all duration-200"
               :class="isSelected(q, opt)
                       ? 'bg-indigo-600 text-white shadow-lg scale-110'
                       : 'bg-slate-100 text-slate-400 group-hover:bg-slate-200'"
               x-text="String.fromCharCode(65 + oi)"></div>
          <span class="flex-1 text-sm font-semibold"
                :class="isSelected(q, opt) ? 'text-indigo-800' : 'text-slate-700'"
                x-text="opt.text"></span>
          <div class="shrink-0 w-5 h-5 rounded-full border-2 flex items-center justify-center transition-all duration-200"
               :class="isSelected(q, opt)
                       ? 'border-indigo-600 bg-indigo-600'
                       : 'border-slate-300 group-hover:border-slate-400'">
           <svg x-show="isSelected(q, opt)" class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
          </div>
          <input type="checkbox" class="hidden"
                 :name="'q['+q.id+'][options][]'"
                 :value="opt.id"
                 :checked="isSelected(q, opt)"
                 @click="toggleOption(q, opt)">
         </label>
        </template>
        <p class="text-xs text-slate-400 text-center mt-2">
         <span x-show="['multiple_choice'].includes(q.type)">Klik opsi untuk memilih (bisa lebih dari satu)</span>
         <span x-show="q.type === 'true_false'">Klik opsi yang benar</span>
         <span x-show="q.type === 'matching'">Klik pasangan yang cocok</span>
        </p>
       </div>

       {{-- === ESSAY / SHORT ANSWER === --}}
       <div x-show="['essay','short_answer'].includes(q.type)">
        <textarea
         :name="'q['+q.id+'][text]'"
         rows="6"
         x-model="answers[q.id]?.text || ''"
         @input="setTextAnswer(q.id, $event.target.value)"
         class="w-full rounded-2xl border-2 border-slate-200 p-4 text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-50 transition-all resize-y"
         placeholder="Tulis jawabanmu di sini..."></textarea>
        <p class="text-xs text-slate-400 mt-2">Tulis jawaban selengkap mungkin ✍️</p>
       </div>

       {{-- === FILE UPLOAD === --}}
       <div x-show="q.type === 'file_upload'">
        <div class="rounded-2xl border-2 border-dashed border-slate-300 p-8 text-center hover:border-indigo-400 transition-colors cursor-pointer"
             @click="$refs['file-'+q.id]?.click()"
             @dragover.prevent class="bg-slate-50/50">
         <input type="file"
                :ref="'file-'+q.id"
                :name="'q['+q.id+'][file]'"
                class="hidden"
                @change="handleFile(q, $event)">
         <div class="text-4xl mb-3">📁</div>
         <p class="text-sm font-bold text-slate-600">Klik atau seret file ke sini</p>
         <p class="text-xs text-slate-400 mt-1" x-show="!answers[q.id]?.fileName">
          PDF, DOC, PPT, gambar, atau file lainnya
         </p>
         <div x-show="answers[q.id]?.fileName" class="mt-3 inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-indigo-50 text-indigo-700 text-sm font-semibold">
          <span>📎</span>
          <span x-text="answers[q.id]?.fileName"></span>
          <button type="button" @click.stop="clearFile(q)" class="ml-2 text-indigo-400 hover:text-indigo-600">✕</button>
         </div>
        </div>
       </div>

       {{-- Navigation hint --}}
       <div class="flex items-center justify-center gap-2 text-xs text-slate-400 pt-2">
        <span>Tekan</span>
        <kbd class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 font-bold text-[11px]">←</kbd>
        <span>/</span>
        <kbd class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 font-bold text-[11px]">→</kbd>
        <span>untuk navigasi soal</span>
       </div>
      </div>
     </template>
    </div>

    {{-- ===== FOOTER NAVIGATION ===== --}}
    <div class="flex items-center justify-between mt-6 pt-4 border-t border-slate-100">
     <button type="button"
             @click="prev()"
             x-show="currentIdx > 0"
             class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl border-2 border-slate-200 font-bold text-sm text-slate-600 hover:bg-slate-50 hover:border-slate-300 transition-all">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
      Kembali
     </button>
     <div x-show="currentIdx === 0"></div>

     <button type="button"
             x-show="currentIdx < total - 1"
             @click="next()"
             class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl text-white font-bold text-sm shadow-lg hover:shadow-xl transition-all"
             style="background:linear-gradient(135deg,#6366F1,#8B5CF6)">
      Lanjut
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
     </button>

     <button type="button"
             x-show="currentIdx === total - 1"
             @click="confirmSubmit()"
             class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl text-white font-bold text-sm shadow-lg hover:shadow-xl transition-all animate-pulse"
             style="background:linear-gradient(135deg,#10B981,#34D399)">
      <span>✅ Kumpulkan!</span>
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
     </button>
    </div>

    {{-- Unanswered warning --}}
    <div x-show="currentIdx === total - 1 && unansweredCount > 0" class="mt-4 text-center">
     <p class="text-xs text-amber-600 bg-amber-50 rounded-xl px-4 py-2 inline-flex items-center gap-2">
      ⚠️ <span x-text="unansweredCount"></span> soal belum dijawab
     </p>
    </div>
   </form>
  </div>
 </div>

 {{-- ===== SUBMIT CONFIRMATION MODAL ===== --}}
 <div x-show="showConfirm" class="fixed inset-0 z-[120] flex items-center justify-center bg-black/60 backdrop-blur-sm"
      x-transition:enter="transition ease-out duration-200"
      x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
  <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-sm mx-4 shadow-2xl"
       x-transition:enter="transition ease-out duration-300"
       x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100">
   <div class="text-center">
    <div class="text-5xl mb-4">🚀</div>
    <h3 class="text-xl font-extrabold text-slate-800 mb-2">Siap Mengumpulkan?</h3>
    <p class="text-sm text-slate-500 mb-2">
     <span x-text="answeredCount"></span> dari <span x-text="total"></span> soal sudah dijawab
    </p>
    <p x-show="unansweredCount > 0" class="text-sm text-amber-600 font-semibold mb-4">
     ⚠️ Masih ada <span x-text="unansweredCount"></span> soal belum dijawab!
    </p>
    <div class="flex gap-3 mt-4">
     <button @click="showConfirm = false"
             class="flex-1 px-4 py-3 rounded-2xl border-2 border-slate-200 font-bold text-sm text-slate-600 hover:bg-slate-50 transition-all">
      Cek Lagi
     </button>
     <button @click="doSubmit()"
             class="flex-1 px-4 py-3 rounded-2xl text-white font-bold text-sm shadow-lg hover:shadow-xl transition-all"
             style="background:linear-gradient(135deg,#10B981,#34D399)">
      Ya, Kumpulkan! ✅
     </button>
    </div>
   </div>
  </div>
 </div>

 {{-- ===== SUBMITTING OVERLAY ===== --}}
 <div x-show="submitting" class="fixed inset-0 z-[130] flex items-center justify-center bg-black/70 backdrop-blur-sm">
  <div class="text-center">
   <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-white/10 mb-4 animate-spin" style="border:3px solid transparent;border-top-color:white;border-radius:50%"></div>
   <p class="text-white font-bold text-lg">Mengirim jawaban...</p>
   <p class="text-white/60 text-sm mt-1">Jangan tutup halaman ini</p>
  </div>
 </div>
</div>
@endsection

@push('scripts')
<script>
// ==================== QUIZ APP ====================
document.addEventListener('alpine:init', () => {
 Alpine.data('quizApp', () => ({
  currentIdx: 0,
  show: true,
  showConfirm: false,
  submitting: false,
  questions: {!! $questionsJson !!},
  answers: {},

  get total() { return this.questions.length; },
  get answeredCount() {
   let c = 0;
   for (const q of this.questions) {
    const a = this.answers[q.id];
    if (a && ((a.options && a.options.length > 0) || (a.text && a.text.trim()) || a.fileName)) c++;
   }
   return c;
  },
  get unansweredCount() { return this.total - this.answeredCount; },

  init() {
   // Restore saved answers
   const saved = {!! $answersJson !!};
   for (const [qid, ans] of Object.entries(saved)) {
    if (ans.options && ans.options.length > 0) {
     // options are stored as strings in savedAnswers, ensure they are strings
     const opts = Array.isArray(ans.options) ? ans.options.map(String) : [];
     if (opts.length > 0) this.answers[parseInt(qid)] = { options: opts };
    }
    if (ans.text && ans.text.trim()) {
     if (!this.answers[parseInt(qid)]) this.answers[parseInt(qid)] = {};
     this.answers[parseInt(qid)].text = ans.text;
    }
   }

   // Keyboard navigation
   document.addEventListener('keydown', (e) => {
    if (this.showConfirm || this.submitting) return;
    if (e.key === 'ArrowRight' || e.key === 'ArrowDown') { e.preventDefault(); this.next(); }
    if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') { e.preventDefault(); this.prev(); }
   });

   // Particles
   this.createParticles();
  },

  createParticles() {
   const container = document.getElementById('quiz-particles');
   if (!container) return;
   for (let i = 0; i < 30; i++) {
    const p = document.createElement('div');
    const size = Math.random() * 4 + 1;
    p.style.cssText = `
     position:absolute;width:${size}px;height:${size}px;border-radius:50%;
     background:rgba(255,255,255,${Math.random() * 0.3 + 0.1});
     left:${Math.random() * 100}%;top:${Math.random() * 100}%;
     animation: float${i % 3} ${Math.random() * 10 + 10}s linear infinite;
     animation-delay: ${Math.random() * 5}s;
    `;
    container.appendChild(p);
   }
  },

  isSelected(q, opt) {
   const a = this.answers[q.id];
   return a?.options?.includes(String(opt.id)) ?? false;
  },

  toggleOption(q, opt) {
   if (!this.answers[q.id]) this.answers[q.id] = { options: [] };
   if (!this.answers[q.id].options) this.answers[q.id].options = [];

   const idx = this.answers[q.id].options.indexOf(String(opt.id));
   if (idx >= 0) {
    this.answers[q.id].options.splice(idx, 1);
   } else {
    // For true_false, single selection
    if (q.type === 'true_false') this.answers[q.id].options = [];
    this.answers[q.id].options.push(String(opt.id));
   }
  },

  setTextAnswer(qid, value) {
   if (!this.answers[qid]) this.answers[qid] = {};
   this.answers[qid].text = value;
  },

  handleFile(q, event) {
   const file = event.target.files[0];
   if (file) {
    if (!this.answers[q.id]) this.answers[q.id] = {};
    this.answers[q.id].fileName = file.name;
   }
  },

  clearFile(q) {
   if (this.answers[q.id]) {
    delete this.answers[q.id].fileName;
   }
   const input = this.$refs['file-' + q.id];
   if (input) input.value = '';
  },

  goTo(i) {
   if (i >= 0 && i < this.total) this.currentIdx = i;
  },

  next() { if (this.currentIdx < this.total - 1) this.currentIdx++; },

  prev() { if (this.currentIdx > 0) this.currentIdx--; },

  confirmSubmit() {
   if (this.unansweredCount > 0) {
    this.showConfirm = true;
   } else {
    this.doSubmit();
   }
  },

  doSubmit() {
   this.submitting = true;
   this.showConfirm = false;
   // Give time for the submitting overlay to render, then submit
   setTimeout(() => {
    document.getElementById('quiz-form').submit();
   }, 300);
  }
 }));
});
</script>

<style>
[x-cloak] { display: none !important; }

@keyframes float0 {
 0%, 100% { transform: translateY(0) translateX(0) rotate(0deg); opacity: 0.2; }
 33% { transform: translateY(-30px) translateX(15px) rotate(120deg); opacity: 0.5; }
 66% { transform: translateY(-15px) translateX(-10px) rotate(240deg); opacity: 0.3; }
}
@keyframes float1 {
 0%, 100% { transform: translateY(0) translateX(0) rotate(0deg); opacity: 0.3; }
 50% { transform: translateY(-25px) translateX(-15px) rotate(180deg); opacity: 0.6; }
}
@keyframes float2 {
 0%, 100% { transform: translateY(0) translateX(0) rotate(0deg); opacity: 0.15; }
 25% { transform: translateY(-20px) translateX(20px) rotate(90deg); opacity: 0.4; }
 75% { transform: translateY(-10px) translateX(-20px) rotate(270deg); opacity: 0.25; }
}
</style>
@endpush
