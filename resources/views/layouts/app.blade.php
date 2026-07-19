<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <meta name="csrf-token" content="{{ csrf_token() }}">

 <title>
  @hasSection('title') @yield('title') — {{ config('app.name', 'LMS Lenbee') }}
  @else {{ $title ?? config('app.name', 'LMS Lenbee') }} @endif
 </title>

 <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    {{-- Quicksand font --}}
 <link rel="preconnect" href="https://fonts.bunny.net">
 <link href="https://fonts.bunny.net/css?family=quicksand:500,600,700&display=swap" rel="stylesheet"/>
 @vite(['resources/css/app.css'])
 @stack('head')

 {{-- Load Lenbee JS as regular (non-module) script so it's available synchronously --}}
 @php
  $manifestPath = public_path('build/manifest.json');
  $jsFile = null;
  if (file_exists($manifestPath)) {
  $manifest = json_decode(file_get_contents($manifestPath), true);
  $jsFile = $manifest['resources/js/app-lite.js']['file'] ?? null;
  }
 @endphp
 @if($jsFile)
 <script src="{{ asset('build/'.$jsFile) }}"></script>
 @endif

 <style>
  /* ---------- BASE ---------- */
  :root {
   --coral: #FF6B6B; --coral-bg: #FFE0E0; --coral-soft: #FFF0F0;
   --sky: #4ECDC4; --sky-bg: #D4F8F4; --sky-soft: #EDFCFA;
   --mint: #A8E6CF; --mint-bg: #E8F8F0;
   --sun: #FFE66D; --sun-bg: #FFF9D4;
   --lavender: #C3AED6; --lavender-bg: #F2EDF7;
   --peach: #FFB347; --peach-bg: #FFECD2;
   --pink: #FF85A2; --pink-bg: #FFE4EA;
   --blue: #60A5FA; --emerald: #34D399; --violet: #A78BFA;
   --amber: #FBBF24; --orange: #FB923C;
   --text: #374151; --text-muted: #6B7280;
   --white: #fff; --bg: #FFFBF5;
   --radius-sm: 12px; --radius: 18px; --radius-lg: 24px; --radius-xl: 32px;
  }

  .skip-link{position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden}
  .skip-link:focus{position:fixed;z-index:50;left:1rem;top:1rem;width:auto;height:auto;padding:.6rem 1rem;border-radius:var(--radius);background:#374151;color:#fff}

  /* ---------- SIDEBAR — instant, no stuck clicks ---------- */
  [data-sidebar] {
   width: 4.5rem;
   min-width: 4.5rem;
  }
  /* Transition ONLY during deliberate pin toggle, removed after */
  [data-sidebar].sb-animate {
   transition: width 0.18s ease, min-width 0.18s ease;
  }
  [data-sidebar].sidebar-expanded {
   width: 16rem;
   min-width: 16rem;
  }
  @media(max-width:1023px){
   [data-sidebar]{
    position:fixed;top:0;left:0;height:100vh;z-index:50;
    width:16rem;min-width:16rem;
    transition: transform 0.2s ease;
   }
   [data-sidebar].-translate-x-full{transform:translateX(-100%)}
  }

  /* Sidebar labels: hidden when collapsed, visible on hover/expand */
  [data-sidebar] .sidebar-label {
   opacity: 0;
  }
  [data-sidebar].sidebar-expanded .sidebar-label,
  [data-sidebar]:hover .sidebar-label {
   opacity: 1;
  }
  /* Fade-in only when expanding, instant hide */
  [data-sidebar].sidebar-expanded .sidebar-label,
  [data-sidebar]:hover .sidebar-label {
   transition: opacity 0.12s ease;
  }

  /* Links must always be clickable */
  [data-sidebar] a,
  [data-sidebar] button {
   pointer-events: auto;
  }

  /* ---------- TOAST ---------- */
  #lenbee-toast-container {
   position:fixed;top:1.25rem;right:1.25rem;z-index:100;
   display:flex;flex-direction:column;gap:.6rem;max-width:26rem;
  }

  /* ---------- MODERN SCROLLBAR ---------- */
  ::-webkit-scrollbar{width:6px}
  ::-webkit-scrollbar-track{background:transparent}
  ::-webkit-scrollbar-thumb{background:#d1d5db;border-radius:20px}
  ::-webkit-scrollbar-thumb:hover{background:#9ca3af}

  /* ---------- FOCUS RING ---------- */
  *:focus-visible{outline:2px solid var(--coral);outline-offset:2px;border-radius:4px}
 </style>
</head>
<body class="font-sans antialiased text-slate-700" style="background-color:var(--bg);background-image:radial-gradient(circle,#f0e8e0 1px,transparent 1px);background-size:24px 24px">

{{-- Role-specific decorative background --}}
@php $currentRole = Auth::check() ? strtolower((string) (Auth::user()->role instanceof \BackedEnum ? Auth::user()->role->value : (Auth::user()->role ?? ''))) : ''; @endphp
@if($currentRole === 'student')
  @include('partials.design.student-bg')
  @include('partials.design.student-styles')
@else
  @include('partials.design.bg-decoration', ['variant' => 'confetti'])
@endif

<a href="#main" class="skip-link">Lewati ke konten utama</a>

{{-- Toast container --}}
<div id="lenbee-toast-container" aria-live="polite"></div>

{{-- Flash to toast bridge --}}
@php
 $flashText = null; $flashType = null;
 if ($errors->any()) { $flashText = $errors->first(); $flashType = 'error'; }
 elseif (session('success')) { $flashText = session('success'); $flashType = 'success'; }
 elseif (session('status')) { $flashText = session('status'); $flashType = 'info'; }
@endphp
@if ($flashText)
 <script>document.addEventListener('DOMContentLoaded',function(){Lenbee.toast.show(@js($flashText),@js($flashType))})</script>
@endif

<div class="min-h-screen flex">
 {{-- ========== SIDEBAR ========== --}}
 <aside
  data-sidebar
  class="text-white h-screen lg:sticky lg:top-0 overflow-hidden overflow-y-auto
    bg-gradient-to-b from-slate-800 via-slate-850 to-slate-900
    border-r border-white/5 shadow-xl
    -translate-x-full lg:translate-x-0"
  aria-label="Main sidebar"
 >
  @include('layouts.navigation')
 </aside>
 {{-- Apply pinned state BEFORE first paint — instant, no transition --}}
 <script>
 (function(){
  var s=document.querySelector('[data-sidebar]');
  if(!s)return;
  var pinned=localStorage.getItem('lenbee-sidebar-pinned')==='true';
  if(pinned){s.classList.add('sidebar-expanded')}
  document.documentElement.style.setProperty('--sidebar-w', pinned?'16rem':'4.5rem');
 })();
 </script>

 {{-- Mobile overlay --}}
 <div data-mobile-overlay class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 lg:hidden hidden" aria-hidden="true"></div>

 {{-- ========== MAIN CONTENT AREA ========== --}}
 <div class="flex-1 flex flex-col min-w-0 transition-all duration-200 ease-out">
  {{-- Role config --}}
  @php
   $u = Auth::user();
   $roleRaw = match (true) {
    $u?->role instanceof \BackedEnum => $u->role->value,
    default => (string) ($u->role ?? 'guest'),
   };
   $roleKey = strtolower($roleRaw);
   $qaRole = match ($roleKey) {
    'system_admin' => 'admin', 'admin' => 'owner', 'owner' => 'owner',
    'teacher' => 'teacher', 'student' => 'student', 'parent' => 'parent',
    default => null,
   };
   $qaItems = $qaRole ? config("quick_actions.$qaRole", []) : [];

   // Role accent color for header accent
   $accentColor = match($qaRole){
    'admin' => 'var(--blue)', 'owner' => 'var(--emerald)',
    'teacher' => 'var(--violet)', 'student' => 'var(--amber)',
    'parent' => 'var(--orange)', default => 'var(--coral)'
   };
  @endphp

  {{-- ========== HEADER ========== --}}
  <header class="sticky top-0 z-30 bg-white/40 backdrop-blur-xl h-16 flex items-center px-4 sm:px-6">
   {{-- Mobile hamburger --}}
   <button type="button" data-mobile-toggle
    class="lg:hidden inline-flex items-center justify-center p-2 rounded-2xl text-slate-500 hover:bg-slate-100 hover:text-slate-700 transition-colors"
    aria-label="Toggle sidebar">
    <x-icon name="dashboard" class="w-5 h-5"/>
   </button>

   {{-- Breadcrumb / page title area --}}
   <div class="flex-1 ml-3 sm:ml-4 flex items-center gap-3">
    @hasSection('page-title')
     <h1 class="text-lg font-bold text-slate-800">@yield('page-title')</h1>
    @endif
    {{-- Level badge for student --}}
    @if($qaRole === 'student')
    @php
     $lvl = 'basic';
     if(\App\Support\SchemaCache::hasTable('classroom_user') && \App\Support\SchemaCache::hasColumn('classroom_user','level')) {
      $lvls = \Illuminate\Support\Facades\DB::table('classroom_user')->where('user_id', $u->id)->whereNotNull('level')->where('level','!=','')->pluck('level')->unique()->values()->all();
      if(!empty($lvls)){ $o=['basic'=>0,'intermediate'=>1,'advance'=>2];usort($lvls,fn($a,$b)=>($o[$b]??0)<=>($o[$a]??0));$lvl=strtolower($lvls[0]);}
     }
     $lvlColors=['basic'=>['bg'=>'#FFE0E0','text'=>'#c0392b','dot'=>'#FF6B6B'],'intermediate'=>['bg'=>'#D4F8F4','text'=>'#0d7377','dot'=>'#4ECDC4'],'advance'=>['bg'=>'#F2EDF7','text'=>'#5b3d7a','dot'=>'#A78BFA']];
     $lc=$lvlColors[$lvl]??$lvlColors['basic'];
    @endphp
    <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold" style="background:{{ $lc['bg'] }};color:{{ $lc['text'] }}">
     <span class="w-1.5 h-1.5 rounded-full" style="background:{{ $lc['dot'] }}"></span>
     {{ match($lvl){'basic'=>'⭐ Pemula','intermediate'=>'🌟 Menengah','advance'=>'💎 Mahir',default=>$lvl} }}
    </span>
    @endif
   </div>

   {{-- ===== TENANT NAME — centered ===== --}}
   @php
    $tenantName = $u?->tenant?->name ?? null;
   @endphp
   @if($tenantName)
   <div class="hidden sm:flex items-center gap-2.5 px-5 py-2 rounded-full"
        style="background: linear-gradient(135deg, rgba(255,107,107,.08), rgba(255,133,162,.08)); border: 1.5px solid rgba(255,107,107,.15)">
    <span class="text-base" role="img" aria-hidden="true">🏫</span>
    <span class="text-sm font-bold tracking-tight"
          style="font-family: 'Quicksand', sans-serif;
                 background: linear-gradient(135deg, var(--coral), #FF85A2);
                 -webkit-background-clip: text;
                 -webkit-text-fill-color: transparent;
                 background-clip: text;
                 letter-spacing: -0.2px">
     {{ $tenantName }}
    </span>
   </div>
   @endif

   {{-- ===== RIGHT ACTIONS ===== --}}
   <div class="ml-auto flex items-center gap-2 sm:gap-3">
    {{-- Quick actions dropdown --}}
    @if(!empty($qaItems))
    <div class="relative" data-dropdown>
     <button data-dropdown-toggle
      class="inline-flex items-center gap-1.5 px-4 py-2 rounded-2xl text-sm font-semibold
        bg-gradient-to-r from-coral-400 to-pink-400 text-white shadow-md
        hover:shadow-lg hover:scale-105 transition-all duration-200"
      style="background:linear-gradient(135deg,var(--coral),var(--pink))">
      <x-icon name="plus" class="w-4 h-4" strokeWidth="2.5"/>
      <span class="hidden sm:inline">Baru</span>
     </button>
     <div data-dropdown-menu class="hidden absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50 overflow-hidden">
      @foreach($qaItems as $item)
       <a href="{{ isset($item['route']) ? route($item['route']) : ($item['url'] ?? '#') }}" class="block px-4 py-3 text-sm text-slate-700 hover:bg-slate-50 font-semibold transition-colors">
        {{ $item['label'] ?? '' }}
       </a>
      @endforeach
     </div>
    </div>
    @endif

    @auth
     @php
      $avatarUrl = $u?->avatar_url ?? null;
      $displayName = $u?->name ?? 'User';
      $initials = collect(preg_split('/\s+/', trim((string) $displayName)))->filter()->map(fn($p) => mb_substr($p,0,1))->take(2)->implode('');
     @endphp

     {{-- User dropdown --}}
     <div class="relative" data-dropdown>
      <button data-dropdown-toggle
       class="flex items-center gap-2.5 text-sm font-semibold text-slate-700 hover:text-slate-900 focus:outline-none transition-colors p-1 rounded-2xl hover:bg-slate-50">
       @if($avatarUrl)
        <img src="{{ $avatarUrl }}" alt="Avatar" class="h-9 w-9 rounded-2xl ring-2 ring-white shadow-sm object-cover"/>
       @else
        <span class="h-9 w-9 rounded-2xl flex items-center justify-center text-sm font-bold text-white shadow-sm"
          style="background:linear-gradient(135deg,{{ $accentColor }},var(--pink))">{{ $initials }}</span>
       @endif
       <span class="hidden sm:inline">{{ $displayName }}</span>
       <x-icon name="chevron-down" class="w-4 h-4 text-slate-400"/>
      </button>
      <div data-dropdown-menu class="hidden absolute right-0 mt-2 w-52 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50 overflow-hidden">
       @if (Route::has('profile.edit'))
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3 text-sm text-slate-700 hover:bg-slate-50 font-semibold transition-colors">
         <x-icon name="profile" class="w-4 h-4 text-slate-400"/>
         Profil Saya
        </a>
       @endif
       @if (Route::has('logout'))
        <div class="border-t border-slate-100 mt-1 pt-1">
         <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-sm text-rose-600 hover:bg-rose-50 font-semibold transition-colors text-left">
           <x-icon name="logout" class="w-4 h-4"/>
           Keluar
          </button>
         </form>
        </div>
       @endif
      </div>
     </div>
    @endauth
   </div>
  </header>

  {{-- Impersonation banner --}}
  @if (session()->has('impersonator_id'))
   <div class="px-4 sm:px-6 pt-3">
    <div class="rounded-2xl border-2 border-amber-200 bg-amber-50 px-5 py-3.5 flex flex-wrap items-center gap-4">
     <div class="flex items-center gap-2 text-sm text-amber-800 font-semibold">
      <x-icon name="users" class="w-5 h-5 text-amber-500"/>
      Login sebagai <span class="font-bold">{{ auth()->user()->name }}</span>
      <span class="text-amber-600 font-semibold">(Asli: {{ session('impersonator_name') }})</span>
     </div>
     <form method="POST" action="{{ route('impersonate.stop') }}" class="ml-auto">
      @csrf
      <button class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl text-sm font-bold bg-amber-500 text-white hover:bg-amber-600 shadow-md transition-colors">
       Hentikan
      </button>
     </form>
    </div>
   </div>
  @endif

  {{-- Hero --}}
  @hasSection('hero')
   <div class="px-4 sm:px-6 pt-5">@yield('hero')</div>
  @endif

  {{-- Toolbar --}}
  @if (View::hasSection('toolbar'))
   <div class="px-4 sm:px-6 pt-4">@yield('toolbar')</div>
  @elseif (!($hideGlobalFilter ?? false) && !empty($showGlobalFilter))
   <div class="px-4 sm:px-6 pt-4">@include('partials.filter-bar', $filterBar ?? [])</div>
  @endif

  {{-- ========== MAIN CONTENT ========== --}}
  <main id="main" class="p-5 sm:p-8 flex-1 space-y-6">
   @yield('actions')
   @yield('content')
  </main>
 </div>
</div>

{{-- Dropdown toggle (vanilla, global) --}}
<script>
document.addEventListener('click',function(e){
 var t=e.target.closest('[data-dropdown-toggle]');
 if(t){
  e.stopPropagation();
  var m=t.parentElement.querySelector('[data-dropdown-menu]');
  if(m){
   var was=!m.classList.contains('hidden');
   document.querySelectorAll('[data-dropdown-menu]').forEach(function(x){x.classList.add('hidden')});
   if(!was)m.classList.remove('hidden');
  }
  return;
 }
 if(!e.target.closest('[data-dropdown]')){
  document.querySelectorAll('[data-dropdown-menu]').forEach(function(x){x.classList.add('hidden')});
 }
});
// ESC to close dropdowns
document.addEventListener('keydown',function(e){
 if(e.key==='Escape')document.querySelectorAll('[data-dropdown-menu]').forEach(function(x){x.classList.add('hidden')});
});
</script>

@stack('scripts')
@stack('modals')

{{-- Student Mobile Bottom Navigation --}}
@if(Auth::check() && ($currentRole ?? '') === 'student')
  @include('partials.design.student-mobile-nav')
@endif

</body>
</html>