@php $currentRole = Auth::check() ? strtolower((string) (Auth::user()->role instanceof \BackedEnum ? Auth::user()->role->value : (Auth::user()->role ?? ''))) : ''; @endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <meta name="csrf-token" content="{{ csrf_token() }}">

 <title>
  @hasSection('title') @yield('title') — {{ $appMeta['name'] ?? config('app.name', 'LMS Lenbee') }}
  @else {{ $title ?? $appMeta['name'] ?? config('app.name', 'LMS Lenbee') }} @endif
 </title>

 {{-- PWA --}}
 <link rel="manifest" href="/manifest.json">
 <meta name="theme-color" content="{{ $appMeta['theme_color'] ?? '#D4A870' }}">
 <meta name="mobile-web-app-capable" content="yes">
 <meta name="apple-mobile-web-app-capable" content="yes">
 <meta name="apple-mobile-web-app-status-bar-style" content="default">
 <meta name="apple-mobile-web-app-title" content="{{ $appMeta['short_name'] ?? 'Lenbee' }}">
 <meta name="application-name" content="{{ $appMeta['short_name'] ?? 'Lenbee' }}">

 {{-- Icons --}}
 @if($appMeta['favicon_url'] ?? null)
 <link rel="icon" href="{{ $appMeta['favicon_url'] }}">
 @else
 <link rel="icon" href="/favicon.ico">
 @endif
 <link rel="icon" type="image/png" sizes="192x192" href="{{ $appMeta['icon_192_url'] ?? '/icons/icon-192.png' }}">
 <link rel="apple-touch-icon" href="{{ $appMeta['icon_192_url'] ?? '/icons/icon-192.png' }}">

 <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    {{-- Poppins font — bold, legible, modern --}}
 <link rel="preconnect" href="https://fonts.bunny.net">
 <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700,800&display=swap" rel="stylesheet"/>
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
  /* ---------- BASE — Poppins + Wood Species Palette ---------- */
  :root {
   /* Wood species — varied natural tones */
   --oak: #C4A882; --oak-bg: #F0EAE0; --oak-soft: #F8F3EC;
   --walnut: #A88B6A; --walnut-bg: #EDE6DC; --walnut-soft: #F5F0EA;
   --cherry: #C49A72; --cherry-bg: #F0EAE4; --cherry-soft: #F8F3EC;
   --maple: #D4B89A; --maple-bg: #F5EEE5; --maple-soft: #FAF5EE;
   --teak: #B8A080; --teak-bg: #EDE4D8; --teak-soft: #F5F0EA;
   --elm: #BEA58A; --elm-bg: #F0EAE4; --elm-soft: #F8F3EC;

   /* Legacy aliases — still used in templates */
   --coral: var(--oak); --coral-bg: var(--oak-bg); --coral-soft: var(--oak-soft);
   --sky: #8BAA8B; --sky-bg: #E6EDE6; --sky-soft: #F0F5F0;
   --mint: #A8C4A8; --mint-bg: #ECF3EC;
   --sun: var(--maple); --sun-bg: var(--maple-bg);
   --lavender: var(--elm); --lavender-bg: var(--elm-bg);
   --peach: var(--maple); --peach-bg: var(--maple-bg);
   --pink: var(--oak); --pink-bg: var(--oak-bg);
   --blue: #88A8B8; --emerald: #8BAA8B; --violet: #B09EB0;
   --amber: var(--oak); --orange: var(--cherry);

   /* Text & backgrounds */
   --text: #4A3728; --text-muted: #8B7355;
   --white: #FEFCFA; --bg: #F7F2EC;
   --wood-light: #F7F2EC;
   --wood-mid: #EDE6DC;
   --wood-border: #E8DFD0;
   --wood-dark: #D4C4B0;
   --wood-accent: var(--oak);
   --wood-text: #4A3728;
   --wood-text-muted: #8B7355;
   --radius-sm: 12px; --radius: 18px; --radius-lg: 24px; --radius-xl: 32px;

   /* Gradient presets — varied wood combos */
   --grad-oak-walnut: linear-gradient(135deg, var(--oak), var(--walnut));
   --grad-maple-cherry: linear-gradient(135deg, var(--maple), var(--cherry));
   --grad-teak-elm: linear-gradient(135deg, var(--teak), var(--elm));
   --grad-oak-cherry: linear-gradient(135deg, var(--oak), var(--cherry));
   --grad-walnut-maple: linear-gradient(135deg, var(--walnut), var(--maple));
  }

  .skip-link{position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden}
  .skip-link:focus{position:fixed;z-index:50;left:1rem;top:1rem;width:auto;height:auto;padding:.6rem 1rem;border-radius:var(--radius);background:#374151;color:#fff}

  /* ---------- SIDEBAR — Floating, super rounded, no scrollbar ---------- */
  [data-sidebar] {
   width: 4.5rem;
   min-width: 4.5rem;
   overflow: hidden;
   scrollbar-width: none;
  }
  [data-sidebar]::-webkit-scrollbar { display: none; }
  [data-sidebar].sb-animate {
   transition: width 0.22s cubic-bezier(.4,0,.2,1), min-width 0.22s cubic-bezier(.4,0,.2,1);
  }
  [data-sidebar].sidebar-expanded {
   width: 16rem;
   min-width: 16rem;
  }

  /* Desktop: floating card with rounded corners */
  @media(min-width:1024px){
   [data-sidebar]{
    position: sticky;
    top: 0.875rem;
    height: calc(100vh - 1.75rem);
    margin: 0.875rem 0 0.875rem 0.875rem;
    border-radius: 1.5rem;
    box-shadow: 0 4px 32px rgba(139,115,85,0.12), 0 1px 8px rgba(139,115,85,0.06);
   }
  }

  /* Mobile: slide-in, rounded right edge */
  @media(max-width:1023px){
   [data-sidebar]{
    position:fixed;top:0;left:0;height:100vh;z-index:50;
    width:16rem;min-width:16rem;
    margin:0;
    border-radius:0 1.5rem 1.5rem 0;
    box-shadow: 8px 0 40px rgba(139,115,85,0.2);
    transition: transform 0.22s ease;
   }
   [data-sidebar].-translate-x-full{transform:translateX(-100%)}
  }

  /* Sidebar nav scrollbar hidden */
  .sidebar-nav::-webkit-scrollbar { display: none; }
  .sidebar-nav { scrollbar-width: none; }

  /* Sidebar labels: hidden when collapsed, visible on hover/expand */
  [data-sidebar] .sidebar-label { opacity: 0; }
  [data-sidebar].sidebar-expanded .sidebar-label,
  [data-sidebar]:hover .sidebar-label {
   opacity: 1;
   transition: opacity 0.14s ease;
  }

  /* Links always clickable */
  [data-sidebar] a,
  [data-sidebar] button { pointer-events: auto; }

  /* ---------- TOAST ---------- */
  #lenbee-toast-container {
   position:fixed;top:1.25rem;right:1.25rem;z-index:100;
   display:flex;flex-direction:column;gap:.6rem;max-width:26rem;
  }

  /* ---------- MODERN SCROLLBAR ---------- */
  ::-webkit-scrollbar{width:6px}
  ::-webkit-scrollbar-track{background:transparent}
  ::-webkit-scrollbar-thumb{background:#D4C4B0;border-radius:20px}
  ::-webkit-scrollbar-thumb:hover{background:#C4A882}

  /* ---------- FOCUS RING ---------- */
  *:focus-visible{outline:2px solid var(--coral);outline-offset:2px;border-radius:4px}

  /* ---------- TEACHER MOBILE NAV ---------- */
  @media (max-width: 1023px) {
    body.role-teacher { padding-bottom: 72px; }
  }

  /* ---------- MOBILE CONTENT TWEAKS ---------- */
  @media (max-width: 639px) {
    .page-heading { font-size: 1.25rem !important; }
    .card-body { padding: 1rem !important; }
  }
 </style>
</head>
<body class="font-sans antialiased role-{{ $currentRole ?? '' }}" style="color:var(--wood-text);background-color:var(--bg);background-image:
  /* Wood grain lines — subtle horizontal streaks */
  repeating-linear-gradient(0deg,transparent,transparent 24px,rgba(196,168,130,.02) 24px,rgba(196,168,130,.02) 25px),
  repeating-linear-gradient(0deg,transparent,transparent 12px,rgba(139,115,85,.015) 12px,rgba(139,115,85,.015) 13px),
  /* Sawdust specks — random dot field */
  radial-gradient(circle at 8% 12%,rgba(196,168,130,.04) 2.5px,transparent 2.5px),
  radial-gradient(circle at 22% 45%,rgba(139,115,85,.03) 2px,transparent 2px),
  radial-gradient(circle at 50% 20%,rgba(196,168,130,.025) 3px,transparent 3px),
  radial-gradient(circle at 75% 55%,rgba(139,115,85,.035) 2px,transparent 2px),
  radial-gradient(circle at 92% 30%,rgba(196,168,130,.03) 2.5px,transparent 2.5px),
  radial-gradient(circle at 35% 78%,rgba(139,115,85,.025) 2px,transparent 2px),
  radial-gradient(circle at 65% 88%,rgba(196,168,130,.03) 3px,transparent 3px),
  radial-gradient(circle at 15% 92%,rgba(139,115,85,.02) 2px,transparent 2px),
  /* Organic wavy blobs */
  radial-gradient(ellipse 300px 120px at 20% 40%,rgba(212,184,154,.04),transparent),
  radial-gradient(ellipse 250px 100px at 80% 60%,rgba(196,168,130,.03),transparent),
  radial-gradient(ellipse 200px 150px at 50% 85%,rgba(168,139,106,.025),transparent)">

{{-- Role-specific decorative background --}}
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
 elseif (session('info')) { $flashText = session('info'); $flashType = 'info'; }
 elseif (session('status')) { $flashText = session('status'); $flashType = 'info'; }
@endphp
@if ($flashText)
 <script>document.addEventListener('DOMContentLoaded',function(){Lenbee.toast.show(@js($flashText),@js($flashType))})</script>
@endif

<div class="min-h-screen flex">
 {{-- ========== SIDEBAR ========== --}}
 <aside
  data-sidebar
  class="{{ in_array($currentRole, ['teacher', 'student']) ? 'text-white bg-[#D4A870]' : 'text-[#4A3728] bg-[#EDE4D8]' }}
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
 <div data-mobile-overlay class="fixed inset-0 bg-[#4A3728]/40 backdrop-blur-sm z-40 lg:hidden hidden" aria-hidden="true"></div>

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
    'teacher' => 'var(--teak)', 'student' => 'var(--oak)',
    'parent' => 'var(--cherry)', default => 'var(--oak)'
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
     $lvlColors=['basic'=>['bg'=>'#F5F0EA','text'=>'#8B7355','dot'=>'#C4A882'],'intermediate'=>['bg'=>'#EDE6DC','text'=>'#6B5B4A','dot'=>'#D4B89A'],'advance'=>['bg'=>'#E8DFD0','text'=>'#4A3728','dot'=>'#BEA58A']];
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
        style="background: linear-gradient(135deg, rgba(196,168,130,.12), rgba(168,139,106,.12)); border: 1.5px solid rgba(196,168,130,.18)">
    <span class="text-base" role="img" aria-hidden="true">🏫</span>
    <span class="text-sm font-bold tracking-tight"
          style="font-family: 'Poppins', sans-serif;
                 background: linear-gradient(135deg, var(--oak), var(--walnut));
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
        text-white shadow-md
        hover:shadow-lg hover:scale-105 transition-all duration-200"
      style="background:var(--grad-oak-walnut)">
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
          style="background:var(--grad-maple-cherry)">{{ $initials }}</span>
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
          <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-sm text-[#B08050] hover:bg-[#F5EEE5] font-semibold transition-colors text-left">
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
    <div class="rounded-2xl border-2 border-[#E8DFD0] bg-[#F8F3EC] px-5 py-3.5 flex flex-wrap items-center gap-4">
     <div class="flex items-center gap-2 text-sm text-[#6B5B4A] font-semibold">
      <x-icon name="users" class="w-5 h-5 text-[#C4A882]"/>
      Login sebagai <span class="font-bold">{{ auth()->user()->name }}</span>
      <span class="text-[#8B7355] font-semibold">(Asli: {{ session('impersonator_name') }})</span>
     </div>
     <form method="POST" action="{{ route('impersonate.stop') }}" class="ml-auto">
      @csrf
      <button class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl text-sm font-bold text-white shadow-md transition-colors" style="background:var(--grad-oak-walnut)">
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
  <main id="main" class="px-4 py-4 sm:px-8 sm:py-6 flex-1 space-y-4 sm:space-y-6">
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

{{-- Mobile Bottom Navigation --}}
@if(Auth::check() && ($currentRole ?? '') === 'student')
  @include('partials.design.student-mobile-nav')
@endif
@if(Auth::check() && ($currentRole ?? '') === 'teacher')
  @include('partials.design.teacher-mobile-nav')
@endif

{{-- Service Worker --}}
<script>
if ('serviceWorker' in navigator) {
  window.addEventListener('load', function() {
    navigator.serviceWorker.register('/sw.js', {scope: '/'})
      .catch(function(err) { console.warn('SW:', err); });
  });
}
</script>

</body>
</html>