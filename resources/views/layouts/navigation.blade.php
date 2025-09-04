{{-- resources/views/layouts/navigation.blade.php --}}
@php
    use Illuminate\Support\Facades\Auth;

    $user   = Auth::user();
    $tenant = optional($user)->tenant;
    $tenantName = $tenant->name ?? 'Organisasi';

    // Logo tenant
    $tenantLogoUrl = null;
    if ($tenant) {
        $tenantLogoUrl = $tenant->logo_url ?? null;
        if (!$tenantLogoUrl) {
            $settings = is_array($tenant->settings) ? $tenant->settings : (json_decode($tenant->settings ?? '[]', true) ?: []);
            $rawPath  = data_get($settings, 'logo_path');
            if ($rawPath) $tenantLogoUrl = asset('storage/' . ltrim($rawPath, '/'));
        }
    }

    $tenantInitials = collect(preg_split('/\s+/', trim((string) $tenantName)))
        ->filter()->map(fn($p) => mb_substr($p, 0, 1))->take(2)->implode('');

    // Role & partial
    $roleRaw = match (true) {
        $user?->role instanceof \BackedEnum => $user->role->value,
        default => (string) ($user->role ?? 'guest'),
    };
    $roleValue = strtolower(trim($roleRaw));

    $roleMap = [
        'system_admin' => 'layouts.navigation-admin',
        'admin'        => 'layouts.navigation-admin',
        'owner'        => 'layouts.navigation-owner',
        'teacher'      => 'layouts.navigation-teacher',
        'student'      => 'layouts.navigation-student',
        'parent'       => 'layouts.navigation-parent',
    ];

    $navView = $roleMap[$roleValue] ?? null;
    $navData = ['user' => $user, 'roleValue' => $roleValue, 'tenant' => $tenant];

    // contoh badge counter bila diperlukan
    $badges = ['profile.edit' => 0];
@endphp

<div
    x-data
    @mouseenter="$store.sidebar.set(true)"
    @mouseleave="$store.sidebar.set(false)"
    class="flex flex-col h-full select-none relative"
>
    {{-- Conic ambient overlay (lembut, tidak mengganggu) --}}
    <div class="pointer-events-none absolute inset-0 -z-10">
        <div class="absolute -top-24 -left-20 conic-vars conic-brand conic-size-lg conic-soft opacity-70 blur-2xl"></div>
        <div class="absolute bottom-0 right-0 conic-vars conic-info conic-size-md conic-soft opacity-60 blur-3xl"></div>
    </div>

    {{-- BRANDING / HEADER --}}
    <div class="flex items-center gap-3 px-3 h-20 border-b border-white/10 relative">
        {{-- aksen tipis di kiri --}}
        <div class="absolute left-0 top-0 h-full w-1 bg-gradient-to-b from-fuchsia-400 via-sky-400 to-cyan-400 opacity-90"></div>

        <div class="h-10 w-10 group-hover:h-12 group-hover:w-12 rounded-xl bg-white/95 ring-2 ring-white/60 shadow-md
                    flex items-center justify-center overflow-hidden shrink-0
                    motion-safe:transition-all motion-safe:duration-300 ease-in-out">
            @if($tenantLogoUrl)
                <img src="{{ $tenantLogoUrl }}" alt="Logo {{ $tenantName }}" class="h-full w-full object-contain p-1" loading="lazy">
            @else
                <span class="text-lg group-hover:text-xl font-semibold bg-gradient-to-br from-fuchsia-600 via-sky-500 to-cyan-500 bg-clip-text text-transparent">
                    {{ $tenantInitials }}
                </span>
            @endif
        </div>

        <div class="min-w-0 whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity motion-safe:duration-200">
            <div class="font-semibold truncate text-white">{{ $tenantName }}</div>
            <div class="text-[11px] tracking-wider uppercase bg-gradient-to-r from-fuchsia-200 via-sky-200 to-cyan-200 bg-clip-text text-transparent">
                {{ strtoupper($roleValue) }}
            </div>
        </div>
    </div>

    {{-- THEME TOGGLE --}}
    <div class="px-3 pt-2 pb-1">
        <button
            type="button"
            class="w-full inline-flex items-center gap-3 px-3 py-2 rounded-xl text-white shadow-md ring-1 ring-white/40
                   bg-gradient-to-r from-fuchsia-500/25 via-sky-400/25 to-cyan-400/25
                   hover:from-fuchsia-500/35 hover:to-cyan-400/35
                   focus:outline-none focus:ring-2 focus:ring-white/60 motion-safe:transition"
            :aria-pressed="(theme?.dark === true).toString()"
            @click="theme.dark = !theme.dark"
            title="Toggle tema"
        >
            <svg x-show="theme?.dark === true" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
            </svg>
            <svg x-show="theme?.dark !== true" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                <circle cx="12" cy="12" r="4" stroke-width="1.8"></circle>
                <path stroke-linecap="round" stroke-width="1.8" d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/>
            </svg>

            <span class="truncate hidden lg:inline group-hover:inline">
                <span x-show="theme?.dark === true" x-cloak>Mode Gelap</span>
                <span x-show="theme?.dark !== true" x-cloak>Mode Terang</span>
            </span>
            <span class="ml-auto text-[10px] rounded-full px-2 py-0.5 bg-white/25 hidden lg:inline group-hover:inline"
                  x-text="theme?.dark ? 'On' : 'Off'"></span>
        </button>
    </div>

    {{-- MENU BERDASARKAN ROLE --}}
    @if ($navView)
        @includeIf($navView, array_merge($navData, ['_badges' => $badges, '_colorful' => true]))
    @else
        {{-- Fallback sederhana --}}
        <div class="text-sm text-sky-50">
            <nav class="flex-1 px-3 py-4 space-y-1">
                @php
                    $isActive = request()->routeIs('profile.edit');
                    $badgeNum = $badges['profile.edit'] ?? 0;
                @endphp

                <a href="{{ route('profile.edit') }}"
                   class="relative group/item flex items-center justify-start gap-4 px-3 py-2.5 rounded-lg
                          hover:bg-gradient-to-r hover:from-fuchsia-500/15 hover:via-sky-400/15 hover:to-cyan-400/15
                          hover:shadow-[0_10px_25px_-10px_rgba(0,0,0,0.45)]
                          ring-1 ring-transparent hover:ring-fuchsia-300/40
                          focus:outline-none focus:ring-2 focus:ring-cyan-300/60
                          motion-safe:transition
                          {{ $isActive ? 'bg-gradient-to-r from-fuchsia-500/20 via-sky-400/20 to-cyan-400/20 ring-1 ring-cyan-200/60 text-white font-semibold' : '' }}">
                    <svg class="w-6 h-6 text-white/95 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12 12a5 5 0 1 0-5-5 5 5 0 0 0 5 5Zm0 2c-4 0-7 3-7 7v1h14v-1c0-4-3-7-7-7Z"/>
                    </svg>
                    <span class="truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity motion-safe:duration-200">
                        {{ __('Profile') }}
                    </span>

                    @if($badgeNum > 0)
                        <span class="absolute right-2 top-2 text-[10px] leading-none px-1.5 py-0.5 rounded-full
                                     bg-gradient-to-r from-amber-300 to-yellow-400 text-slate-900 font-semibold shadow">
                            {{ $badgeNum }}
                        </span>
                    @endif>

                    {{-- Tooltip saat collapsed --}}
                    <div x-cloak x-show="!$store.sidebar.expanded" x-transition.opacity
                         class="pointer-events-none hidden lg:block absolute top-1/2 left-full -translate-y-1/2 ml-2
                                whitespace-nowrap text-xs px-2 py-1 rounded-md shadow-lg
                                bg-slate-900/95 text-white">
                        {{ __('Profile') }}
                    </div>
                </a>

                <form method="POST" action="{{ route('logout') }}" class="pt-2 border-t border-white/10 mt-2">
                    @csrf
                    <button type="submit"
                            class="relative group/item w-full text-left flex items-center justify-start gap-4 px-3 py-2.5 rounded-lg
                                   hover:bg-gradient-to-r hover:from-rose-500/15 hover:via-sky-400/10 hover:to-orange-400/15
                                   hover:shadow-[0_10px_25px_-10px_rgba(0,0,0,0.45)]
                                   ring-1 ring-transparent hover:ring-rose-300/40
                                   focus:outline-none focus:ring-2 focus:ring-rose-300/60
                                   motion-safe:transition">
                        <svg class="w-6 h-6 text-white/95 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M10 17l1.41-1.41L8.83 13H21v-2H8.83l2.58-2.59L10 7l-5 5 5 5Zm-7 4h9v-2H3V5h9V3H3a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2Z"/>
                        </svg>
                        <span class="truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity motion-safe:duration-200">
                            {{ __('Log Out') }}
                        </span>

                        <div x-cloak x-show="!$store.sidebar.expanded" x-transition.opacity
                             class="pointer-events-none hidden lg:block absolute top-1/2 left-full -translate-y-1/2 ml-2
                                    whitespace-nowrap text-xs px-2 py-1 rounded-md shadow-lg
                                    bg-slate-900/95 text-white">
                            {{ __('Log Out') }}
                        </div>
                    </button>
                </form>
            </nav>
        </div>
    @endif
</div>
