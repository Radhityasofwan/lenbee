{{-- resources/views/layouts/navigation-parent.blade.php --}}
<script>
    function parentNav() {
        const KEY = 'nav_parent_groups';
        return {
            groups: {children: true},
            init() {
                try {
                    const raw = localStorage.getItem(KEY);
                    if (raw) this.groups = Object.assign(this.groups, JSON.parse(raw));
                } catch (e) {}
                if (@json(request()->routeIs('parent.children.*'))) this.groups.children = true;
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
    x-data="parentNav()"
    x-init="init()"
    @mouseenter="$store.sidebar.set(true)"
    @mouseleave="$store.sidebar.set(false)"
    class="flex flex-col h-full text-sm text-sky-50 select-none overflow-y-auto"
>
    <div class="flex-1 px-2 py-4 space-y-4">

        {{-- Dashboard --}}
        <ul class="space-y-1" role="list">
            <li>
                @php $r = 'parent.dashboard'; @endphp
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

                    {{-- Tooltip saat collapsed (desktop only) --}}
                    <div x-cloak x-show="!$store.sidebar.expanded" x-transition.opacity
                         class="pointer-events-none hidden lg:block absolute top-1/2 left-full -translate-y-1/2 ml-2
                                whitespace-nowrap text-xs px-2 py-1 rounded-md shadow-lg
                                bg-slate-900 text-white/95">
                        Dashboard
                    </div>
                </a>
            </li>
        </ul>

        {{-- Children --}}
        <section>
            <button type="button"
                    class="flex w-full items-center justify-between px-3 py-2 text-xs font-semibold uppercase tracking-wider text-sky-300
                           focus:outline-none focus:ring-2 focus:ring-white/60 focus:ring-offset-0"
                    @click="toggle('children')" :aria-expanded="isOpen('children')">
                <span class="whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity motion-safe:duration-200">
                    Children
                </span>
                <svg class="h-4 w-4 motion-safe:transition-transform lg:opacity-0 lg:group-hover:opacity-100 motion-safe:duration-200"
                     :class="isOpen('children') ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M7 10l5 5 5-5H7z"/>
                </svg>
            </button>

            <div x-show="isOpen('children')" x-collapse.duration.300ms>
                <ul class="mt-1 space-y-1" role="list">
                    {{-- All Children --}}
                    @php $r = 'parent.children.index'; @endphp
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
                                <path d="M16 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM8 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm0 2c-2.7 0-8 1.35-8 4v2h10v-2c0-1.53.79-2.86 2.03-3.77A15 15 0 0 0 8 13Zm8 0c-.74 0-1.43.09-2.07.24 1.24.91 2.07 2.26 2.07 3.76v2h8v-2c0-2.65-5.3-4-8-4Z"/>
                            </svg>
                            <span class="truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity motion-safe:duration-200">
                                All Children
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
                                All Children
                            </div>
                        </a>
                    </li>

                    {{-- Child Details (disabled hint) --}}
                    <li>
                        <span class="relative group/item flex items-center justify-start gap-4 px-3 py-2.5 rounded-lg
                                     text-sky-400/60 cursor-not-allowed"
                              title="Buka dari halaman 'Children'">
                            <svg class="h-6 w-6 shrink-0
                                        motion-safe:transition-transform motion-safe:duration-200
                                        group-hover/item:scale-105"
                                 viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M3 5h18v14H3V5Zm2 2v10h14V7H5Z"/>
                            </svg>
                            <span class="truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity motion-safe:duration-200">
                                Child Details
                            </span>

                            <div x-cloak x-show="!$store.sidebar.expanded" x-transition.opacity
                                 class="pointer-events-none hidden lg:block absolute top-1/2 left-full -translate-y-1/2 ml-2
                                        whitespace-nowrap text-xs px-2 py-1 rounded-md shadow-lg
                                        bg-slate-900 text-white/95">
                                Child Details
                            </div>
                        </span>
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
