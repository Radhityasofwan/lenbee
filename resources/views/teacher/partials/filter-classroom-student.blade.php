{{-- resources/views/teacher/partials/filter-classroom-student.blade.php --}}
@props([
 'action' => url()->current(),
 'classrooms' => collect(), // koleksi: id, name
 'students' => collect(), // koleksi: id, name, classroom_ids (array int) [opsional]
 'selectedClassroom' => request('classroom_id'),
 'selectedStudent' => request('student_id'),
])

@php
 $classrooms = collect($classrooms ?? []);
 $students = collect($students ?? []);
 $cid = (string) ($selectedClassroom ?? '');
 $sid = (string) ($selectedStudent ?? '');

 // serialisasi data siswa → {id, name, classroom_ids: []}
 $studentsData = $students->map(function ($s) {
 $cls = (array) ($s->classroom_ids ?? []);
 $cls = array_values(array_map('intval', $cls));
 return [
  'id' => (string) $s->id,
  'name' => (string) $s->name,
  'classroom_ids' => $cls,
 ];
 })->values();
@endphp

<form method="GET" action="{{ $action }}"
 class="w-full flex flex-col sm:flex-row gap-3 sm:gap-4 items-stretch sm:items-end"
 x-data="{
 cid: @js($cid),
 sid: @js($sid),
 students: @js($studentsData),
 filteredStudents() {
  if (!this.cid) return this.students;
  const id = parseInt(this.cid);
  return this.students.filter(s => !s.classroom_ids || s.classroom_ids.length === 0 || s.classroom_ids.includes(id));
 }
 }"
 x-effect="
 // jika siswa terpilih tidak ada di daftar filter → reset
 sid = (sid && !filteredStudents().some(s => s.id === sid)) ? '' : sid
 "
>
 {{-- Dropdown Kelas --}}
 <div class="w-full sm:w-64">
 <label class="block text-[11px] sm:text-xs font-semibold text-slate-500 mb-1">
 Kelas
 </label>
 <select name="classroom_id" x-model="cid"
  class="w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">
 <option value="">Semua Kelas</option>
 @foreach($classrooms as $c)
 <option value="{{ $c->id }}" @selected((string)$c->id === $cid)>{{ $c->name }}</option>
 @endforeach
 </select>
 </div>

 {{-- Dropdown Siswa (terfilter otomatis oleh pilihan kelas) --}}
 <div class="w-full sm:w-72">
 <label class="block text-[11px] sm:text-xs font-semibold text-slate-500 mb-1">
 Siswa
 </label>
 <select name="student_id" x-model="sid"
  class="w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">
 <option value="">Semua Siswa</option>
 <template x-for="s in filteredStudents()" :key="s.id">
 <option :value="s.id" x-text="s.name"></option>
 </template>
 </select>
 <p class="mt-1 text-[11px] text-slate-500 ">
 Pilih kelas untuk menyaring siswa otomatis.
 </p>
 </div>

 {{-- Keep params lain (mis. q, page) agar tidak hilang saat submit --}}
 @foreach(request()->except(['classroom_id','student_id','page']) as $k => $v)
 @if(is_scalar($v) && $v !== '')
 <input type="hidden" name="{{ $k }}" value="{{ $v }}">
 @endif
 @endforeach

 {{-- Tombol Aksi --}}
 <div class="flex items-end gap-2">
 <button type="submit"
  class="inline-flex items-center px-4 py-2 rounded-2xl bg-gradient-to-r from-[#C4A882] to-[#A88B6A] text-white text-sm font-semibold shadow-[0_2px_12px_rgba(0,0,0,.04)] shadow-brand-soft hover:brightness-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400">
 Terapkan
 </button>

 <a href="{{ $action }}"
 class="inline-flex items-center px-4 py-2 rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 text-sm font-semibold hover:bg-slate-100 transition-colors ">
 Hapus Filter
 </a>
 </div>
</form>
