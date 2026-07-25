{{-- Student Navigation — Solid, high-contrast, easy to read --}}
@php
$menu = [
  // ── Mulai ──
  ['student.dashboard',          'dashboard',   'Beranda'],
  ['student.guide',              'search',      'Panduan'],

  // ── Belajar ──
  ['student.classrooms.index',   'classroom',   'Kelas Saya'],
  ['student.programs.index',     'program',     'Program'],
  ['student.materials.index',    'material',    'Materi'],
  ['student.assignments.index',  'assignment',  'Tugas'],
  ['student.missions.index',     'mission',     'Misi'],
  ['student.schedules.index',    'schedule',    'Jadwal'],

  // ── Performa ──
  ['student.scores.index',       'score',       'Nilai'],
  ['student.progress.index',     'progress',    'Progres'],

  // ── Lainnya ──
  ['student.ai.tutor',           'rocket',      'AI Tutor'],
  ['student.certificates.index', 'certificate', 'Sertifikat'],
  ['student.invoices.index',     'invoice',     'Invoice'],
];

$linkBase = 'flex items-center gap-3.5 px-4 py-3 rounded-[1.2rem] transition-all duration-200 text-sm font-semibold';
$linkHover = 'hover:bg-black/10 hover:text-white';
$linkDefault = 'text-white/80';
@endphp

@foreach($menu as [$route, $icon, $label])
  @php $active = $isActiveRoute($route); @endphp
  <a href="{{ route($route) }}"
     class="{{ $linkBase }} {{ $active ? 'text-white' : $linkDefault.' '.$linkHover }}"
     @if($active) style="background:linear-gradient(135deg,rgba(0,0,0,.18),rgba(0,0,0,.08));box-shadow:0 2px 8px rgba(0,0,0,.15)" @endif>
    <span class="shrink-0 flex items-center justify-center w-9 h-9 rounded-2xl transition-all {{ $active ? 'bg-black/15 scale-105' : '' }}"
         style="color:white">
      <x-icon name="{{ $icon }}" class="w-[19px] h-[19px]"/>
    </span>
    <span class="truncate sidebar-label font-bold">{{ $label }}</span>
    @if($active)<span class="ml-auto w-2 h-2 rounded-full bg-white/80 shadow-[0_0_6px_rgba(255,255,255,.5)] sidebar-label"></span>@endif
  </a>
@endforeach

<div class="pt-4 mt-4 border-t border-white/25 space-y-1.5">
  <a href="{{ route('profile.edit') }}" class="{{ $linkBase }} {{ $linkDefault }} {{ $linkHover }}">
    <span class="shrink-0 flex items-center justify-center w-9 h-9 rounded-2xl transition-all" style="color:white">
      <x-icon name="profile" class="w-[19px] h-[19px]"/>
    </span>
    <span class="truncate sidebar-label font-bold">Profil</span>
  </a>
  <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="w-full {{ $linkBase }} {{ $linkDefault }} {{ $linkHover }} text-left">
      <span class="shrink-0 flex items-center justify-center w-9 h-9 rounded-2xl transition-all" style="color:white">
        <x-icon name="logout" class="w-[19px] h-[19px]"/>
      </span>
      <span class="truncate sidebar-label font-bold">Keluar</span>
    </button>
  </form>
</div>
