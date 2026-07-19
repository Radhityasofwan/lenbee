{{-- resources/views/teacher/assignments/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Tugas')

@section('hero')
@php
 $asg = $assignment ?? null;
 $ctx = request()->only(['classroom_id','student_id','program_id']);
 $typeMap = ['multiple_choice'=>'Pilihan Ganda','essay'=>'Esai','file_upload'=>'Unggah File','true_false'=>'Benar / Salah','short_answer'=>'Jawaban Singkat','matching'=>'Menjodohkan'];
 $typeKey = (string) old('type', $asg->type ?? '');
 $due = null;
 if ($asg?->due_date instanceof \DateTimeInterface) { $due = \Illuminate\Support\Carbon::instance($asg->due_date); }
 elseif (is_string($asg?->due_date) && strlen($asg->due_date)) { try { $due = \Illuminate\Support\Carbon::parse($asg->due_date); } catch (\Throwable) { $due = null; } }
@endphp

<div class="card-gamify overflow-hidden" variant="cool" density="soft" position="top-left" layout="split"
 title="Edit Tugas" subtitle="Perbarui detail, tenggat, dan penugasan siswa." class="rounded-3xl">
 <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-3 text-center">
  <div><div class="text-[11px] sm:text-xs text-slate-600">Judul</div><div class="mt-0.5 text-sm sm:text-base font-extrabold text-slate-800 truncate">{{ old('title', $asg?->title ?? '—') }}</div></div>
  <div><div class="text-[11px] sm:text-xs text-slate-600">Program</div><div class="mt-0.5 text-sm sm:text-base font-extrabold text-emerald-600 truncate">{{ $asg?->program?->title ?? '—' }}</div></div>
  <div><div class="text-[11px] sm:text-xs text-slate-600">Tipe</div><div class="mt-0.5 text-sm sm:text-base font-extrabold text-sky-600">{{ $typeMap[$typeKey] ?? '—' }}</div></div>
  <div><div class="text-[11px] sm:text-xs text-slate-600">Tenggat</div><div class="mt-0.5 text-sm sm:text-base font-extrabold text-amber-600">{{ $due ? $due->isoFormat('D MMM Y, HH:mm') : '—' }}</div></div>
 </div>

 @section('actions')
 <div class="flex flex-wrap gap-2 justify-end">
  @if(Route::has('teacher.assignments.audience.edit'))<a href="{{ route('teacher.assignments.audience.edit', array_merge(['assignment'=>$asg->id], $ctx)) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-indigo-600 text-white font-semibold hover:bg-indigo-500 shadow-sm transition">Kelola Audiens</a>@endif
  @if(Route::has('teacher.assignments.submissions'))<a href="{{ route('teacher.assignments.submissions', array_merge(['assignment'=>$asg->id], $ctx)) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-slate-900 text-white font-semibold hover:bg-slate-800 shadow-sm transition">Lihat Submissions</a>@endif
  @if(Route::has('teacher.assignments.builder'))<a href="{{ route('teacher.assignments.builder', array_merge(['assignment'=>$asg->id], $ctx)) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-violet-600 text-white font-semibold hover:bg-violet-500 shadow-sm transition">Builder Soal</a>@endif
  @if(Route::has('teacher.assignments.index'))<a href="{{ route('teacher.assignments.index', $ctx) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-white border-2 border-slate-200 text-slate-700 font-semibold hover:bg-slate-50 shadow-sm transition"><x-icon name="arrow-left" class="w-5 h-5"/> Kembali</a>@endif
 </div>
 @endsection
</div>
@endsection

@section('content')
@php
 $programOptions = $programs ?? [];
 $assignedIds = collect($assignedStudentIds ?? [])->map(fn($v)=>(string)$v)->values();
 $queryProg = (string) request()->query('program_id', '');
 $prefProgramId = old('program_id', $queryProg !== '' ? $queryProg : (string)($asg?->program_id ?? ''));
 $currentType = (string) old('type', $asg?->type);
 $dueInputValue = old('due_date', $due?->format('Y-m-d\TH:i') ?? '');
@endphp

<div class="space-y-6 sm:space-y-8" x-data="editForm" x-init="initForm(window._editFormData)">
<script>
window._editFormData = {
 programs: @json($programOptions),
 prefProg: '{{ $prefProgramId }}',
 initType: '{{ $currentType }}',
 assigned: @json($assignedIds)
};
</script>

 <div class="card-soft rounded-3xl !p-0">
 <div class="p-4 sm:p-6">
  <form method="POST" action="{{ route('teacher.assignments.update', $asg?->id) }}" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  @csrf @method('PUT')

  <div class="lg:col-span-2 space-y-4 sm:space-y-5">
   <div>
    <label class="block mb-1 text-sm font-semibold text-slate-700">Program <span class="text-rose-500">*</span></label>
    <select name="program_id" required x-model="progId" @change="loadStudents()"
     class="w-full rounded-2xl border-2 border-slate-200 px-3 py-2.5 text-sm text-slate-700 focus:border-violet-400 focus:ring-2 focus:ring-violet-100 transition">
     @foreach($programOptions as $id => $name)
     <option value="{{ $id }}">{{ $name }}</option>
     @endforeach
    </select>
    @error('program_id') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
   </div>

   <div>
    <label class="block mb-1 text-sm font-semibold text-slate-700">Judul Tugas <span class="text-rose-500">*</span></label>
    <input name="title" type="text" required autocomplete="off" value="{{ old('title', $asg?->title) }}"
     class="w-full rounded-2xl border-2 border-slate-200 px-3 py-2.5 text-sm text-slate-800 focus:border-violet-400 focus:ring-2 focus:ring-violet-100 transition">
    @error('title') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
   </div>

   <div>
    <label class="block mb-1 text-sm font-semibold text-slate-700">Tipe Tugas <span class="text-rose-500">*</span></label>
    <select name="type" required x-model="taskType"
     class="w-full rounded-2xl border-2 border-slate-200 px-3 py-2.5 text-sm text-slate-700 focus:border-violet-400 focus:ring-2 focus:ring-violet-100 transition">
     <option value="multiple_choice" @selected($currentType==='multiple_choice')>Pilihan Ganda</option>
     <option value="true_false" @selected($currentType==='true_false')>Benar / Salah</option>
     <option value="short_answer" @selected($currentType==='short_answer')>Jawaban Singkat</option>
     <option value="essay" @selected($currentType==='essay')>Esai</option>
     <option value="file_upload" @selected($currentType==='file_upload')>Unggah File</option>
     <option value="matching" @selected($currentType==='matching')>Menjodohkan</option>
    </select>
    @error('type') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
   </div>

   <div x-show="taskType==='essay'||taskType==='short_answer'" x-transition>
    <div class="flex items-center gap-2 mb-2">
     <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold text-white bg-violet-500">🤖 Rubrik AI</span>
     <span class="relative group cursor-help">
      <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-amber-100 text-amber-600 text-xs font-extrabold">!</span>
      <span class="absolute bottom-full left-0 mb-2 w-72 p-3 bg-slate-800 text-white text-xs rounded-xl shadow-xl opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-50 leading-relaxed">
       ⚠️ <strong>AI hanya menilai <em>essay</em> & <em>short answer</em>.</strong> Tulis kriteria penilaian agar AI bisa memberi skor + feedback akurat.
      </span>
     </span>
    </div>
    <textarea name="rubric" rows="4"
     placeholder="Cth: Nilai dari kelengkapan (40%), ketepatan konsep (30%), argumen (20%), tata bahasa (10%)."
     class="w-full rounded-2xl border-2 border-slate-200 px-3 py-2.5 text-sm text-slate-800 focus:border-violet-400 focus:ring-2 focus:ring-violet-100 transition">{{ old('rubric', $asg?->rubric) }}</textarea>
    <p class="mt-1 text-[11px] text-slate-400">Rubrik ini dipakai AI saat menilai essay/short answer otomatis.</p>
   </div>

   <div>
    <label class="block mb-1 text-sm font-semibold text-slate-700">Deskripsi / Instruksi</label>
    <textarea name="description" rows="5"
     class="w-full rounded-2xl border-2 border-slate-200 px-3 py-2.5 text-sm text-slate-800 focus:border-violet-400 focus:ring-2 focus:ring-violet-100 transition">{{ old('description', $asg?->description) }}</textarea>
    @error('description') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
   </div>
  </div>

  <div class="space-y-4 sm:space-y-5">
   <div>
    <label class="block mb-1 text-sm font-semibold text-slate-700">Tenggat Waktu <span class="text-rose-500">*</span></label>
    <input type="datetime-local" name="due_date" required value="{{ $dueInputValue }}"
     class="w-full rounded-2xl border-2 border-slate-200 px-3 py-2.5 text-sm text-slate-800 focus:border-violet-400 focus:ring-2 focus:ring-violet-100 transition">
    @error('due_date') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
    <p class="mt-1 text-[11px] text-slate-400">Format 24-jam, zona: {{ config('app.timezone') }}.</p>
   </div>

   <div>
    <div class="flex items-center justify-between mb-2">
     <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold text-white bg-emerald-500">Tugaskan ke Siswa</span>
     <span class="text-[11px] text-slate-400" x-text="'Terpilih: '+checkedCount"></span>
    </div>
    <div class="flex items-center justify-end gap-2 mb-2">
     <button type="button" @click="selAll" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-emerald-700 bg-emerald-100 hover:bg-emerald-200 transition">Pilih Semua</button>
     <button type="button" @click="selNone" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">Hapus Semua</button>
    </div>
    <div class="rounded-2xl border-2 border-slate-100 bg-slate-50 p-2 max-h-60 overflow-y-auto">
     <template x-if="loading"><div class="text-center text-xs text-slate-400 py-4">⏳ Memuat siswa...</div></template>
     <template x-if="!loading && slist.length===0"><div class="text-center text-xs text-slate-400 py-4">👆 Pilih program.</div></template>
     <div class="grid grid-cols-1 sm:grid-cols-2 gap-1">
      <template x-for="s in slist" :key="s.id">
       <label class="flex items-center gap-2 text-sm text-slate-700 hover:bg-white rounded-lg px-2 py-1 transition cursor-pointer">
        <input type="checkbox" name="students[]" :value="s.id" x-model="s.checked" class="rounded border-slate-300 text-violet-600 focus:ring-violet-400">
        <span class="truncate" x-text="s.name"></span>
       </label>
      </template>
     </div>
    </div>
    <p class="text-[11px] text-slate-400 mt-1">Kosongkan centang = tugaskan ke <strong>semua siswa</strong>.</p>
    @error('students') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
   </div>

   <div class="pt-1 flex flex-col gap-2">
    <button type="submit" class="w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl text-white font-bold shadow-md hover:shadow-lg transition" style="background:linear-gradient(135deg,#A78BFA,#C3AED6)">💾 Update Tugas</button>
    @if(Route::has('teacher.assignments.builder'))
    <a href="{{ route('teacher.assignments.builder', array_merge(['assignment'=>$asg->id], $ctx)) }}" class="w-full inline-flex items-center justify-center px-5 py-2.5 rounded-2xl bg-slate-900 text-white font-semibold hover:bg-slate-800 shadow-sm transition text-center">🛠 Buka Builder Soal</a>
    @endif
   </div>
  </div>
  </form>
 </div>
 </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init',()=>{
 Alpine.data('editForm',()=>({
  progId:'', taskType:'multiple_choice', slist:[], loading:false, assignedIds:[],
  initForm(d){
   this.progId=d.prefProg||''; this.taskType=d.initType||'multiple_choice'; this.assignedIds=d.assigned||[];
   this.loadStudents();
  },
  get checkedCount(){ return this.slist.filter(s=>s.checked).length; },
  selAll(){ this.slist.forEach(s=>s.checked=true); },
  selNone(){ this.slist.forEach(s=>s.checked=false); },
  async loadStudents(){
   if(!this.progId){ this.slist=[]; return; }
   this.loading=true; this.slist=[];
   try{
    var url='{{ url("teacher/students/by-program") }}?program_id='+this.progId;
    var r=await fetch(url,{headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}});
    if(r.ok){ var d=await r.json(); var self=this; this.slist=Array.isArray(d.data)?d.data.map(function(s){return{id:String(s.id),name:s.name,checked:self.assignedIds.includes(String(s.id))}}):[]; }
    else{ console.error('Student AJAX error: '+r.status); }
   }catch(e){ console.error('Student fetch error:',e); }
   finally{this.loading=false;}
  }
 }));
});
</script>
@endpush
