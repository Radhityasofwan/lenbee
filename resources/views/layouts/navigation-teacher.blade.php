{{-- Teacher Navigation — Clean, spacious, user-friendly --}}
@php
$menu = [
  ['teacher.dashboard',         'dashboard',   'Dashboard'],
  ['teacher.classrooms.index',  'classroom',   'Kelas'],
  ['teacher.students.index',    'student',     'Siswa'],
  ['teacher.programs.index',    'program',     'Program'],
  ['teacher.materials.index',   'material',    'Materi'],
  ['teacher.assignments.index', 'assignment',  'Tugas'],
  ['teacher.schedules.index',   'schedule',    'Jadwal'],
  ['teacher.invoices.index',    'invoice',     'Invoice'],
  ['teacher.reports.index',     'report',      'Laporan'],
  ['certificates.index',        'certificate', 'Sertifikat'],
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
    <span class="shrink-0 flex items-center justify-center w-9 h-9 rounded-2xl transition-all {{ $active ? 'bg-black/15 scale-105' : '' }}">
      <x-icon name="{{ $icon }}" class="w-[18px] h-[18px]"/>
    </span>
    <span class="truncate sidebar-label">{{ $label }}</span>
    @if($active)<span class="ml-auto w-2 h-2 rounded-full bg-white/80 shadow-[0_0_6px_rgba(255,255,255,.5)] sidebar-label"></span>@endif
  </a>
@endforeach

<div class="pt-4 mt-4 border-t border-white/25 space-y-1.5">
  <a href="{{ route('teacher.tutorial') }}" class="{{ $linkBase }} {{ $linkDefault }} {{ $linkHover }}">
    <span class="shrink-0 flex items-center justify-center w-9 h-9 rounded-2xl">
      <x-icon name="rocket" class="w-[18px] h-[18px]"/>
    </span>
    <span class="truncate sidebar-label">Panduan</span>
  </a>
  <a href="{{ route('teacher.ai.assistant') }}" class="{{ $linkBase }} {{ $linkDefault }} {{ $linkHover }}">
    <span class="shrink-0 flex items-center justify-center w-9 h-9 rounded-2xl">
      <x-icon name="dashboard" class="w-[18px] h-[18px]"/>
    </span>
    <span class="truncate sidebar-label">AI Assistant</span>
  </a>
  <a href="{{ route('profile.edit') }}" class="{{ $linkBase }} {{ $linkDefault }} {{ $linkHover }}">
    <span class="shrink-0 flex items-center justify-center w-9 h-9 rounded-2xl">
      <x-icon name="profile" class="w-[18px] h-[18px]"/>
    </span>
    <span class="truncate sidebar-label">Profil</span>
  </a>
  <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="w-full {{ $linkBase }} {{ $linkDefault }} {{ $linkHover }} text-left">
      <span class="shrink-0 flex items-center justify-center w-9 h-9 rounded-2xl">
        <x-icon name="logout" class="w-[18px] h-[18px]"/>
      </span>
      <span class="truncate sidebar-label">Keluar</span>
    </button>
  </form>
</div>
