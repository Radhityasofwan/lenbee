{{-- resources/views/teacher/materials/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Materi')

@section('content')
@php
 // Konteks toolbar (dipertahankan)
 $ctx  = request()->only(['classroom_id','student_id','program_id']);

 // Normalisasi nilai lama
 $programs = $programs ?? []; // [id => title] (sudah difilter controller jika classroom_id ada)
 $titleOld = old('title', $material->title ?? '');
 $bodyOld = old('body', $material->body ?? '');
 $progOld = (string) old('program_id', (string) ($material->program_id ?? request()->query('program_id', '')));
 $fileUrl = !empty($material->file_path) ? Storage::url($material->file_path) : null;

 $youtubeOld = old('youtube_url', $material->youtube_url ?? '');
 $instagramOld = old('instagram_url', $material->instagram_url ?? '');
 $tiktokOld = old('tiktok_url', $material->tiktok_url ?? '');

 $programName = $programs[$progOld] ?? ($material->program->title ?? '—');
 $updatedAt = optional($material->updated_at)->format('d M Y, H:i') ?? '—';
@endphp

<div class="space-y-6 sm:space-y-8">

 {{-- ==================== HERO ==================== --}}
 <div class="card-gamify overflow-hidden"
 variant="cool"
 density="soft"
 position="top-left"
 layout="split"
 :title="'Edit Materi'"
 :subtitle="'Perbarui detail materi: ' . ($material->title ?? '—')"
 class="rounded-3xl"
 >
 <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 sm:gap-3 text-center">
  <div class="p-2 sm:p-0">
  <div class="text-base sm:text-2xl font-bold text-slate-900 truncate">
   {{ $programName }}
  </div>
  <div class="text-[11px] sm:text-xs text-slate-500 ">Program</div>
  </div>
  <div class="p-2 sm:p-0">
  <div class="text-base sm:text-2xl font-bold text-slate-900 ">
   {{ $fileUrl ? 'Ada File' : 'Tanpa File' }}
  </div>
  <div class="text-[11px] sm:text-xs text-slate-500 ">Lampiran</div>
  </div>
  <div class="col-span-2 sm:col-span-1 p-2 sm:p-0">
  <div class="text-base sm:text-2xl font-bold text-slate-900 ">
   {{ $updatedAt }}
  </div>
  <div class="text-[11px] sm:text-xs text-slate-500 ">Diperbarui</div>
  </div>
 </div>

 @section('actions')
  @if (Route::has('teacher.materials.index'))
  <a href="{{ route('teacher.materials.index', $ctx) }}"
   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] hover:bg-slate-100 transition-colors transition text-sm">
   Kembali ke Daftar
  </a>
  @endif
 @endsection
 </div>

 {{-- ==================== FORM ==================== --}}
 <div class="card-soft" variant="default" density="soft" position="top-right" class="rounded-3xl">
 <div class="max-w-2xl mx-auto">
  <form method="POST"
   action="{{ route('teacher.materials.update', array_merge($ctx, ['material' => $material->id])) }}"
   enctype="multipart/form-data"
   class="space-y-4 sm:space-y-5">
  @csrf
  @method('PUT')

  {{-- Pilih Program --}}
  <div>
   <label for="program_id" class="block text-[11px] sm:text-xs font-semibold text-slate-600 mb-1">
   Program <span class="text-rose-600">*</span>
   </label>
   <select
   id="program_id"
   name="program_id"
   required
   class="w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] 
    focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2.5 text-sm sm:text-base
    text-slate-700 "
   >
   @foreach($programs as $id => $name)
    <option value="{{ $id }}" @selected((string)$progOld === (string)$id)>{{ $name }}</option>
   @endforeach
   </select>
   @error('program_id')
   <p class="mt-1 text-sm text-rose-600400">{{ $message }}</p>
   @enderror
  </div>

  {{-- Judul --}}
  <div>
   <label for="title" class="block text-[11px] sm:text-xs font-semibold text-slate-600 mb-1">
   Judul Materi <span class="text-rose-600">*</span>
   </label>
   <input
   id="title"
   name="title"
   type="text"
   value="{{ $titleOld }}"
   maxlength="255"
   required
   class="w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] 
    focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2.5
    text-sm sm:text-base text-slate-700 
    placeholder-slate-400500"
   placeholder="Contoh: Pengenalan Aljabar"
   />
   @error('title')
   <p class="mt-1 text-sm text-rose-600400">{{ $message }}</p>
   @enderror
  </div>

  {{-- Isi --}}
  <div>
   <label for="body" class="block text-[11px] sm:text-xs font-semibold text-slate-600 mb-1">
   Isi Materi (Teks)
   </label>
   <textarea
   id="body"
   name="body"
   rows="7"
   class="w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)]
    focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2.5
    text-sm sm:text-base text-slate-700 "
   placeholder="Tulis konten materi di sini. Konten ini digunakan sebagai sumber AI Generate Soal Kuis."
   >{{ $bodyOld }}</textarea>
   <p class="mt-1 text-[11px] text-slate-400">💡 Konten ini + Judul digunakan sebagai sumber untuk <strong>AI Generate Soal Kuis</strong>.</p>
   @error('body')
   <p class="mt-1 text-sm text-rose-600400">{{ $message }}</p>
   @enderror
  </div>

  {{-- Embed Links --}}
  <div>
   <h3 class="text-sm font-bold text-slate-700 mb-3">🔗 Link Embed (Opsional)</h3>
   <p class="text-[11px] text-slate-400 mb-3">Tambahkan link YouTube, Instagram, atau TikTok. Link ini akan tampil sebagai embed di halaman siswa. <strong>Tidak digunakan</strong> sebagai sumber AI Generate Soal Kuis.</p>

   <div class="space-y-3">
    <div>
     <label for="youtube_url" class="block text-[11px] sm:text-xs font-semibold text-slate-600 mb-1">▶️ YouTube URL</label>
     <input id="youtube_url" name="youtube_url" type="url" value="{{ $youtubeOld }}" maxlength="500"
      placeholder="https://www.youtube.com/watch?v=..."
      class="w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] focus:outline-none focus:ring-2 focus:ring-red-300 px-3 py-2.5 text-sm sm:text-base text-slate-700">
     @error('youtube_url')<p class="mt-1 text-sm text-rose-600400">{{ $message }}</p>@enderror
    </div>
    <div>
     <label for="instagram_url" class="block text-[11px] sm:text-xs font-semibold text-slate-600 mb-1">📷 Instagram URL</label>
     <input id="instagram_url" name="instagram_url" type="url" value="{{ $instagramOld }}" maxlength="500"
      placeholder="https://www.instagram.com/p/..."
      class="w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] focus:outline-none focus:ring-2 focus:ring-pink-300 px-3 py-2.5 text-sm sm:text-base text-slate-700">
     @error('instagram_url')<p class="mt-1 text-sm text-rose-600400">{{ $message }}</p>@enderror
    </div>
    <div>
     <label for="tiktok_url" class="block text-[11px] sm:text-xs font-semibold text-slate-600 mb-1">🎵 TikTok URL</label>
     <input id="tiktok_url" name="tiktok_url" type="url" value="{{ $tiktokOld }}" maxlength="500"
      placeholder="https://www.tiktok.com/@..."
      class="w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] focus:outline-none focus:ring-2 focus:ring-slate-800 px-3 py-2.5 text-sm sm:text-base text-slate-700">
     @error('tiktok_url')<p class="mt-1 text-sm text-rose-600400">{{ $message }}</p>@enderror
    </div>
   </div>
  </div>

  {{-- Ganti File --}}
  <div>
   <label for="file" class="block text-[11px] sm:text-xs font-semibold text-slate-600 mb-1">
   Ganti File (Opsional)
   </label>
   <input
   id="file"
   type="file"
   name="file"
   class="block w-full text-sm sm:text-base text-slate-600 
    file:mr-3 file:py-2.5 file:px-4 file:rounded-full file:border-0 file:font-semibold
    file:bg-slate-50 file:text-slate-700 hover:file:bg-slate-100"
   >
   @if($fileUrl)
   <div class="mt-2 text-xs sm:text-sm text-slate-500 ">
    File saat ini:
    <a href="{{ $fileUrl }}" target="_blank" rel="noopener"
    class="font-semibold text-brand-600 hover:text-brand-700300 underline-offset-2 hover:underline">
    Lihat File
    </a>
   </div>
   @endif
   <p class="mt-1 text-[11px] sm:text-xs text-slate-500 ">Maksimal ukuran file: 100MB. PDF, DOC, PPT, gambar, video.</p>
   @error('file')
   <p class="mt-1 text-sm text-rose-600400">{{ $message }}</p>
   @enderror
  </div>

  {{-- Aksi --}}
  <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3 pt-1 sm:pt-2">
   <button
   type="submit"
   class="inline-flex items-center justify-center px-4 sm:px-5 py-2.5 rounded-2xl
    bg-brand-500 text-white font-semibold text-sm sm:text-base
    hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400
    transition">
   Update Materi
   </button>

   @if (Route::has('teacher.materials.index'))
   <a href="{{ route('teacher.materials.index', $ctx) }}"
    class="inline-flex items-center justify-center px-4 sm:px-5 py-2.5 rounded-2xl
     bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] 
     text-sm sm:text-base font-semibold hover:bg-slate-100 transition-colors 
     focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
    Kembali
   </a>
   @endif
  </div>
  </form>
 </div>

 {{-- ==================== AI GENERATE QUIZ ==================== --}}
 <div class="card-soft" variant="default" density="soft" position="top-right" class="rounded-3xl" x-data="quizGenerator({{ $material->id }})">
  <div class="flex items-center justify-between mb-4">
   <div>
    <h3 class="text-base font-extrabold text-slate-800 flex items-center gap-3">🤖 AI Generate Soal Kuis <x-ai-usage-indicator role="teacher" /></h3>
    <p class="text-xs text-slate-500 mt-0.5">Generate soal pilihan ganda otomatis <strong>hanya dari Judul + Isi Materi (Teks)</strong>. Link embed tidak digunakan sebagai sumber soal. Siswa akan mengerjakan kuis ini sebagai syarat "selesai".</p>
   </div>
   <span class="text-xs font-bold text-slate-400" x-text="questionCount > 0 ? questionCount + ' soal tersimpan' : 'Belum ada soal'"></span>
  </div>

  {{-- Generate controls --}}
  <div class="flex flex-wrap items-center gap-3 mb-4">
   <select x-model.number="questionCount" class="rounded-xl border-2 border-[#f0ece6] px-3 py-2 text-xs font-semibold outline-none">
    <option value="5">5 Soal</option>
    <option value="10">10 Soal</option>
    <option value="15">15 Soal</option>
   </select>
   <select x-model="level" class="rounded-xl border-2 border-[#f0ece6] px-3 py-2 text-xs font-semibold outline-none">
    <option value="basic">⭐ Basic</option>
    <option value="intermediate">🌟 Intermediate</option>
    <option value="advance">💎 Advance</option>
   </select>
   <button @click="generate()" :disabled="loading"
    class="px-5 py-2 rounded-xl text-white text-xs font-bold shadow-md hover:shadow-lg transition-all disabled:opacity-50"
    style="background:linear-gradient(135deg,#A78BFA,#818CF8)">
    <span x-show="!loading">🤖 Generate Soal</span>
    <span x-show="loading" class="flex items-center gap-1">⏳ Generating...</span>
   </button>
   <button @click="saveToMaterial()" :disabled="!hasGenerated"
    class="px-5 py-2 rounded-xl text-white text-xs font-bold shadow-md hover:shadow-lg transition-all disabled:opacity-50"
    style="background:linear-gradient(135deg,#34D399,#10B981)">
    💾 Simpan ke Materi
   </button>
  </div>

  {{-- Loading --}}
  <div x-show="loading" class="text-center py-8">
   <div class="animate-spin text-3xl">🌀</div>
   <p class="text-sm text-slate-500 mt-2">AI sedang membuat soal...</p>
  </div>

  {{-- Generated questions preview with inline edit --}}
  <div x-show="generatedQuestions.length > 0 && !loading" class="space-y-4">
   <template x-for="(q, i) in generatedQuestions" :key="i">
    <div class="rounded-2xl border-2 border-[#f0ece6] p-5 bg-white hover:border-violet-200 transition-colors">
     {{-- Question header --}}
     <div class="flex items-start justify-between gap-3 mb-3">
      <div class="flex items-center gap-2">
       <span class="shrink-0 w-7 h-7 rounded-full grid place-items-center text-xs font-bold text-white" style="background:linear-gradient(135deg,#A78BFA,#818CF8)" x-text="i+1"></span>
       <input type="text" x-model="q.question_text"
        class="flex-1 text-sm font-bold text-slate-800 bg-transparent border-b-2 border-transparent hover:border-violet-200 focus:border-violet-400 outline-none px-1 py-0.5 transition-colors"
        placeholder="Tulis pertanyaan...">
      </div>
      <button @click="deleteQuestion(i)" class="shrink-0 text-xs font-bold text-red-400 hover:text-red-600 transition-colors" title="Hapus soal">✕</button>
     </div>

     {{-- Options --}}
     <div class="space-y-2 ml-9">
      <template x-for="(opt, oi) in q.options" :key="oi">
       <div class="flex items-center gap-2">
        <span class="shrink-0 w-6 h-6 rounded-full grid place-items-center text-[11px] font-bold border-2 cursor-pointer transition-all"
         :class="oi === q.correct_index ? 'border-emerald-400 bg-emerald-50 text-emerald-700' : 'border-[#f0ece6] text-slate-400 hover:border-slate-300'"
         @click="q.correct_index = oi"
         x-text="String.fromCharCode(65+oi)"></span>
        <input type="text" x-model="q.options[oi]"
         class="flex-1 text-sm text-slate-600 bg-transparent border-b-2 border-transparent hover:border-violet-200 focus:border-violet-400 outline-none px-1 py-0.5 transition-colors"
         :placeholder="'Opsi ' + String.fromCharCode(65+oi)">
        <span x-show="oi === q.correct_index" class="text-emerald-500 text-xs font-bold">✅ Benar</span>
       </div>
      </template>
     </div>
     <p class="text-[10px] text-slate-400 mt-3 ml-9">Klik lingkaran huruf untuk mengubah jawaban benar. Klik teks untuk edit.</p>
    </div>
   </template>
  </div>

  {{-- Empty state --}}
  <div x-show="generatedQuestions.length === 0 && !loading" class="text-center py-10 text-sm text-slate-400">
   <p class="text-3xl mb-3">🤖</p>
   <p class="font-semibold">Belum ada soal kuis</p>
   <p class="mt-1">Klik <strong>Generate Soal</strong> untuk membuat soal otomatis dari konten materi</p>
  </div>
 </div>
 </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
  Alpine.data('quizGenerator', (materialId) => ({
    questionCount: 5, level: 'basic', loading: false, generatedQuestions: [], hasGenerated: false,

    async init() {
      try {
        let res = await fetch('/teacher/ai/materials/'+materialId+'/questions');
        let data = await res.json();
        if(data.questions.length > 0) {
          this.questionCount = data.questions.length;
          this.generatedQuestions = data.questions.map(q => ({
            question_text: q.question,
            options: q.options.map(o => o.substring(3)),
            correct_index: q.correct_key ? q.correct_key.toUpperCase().charCodeAt(0)-65 : 0
          }));
          this.hasGenerated = true;
        }
      } catch(e) {}
    },

    deleteQuestion(idx) { this.generatedQuestions.splice(idx, 1); if(this.generatedQuestions.length === 0) this.hasGenerated = false; },

    async generate() {
      this.loading = true;
      try {
        let content = document.querySelector('textarea[name=\"body\"]')?.value || '';
        let title = document.querySelector('input[name=\"title\"]')?.value || 'Materi';
        let res = await fetch('/teacher/ai/generate-questions', {
          method:'POST',
          headers:{'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=\"csrf-token\"]').content},
          body:JSON.stringify({topic:title+'\n'+content.substring(0,3000),count:this.questionCount,type:'multiple_choice',level:this.level})
        });
        let data = await res.json();
        if(data.success && data.data.questions) {
          this.generatedQuestions = data.data.questions.map(q => {
            let idx = q.correct_index;
            if (idx === undefined || idx === null) {
              let ans = q.correct_answer;
              if (typeof ans === 'string' && ans.length === 1) {
                idx = ans.toUpperCase().charCodeAt(0) - 65;
              } else if (typeof ans === 'number') {
                idx = ans;
              } else {
                idx = 0;
              }
            }
            return { question_text: q.question_text || q.question || '', options: q.options || [], correct_index: parseInt(idx) || 0 };
          });
          this.hasGenerated = true;
        }
        else alert('Gagal: '+(data.error||'Coba lagi'));
      } catch(e) { alert('Error: '+e.message); }
      this.loading = false;
    },

    async saveToMaterial() {
      if(this.generatedQuestions.length === 0) { alert('⚠️ Generate soal dulu atau isi manual!'); return; }
      try {
        let res = await fetch('/teacher/ai/materials/'+materialId+'/questions/save', {
          method:'POST',
          headers:{'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=\"csrf-token\"]').content},
          body:JSON.stringify({questions:this.generatedQuestions})
        });
        let data = await res.json();
        if(data.success) { alert('✅ '+data.message); location.reload(); }
      } catch(e) { alert('Error: '+e.message); }
    }
  }));
});
</script>
@endpush
