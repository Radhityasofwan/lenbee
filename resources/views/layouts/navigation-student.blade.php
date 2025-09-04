{{-- resources/views/layouts/navigation-student.blade.php --}}
@php
    $is   = fn($p) => request()->routeIs($p);

    // Active state: lembut & senada brand
    $active = fn($p) => $is($p)
        ? 'bg-gradient-to-r from-fuchsia-500/20 via-sky-400/20 to-cyan-400/20 text-white ring-1 ring-cyan-200/60 font-semibold'
        : '';

    $icon  = fn($p) => $is($p) ? 'text-white' : 'text-sky-100';
    $aria  = fn($p) => $is($p) ? 'page' : 'false';

    /** @var array $_badges */
    $badges = isset($_badges) && is_array($_badges) ? $_badges : [];

    // Definisi item menu: [route name, label, SVG path, active key]
    $items = [
        // Dashboard
        ['student.dashboard', 'Dashboard',
            'M3 11h8V3H3v8Zm0 10h8v-8H3v8Zm10 0h8v-8h-8v8Zm0-18v8h8V3h-8Z',
            'student.dashboard'],

        // Classrooms (NEW)
        ['student.classrooms.index', 'Classrooms',
            'M4 7h16v10H4zM6 3h12v2H6zM8 11h8v2H8z',  // ikon rack/room simple, 1 path multi-subpath
            'student.classrooms.*'],

        // Programs
        ['student.programs.index', 'Programs',
            'M3 5h18v4H3V5Zm0 6h12v4H3v-4Zm0 6h18v2H3v-2Z',
            'student.programs.*'],

        // Materials
        ['student.materials.index', 'Materials',
            'M6 2h12v2H6V2ZM4 6h16v12H4V6Zm2 2v8h12V8H6Z',
            'student.materials.*'],

        // Assignments
        ['student.assignments.index', 'Assignments',
            'M7 17h10v2H7v-2Zm0-8h10v6H7V9Zm0-6h10v4H7V3Z',
            'student.assignments.*'],

        // Schedules
        ['student.schedules.index', 'Schedules',
            'M7 2v2H5a2 2 0 0 0-2 2v2h18V6a2 2 0 0 0-2-2h-2V2h-2v2H9V2H7Zm14 8H3v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V10Z',
            'student.schedules.*'],

        // Progress (missions) — NEW, diletakkan sebelum Scores
        ['student.progress.index', 'Progress',
            'M5 20h2V6H5v14Zm6 0h2V10h-2v10Zm6 0h2v-6h-2v6Z',
            'student.progress.*'],

        // Scores
        ['student.scores.index', 'Scores',
            'M3 3h18v2H3V3Zm0 14h8v4H3v-4Zm10 0h8v4h-8v-4ZM3 7h18v8H3V7Z',
            'student.scores.*'],

        // Certificates
        ['student.certificates.index', 'Certificates',
            'M6 2h12v20l-6-3-6 3V2Z',
            'student.certificates.*'],

        // Invoices
        ['student.invoices.index', 'Invoices',
            'M6 2h12v2H6V2ZM4 6h16v14H4V6Zm2 2v10h12V8H6Z',
            'student.invoices.*'],
    ];
@endphp

<nav
    x-data
    @mouseenter="$store.sidebar.set(true)"
    @mouseleave="$store.sidebar.set(false)"
    class="flex flex-col h-full text-sm text-sky-50 select-none overflow-y-auto"
    aria-label="Student Navigation"
>
    <div class="flex-1 px-2 py-4 space-y-2">
        @foreach ($items as [$routeName, $label, $iconPath, $activeKey])
            @php
                $href     = route($routeName);
                $badgeNum = (int)($badges[$routeName] ?? 0);
            @endphp

            <a href="{{ $href }}"
               class="relative group/item flex items-center justify-start gap-4 px-3 py-2.5 rounded-lg
                      hover:bg-white/10 hover:shadow-[0_10px_25px_-10px_rgba(0,0,0,0.45)]
                      motion-safe:transition focus:outline-none focus:ring-2 focus:ring-white/60 {{ $active($activeKey) }}"
               aria-current="{{ $aria($activeKey) }}">
                <svg class="h-6 w-6 shrink-0 {{ $icon($activeKey) }}
                            motion-safe:transition-transform motion-safe:duration-200
                            group-hover/item:scale-105 group-hover/item:-rotate-2"
                     viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="{{ $iconPath }}"/>
                </svg>

                {{-- Label (auto-hide saat collapsed) --}}
                <span class="truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity">
                    {{ $label }}
                </span>

                {{-- Badge opsional --}}
                @if($badgeNum > 0)
                    <span class="absolute right-2 top-2 text-[10px] leading-none px-1.5 py-0.5 rounded-full
                                 bg-amber-300 text-slate-900 font-semibold shadow">
                        {{ $badgeNum }}
                    </span>
                @endif

                {{-- Tooltip saat collapsed (desktop only) --}}
                <div x-cloak x-show="!$store.sidebar.expanded" x-transition.opacity
                     class="pointer-events-none hidden lg:block absolute top-1/2 left-full -translate-y-1/2 ml-2
                            whitespace-nowrap text-xs px-2 py-1 rounded-md shadow-lg bg-slate-900/95 text-white">
                    {{ $label }}
                </div>
            </a>
        @endforeach
    </div>

    {{-- Logout --}}
    <div class="px-2 py-4">
        <form method="POST" action="{{ route('logout') }}" class="pt-4 border-t border-white/10">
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
</nav>
