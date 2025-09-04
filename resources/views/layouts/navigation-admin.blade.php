{{-- resources/views/layouts/navigation-admin.blade.php --}}
<script>
    function adminNav() {
        const KEY = 'nav_admin_groups';
        return {
            groups: {mgmt: true, reports: true, system: true},
            init() {
                try {
                    const raw = localStorage.getItem(KEY);
                    if (raw) this.groups = Object.assign(this.groups, JSON.parse(raw));
                } catch (e) {}
                // buka grup sesuai rute aktif
                if (@json(
                    request()->routeIs('admin.tenants.*')
                    || request()->routeIs('admin.users.*')
                    || request()->routeIs('admin.classrooms.*')   // ⬅️ tambah: classrooms
                )) { this.groups.mgmt = true; }
                if (@json(request()->routeIs('admin.reports.*'))) { this.groups.reports = true; }
            },
            toggle(k) { this.groups[k] = !this.groups[k]; localStorage.setItem(KEY, JSON.stringify(this.groups)); },
            isOpen(k) { return !!this.groups[k]; }
        }
    }
</script>

@php
    $is     = fn($p) => request()->routeIs($p);
    $active = fn($p) => $is($p) ? 'bg-white/15 text-white font-semibold' : '';
    $icon   = fn($p) => $is($p) ? 'text-white' : 'text-sky-100';
    $aria   = fn($p) => $is($p) ? 'page' : 'false';

    /** @var array $_badges */
    $badges = isset($_badges) && is_array($_badges) ? $_badges : [];
    $badge  = fn(string $route) => (int)($badges[$route] ?? 0);
@endphp

<nav
    x-data="adminNav()"
    x-init="init()"
    @mouseenter="$store.sidebar.set(true)"
    @mouseleave="$store.sidebar.set(false)"
    class="flex flex-col h-full text-sm text-sky-50 select-none overflow-y-auto"
>
    <div class="flex-1 px-2 py-4 space-y-4">
        {{-- Dashboard --}}
        <ul class="space-y-1" role="list">
            <li>
                @php $r = 'admin.dashboard'; @endphp
                <a href="{{ route($r) }}"
                   class="relative group/item flex items-center justify-start gap-4 px-3 py-2.5 rounded-lg
                          hover:bg-white/10 motion-safe:transition-colors
                          focus:outline-none focus:ring-2 focus:ring-white/60 focus:ring-offset-0
                          {{ $active($r) }}"
                   aria-current="{{ $aria($r) }}">
                    <svg class="h-6 w-6 shrink-0 {{ $icon($r) }}
                                motion-safe:transition-transform motion-safe:duration-200
                                group-hover/item:scale-105 group-hover/item:-rotate-3"
                         viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M3 11h8V3H3v8Zm0 10h8v-8H3v8Zm10 0h8v-8h-8v8Zm0-18v8h8V3h-8Z"/>
                    </svg>
                    <span class="truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity motion-safe:duration-200">
                        Dashboard
                    </span>

                    @if($badge($r) > 0)
                        <span class="absolute right-2 top-2 text-[10px] leading-none px-1.5 py-0.5 rounded-full
                                     bg-accent-400 text-slate-900 font-semibold shadow">
                            {{ $badge($r) }}
                        </span>
                    @endif

                    <div x-cloak x-show="!$store.sidebar.expanded" x-transition.opacity
                         class="pointer-events-none hidden lg:block absolute top-1/2 left-full -translate-y-1/2 ml-2
                                whitespace-nowrap text-xs px-2 py-1 rounded-md shadow-lg
                                bg-slate-900 text-white/95">
                        Dashboard
                    </div>
                </a>
            </li>
        </ul>

        {{-- Management --}}
        <section>
            <button type="button"
                    class="flex w-full items-center justify-between px-3 py-2 text-xs font-semibold uppercase tracking-wider text-sky-300
                           focus:outline-none focus:ring-2 focus:ring-white/60 focus:ring-offset-0"
                    @click="toggle('mgmt')" :aria-expanded="isOpen('mgmt')">
                <span class="whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity motion-safe:duration-200">
                    Manajemen
                </span>
                <svg class="h-4 w-4 motion-safe:transition-transform lg:opacity-0 lg:group-hover:opacity-100 motion-safe:duration-200"
                     :class="isOpen('mgmt') ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M7 10l5 5 5-5H7z"/>
                </svg>
            </button>
            <div x-show="isOpen('mgmt')" x-collapse.duration.300ms>
                <ul class="mt-1 space-y-1" role="list">
                    {{-- Tenants --}}
                    @php $r = 'admin.tenants.*'; @endphp
                    <li>
                        <a href="{{ route('admin.tenants.index') }}"
                           class="relative group/item flex items-center justify-start gap-4 px-3 py-2.5 rounded-lg
                                  hover:bg-white/10 motion-safe:transition-colors
                                  focus:outline-none focus:ring-2 focus:ring-white/60 focus:ring-offset-0
                                  {{ $active($r) }}"
                           aria-current="{{ $aria($r) }}">
                            <svg class="h-6 w-6 shrink-0 {{ $icon($r) }}
                                        motion-safe:transition-transform motion-safe:duration-200
                                        group-hover/item:scale-105 group-hover/item:rotate-1"
                                 viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M3 21h18v-2H3v2Zm2-4h14V5H5v12Zm2-10h10v8H7V7Z"/>
                            </svg>
                            <span class="truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity motion-safe:duration-200">
                                Tenants
                            </span>

                            @if($badge('admin.tenants.index') > 0)
                                <span class="absolute right-2 top-2 text-[10px] leading-none px-1.5 py-0.5 rounded-full
                                             bg-accent-400 text-slate-900 font-semibold shadow">
                                    {{ $badge('admin.tenants.index') }}
                                </span>
                            @endif

                            <div x-cloak x-show="!$store.sidebar.expanded" x-transition.opacity
                                 class="pointer-events-none hidden lg:block absolute top-1/2 left-full -translate-y-1/2 ml-2
                                        whitespace-nowrap text-xs px-2 py-1 rounded-md shadow-lg
                                        bg-slate-900 text-white/95">
                                Tenants
                            </div>
                        </a>
                    </li>

                    {{-- Users --}}
                    @php $r = 'admin.users.*'; @endphp
                    <li>
                        <a href="{{ route('admin.users.index') }}"
                           class="relative group/item flex items-center justify-start gap-4 px-3 py-2.5 rounded-lg
                                  hover:bg-white/10 motion-safe:transition-colors
                                  focus:outline-none focus:ring-2 focus:ring-white/60 focus:ring-offset-0
                                  {{ $active($r) }}"
                           aria-current="{{ $aria($r) }}">
                            <svg class="h-6 w-6 shrink-0 {{ $icon($r) }}
                                        motion-safe:transition-transform motion-safe:duration-200
                                        group-hover/item:scale-105 group-hover/item:-rotate-1"
                                 viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3ZM8 11c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3Zm0 2c-2.67 0-8 1.34-8 4v2h10v-2c0-1.51.78-2.83 2-3.74C11.08 12.5 9.64 13 8 13Zm8 0c-.74 0-1.44.09-2.08.24 1.24.91 2.08 2.26 2.08 3.76v2h8v-2c0-2.66-5.33-4-8-4Z"/>
                            </svg>
                            <span class="truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity motion-safe:duration-200">
                                Users
                            </span>

                            @if($badge('admin.users.index') > 0)
                                <span class="absolute right-2 top-2 text-[10px] leading-none px-1.5 py-0.5 rounded-full
                                             bg-accent-400 text-slate-900 font-semibold shadow">
                                    {{ $badge('admin.users.index') }}
                                </span>
                            @endif

                            <div x-cloak x-show="!$store.sidebar.expanded" x-transition.opacity
                                 class="pointer-events-none hidden lg:block absolute top-1/2 left-full -translate-y-1/2 ml-2
                                        whitespace-nowrap text-xs px-2 py-1 rounded-md shadow-lg
                                        bg-slate-900 text-white/95">
                                Users
                            </div>
                        </a>
                    </li>

                    {{-- Classrooms (NEW) --}}
                    @php $r = 'admin.classrooms.*'; @endphp
                    <li>
                        <a href="{{ route('admin.classrooms.index') }}"
                           class="relative group/item flex items-center justify-start gap-4 px-3 py-2.5 rounded-lg
                                  hover:bg-white/10 motion-safe:transition-colors
                                  focus:outline-none focus:ring-2 focus:ring-white/60 focus:ring-offset-0
                                  {{ $active($r) }}"
                           aria-current="{{ $aria($r) }}">
                            <svg class="h-6 w-6 shrink-0 {{ $icon($r) }}
                                        motion-safe:transition-transform motion-safe:duration-200
                                        group-hover/item:scale-105 group-hover/item:rotate-1"
                                 viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                {{-- ikon papan/kelas --}}
                                <path d="M3 5h18v10H3V5Zm2 2v6h14V7H5Zm-2 10h18v2H3v-2Z"/>
                            </svg>
                            <span class="truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity motion-safe:duration-200">
                                Classrooms
                            </span>

                            @if($badge('admin.classrooms.index') > 0)
                                <span class="absolute right-2 top-2 text-[10px] leading-none px-1.5 py-0.5 rounded-full
                                             bg-accent-400 text-slate-900 font-semibold shadow">
                                    {{ $badge('admin.classrooms.index') }}
                                </span>
                            @endif

                            <div x-cloak x-show="!$store.sidebar.expanded" x-transition.opacity
                                 class="pointer-events-none hidden lg:block absolute top-1/2 left-full -translate-y-1/2 ml-2
                                        whitespace-nowrap text-xs px-2 py-1 rounded-md shadow-lg
                                        bg-slate-900 text-white/95">
                                Classrooms
                            </div>
                        </a>
                    </li>
                </ul>
            </div>
        </section>

        {{-- Reports --}}
        <section>
            <button type="button"
                    class="flex w-full items-center justify-between px-3 py-2 text-xs font-semibold uppercase tracking-wider text-sky-300
                           focus:outline-none focus:ring-2 focus:ring-white/60 focus:ring-offset-0"
                    @click="toggle('reports')" :aria-expanded="isOpen('reports')">
                <span class="whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity motion-safe:duration-200">
                    Laporan
                </span>
                <svg class="h-4 w-4 motion-safe:transition-transform lg:opacity-0 lg:group-hover:opacity-100 motion-safe:duration-200"
                     :class="isOpen('reports') ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M7 10l5 5 5-5H7z"/>
                </svg>
            </button>
            <div x-show="isOpen('reports')" x-collapse.duration.300ms>
                <ul class="mt-1 space-y-1" role="list">
                    @php $r = 'admin.reports.index'; @endphp
                    <li>
                        <a href="{{ route($r) }}"
                           class="relative group/item flex items-center justify-start gap-4 px-3 py-2.5 rounded-lg
                                  hover:bg-white/10 motion-safe:transition-colors
                                  focus:outline-none focus:ring-2 focus:ring-white/60 focus:ring-offset-0
                                  {{ $active($r) }}"
                           aria-current="{{ $aria($r) }}">
                            <svg class="h-6 w-6 shrink-0 {{ $icon($r) }}
                                        motion-safe:transition-transform motion-safe:duration-200
                                        group-hover/item:scale-105"
                                 viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M3 3h18v2H3V3Zm0 14h8v4H3v-4Zm10 0h8v4h-8v-4ZM3 7h18v8H3V7Z"/>
                            </svg>
                            <span class="truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity motion-safe:duration-200">
                                Overview
                            </span>

                            @if($badge($r) > 0)
                                <span class="absolute right-2 top-2 text-[10px] leading-none px-1.5 py-0.5 rounded-full
                                             bg-accent-400 text-slate-900 font-semibold shadow">
                                    {{ $badge($r) }}
                                </span>
                            @endif

                            <div x-cloak x-show="!$store.sidebar.expanded" x-transition.opacity
                                 class="pointer-events-none hidden lg:block absolute top-1/2 left-full -translate-y-1/2 ml-2
                                        whitespace-nowrap text-xs px-2 py-1 rounded-md shadow-lg
                                        bg-slate-900 text-white/95">
                                Overview
                            </div>
                        </a>
                    </li>

                    @php $r = 'admin.reports.export'; @endphp
                    <li>
                        <a href="{{ route($r) }}"
                           class="relative group/item flex items-center justify-start gap-4 px-3 py-2.5 rounded-lg
                                  hover:bg-white/10 motion-safe:transition-colors
                                  focus:outline-none focus:ring-2 focus:ring-white/60 focus:ring-offset-0
                                  {{ $active($r) }}"
                           aria-current="{{ $aria($r) }}">
                            <svg class="h-6 w-6 shrink-0 {{ $icon($r) }}
                                        motion-safe:transition-transform motion-safe:duration-200
                                        group-hover/item:scale-105 group-hover/item:rotate-1"
                                 viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M5 20h14v-2H5v2ZM12 2l4 4h-3v6h-2V6H8l4-4Z"/>
                            </svg>
                            <span class="truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity motion-safe:duration-200">
                                Export
                            </span>

                            @if($badge($r) > 0)
                                <span class="absolute right-2 top-2 text-[10px] leading-none px-1.5 py-0.5 rounded-full
                                             bg-accent-400 text-slate-900 font-semibold shadow">
                                    {{ $badge($r) }}
                                </span>
                            @endif

                            <div x-cloak x-show="!$store.sidebar.expanded" x-transition.opacity
                                 class="pointer-events-none hidden lg:block absolute top-1/2 left-full -translate-y-1/2 ml-2
                                        whitespace-nowrap text-xs px-2 py-1 rounded-md shadow-lg
                                        bg-slate-900 text-white/95">
                                Export
                            </div>
                        </a>
                    </li>
                </ul>
            </div>
        </section>

        {{-- System --}}
        <section>
            <button type="button"
                    class="flex w-full items-center justify-between px-3 py-2 text-xs font-semibold uppercase tracking-wider text-sky-300
                           focus:outline-none focus:ring-2 focus:ring-white/60 focus:ring-offset-0"
                    @click="toggle('system')" :aria-expanded="isOpen('system')">
                <span class="whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity motion-safe:duration-200">
                    Sistem
                </span>
                <svg class="h-4 w-4 motion-safe:transition-transform lg:opacity-0 lg:group-hover:opacity-100 motion-safe:duration-200"
                     :class="isOpen('system') ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M7 10l5 5 5-5H7z"/>
                </svg>
            </button>
            <div x-show="isOpen('system')" x-collapse.duration.300ms>
                <ul class="mt-1 space-y-1" role="list">
                    @php $r = 'profile.edit'; @endphp
                    <li>
                        <a href="{{ route($r) }}"
                           class="relative group/item flex items-center justify-start gap-4 px-3 py-2.5 rounded-lg
                                  hover:bg-white/10 motion-safe:transition-colors
                                  focus:outline-none focus:ring-2 focus:ring-white/60 focus:ring-offset-0
                                  {{ $active($r) }}"
                           aria-current="{{ $aria($r) }}">
                            <svg class="h-6 w-6 shrink-0 {{ $icon($r) }}
                                        motion-safe:transition-transform motion-safe:duration-200
                                        group-hover/item:scale-105"
                                 viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M12 12c2.761 0 5-2.686 5-6S14.761 0 12 0 7 2.686 7 6s2.239 6 5 6Zm0 2c-3.866 0-7 3.134-7 7v1h14v-1c0-3.866-3.134-7-7-7Z"/>
                            </svg>
                            <span class="truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity motion-safe:duration-200">
                                Profil Saya
                            </span>

                            @if($badge($r) > 0)
                                <span class="absolute right-2 top-2 text-[10px] leading-none px-1.5 py-0.5 rounded-full
                                             bg-accent-400 text-slate-900 font-semibold shadow">
                                    {{ $badge($r) }}
                                </span>
                            @endif

                            <div x-cloak x-show="!$store.sidebar.expanded" x-transition.opacity
                                 class="pointer-events-none hidden lg:block absolute top-1/2 left-full -translate-y-1/2 ml-2
                                        whitespace-nowrap text-xs px-2 py-1 rounded-md shadow-lg
                                        bg-slate-900 text-white/95">
                                Profil Saya
                            </div>
                        </a>
                    </li>
                </ul>
            </div>
        </section>
    </div>

    {{-- Logout --}}
    <div class="px-2 py-4">
        <div class="pt-4 border-t border-white/10">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="relative group/item w-full text-left flex items-center justify-start gap-4 px-3 py-2.5 rounded-lg
                               hover:bg-white/10 motion-safe:transition-colors
                               focus:outline-none focus:ring-2 focus:ring-white/60 focus:ring-offset-0">
                    <svg class="h-6 w-6 shrink-0 text-sky-100
                                motion-safe:transition-transform motion-safe:duration-200
                                group-hover/item:scale-105 group-hover/item:rotate-3"
                         viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M10 17l1.41-1.41L8.83 13H21v-2H8.83l2.58-2.59L10 7l-5 5 5 5Zm-7 4h9v-2H3V5h9V3H3a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2Z"/>
                    </svg>
                    <span class="truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity motion-safe:duration-200">
                        Keluar
                    </span>

                    <div x-cloak x-show="!$store.sidebar.expanded" x-transition.opacity
                         class="pointer-events-none hidden lg:block absolute top-1/2 left-full -translate-y-1/2 ml-2
                                whitespace-nowrap text-xs px-2 py-1 rounded-md shadow-lg
                                bg-slate-900 text-white/95">
                        Keluar
                    </div>
                </button>
            </form>
        </div>
    </div>
</nav>
