{{-- resources/views/teacher/classrooms/manage-members.blade.php --}}
@extends('layouts.app')
@section('title', 'Kelola Anggota: ' . ($classroom->name ?? 'Kelas'))

@section('content')
@php
  use Illuminate\Support\Str;

  // Pastikan controller penyaji view ini mengirim:
  // $students = semua siswa tenant (id,name,email,avatar_path)
  // $members  = anggota kelas (Collection users withPivot level,role_in_class)
  $members  = $members ?? $classroom->users()->withPivot(['level','role_in_class'])->get();
  $memberIds = $members->pluck('id')->map(fn($v)=>(string)$v)->all();
@endphp

<div class="space-y-8">
  <x-hero.conic
      variant="cool" density="soft" position="top-left" layout="split"
      :title="'Kelola Anggota'"
      :subtitle="$classroom->name ?? '—'"
      class="rounded-3xl">
      <x-slot:actions>
        @if (Route::has('teacher.classrooms.index'))
          <a href="{{ route('teacher.classrooms.index') }}"
             class="inline-flex items-center gap-2 px-4 py-2 rounded-full surface-soft ring-1 ring-slate-900/10 dark:ring-white/10 hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
            Kembali ke Kelas
          </a>
        @endif
      </x-slot:actions>
  </x-hero.conic>

  <x-section.conic variant="default" density="soft" position="top-right" class="rounded-3xl !p-0">
    <div class="p-4 sm:p-6 grid grid-cols-1 lg:grid-cols-2 gap-6">
      {{-- Anggota Saat Ini --}}
      <section>
        <h3 class="text-sm font-semibold text-slate-900 dark:text-white">Anggota Saat Ini</h3>
        <p class="text-[11px] text-slate-500 dark:text-slate-400 mb-2">Ubah level/role atau hapus anggota.</p>

        <div class="rounded-xl surface-soft ring-1 ring-slate-900/10 dark:ring-white/10 divide-y divide-slate-200/70 dark:divide-slate-700/50">
          @forelse($members as $m)
            <div class="p-3 sm:p-4 space-y-2">
              <div class="flex items-center justify-between gap-3">
                <div class="min-w-0 flex items-center gap-3">
                  <img src="{{ $m->avatar_path ? Storage::url($m->avatar_path) : 'https://api.dicebear.com/7.x/initials/svg?seed='.urlencode($m->name) }}"
                       alt="" class="w-8 h-8 rounded-full ring-1 ring-slate-900/10 dark:ring-white/10">
                  <div class="min-w-0">
                    <div class="text-sm font-medium text-slate-800 dark:text-slate-100 truncate">{{ $m->name }}</div>
                    <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate">{{ $m->email }}</div>
                  </div>
                </div>

                @if (Route::has('teacher.classrooms.members.remove'))
                  <form method="post" action="{{ route('teacher.classrooms.members.remove', [$classroom, $m]) }}"
                        onsubmit="return confirm('Hapus {{ $m->name }} dari kelas?')">
                    @csrf @method('DELETE')
                    <button class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-rose-600 text-white hover:bg-rose-500 focus:outline-none focus:ring-2 focus:ring-rose-400">
                      Hapus
                    </button>
                  </form>
                @endif
              </div>

              {{-- Edit level/role --}}
              @if (Route::has('teacher.classrooms.members.update'))
              <form method="post" action="{{ route('teacher.classrooms.members.update', [$classroom, $m]) }}"
                    class="grid grid-cols-1 sm:grid-cols-3 gap-2 sm:items-center">
                @csrf @method('PATCH')
                <div>
                  <label class="sr-only">Level</label>
                  <select name="level"
                          class="w-full rounded-lg surface-soft ring-1 ring-slate-900/10 dark:ring-white/10 px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">
                    <option value="">(default)</option>
                    @foreach(($levels ?? ['basic','intermediate','advance']) as $lv)
                      <option value="{{ $lv }}" @selected(($m->pivot->level ?? '') === $lv)>{{ ucfirst($lv) }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="sm:col-span-2">
                  <label class="sr-only">Role di kelas</label>
                  <div class="flex gap-2">
                    <input type="text" name="role_in_class" value="{{ $m->pivot->role_in_class ?? '' }}"
                           placeholder="mis. ketua kelas"
                           class="flex-1 rounded-lg surface-soft ring-1 ring-slate-900/10 dark:ring-white/10 px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">
                    <button class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-brand-600 text-white hover:bg-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-400">
                      Simpan
                    </button>
                  </div>
                </div>
              </form>
              @endif
            </div>
          @empty
            <div class="p-6 text-sm text-slate-500 dark:text-slate-400 text-center">Belum ada anggota.</div>
          @endforelse
        </div>
      </section>

      {{-- Tambahkan Siswa --}}
      <section x-data="{ q:'' }">
        <h3 class="text-sm font-semibold text-slate-900 dark:text-white">Tambahkan Siswa</h3>
        <p class="text-[11px] text-slate-500 dark:text-slate-400 mb-2">Cari siswa lalu pilih level/role dan klik tambah.</p>

        <div class="relative mb-2">
          <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" aria-hidden="true">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M15.5 14h-.79l-.28-.27a6.471 6.471 0 0 0 1.57-4.23C16 6.01 13.99 4 11.5 4S7 6.01 7 9.5 9.01 15 11.5 15c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l4.25 4.25L19.75 18 15.5 14Z"/></svg>
          </span>
          <input x-model="q" type="search" placeholder="Cari siswa…"
                 class="pl-9 pr-3 py-2 w-full rounded-xl surface-soft ring-1 ring-slate-900/10 dark:ring-white/10 focus:outline-none focus:ring-2 focus:ring-brand-400 text-sm"/>
        </div>

        <div class="rounded-xl surface-soft ring-1 ring-slate-900/10 dark:ring-white/10 max-h-80 overflow-y-auto divide-y divide-slate-200/70 dark:divide-slate-700/50">
          @forelse(($students ?? collect()) as $s)
            @php $already = in_array((string)$s->id, $memberIds, true); @endphp
            <div class="p-3 sm:p-4 grid grid-cols-1 sm:grid-cols-[1fr,9rem,auto] gap-2 items-center"
                 x-show="!q || '{{ Str::lower($s->name) }}'.includes(q.toLowerCase()) || '{{ Str::lower($s->email) }}'.includes(q.toLowerCase())">
              <div class="min-w-0 flex items-center gap-3">
                <img src="{{ $s->avatar_path ? Storage::url($s->avatar_path) : 'https://api.dicebear.com/7.x/initials/svg?seed='.urlencode($s->name) }}"
                     alt="" class="w-8 h-8 rounded-full ring-1 ring-slate-900/10 dark:ring-white/10">
                <div class="min-w-0">
                  <div class="text-sm font-medium text-slate-800 dark:text-slate-100 truncate">{{ $s->name }}</div>
                  <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate">{{ $s->email }}</div>
                </div>
              </div>

              @if ($already)
                <span class="inline-flex justify-self-start sm:justify-self-stretch items-center px-2 py-1 rounded-full text-[11px] bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300">
                  Sudah anggota
                </span>
                <span></span>
              @elseif (Route::has('teacher.classrooms.members.add'))
                <form method="post" action="{{ route('teacher.classrooms.members.add', $classroom) }}" class="contents">
                  @csrf
                  <input type="hidden" name="user_id" value="{{ $s->id }}">
                  <div>
                    <select name="level"
                            class="w-full rounded-lg surface-soft ring-1 ring-slate-900/10 dark:ring-white/10 px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">
                      <option value="">(default)</option>
                      @foreach(($levels ?? ['basic','intermediate','advance']) as $lv)
                        <option value="{{ $lv }}">{{ ucfirst($lv) }}</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="justify-self-start">
                    <div class="flex gap-2">
                      <input type="text" name="role_in_class" placeholder="Role (opsional)"
                             class="w-40 rounded-lg surface-soft ring-1 ring-slate-900/10 dark:ring-white/10 px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">
                      <button class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-brand-600 text-white hover:bg-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-400">
                        Tambahkan
                      </button>
                    </div>
                  </div>
                </form>
              @endif
            </div>
          @empty
            <div class="p-6 text-sm text-slate-500 dark:text-slate-400 text-center">Tidak ada siswa pada tenant ini.</div>
          @endforelse
        </div>
      </section>
    </div>
  </x-section.conic>
</div>
@endsection
