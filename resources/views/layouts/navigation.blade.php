{{-- LENBEE NAVIGATION — Modern SVG icons, consistent active/hover --}}
@php
 use Illuminate\Support\Facades\Auth;
 use Illuminate\Support\Str;

 $user = Auth::user();
 $tenant = optional($user)->tenant;
 $tenantName = $tenant->name ?? 'Organisasi';
 $tenantLogoUrl = $tenant?->logo_url ?? null;
 $tenantInitials = collect(preg_split('/\s+/', trim((string) $tenantName)))
  ->filter()->map(fn($p) => mb_substr($p, 0, 1))->take(2)->implode('');

 $roleRaw = match (true) {
  $user?->role instanceof \BackedEnum => $user->role->value,
  default => (string) ($user->role ?? 'guest'),
 };
 $roleValue = strtolower(trim($roleRaw));

 $roleMap = [
  'system_admin' => 'layouts.navigation-admin',
  'admin'  => 'layouts.navigation-owner',
  'owner'  => 'layouts.navigation-owner',
  'teacher'  => 'layouts.navigation-teacher',
  'student'  => 'layouts.navigation-student',
  'parent'  => 'layouts.navigation-parent',
 ];

 $navView = $roleMap[$roleValue] ?? null;
 $navData = ['user' => $user, 'roleValue' => $roleValue, 'tenant' => $tenant];

 // Role accent color
 $roleAccent = match($roleValue){
  'system_admin' => '#88A8B8', 'admin' => '#8BAA8B', 'owner' => '#8BAA8B',
  'teacher' => '#B09EB0', 'student' => '#C4A882', 'parent' => '#C49A72',
  default => '#C4A882'
 };

 $isWarmSidebar = in_array($roleValue, ['teacher', 'student']);

 /**
  * Robust active-route helper.
  * - Exact match always wins.
  * - Prefix match ONLY for routes with 2+ dots (hierarchical: 'admin.tenants.index').
  * Routes with ≤1 dot (like 'admin.dashboard', 'dashboard') must match exactly.
  */
 $isActiveRoute = function(string $routeName) use (&$currentRouteName): bool {
  $current = $currentRouteName ??= request()->route()->getName();
  if ($current === $routeName) return true;
  // Only prefix-match hierarchical routes (≥ 2 dots → 3+ segments)
  if (substr_count($routeName, '.') >= 2) {
   $prefix = Str::beforeLast($routeName, '.');
   if ($prefix && Str::startsWith($current, $prefix . '.')) return true;
  }
  return false;
 };
@endphp

<div class="flex flex-col h-full select-none">

 {{-- ===== BRANDING HEADER — User profile photo ===== --}}
 <div class="flex items-center gap-3 px-4 h-20 border-b {{ $isWarmSidebar ? 'border-white/25' : 'border-[#4A3728]/20' }}">
  {{-- User avatar — priority: uploaded photo > tenant logo > initials --}}
  @php
   $avatarUrl = $user?->avatar_url ?? null;
   $userInitials = collect(preg_split('/\s+/', trim((string)($user->name ?? 'User'))))
    ->filter()->map(fn($p) => mb_substr($p,0,1))->take(2)->implode('');
  @endphp
  <div class="h-10 w-10 rounded-2xl bg-[#FEFCFA] ring-2 {{ $isWarmSidebar ? 'ring-white/30' : 'ring-[#D4C4B0]/20' }} shadow-lg flex items-center justify-center overflow-hidden shrink-0"
    style="box-shadow:0 4px 15px {{ $isWarmSidebar ? 'rgba(255,255,255,0.25)' : $roleAccent.'44' }}">
   @if($avatarUrl)
    <img src="{{ $avatarUrl }}" alt="Foto {{ $user->name ?? 'User' }}" class="h-full w-full object-cover" loading="lazy">
   @elseif($tenantLogoUrl)
    <img src="{{ $tenantLogoUrl }}" alt="Logo {{ $tenantName }}" class="h-full w-full object-contain p-1.5" loading="lazy">
   @else
    <span class="text-sm font-extrabold bg-gradient-to-br from-[#C4A882] to-[#D4B89A] bg-clip-text text-transparent">{{ $userInitials }}</span>
   @endif
  </div>

  {{-- Name + Role --}}
  <div class="min-w-0 whitespace-nowrap sidebar-label">
   <div class="font-bold text-sm truncate {{ $isWarmSidebar ? 'text-white' : 'text-[#4A3728]' }} leading-tight">{{ $user->name ?? 'User' }}</div>
   <div class="text-[10px] font-bold tracking-wider uppercase opacity-70" style="color:{{ $isWarmSidebar ? 'rgba(255,255,255,0.75)' : $roleAccent }}">{{ strtoupper($roleValue) }}</div>
  </div>

  {{-- Pin toggle --}}
  <button type="button" onclick="Lenbee.sidebar.togglePinned()"
   class="ml-auto hidden lg:inline-flex h-9 w-9 items-center justify-center rounded-2xl
     {{ $isWarmSidebar ? 'bg-white/10 text-white hover:bg-white/20' : 'bg-[#4A3728]/10 text-[#4A3728] hover:bg-[#4A3728]/20 hover:text-[#3A2418]' }}
     transition-all duration-200"
   title="Pin sidebar" aria-label="Toggle sidebar pin">
   <x-icon name="chevron-right" class="w-4 h-4"/>
  </button>
 </div>

 {{-- ===== NAVIGATION MENU ===== --}}
 <nav class="sidebar-nav flex-1 overflow-y-auto px-3 py-4 space-y-1.5">
  @if ($navView)
   @includeIf($navView, array_merge($navData, ['_badges' => $badges ?? []]))
  @else
   <a href="{{ route('profile.edit') }}" class="flex items-center gap-3.5 px-3.5 py-3 rounded-2xl text-[#4A3728]/70 hover:bg-[#D4C4B0]/25 transition-all duration-200 text-sm font-semibold">
    <x-icon name="profile" class="w-5 h-5 shrink-0" color="blue"/>
    <span class="truncate sidebar-label">Profil</span>
   </a>
   <form method="POST" action="{{ route('logout') }}" class="pt-2 mt-2 border-t border-[#D4C4B0]/30">
    @csrf
    <button type="submit" class="w-full flex items-center gap-3.5 px-3.5 py-3 rounded-2xl text-[#4A3728]/70 hover:bg-[#D4C4B0]/25 transition-all duration-200 text-sm font-semibold text-left">
     <x-icon name="logout" class="w-5 h-5 shrink-0 text-[#B09EB0]"/>
     <span class="truncate sidebar-label">Keluar</span>
    </button>
   </form>
  @endif
 </nav>
</div>

