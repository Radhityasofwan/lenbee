{{-- Teacher Mobile Bottom Nav --}}
@php
$current = request()->route()?->getName() ?? '';
$teacherNav = [
    ['route' => 'teacher.dashboard',       'icon' => 'dashboard',  'label' => 'Beranda'],
    ['route' => 'teacher.schedules.index', 'icon' => 'schedule',   'label' => 'Jadwal'],
    ['route' => 'teacher.students.index',  'icon' => 'student',    'label' => 'Siswa'],
    ['route' => 'teacher.invoices.index',  'icon' => 'invoice',    'label' => 'Invoice'],
];
@endphp

<style>
.teacher-bottom-nav {
    display: none;
    position: fixed;
    bottom: 0; left: 0; right: 0;
    z-index: 45;
    background: rgba(212,168,112,.97);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-top: 1px solid rgba(255,255,255,.15);
    padding: 4px 0 env(safe-area-inset-bottom, 6px);
}
.teacher-bottom-nav .tnav-inner {
    display: flex;
    align-items: stretch;
    justify-content: space-around;
}
.teacher-bottom-nav a,
.teacher-bottom-nav button {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 2px;
    padding: 7px 4px;
    border-radius: 14px;
    text-decoration: none;
    background: none;
    border: none;
    cursor: pointer;
    transition: all .18s ease;
    flex: 1;
    min-width: 0;
    color: rgba(255,255,255,.7);
}
.teacher-bottom-nav a .tnav-icon,
.teacher-bottom-nav button .tnav-icon {
    width: 24px; height: 24px;
    display: grid; place-items: center;
}
.teacher-bottom-nav a .tnav-label,
.teacher-bottom-nav button .tnav-label {
    font-size: .6rem;
    font-weight: 700;
    letter-spacing: .1px;
    color: rgba(255,255,255,.7);
}
.teacher-bottom-nav a.active {
    color: #fff;
    background: rgba(0,0,0,.15);
}
.teacher-bottom-nav a.active .tnav-label { color: #fff; }
.teacher-bottom-nav a:active,
.teacher-bottom-nav button:active { transform: scale(.92); }

@media (max-width: 1023px) {
    .teacher-bottom-nav { display: block; }
}
</style>

<nav class="teacher-bottom-nav" aria-label="Menu guru">
  <div class="tnav-inner">
    @foreach($teacherNav as $item)
    @php
      $parts = explode('.', $item['route']);
      $prefix = $parts[0].'.'.($parts[1] ?? '').'.*';
      $active = request()->routeIs($item['route']) || request()->routeIs($prefix);
    @endphp
    <a href="{{ route($item['route']) }}" class="{{ $active ? 'active' : '' }}" aria-label="{{ $item['label'] }}">
      <span class="tnav-icon">
        <x-icon name="{{ $item['icon'] }}" class="w-5 h-5" style="color:currentColor"/>
      </span>
      <span class="tnav-label">{{ $item['label'] }}</span>
    </a>
    @endforeach
    {{-- Menu button — opens sidebar --}}
    <button type="button" data-mobile-toggle aria-label="Menu lainnya">
      <span class="tnav-icon">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
        </svg>
      </span>
      <span class="tnav-label">Menu</span>
    </button>
  </div>
</nav>
