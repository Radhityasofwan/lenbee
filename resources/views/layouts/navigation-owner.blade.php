{{-- resources/views/layouts/navigation-owner.blade.php --}}
<script>
    function ownerNav() {
        const KEY = 'nav_owner_groups';
        return {
            groups: {academy: true, finance: true, settings: true},
            init() {
                try {
                    const raw = localStorage.getItem(KEY);
                    if (raw) this.groups = Object.assign(this.groups, JSON.parse(raw));
                } catch (e) {}
                if (@json(
                    request()->routeIs('owner.teachers.*') ||
                    request()->routeIs('owner.students.*') ||
                    request()->routeIs('owner.programs.*') ||
                    request()->routeIs('owner.classrooms.*')
                )) { this.groups.academy = true; }
                if (@json(request()->routeIs('owner.finances.*') || request()->routeIs('owner.reports.*'))) { this.groups.finance = true; }
                if (@json(request()->routeIs('owner.settings.*'))) { this.groups.settings = true; }
            },
            toggle(k) { this.groups[k] = !this.groups[k]; localStorage.setItem(KEY, JSON.stringify(this.groups)); },
            isOpen(k) { return !!this.groups[k]; }
        }
    }
</script>

@php
    $is     = fn($p) => request()->routeIs($p);
    $active = fn($p) => $is($p)
        ? 'bg-gradient-to-r from-fuchsia-500/20 via-sky-400/20 to-cyan-400/20 text-white ring-1 ring-cyan-200/60 font-semibold'
        : '';
    $icon   = fn($p) => $is($p) ? 'text-white' : 'text-sky-100';
    $aria   = fn($p) => $is($p) ? 'page' : 'false';

    /** @var array $_badges */
    $badges = isset($_badges) && is_array($_badges) ? $_badges : [];
    $badge  = fn(string $route) => (int)($badges[$route] ?? 0);
@endphp

<nav
    x-data="ownerNav()"
    x-init="init()"
    @mouseenter="$store.sidebar.set(true)"
    @mouseleave="$store.sidebar.set(false)"
    class="flex flex-col h-full text-sm text-sky-50 select-none overflow-y-auto"
    aria-label="Owner Navigation"
>
    <div class="flex-1 px-2 py-4 space-y-4">
        {{-- Dashboard --}}
        <ul class="space-y-1" role="list">
            <li>
                @php $r = 'owner.dashboard'; @endphp
                <a href="{{ route($r) }}"
                   class="relative group/item flex items-center justify-start gap-4 px-3 py-2.5 rounded-lg
                          hover:bg-white/10 hover:shadow-[0_10px_25px_-10px_rgba(0,0,0,0.45)]
                          motion-safe:transition focus:outline-none focus:ring-2 focus:ring-white/60 {{ $active($r) }}"
                   aria-current="{{ $aria($r) }}">
                    <svg class="h-6 w-6 shrink-0 {{ $icon($r) }}
                                motion-safe:transition-transform motion-safe:duration-200
                                group-hover/item:scale-105 group-hover/item:-rotate-3"
                         viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M3 11h8V3H3v8Zm0 10h8v-8H3v8Zm10 0h8v-8h-8v8Zm0-18v8h8V3h-8Z"/>
                    </svg>
                    <span class="truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity">
                        Dashboard
                    </span>

                    @if($badge($r) > 0)
                        <span class="absolute right-2 top-2 text-[10px] leading-none px-1.5 py-0.5 rounded-full
                                     bg-amber-300 text-slate-900 font-semibold shadow">
                            {{ $badge($r) }}
                        </span>
                    @endif

                    <div x-cloak x-show="!$store.sidebar.expanded" x-transition.opacity
                         class="pointer-events-none hidden lg:block absolute top-1/2 left-full -translate-y-1/2 ml-2
                                whitespace-nowrap text-xs px-2 py-1 rounded-md shadow-lg bg-slate-900/95 text-white">
                        Dashboard
                    </div>
                </a>
            </li>
        </ul>

        {{-- Akademik --}}
        <section>
            <button type="button"
                    class="flex w-full items-center justify-between px-3 py-2 text-xs font-semibold uppercase tracking-wider text-sky-200
                           focus:outline-none focus:ring-2 focus:ring-white/60"
                    @click="toggle('academy')" :aria-expanded="isOpen('academy')" aria-controls="nav-academy">
                <span class="whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity">
                    Akademik
                </span>
                <svg class="h-4 w-4 motion-safe:transition-transform lg:opacity-0 lg:group-hover:opacity-100"
                     :class="isOpen('academy') ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M7 10l5 5 5-5H7z"/>
                </svg>
            </button>

            <div id="nav-academy" x-show="isOpen('academy')" x-collapse.duration.300ms>
                <ul class="mt-1 space-y-1" role="list">
                    {{-- Teachers --}}
                    @php $r = 'owner.teachers.*'; @endphp
                    <li>
                        <a href="{{ route('owner.teachers.index') }}"
                           class="relative group/item flex items-center justify-start gap-4 px-3 py-2.5 rounded-lg
                                  hover:bg-white/10 hover:shadow-[0_10px_25px_-10px_rgba(0,0,0,0.45)]
                                  motion-safe:transition focus:outline-none focus:ring-2 focus:ring-white/60 {{ $active($r) }}"
                           aria-current="{{ $aria($r) }}">
                            <svg class="h-6 w-6 shrink-0 {{ $icon($r) }}
                                        motion-safe:transition-transform motion-safe:duration-200
                                        group-hover/item:scale-105 group-hover/item:rotate-1"
                                 viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M16 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM8 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm0 2c-2.7 0-8 1.35-8 4v2h10v-2c0-1.53.79-2.86 2.03-3.77A15 15 0 0 0 8 13Zm8 0c-.74 0-1.43.09-2.07.24 1.24.91 2.07 2.26 2.07 3.76v2h8v-2c0-2.65-5.3-4-8-4Z"/>
                            </svg>
                            <span class="truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity">
                                Teachers
                            </span>

                            @if($badge('owner.teachers.index') > 0)
                                <span class="absolute right-2 top-2 text-[10px] leading-none px-1.5 py-0.5 rounded-full
                                             bg-amber-300 text-slate-900 font-semibold shadow">
                                    {{ $badge('owner.teachers.index') }}
                                </span>
                            @endif

                            <div x-cloak x-show="!$store.sidebar.expanded" x-transition.opacity
                                 class="pointer-events-none hidden lg:block absolute top-1/2 left-full -translate-y-1/2 ml-2
                                        whitespace-nowrap text-xs px-2 py-1 rounded-md shadow-lg bg-slate-900/95 text-white">
                                Teachers
                            </div>
                        </a>
                    </li>

                    {{-- Students --}}
                    @php $r = 'owner.students.*'; @endphp
                    <li>
                        <a href="{{ route('owner.students.index') }}"
                           class="relative group/item flex items-center justify-start gap-4 px-3 py-2.5 rounded-lg
                                  hover:bg-white/10 hover:shadow-[0_10px_25px_-10px_rgba(0,0,0,0.45)]
                                  motion-safe:transition focus:outline-none focus:ring-2 focus:ring-white/60 {{ $active($r) }}"
                           aria-current="{{ $aria($r) }}">
                            <svg class="h-6 w-6 shrink-0 {{ $icon($r) }}
                                        motion-safe:transition-transform motion-safe:duration-200
                                        group-hover/item:scale-105"
                                 viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M12 12c2.76 0 5-2.24 5-5S14.76 2 12 2 7 4.24 7 7s2.24 5 5 5Zm0 2c-3.87 0-7 3.13-7 7v1h14v-1c0-3.87-3.13-7-7-7Z"/>
                            </svg>
                            <span class="truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity">
                                Students
                            </span>

                            @if($badge('owner.students.index') > 0)
                                <span class="absolute right-2 top-2 text-[10px] leading-none px-1.5 py-0.5 rounded-full
                                             bg-amber-300 text-slate-900 font-semibold shadow">
                                    {{ $badge('owner.students.index') }}
                                </span>
                            @endif

                            <div x-cloak x-show="!$store.sidebar.expanded" x-transition.opacity
                                 class="pointer-events-none hidden lg:block absolute top-1/2 left-full -translate-y-1/2 ml-2
                                        whitespace-nowrap text-xs px-2 py-1 rounded-md shadow-lg bg-slate-900/95 text-white">
                                Students
                            </div>
                        </a>
                    </li>

                    {{-- Programs --}}
                    @php $r = 'owner.programs.*'; @endphp
                    <li>
                        <a href="{{ route('owner.programs.index') }}"
                           class="relative group/item flex items-center justify-start gap-4 px-3 py-2.5 rounded-lg
                                  hover:bg-white/10 hover:shadow-[0_10px_25px_-10px_rgba(0,0,0,0.45)]
                                  motion-safe:transition focus:outline-none focus:ring-2 focus:ring-white/60 {{ $active($r) }}"
                           aria-current="{{ $aria($r) }}">
                            <svg class="h-6 w-6 shrink-0 {{ $icon($r) }}
                                        motion-safe:transition-transform motion-safe:duration-200
                                        group-hover/item:scale-105 group-hover/item:-rotate-1"
                                 viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M3 5h18v4H3V5Zm0 6h12v4H3v-4Zm0 6h18v2H3v-2Z"/>
                            </svg>
                            <span class="truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity">
                                Programs
                            </span>

                            @if($badge('owner.programs.index') > 0)
                                <span class="absolute right-2 top-2 text-[10px] leading-none px-1.5 py-0.5 rounded-full
                                             bg-amber-300 text-slate-900 font-semibold shadow">
                                    {{ $badge('owner.programs.index') }}
                                </span>
                            @endif

                            <div x-cloak x-show="!$store.sidebar.expanded" x-transition.opacity
                                 class="pointer-events-none hidden lg:block absolute top-1/2 left-full -translate-y-1/2 ml-2
                                        whitespace-nowrap text-xs px-2 py-1 rounded-md shadow-lg bg-slate-900/95 text-white">
                                Programs
                            </div>
                        </a>
                    </li>

                    {{-- Classrooms (NEW) --}}
                    @php $r = 'owner.classrooms.*'; @endphp
                    <li>
                        <a href="{{ route('owner.classrooms.index') }}"
                           class="relative group/item flex items-center justify-start gap-4 px-3 py-2.5 rounded-lg
                                  hover:bg-white/10 hover:shadow-[0_10px_25px_-10px_rgba(0,0,0,0.45)]
                                  motion-safe:transition focus:outline-none focus:ring-2 focus:ring-white/60 {{ $active($r) }}"
                           aria-current="{{ $aria($r) }}">
                            <svg class="h-6 w-6 shrink-0 {{ $icon($r) }}
                                        motion-safe:transition-transform motion-safe:duration-200
                                        group-hover/item:scale-105"
                                 viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M4 6h16a2 2 0 0 1 2 2v10H2V8a2 2 0 0 1 2-2Zm8 8 6 4H6l6-4Zm0-2L6 8h12l-6 4Z"/>
                            </svg>
                            <span class="truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity">
                                Classrooms
                            </span>

                            @if($badge('owner.classrooms.index') > 0)
                                <span class="absolute right-2 top-2 text-[10px] leading-none px-1.5 py-0.5 rounded-full
                                             bg-amber-300 text-slate-900 font-semibold shadow">
                                    {{ $badge('owner.classrooms.index') }}
                                </span>
                            @endif

                            <div x-cloak x-show="!$store.sidebar.expanded" x-transition.opacity
                                 class="pointer-events-none hidden lg:block absolute top-1/2 left-full -translate-y-1/2 ml-2
                                        whitespace-nowrap text-xs px-2 py-1 rounded-md shadow-lg bg-slate-900/95 text-white">
                                Classrooms
                            </div>
                        </a>
                    </li>
                </ul>
            </div>
        </section>

        {{-- Keuangan & Laporan --}}
        <section>
            <button type="button"
                    class="flex w-full items-center justify-between px-3 py-2 text-xs font-semibold uppercase tracking-wider text-sky-200
                           focus:outline-none focus:ring-2 focus:ring-white/60"
                    @click="toggle('finance')" :aria-expanded="isOpen('finance')" aria-controls="nav-finance">
                <span class="whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity">
                    Keuangan & Laporan
                </span>
                <svg class="h-4 w-4 motion-safe:transition-transform lg:opacity-0 lg:group-hover:opacity-100"
                     :class="isOpen('finance') ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M7 10l5 5 5-5H7z"/>
                </svg>
            </button>

            <div id="nav-finance" x-show="isOpen('finance')" x-collapse.duration.300ms>
                <ul class="mt-1 space-y-1" role="list">
                    @php $r = 'owner.finances.index'; @endphp
                    <li>
                        <a href="{{ route($r) }}"
                           class="relative group/item flex items-center justify-start gap-4 px-3 py-2.5 rounded-lg
                                  hover:bg-white/10 hover:shadow-[0_10px_25px_-10px_rgba(0,0,0,0.45)]
                                  motion-safe:transition focus:outline-none focus:ring-2 focus:ring-white/60 {{ $active($r) }}"
                           aria-current="{{ $aria($r) }}">
                            <svg class="h-6 w-6 shrink-0 {{ $icon($r) }}
                                        motion-safe:transition-transform motion-safe:duration-200
                                        group-hover/item:scale-105"
                                 viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M3 13h4V3H3v10Zm6 8h4V3H9v18Zm6-4h4V3h-4v14Z"/>
                            </svg>
                            <span class="truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity">
                                Finances
                            </span>
                        </a>
                    </li>

                    @php $r = 'owner.reports.index'; @endphp
                    <li>
                        <a href="{{ route($r) }}"
                           class="relative group/item flex items-center justify-start gap-4 px-3 py-2.5 rounded-lg
                                  hover:bg-white/10 hover:shadow-[0_10px_25px_-10px_rgba(0,0,0,0.45)]
                                  motion-safe:transition focus:outline-none focus:ring-2 focus:ring-white/60 {{ $active($r) }}"
                           aria-current="{{ $aria($r) }}">
                            <svg class="h-6 w-6 shrink-0 {{ $icon($r) }}
                                        motion-safe:transition-transform motion-safe:duration-200
                                        group-hover/item:scale-105"
                                 viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M3 3h18v2H3V3Zm0 14h8v4H3v-4Zm10 0h8v4h-8v-4ZM3 7h18v8H3V7Z"/>
                            </svg>
                            <span class="truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity">
                                Reports
                            </span>
                        </a>
                    </li>
                </ul>
            </div>
        </section>

        {{-- Pengaturan --}}
        <section>
            <button type="button"
                    class="flex w-full items-center justify-between px-3 py-2 text-xs font-semibold uppercase tracking-wider text-sky-200
                           focus:outline-none focus:ring-2 focus:ring-white/60"
                    @click="toggle('settings')" :aria-expanded="isOpen('settings')" aria-controls="nav-settings">
                <span class="whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity">
                    Pengaturan
                </span>
                <svg class="h-4 w-4 motion-safe:transition-transform lg:opacity-0 lg:group-hover:opacity-100"
                     :class="isOpen('settings') ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M7 10l5 5 5-5H7z"/>
                </svg>
            </button>

            <div id="nav-settings" x-show="isOpen('settings')" x-collapse.duration.300ms>
                <ul class="mt-1 space-y-1" role="list">
                    @php $r = 'owner.settings.index'; @endphp
                    <li>
                        <a href="{{ route($r) }}"
                           class="relative group/item flex items-center justify-start gap-4 px-3 py-2.5 rounded-lg
                                  hover:bg-white/10 hover:shadow-[0_10px_25px_-10px_rgba(0,0,0,0.45)]
                                  motion-safe:transition focus:outline-none focus:ring-2 focus:ring-white/60 {{ $active($r) }}"
                           aria-current="{{ $aria($r) }}">
                            <svg class="h-6 w-6 shrink-0 {{ $icon($r) }}
                                        motion-safe:transition-transform motion-safe:duration-200
                                        group-hover/item:scale-105"
                                 viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M19.4 12.9a7.4 7.4 0 1 1-14.8 0 7.4 7.4 0 0 1 14.8 0Zm-8.4-5.9a1 1 0 1 0-2 0v5a1 1 0 1 0 2 0V7Zm0 7a1 1 0 1 0-2 0v2a1 1 0 1 0 2 0v-2Z"/>
                            </svg>
                            <span class="truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity">
                                General
                            </span>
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
                               hover:bg-white/10 hover:shadow-[0_10px_25px_-10px_rgba(0,0,0,0.45)]
                               motion-safe:transition focus:outline-none focus:ring-2 focus:ring-white/60">
                    <svg class="h-6 w-6 shrink-0 text-sky-100
                                motion-safe:transition-transform motion-safe:duration-200
                                group-hover/item:scale-105 group-hover/item:rotate-3"
                         viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M10 17l1.41-1.41L8.83 13H21v-2H8.83l2.58-2.59L10 7l-5 5 5 5Zm-7 4h9v-2H3V5h9V3H3a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2Z"/>
                    </svg>
                    <span class="truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity">
                        Keluar
                    </span>

                    <div x-cloak x-show="!$store.sidebar.expanded" x-transition.opacity
                         class="pointer-events-none hidden lg:block absolute top-1/2 left-full -translate-y-1/2 ml-2
                                whitespace-nowrap text-xs px-2 py-1 rounded-md shadow-lg bg-slate-900/95 text-white">
                        Keluar
                    </div>
                </button>
            </form>
        </div>
    </div>
</nav>
