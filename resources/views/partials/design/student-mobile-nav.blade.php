{{-- Student Mobile Bottom Nav — Clean, Modern, App-like --}}
@php
$current = request()->route()->getName();
$bottomNav = [
    ['student.dashboard',         'dashboard',  'Beranda'],
    ['student.programs.index',    'program',    'Program'],
    ['student.assignments.index', 'assignment', 'Tugas'],
    ['student.progress.index',    'progress',   'Progres'],
    ['student.classrooms.index',  'classroom',  'Kelas'],
];
@endphp

<style>
  .student-bottom-nav {
    display: none;
    position: fixed;
    bottom: 0; left: 0; right: 0;
    z-index: 45;
    background: rgba(254,252,250,.95);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border-top: 1px solid var(--wood-border);
    padding: 4px 6px env(safe-area-inset-bottom,6px);
  }
  .student-bottom-nav a {
    display: flex; flex-direction: column; align-items: center;
    gap: 2px; padding: 6px 2px; border-radius: 14px;
    text-decoration: none; transition: all .2s ease;
    flex: 1; min-width: 0;
  }
  .student-bottom-nav a .nav-icon {
    width: 24px; height: 24px;
    display: grid; place-items: center;
  }
  .student-bottom-nav a .nav-label {
    font-size: .62rem; font-weight: 700;
    color: #8B7355; letter-spacing: .1px;
  }
  .student-bottom-nav a.active .nav-label { color: var(--oak); }
  .student-bottom-nav a.active { background: rgba(196,168,130,.08); }
  .student-bottom-nav a:active { transform: scale(.94); }

  @media (max-width: 1023px) {
    .student-bottom-nav { display: flex; }
    body { padding-bottom: 72px; }
  }
</style>

<nav class="student-bottom-nav" aria-label="Menu utama">
  @foreach($bottomNav as [$route, $icon, $label])
    @php $active = request()->routeIs($route); @endphp
    <a href="{{ route($route) }}" class="{{ $active ? 'active' : '' }}">
      <span class="nav-icon">
        <x-icon name="{{ $icon }}" class="w-5 h-5" color="{{ $active ? 'coral' : 'slate' }}"/>
      </span>
      <span class="nav-label">{{ $label }}</span>
    </a>
  @endforeach
</nav>
