{{-- Owner Navigation — Consistent wood theme --}}
@php
$menu = [
  ['owner.dashboard',        'dashboard',   '#C4A882', 'Dashboard'],

  // ── Manajemen ──
  ['owner.teachers.index',   'teacher',     '#BEA58A', 'Guru'],
  ['owner.students.index',   'student',     '#8BAA8B', 'Siswa'],
  ['owner.parents.index',    'parent',      '#C49A72', 'Orang Tua'],

  // ── Akademik ──
  ['owner.programs.index',   'program',     '#B09EB0', 'Program'],
  ['owner.classrooms.index', 'classroom',   '#A8C4A8', 'Kelas'],

  // ── Finansial ──
  ['owner.invoices.index',   'invoice',     '#88A8B8', 'Invoice'],
  ['owner.finances.index',   'finance',     '#D4B89A', 'Keuangan'],

  // ── Lainnya ──
  ['certificates.index',     'certificate', '#BEA58A', 'Sertifikat'],
  ['owner.reports.index',    'report',      '#B8A58A', 'Laporan'],
  ['owner.settings.index',   'settings',    '#A89878', 'Pengaturan'],
];

$linkBase = 'flex items-center gap-3 px-4 py-2.5 rounded-2xl transition-all duration-200 text-sm font-semibold';
$linkHover = 'hover:bg-[#A88B6A]/20 hover:text-[#4A3728]';
$linkDefault = 'text-[#4A3728]/60';
@endphp

@foreach($menu as [$route, $icon, $color, $label])
  @php $active = $isActiveRoute($route); @endphp
  <a href="{{ route($route) }}"
     class="{{ $linkBase }} {{ $active ? 'text-[#4A3728]' : $linkDefault.' '.$linkHover }}"
     @if($active) style="background:linear-gradient(135deg,rgba(196,168,130,.2),rgba(196,168,130,.1));box-shadow:0 2px 12px rgba(196,168,130,.08)" @endif>
    <span class="shrink-0 flex items-center justify-center w-8 h-8 rounded-xl transition-all {{ $active ? 'bg-[#C4A882]/20 scale-105' : 'opacity-65' }}">
      <x-icon name="{{ $icon }}" class="w-[18px] h-[18px]" color="{{ $active ? '#4A3728' : $color }}"/>
    </span>
    <span class="truncate sidebar-label">{{ $label }}</span>
    @if($active)<span class="ml-auto w-1.5 h-1.5 rounded-full bg-[#C4A882] shadow-[0_0_6px_rgba(196,168,130,.4)] sidebar-label"></span>@endif
  </a>
@endforeach

<div class="pt-3 mt-3 border-t border-[#D4C4B0]/30 space-y-0.5">
  <a href="{{ route('profile.edit') }}" class="{{ $linkBase }} {{ $linkDefault }} {{ $linkHover }}">
    <span class="shrink-0 flex items-center justify-center w-8 h-8 rounded-xl opacity-65">
      <x-icon name="profile" class="w-[18px] h-[18px]" color="#88A8B8"/>
    </span>
    <span class="truncate sidebar-label">Profil</span>
  </a>
  <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="w-full {{ $linkBase }} {{ $linkDefault }} {{ $linkHover }} text-left">
      <span class="shrink-0 flex items-center justify-center w-8 h-8 rounded-xl opacity-65">
        <x-icon name="logout" class="w-[18px] h-[18px]" color="#C49A72"/>
      </span>
      <span class="truncate sidebar-label">Keluar</span>
    </button>
  </form>
</div>
