{{-- resources/views/teacher/classrooms/_form.blade.php --}}
@php
 /**
 * Props:
 * - $classroom (nullable)
 * - $students : Collection(id,name,email,avatar_path)
 * - $selected : map user_id => ['level'=>?, 'role_in_class'=>?]
 * - $levels : ['basic','intermediate','advance']
 * - $missionTemplates : array of template keys (opsional)
 * - $assignments, $materials, $programs : Collection untuk multi-select (opsional)
 * - $action, $method
 */
 use Illuminate\Support\Str;

 $selected  = collect($selected ?? []);
 $oldIds  = collect(old('members', []))->map(fn($v)=>(string)$v);

 $allTemplates = (array) config('missions.templates', []);
 $templateKeys = (array) ($missionTemplates ?? array_keys($allTemplates));
 $oldTemplateKeys = collect(old('mission_templates', []))->map(fn($v)=>(string)$v)->all();

 // fallback koleksi
 $assignments = isset($assignments) ? collect($assignments) : collect();
 $materials = isset($materials) ? collect($materials) : collect();
 $programs = isset($programs) ? collect($programs) : collect();
@endphp

<form
 x-data="{}"
 x-cloak
 method="POST"
 action="{{ $action }}"
 class="space-y-8"
>
 @csrf
 @if(($method ?? 'POST') !== 'POST') @method($method ?? 'PUT') @endif

 {{-- 1) Nama Kelas --}}
 <section class="max-w-3xl">
 <label for="name" class="block text-xs font-semibold text-slate-600 mb-1">
 Nama Kelas <span class="text-[#C49A72]">*</span>
 </label>
 <input id="name" name="name" type="text" required maxlength="255"
  value="{{ old('name', $classroom->name ?? '') }}"
  placeholder="Contoh: Kelas 10 IPA - A"
  class="w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 
   focus:outline-none focus:ring-2 focus:ring-brand-400 px-4 py-2.5
   text-slate-800 placeholder-slate-400500"/>
 @error('name') <p class="mt-1 text-sm text-[#C49A72]400">{{ $message }}</p> @enderror
 </section>

 {{-- 2) Anggota --}}
 <section x-data="{ q:'' }" class="space-y-3">
 <div class="flex items-center justify-between">
 <h3 class="text-sm font-semibold text-slate-800 ">Daftar Siswa</h3>
 <p class="text-xs text-slate-500 ">(opsional)</p>
 </div>

 <div class="relative">
 <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" aria-hidden="true">
 <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M15.5 14h-.79l-.28-.27a6.471 6.471 0 0 0 1.57-4.23C16 6.01 13.99 4 11.5 4S7 6.01 7 9.5 9.01 15 11.5 15c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l4.25 4.25L19.75 18 15.5 14Z"/></svg>
 </span>
 <input x-model="q" type="search" placeholder="Cari siswa…"
  class="pl-9 pr-3 py-2.5 w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 focus:outline-none focus:ring-2 focus:ring-brand-400 text-sm"/>
 </div>

 <div class="rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 overflow-hidden">
 <div class="hidden sm:grid grid-cols-[auto,1fr,9rem,11rem] gap-2 px-4 py-2 text-[11px] uppercase tracking-wide text-slate-500 ">
 <div>Pilih</div><div>Nama</div><div>Level</div><div>Peran di Kelas</div>
 </div>
 <div class="max-h-80 overflow-y-auto divide-y divide-slate-200/70 ">
 @forelse($students as $s)
  @php
  $id = (string)$s->id;
  $pre = $selected->get($id, []);
  $isOn = $oldIds->contains($id) || $selected->has($id);
  $oldLevel = old("member_levels.$id", $pre['level'] ?? null);
  $oldRole = old("member_roles.$id", $pre['role_in_class'] ?? '');
  @endphp

  <div class="p-3 sm:p-3.5 grid grid-cols-1 sm:grid-cols-[auto,1fr,9rem,11rem] gap-2 items-center"
  x-data="{ checked: {{ $isOn ? 'true' : 'false' }} }"
  x-show="!q || '{{ Str::lower($s->name) }}'.includes(q.toLowerCase()) || '{{ Str::lower($s->email) }}'.includes(q.toLowerCase())">

  {{-- pilih --}}
  <label class="inline-flex items-center gap-2">
  <input type="checkbox" name="members[]" value="{{ $s->id }}"
   @checked($isOn)
   @change="checked = $event.target.checked"
   class="rounded border-slate-300 text-brand-600 focus:ring-brand-500800600">
  <span class="sm:hidden text-xs text-slate-500 ">Pilih</span>
  </label>

  {{-- identitas --}}
  <div class="min-w-0 flex items-center gap-3">
  <img src="{{ $s->avatar_url }}"
   alt="" class="w-8 h-8 rounded-full ring-1 ring-slate-900/10 ">
  <div class="min-w-0">
  <div class="text-sm font-semibold text-slate-800 truncate">{{ $s->name }}</div>
  <div class="text-[11px] text-slate-500 truncate">{{ $s->email }}</div>
  </div>
  </div>

  {{-- level --}}
  <div>
  <select name="member_levels[{{ $id }}]" :disabled="!checked"
   class="w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400"
   :class="!checked ? 'opacity-50 cursor-not-allowed' : ''">
  <option value="">(ikut pengaturan default)</option>
  @foreach(($levels ?? []) as $lv)
   <option value="{{ $lv }}" @selected(($oldLevel ?? '') === $lv)>{{ ucfirst($lv) }}</option>
  @endforeach
  </select>
  </div>

  {{-- peran di kelas --}}
  <div>
  <input type="text" name="member_roles[{{ $id }}]" value="{{ $oldRole }}"
   :disabled="!checked"
   placeholder="mis. ketua kelas / koordinator"
   class="w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400"
   :class="!checked ? 'opacity-50 cursor-not-allowed' : ''">
  </div>
  </div>
 @empty
  <div class="p-6 text-sm text-slate-500 text-center">Belum ada siswa di lembaga ini.</div>
 @endforelse
 </div>
 </div>

 <p class="mt-1 text-[11px] text-slate-500 ">
 Jika <b>Level</b> dikosongkan, siswa tetap mengikuti aturan program.
 </p>
 </section>

 {{-- 3) Misi (Template yang Bisa Disesuaikan) --}}
 @include('teacher.classrooms._mission-template-picker', [
 'allTemplates' => $allTemplates,
 'templateKeys' => $templateKeys,
 'oldTemplateKeys' => $oldTemplateKeys,
 'levels'  => $levels ?? ['basic','intermediate','advance'],
 'assignments' => $assignments,
 'materials' => $materials,
 'programs' => $programs,
 ])

 {{-- 4) Aksi --}}
 <div class="flex flex-wrap gap-3">
 <button type="submit"
  class="inline-flex items-center justify-center px-5 py-2.5 rounded-2xl bg-brand-600 text-white font-semibold text-sm hover:bg-brand-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
 {{ ($method ?? 'POST') === 'POST' ? 'Simpan Kelas' : 'Perbarui Kelas' }}
 </button>
 @if (Route::has('teacher.classrooms.index'))
 <a href="{{ route('teacher.classrooms.index') }}"
  class="inline-flex items-center justify-center px-5 py-2.5 rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 text-sm font-semibold hover:bg-slate-100 transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
 Batal
 </a>
 @endif
 </div>
</form>
