{{-- resources/views/teacher/assignments/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Tugas')

@section('hero')
@php
 $asg = $assignment ?? null;
 $ctx = request()->only(['classroom_id','student_id','program_id']);
 $typeMap = ['multiple_choice'=>'Pilihan Ganda','essay'=>'Esai','file_upload'=>'Unggah File','true_false'=>'Benar / Salah','short_answer'=>'Jawaban Singkat','matching'=>'Menjodohkan'];
 $oldTypes = (array) old('types', $asg?->types ?? [$asg?->type ?? 'multiple_choice']);
 $typeLabels = collect($oldTypes)->filter()->map(fn($t) => $typeMap[$t] ?? $t)->join(', ');
 $due = null;
 if ($asg?->due_date instanceof \DateTimeInterface) { $due = \Illuminate\Support\Carbon::instance($asg->due_date); }
 elseif (is_string($asg?->due_date) && strlen($asg->due_date)) { try { $due = \Illuminate\Support\Carbon::parse($asg->due_date); } catch (\Throwable) { $due = null; } }
@endphp

<div class="card-gamify overflow-hidden" variant="cool" density="soft" position="top-left" layout="split"
 title="Edit Tugas" subtitle="Perbarui detail, tenggat, dan penugasan siswa." class="rounded-3xl">
 <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-3 text-center">
  <div><div class="text-[11px] sm:text-xs text-slate-600">Judul</div><div class="mt-0.5 text-sm sm:text-base font-extrabold text-slate-800 truncate">{{ old('title', $asg?->title ?? '—') }}</div></div>
  <div><div class="text-[11px] sm:text-xs text-slate-600">Program</div><div class="mt-0.5 text-sm sm:text-base font-extrabold text-[#6B8A6B] truncate">{{ $asg?->program?->title ?? '—' }}</div></div>
  <div><div class="text-[11px] sm:text-xs text-slate-600">Tipe</div><div class="mt-0.5 text-sm sm:text-base font-extrabold text-[#6B5B4A]">{{ $typeLabels ?: '—' }}</div></div>
  <div><div class="text-[11px] sm:text-xs text-slate-600">Tenggat</div><div class="mt-0.5 text-sm sm:text-base font-extrabold text-[#B8A080]">{{ $due ? $due->isoFormat('D MMM Y, HH:mm') : '—' }}</div></div>
 </div>

 @section('actions')
 <div class="flex flex-wrap gap-2 justify-end">
  @if(Route::has('teacher.assignments.audience.edit'))<a href="{{ route('teacher.assignments.audience.edit', array_merge(['assignment'=>$asg->id], $ctx)) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl text-white font-semibold shadow-sm transition" style="background:var(--grad-maple-cherry)">Kelola Audiens</a>@endif
  @if(Route::has('teacher.assignments.submissions'))<a href="{{ route('teacher.assignments.submissions', array_merge(['assignment'=>$asg->id], $ctx)) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-[#D4C4B0] text-[#4A3728] font-semibold hover:bg-[#A88B6A] shadow-sm transition">Lihat Submissions</a>@endif
  @if(Route::has('teacher.assignments.builder'))<a href="{{ route('teacher.assignments.builder', array_merge(['assignment'=>$asg->id], $ctx)) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl text-white font-semibold shadow-sm transition" style="background:var(--grad-oak-walnut)">Builder Soal</a>@endif
  @if(Route::has('teacher.assignments.index'))<a href="{{ route('teacher.assignments.index', $ctx) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-[#FEFCFA] border-2 border-[#E8DFD0] text-[#4A3728] font-semibold hover:bg-[#F7F2EC] shadow-sm transition"><x-icon name="arrow-left" class="w-5 h-5"/> Kembali</a>@endif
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
 $currentTypes = (array) old('types', $asg?->types ?? [$asg?->type ?? 'multiple_choice']);
 $dueInputValue = old('due_date', $due?->format('Y-m-d\TH:i') ?? '');
@endphp

<div class="space-y-6 sm:space-y-8" x-data="editForm" x-init="initForm(window._editFormData)">
<script>
window._editFormData = {
 programs: @json($programOptions),
 prefProg: '{{ $prefProgramId }}',
 initTypes: @json($currentTypes),
 assigned: @json($assignedIds)
};
</script>

 <div class="card-soft rounded-3xl !p-0">
 <div class="p-4 sm:p-6">
  <form method="POST" action="{{ route('teacher.assignments.update', $asg?->id) }}" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  @csrf @method('PUT')

  <div class="lg:col-span-2 space-y-4 sm:space-y-5">
   <div>
    <label class="block mb-1 text-sm font-semibold text-slate-700">Program <span class="text-[#C49A72]">*</span></label>
    <select name="program_id" required x-model="progId" @change="loadStudents()"
     class="w-full rounded-2xl border-2 border-slate-200 px-3 py-2.5 text-sm text-slate-700 focus:border-violet-400 focus:ring-2 focus:ring-violet-100 transition">
     @foreach($programOptions as $id => $name)
     <option value="{{ $id }}">{{ $name }}</option>
     @endforeach
    </select>
    @error('program_id') <p class="mt-1 text-xs text-[#C49A72]">{{ $message }}</p> @enderror
   </div>

   <div>
    <label class="block mb-1 text-sm font-semibold text-slate-700">Judul Tugas <span class="text-[#C49A72]">*</span></label>
    <input name="title" type="text" required autocomplete="off" value="{{ old('title', $asg?->title) }}"
     class="w-full rounded-2xl border-2 border-slate-200 px-3 py-2.5 text-sm text-slate-800 focus:border-violet-400 focus:ring-2 focus:ring-violet-100 transition">
    @error('title') <p class="mt-1 text-xs text-[#C49A72]">{{ $message }}</p> @enderror
   </div>

   <div>
    <label class="block mb-1 text-sm font-semibold text-slate-700">Tipe Tugas <span class="text-[#C49A72]">*</span></label>
    <div class="flex items-center gap-2 mb-2">
     <button type="button" @click="selectedTypes = ['multiple_choice','true_false','short_answer','essay','file_upload','matching']"
      class="px-3 py-1.5 rounded-lg text-xs font-semibold text-[#7A6548] bg-[#F0EAE4] hover:bg-[#E8DFD0] transition">Pilih Semua</button>
     <button type="button" @click="selectedTypes = []"
      class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">Hapus Semua</button>
    </div>
    <div class="grid grid-cols-2 gap-2 rounded-2xl border-2 border-slate-200 p-3 bg-white">
     @foreach(['multiple_choice'=>'Pilihan Ganda','true_false'=>'Benar / Salah','short_answer'=>'Jawaban Singkat','essay'=>'Esai','file_upload'=>'Unggah File','matching'=>'Menjodohkan'] as $val => $label)
     <label class="flex items-center gap-2 text-sm text-slate-700 cursor-pointer hover:bg-slate-50 rounded-lg px-2 py-1.5 transition">
      <input type="checkbox" name="types[]" value="{{ $val }}"
       x-model="selectedTypes"
       class="rounded border-slate-300 text-[#C4A882] focus:ring-violet-400">
      <span>{{ $label }}</span>
     </label>
     @endforeach
    </div>
    @error('types') <p class="mt-1 text-xs text-[#C49A72]">{{ $message }}</p> @enderror
    @error('types.*') <p class="mt-1 text-xs text-[#C49A72]">{{ $message }}</p> @enderror
   </div>

   <div x-show="selectedTypes.includes('essay') || selectedTypes.includes('short_answer')" x-transition>
    <div class="flex items-center gap-2 mb-2">
     <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold text-white bg-[#C4A882]">🤖 Rubrik AI</span>
     <span class="relative group cursor-help">
      <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-[#F5EEE5] text-[#B8A080] text-xs font-extrabold">!</span>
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
    @error('description') <p class="mt-1 text-xs text-[#C49A72]">{{ $message }}</p> @enderror
   </div>
  </div>

  <div class="space-y-4 sm:space-y-5">
   <div>
    <label class="block mb-1 text-sm font-semibold text-slate-700">Tenggat Waktu <span class="text-[#C49A72]">*</span></label>
    <input type="datetime-local" name="due_date" required value="{{ $dueInputValue }}"
     class="w-full rounded-2xl border-2 border-slate-200 px-3 py-2.5 text-sm text-slate-800 focus:border-violet-400 focus:ring-2 focus:ring-violet-100 transition">
    @error('due_date') <p class="mt-1 text-xs text-[#C49A72]">{{ $message }}</p> @enderror
    <p class="mt-1 text-[11px] text-slate-400">Format 24-jam, zona: {{ config('app.timezone') }}.</p>
   </div>

   <div>
    <div class="flex items-center justify-between mb-2">
     <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold text-white bg-[#D4C4B0]">Tugaskan ke Siswa</span>
     <span class="text-[11px] text-slate-400" x-text="'Terpilih: '+checkedCount"></span>
    </div>
    <div class="flex items-center justify-end gap-2 mb-2">
     <button type="button" @click="selAll" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-[#6B8A6B] bg-[#EDE6DC] hover:bg-[#E8DFD0] transition">Pilih Semua</button>
     <button type="button" @click="selNone" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">Hapus Semua</button>
    </div>
    <div class="rounded-2xl border-2 border-slate-100 bg-slate-50 p-2 max-h-60 overflow-y-auto">
     <template x-if="loading"><div class="text-center text-xs text-slate-400 py-4">⏳ Memuat siswa...</div></template>
     <template x-if="!loading && slist.length===0"><div class="text-center text-xs text-slate-400 py-4">👆 Pilih program.</div></template>
     <div class="grid grid-cols-1 sm:grid-cols-2 gap-1">
      <template x-for="s in slist" :key="s.id">
       <label class="flex items-center gap-2 text-sm text-slate-700 hover:bg-white rounded-lg px-2 py-1 transition cursor-pointer">
        <input type="checkbox" name="students[]" :value="s.id" x-model="s.checked" class="rounded border-slate-300 text-[#C4A882] focus:ring-violet-400">
        <span class="truncate" x-text="s.name"></span>
       </label>
      </template>
     </div>
    </div>
    <p class="text-[11px] text-slate-400 mt-1">Kosongkan centang = tugaskan ke <strong>semua siswa</strong>.</p>
    @error('students') <p class="mt-1 text-xs text-[#C49A72]">{{ $message }}</p> @enderror
   </div>

   <div class="pt-1 flex flex-col gap-2">
    <button type="submit" class="w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl text-white font-bold shadow-md hover:shadow-lg transition" style="background:var(--grad-walnut-maple)">💾 Update Tugas</button>
    @if(Route::has('teacher.assignments.builder'))
    <a href="{{ route('teacher.assignments.builder', array_merge(['assignment'=>$asg->id], $ctx)) }}" class="w-full inline-flex items-center justify-center px-5 py-2.5 rounded-2xl text-white font-semibold shadow-sm transition text-center" style="background:var(--grad-teak-elm)">🛠 Buka Builder Soal</a>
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
  progId:'', selectedTypes:[], slist:[], loading:false, assignedIds:[],
  initForm(d){
   this.progId=d.prefProg||''; this.selectedTypes=d.initTypes||['multiple_choice']; this.assignedIds=d.assigned||[];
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
