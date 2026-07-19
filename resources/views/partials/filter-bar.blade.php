{{-- resources/views/partials/filter-bar.blade.php --}}
@props([
 // Aksi submit
 'action' => url()->current(),

 // Role aktif (string): admin|owner|teacher|student|parent
 'role' => strtolower((string) (auth()->user()->role instanceof \BackedEnum ? auth()->user()->role->value : (auth()->user()->role ?? ''))),

 // Data list (koleksi/array berisi minimal id & name)
 // Disarankan bentuk item:
 // - tenants: [{id,name}]
 // - classrooms:[{id,name, tenant_id, teacher_ids:[], student_ids:[]}]
 // - teachers: [{id,name, classroom_ids:[]}]
 // - students: [{id,name, classroom_ids:[]}]
 // - children: [{id,name, classroom_ids:[]}] // untuk Parent
 'tenants' => collect(),
 'classrooms'=> collect(),
 'teachers' => collect(),
 'students' => collect(),
 'children' => collect(),

 // Nilai terpilih (string/int)
 'selectedTenant' => request('tenant_id'),
 'selectedClassroom' => request('classroom_id'),
 'selectedTeacher' => request('teacher_id'),
 'selectedStudent' => request('student_id'),
 'selectedChild'  => request('child_id'),

 // Flags opsional untuk memaksa tampil/tidak tampil (true/false). Jika null → default by role.
 'showTenant' => null,
 'showClassroom' => null,
 'showTeacher' => null,
 'showStudent' => null,
 'showChild'  => null,
])

@php
 $role = strtolower((string) $role);

 // Normalisasi ke collection
 $tenants = collect($tenants ?? []);
 $classrooms = collect($classrooms ?? []);
 $teachers = collect($teachers ?? []);
 $students = collect($students ?? []);
 $children = collect($children ?? []);

 $tid = (string) ($selectedTenant ?? '');
 $cid = (string) ($selectedClassroom ?? '');
 $tidInt = (int) ($selectedTenant ?? 0);
 $cidInt = (int) ($selectedClassroom ?? 0);
 $tch = (string) ($selectedTeacher ?? '');
 $sid = (string) ($selectedStudent ?? '');
 $kid = (string) ($selectedChild ?? '');

 // Default visibilitas field berdasarkan role (bisa dioverride lewat props show* )
 $def = [
 // admin tenant → treat like owner (tanpa filter lembaga)
 'admin' => ['tenant'=>false, 'classroom'=>true, 'teacher'=>true, 'student'=>true, 'child'=>false],
 'owner' => ['tenant'=>false, 'classroom'=>true, 'teacher'=>true, 'student'=>true, 'child'=>false],
 'teacher' => ['tenant'=>false, 'classroom'=>true, 'teacher'=>false, 'student'=>true, 'child'=>false],
 'student' => ['tenant'=>false, 'classroom'=>true, 'teacher'=>false, 'student'=>false, 'child'=>false],
 'parent' => ['tenant'=>false, 'classroom'=>true, 'teacher'=>false, 'student'=>false, 'child'=>true ],
 ][$role] ?? ['tenant'=>false,'classroom'=>true,'teacher'=>false,'student'=>false,'child'=>false];

 $showTenant = is_null($showTenant) ? $def['tenant'] : (bool) $showTenant;
 $showClassroom = is_null($showClassroom) ? $def['classroom'] : (bool) $showClassroom;
 $showTeacher = is_null($showTeacher) ? $def['teacher'] : (bool) $showTeacher;
 $showStudent = is_null($showStudent) ? $def['student'] : (bool) $showStudent;
 $showChild  = is_null($showChild)  ? $def['child']  : (bool) $showChild;

 // Serialisasi data ke bentuk ringan untuk Alpine
 $toArr = fn($c) => $c->map(fn($x) => [
  'id' => (string) ($x['id'] ?? $x->id ?? ''),
  'name' => (string) ($x['name'] ?? $x->name ?? ''),
  'tenant_id' => isset($x['tenant_id']) ? (int) $x['tenant_id'] : (isset($x->tenant_id) ? (int) $x->tenant_id : null),
  'classroom_ids' => array_values(array_map('intval', (array) ($x['classroom_ids'] ?? $x->classroom_ids ?? []))),
  'teacher_ids' => array_values(array_map('intval', (array) ($x['teacher_ids'] ?? $x->teacher_ids ?? []))),
  'student_ids' => array_values(array_map('intval', (array) ($x['student_ids'] ?? $x->student_ids ?? []))),
 ])->values();

 $jsTenants = $toArr($tenants);
 $jsClasses = $toArr($classrooms);
 $jsTeachers = $toArr($teachers);
 $jsStudents = $toArr($students);
 $jsChildren = $toArr($children);

 $selectClass = 'w-full rounded-2xl border-2 border-[#f0ece6] bg-white pl-3.5 pr-9 py-2.5 text-sm font-semibold text-slate-700 focus:outline-none focus:border-coral-300 focus:ring-2 focus:ring-coral-100 appearance-none transition-colors';
@endphp

<form method="GET" action="{{ $action }}"
  class="w-full flex flex-col sm:flex-row gap-3 sm:gap-4 items-stretch sm:items-end"
  x-data="{
  role: @js($role),
  // selections
  tid: @js($tid),
  cid: @js($cid),
  tch: @js($tch),
  sid: @js($sid),
  kid: @js($kid),
  // datasets
  tenants: @js($jsTenants),
  classes: @js($jsClasses),
  teachers: @js($jsTeachers),
  students: @js($jsStudents),
  children: @js($jsChildren),

  // filter helpers
  filteredClassrooms() {
   let list = this.classes;
   // tenant filter (admin)
   if (this.tid) {
   const t = parseInt(this.tid);
   list = list.filter(c => !c.tenant_id || c.tenant_id === t);
   }
   // teacher filter
   if (this.tch) {
   const id = parseInt(this.tch);
   list = list.filter(c => !c.teacher_ids || c.teacher_ids.length === 0 || c.teacher_ids.includes(id));
   }
   // child filter (parent)
   if (this.kid) {
   const id = parseInt(this.kid);
   // jika children punya classroom_ids → saring kelas yang diikuti anak tsb
   const child = this.children.find(ch => ch.id === this.kid);
   if (child && child.classroom_ids && child.classroom_ids.length) {
    list = list.filter(c => child.classroom_ids.includes(parseInt(c.id)));
   }
   }
   return list;
  },
  filteredTeachers() {
   let list = this.teachers;
   if (this.cid) {
   const cid = parseInt(this.cid);
   list = list.filter(t => !t.classroom_ids || t.classroom_ids.length === 0 || t.classroom_ids.includes(cid));
   }
   return list;
  },
  filteredStudents() {
   let list = this.students;
   if (this.cid) {
   const cid = parseInt(this.cid);
   list = list.filter(s => !s.classroom_ids || s.classroom_ids.length === 0 || s.classroom_ids.includes(cid));
   }
   // parent memilih anak → lock ke anak itu saja (opsional)
   if (this.kid) {
   list = list.filter(s => s.id === this.kid);
   }
   return list;
  }
  }"
  x-effect="
  // Jaga konsistensi: reset pilihan yang tidak valid setelah filter berubah
  cid = (cid && !filteredClassrooms().some(c => c.id === cid)) ? '' : cid,
  tch = (tch && !filteredTeachers().some(t => t.id === tch)) ? '' : tch,
  sid = (sid && !filteredStudents().some(s => s.id === sid)) ? '' : sid
  "
>
 {{-- TENANT (Admin) --}}
 @if($showTenant)
 <div class="w-full sm:w-56">
  <label class="block text-[11px] sm:text-xs font-semibold text-slate-500 mb-1">Lembaga</label>
  <div class="relative">
  <select name="tenant_id" x-model="tid" class="{{ $selectClass }}">
   <option value="">Semua Lembaga</option>
   @foreach($tenants as $t)
   <option value="{{ $t['id'] ?? $t->id }}" @selected((string)($t['id'] ?? $t->id) === $tid)>{{ $t['name'] ?? $t->name }}</option>
   @endforeach
  </select>
  <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-slate-400">
   <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
   <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 011.08 1.04l-4.25 4.25a.75.75 0 01-1.06 0L5.21 8.27a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
   </svg>
  </span>
  </div>
 </div>
 @endif

 {{-- KELAS --}}
 @if($showClassroom)
 <div class="w-full sm:w-64">
  <label class="block text-[11px] sm:text-xs font-semibold text-slate-500 mb-1">Kelas</label>
  <div class="relative">
  <select name="classroom_id" x-model="cid" class="{{ $selectClass }}">
   <option value="">Semua Kelas</option>
   <template x-for="c in filteredClassrooms()" :key="c.id">
   <option :value="c.id" :selected="c.id === cid" x-text="c.name"></option>
   </template>
  </select>
  <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-slate-400">
   <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
   <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 011.08 1.04l-4.25 4.25a.75.75 0 01-1.06 0L5.21 8.27a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
   </svg>
  </span>
  </div>
 </div>
 @endif

 {{-- GURU --}}
 @if($showTeacher)
 <div class="w-full sm:w-56">
  <label class="block text-[11px] sm:text-xs font-semibold text-slate-500 mb-1">Guru</label>
  <div class="relative">
  <select name="teacher_id" x-model="tch" class="{{ $selectClass }}">
   <option value="">Semua Guru</option>
   <template x-for="t in filteredTeachers()" :key="t.id">
   <option :value="t.id" :selected="t.id === tch" x-text="t.name"></option>
   </template>
  </select>
  <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-slate-400">
   <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
   <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 011.08 1.04l-4.25 4.25a.75.75 0 01-1.06 0L5.21 8.27a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
   </svg>
  </span>
  </div>
 </div>
 @endif

 {{-- SISWA --}}
 @if($showStudent)
 <div class="w-full sm:w-72">
  <label class="block text-[11px] sm:text-xs font-semibold text-slate-500 mb-1">Siswa</label>
  <div class="relative">
  <select name="student_id" x-model="sid" class="{{ $selectClass }}">
   <option value="">Semua Siswa</option>
   <template x-for="s in filteredStudents()" :key="s.id">
   <option :value="s.id" :selected="s.id === sid" x-text="s.name"></option>
   </template>
  </select>
  <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-slate-400">
   <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
   <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 011.08 1.04l-4.25 4.25a.75.75 0 01-1.06 0L5.21 8.27a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
   </svg>
  </span>
  </div>
 </div>
 @endif

 {{-- ANAK (Parent) --}}
 @if($showChild)
 <div class="w-full sm:w-64">
  <label class="block text-[11px] sm:text-xs font-semibold text-slate-500 mb-1">Anak</label>
  <div class="relative">
  <select name="child_id" x-model="kid" class="{{ $selectClass }}">
   <option value="">Semua Anak</option>
   @foreach($children as $ch)
   <option value="{{ $ch['id'] ?? $ch->id }}" @selected((string)($ch['id'] ?? $ch->id) === $kid)>{{ $ch['name'] ?? $ch->name }}</option>
   @endforeach
  </select>
  <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-slate-400">
   <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
   <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 011.08 1.04l-4.25 4.25a.75.75 0 01-1.06 0L5.21 8.27a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
   </svg>
  </span>
  </div>
 </div>
 @endif

 {{-- Keep params lain (mis. q, page) agar tidak hilang saat submit) --}}
 @foreach(request()->except(['tenant_id','classroom_id','teacher_id','student_id','child_id','page']) as $k => $v)
 @if(is_scalar($v) && $v !== '')
  <input type="hidden" name="{{ $k }}" value="{{ $v }}">
 @endif
 @endforeach

 {{-- Tombol Aksi --}}
 <div class="flex items-end gap-2">
 <button type="submit"
   class="inline-flex items-center px-4 py-2 rounded-2xl text-white text-sm font-bold shadow-md hover:shadow-lg transition-all" style="background:linear-gradient(135deg,#FF6B6B,#FF85A2)">
  Terapkan
 </button>
 <a href="{{ $action }}"
  class="inline-flex items-center px-4 py-2 rounded-2xl border-2 border-[#f0ece6] bg-white text-sm font-bold text-slate-600 hover:bg-slate-50 transition-colors">
  Hapus Filter
 </a>
 </div>
</form>
