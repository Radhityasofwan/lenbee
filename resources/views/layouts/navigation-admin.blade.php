{{-- Admin Navigation — Clean, spacious, user-friendly --}}
@php
$menu = [
  ['admin.dashboard',       'dashboard',  'blue',   'Dashboard'],
  ['admin.tenants.index',   'tenant',     'sky',    'Lembaga'],
  ['admin.users.index',     'users',      'coral',  'Pengguna'],
  ['admin.classrooms.index','classroom',  'mint',   'Kelas'],
  ['admin.reports.index',   'report',     'violet', 'Laporan'],
  ['admin.ai-settings.index','rocket',    'amber',  'AI Settings'],
  ['admin.audit-logs.index','audit',      'peach',  'Audit Log'],
  ['admin.welcome.index',   'edit',       'sun',    'Welcome Editor'],
];

$linkBase = 'flex items-center gap-3 px-4 py-2.5 rounded-2xl transition-all duration-200 text-sm font-semibold';
$linkHover = 'hover:bg-white/8 hover:text-white';
$linkDefault = 'text-white/65';
@endphp

@foreach($menu as [$route, $icon, $color, $label])
  @php $active = $isActiveRoute($route); @endphp
  <a href="{{ route($route) }}"
     class="{{ $linkBase }} {{ $active ? 'text-white' : $linkDefault.' '.$linkHover }}"
     @if($active) style="background:linear-gradient(135deg,rgba(96,165,250,.18),rgba(96,165,250,.08));box-shadow:0 2px 12px rgba(96,165,250,.08)" @endif>
    <span class="shrink-0 flex items-center justify-center w-8 h-8 rounded-xl transition-all {{ $active ? 'bg-white/12 scale-105' : 'opacity-70' }}">
      <x-icon name="{{ $icon }}" class="w-[18px] h-[18px]" color="{{ $active ? 'white' : $color }}"/>
    </span>
    <span class="truncate sidebar-label">{{ $label }}</span>
    @if($active)<span class="ml-auto w-1.5 h-1.5 rounded-full bg-blue-300 shadow-[0_0_6px_rgba(96,165,250,.4)] sidebar-label"></span>@endif
  </a>
@endforeach

<div class="pt-3 mt-3 border-t border-white/6 space-y-0.5">
  <a href="{{ route('profile.edit') }}" class="{{ $linkBase }} {{ $linkDefault }} {{ $linkHover }}">
    <span class="shrink-0 flex items-center justify-center w-8 h-8 rounded-xl opacity-70">
      <x-icon name="profile" class="w-[18px] h-[18px]" color="blue"/>
    </span>
    <span class="truncate sidebar-label">Profil</span>
  </a>
  <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="w-full {{ $linkBase }} {{ $linkDefault }} {{ $linkHover }} text-left">
      <span class="shrink-0 flex items-center justify-center w-8 h-8 rounded-xl opacity-70">
        <x-icon name="logout" class="w-[18px] h-[18px]" color="coral"/>
      </span>
      <span class="truncate sidebar-label">Keluar</span>
    </button>
  </form>
</div>
