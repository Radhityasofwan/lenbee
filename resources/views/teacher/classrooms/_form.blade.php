{{-- resources/views/teacher/classrooms/_form.blade.php --}}
@php
  /**
   * Props:
   * - $classroom (nullable)
   * - $students  : Collection of users (id,name,email,avatar_path)
   * - $selected  : Collection/map: user_id => ['level'=>?, 'role_in_class'=>?]
   * - $levels    : array ['basic','intermediate','advance']
   * - $action, $method
   */
  use Illuminate\Support\Str;

  $selected = collect($selected ?? []);
  $oldIds   = collect(old('members', []))->map(fn($v)=>(string)$v);
@endphp

<form method="POST" action="{{ $action }}" class="space-y-5">
  @csrf
  @if(($method ?? 'POST') !== 'POST') @method($method ?? 'PUT') @endif

  {{-- Nama kelas --}}
  <div>
    <label for="name" class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">
      Nama Kelas <span class="text-rose-600">*</span>
    </label>
    <input id="name" name="name" type="text" required maxlength="255"
           value="{{ old('name', $classroom->name ?? '') }}"
           placeholder="Contoh: Kelas 10 IPA - A"
           class="w-full rounded-xl surface-soft ring-1 ring-slate-900/10 dark:ring-white/10
                  focus:outline-none focus:ring-2 focus:ring-brand-400 px-3 py-2
                  text-slate-700 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500"/>
    @error('name') <p class="mt-1 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
  </div>

  {{-- Anggota + level/role --}}
  <div x-data="{ q:'' }">
    <label class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">
      Anggota (Siswa) &nbsp;<span class="text-slate-400 font-normal">(opsional)</span>
    </label>

    <div class="relative mb-2">
      <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" aria-hidden="true">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M15.5 14h-.79l-.28-.27a6.471 6.471 0 0 0 1.57-4.23C16 6.01 13.99 4 11.5 4S7 6.01 7 9.5 9.01 15 11.5 15c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l4.25 4.25L19.75 18 15.5 14Z"/></svg>
      </span>
      <input x-model="q" type="search" placeholder="Cari siswa…"
             class="pl-9 pr-3 py-2 w-full rounded-xl surface-soft ring-1 ring-slate-900/10 dark:ring-white/10 focus:outline-none focus:ring-2 focus:ring-brand-400 text-sm"/>
    </div>

    <div class="rounded-xl surface-soft ring-1 ring-slate-900/10 dark:ring-white/10 overflow-hidden">
      <div class="hidden sm:grid grid-cols-[auto,1fr,9rem,11rem] gap-2 px-3 py-2 text-[11px] uppercase tracking-wide text-slate-500 dark:text-slate-400">
        <div>Pilih</div><div>Nama</div><div>Level</div><div>Role di Kelas</div>
      </div>

      <div class="max-h-80 overflow-y-auto divide-y divide-slate-200/70 dark:divide-slate-700/50">
        @forelse($students as $s)
          @php
            $id   = (string)$s->id;
            $pre  = $selected->get($id, []);
            $isOn = $oldIds->contains($id) || $selected->has($id);
            $oldLevel = old("member_levels.$id", $pre['level'] ?? null);
            $oldRole  = old("member_roles.$id",  $pre['role_in_class'] ?? '');
          @endphp

          <div class="p-3 sm:p-3.5 grid grid-cols-1 sm:grid-cols-[auto,1fr,9rem,11rem] gap-2 items-center"
               x-data="{ checked: {{ $isOn ? 'true' : 'false' }} }"
               x-show="!q || '{{ Str::lower($s->name) }}'.includes(q.toLowerCase()) || '{{ Str::lower($s->email) }}'.includes(q.toLowerCase())">

            {{-- Checkbox --}}
            <label class="inline-flex items-center gap-2">
              <input type="checkbox" name="members[]" value="{{ $s->id }}"
                     @checked($isOn)
                     @change="checked = $event.target.checked"
                     class="rounded border-slate-300 text-brand-600 focus:ring-brand-500 dark:bg-slate-800 dark:border-slate-600">
              <span class="sm:hidden text-xs text-slate-500 dark:text-slate-400">Pilih</span>
            </label>

            {{-- Identitas --}}
            <div class="min-w-0 flex items-center gap-3">
              <img src="{{ $s->avatar_path ? Storage::url($s->avatar_path) : 'https://api.dicebear.com/7.x/initials/svg?seed='.urlencode($s->name) }}"
                   alt="" class="w-8 h-8 rounded-full ring-1 ring-slate-900/10 dark:ring-white/10">
              <div class="min-w-0">
                <div class="text-sm font-medium text-slate-800 dark:text-slate-100 truncate">{{ $s->name }}</div>
                <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate">{{ $s->email }}</div>
              </div>
            </div>

            {{-- Level --}}
            <div class="sm:justify-self-stretch">
              <select name="member_levels[{{ $id }}]"
                      :disabled="!checked"
                      class="w-full rounded-lg surface-soft ring-1 ring-slate-900/10 dark:ring-white/10 px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400"
                      :class="!checked ? 'opacity-50 cursor-not-allowed' : ''">
                <option value="">(default)</option>
                @foreach(($levels ?? []) as $lv)
                  <option value="{{ $lv }}" @selected(($oldLevel ?? '') === $lv)>{{ ucfirst($lv) }}</option>
                @endforeach
              </select>
            </div>

            {{-- Role di kelas --}}
            <div>
              <input type="text" name="member_roles[{{ $id }}]" value="{{ $oldRole }}"
                     :disabled="!checked"
                     placeholder="mis. ketua kelas"
                     class="w-full rounded-lg surface-soft ring-1 ring-slate-900/10 dark:ring-white/10 px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400"
                     :class="!checked ? 'opacity-50 cursor-not-allowed' : ''">
            </div>
          </div>
        @empty
          <div class="p-6 text-sm text-slate-500 dark:text-slate-400 text-center">Tidak ada siswa pada tenant ini.</div>
        @endforelse
      </div>
    </div>

    <p class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">Jika level dikosongkan → mengikuti aturan default program saat visibilitas.</p>
    @error('members')       <p class="mt-1 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
    @error('member_levels') <p class="mt-1 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
    @error('member_roles')  <p class="mt-1 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
  </div>

  <div class="flex flex-wrap gap-3 pt-2">
    <button type="submit"
            class="inline-flex items-center justify-center px-5 py-2 rounded-xl bg-brand-600 text-white font-semibold text-sm hover:bg-brand-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
      {{ ($method ?? 'POST') === 'POST' ? 'Simpan Kelas' : 'Perbarui Kelas' }}
    </button>
    @if (Route::has('teacher.classrooms.index'))
      <a href="{{ route('teacher.classrooms.index') }}"
         class="inline-flex items-center justify-center px-5 py-2 rounded-xl surface-soft ring-1 ring-slate-900/10 dark:ring-white/10 text-sm font-medium hover:bg-white/60 dark:hover:bg-slate-800/60 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
        Batal
      </a>
    @endif
  </div>
</form>
