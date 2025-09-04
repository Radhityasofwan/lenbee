{{-- resources/views/layouts/navigation-teacher.blade.php --}}
<script>
    function teacherNav() {
        const KEY = 'nav_teacher_groups';
        return {
            groups: { academy: true, students: true, reports: true },
            init() {
                try {
                    const raw = localStorage.getItem(KEY);
                    if (raw) this.groups = Object.assign(this.groups, JSON.parse(raw));
                } catch (e) {}
                if (@json(
                    request()->routeIs('teacher.programs.*') ||
                    request()->routeIs('teacher.materials.*') ||
                    request()->routeIs('teacher.assignments.*') ||
                    request()->routeIs('teacher.schedules.*') ||
                    request()->routeIs('teacher.classrooms.*')
                )) { this.groups.academy = true; }
                if (@json(request()->routeIs('teacher.students.*'))) { this.groups.students = true; }
                if (@json(request()->routeIs('teacher.reports.*')))  { this.groups.reports  = true; }
            },
            toggle(k) {
                this.groups[k] = !this.groups[k];
                try { localStorage.setItem(KEY, JSON.stringify(this.groups)); } catch(e) {}
            },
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
    x-data="teacherNav()"
    x-init="init()"
    @mouseenter="$store.sidebar.set(true)"
    @mouseleave="$store.sidebar.set(false)"
    class="flex flex-col h-full text-sm text-sky-50 select-none overflow-y-auto"
    aria-label="Teacher Navigation"
>
    <div class="px-2 py-4 space-y-4">

        {{-- Dashboard --}}
        <ul class="space-y-1" role="list">
            <li>
                @php $r = 'teacher.dashboard'; @endphp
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
                    <span class="truncate lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity">
                        Dashboard
                    </span>
                </a>
            </li>
        </ul>

        {{-- Akademik --}}
        <section>
            <button type="button"
                    class="flex w-full items-center justify-between px-3 py-2 text-xs font-semibold uppercase tracking-wider text-sky-200
                           focus:outline-none focus:ring-2 focus:ring-white/60"
                    @click="toggle('academy')"
                    :aria-expanded="isOpen('academy')"
                    aria-controls="nav-academy">
                <span class="whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 motion-safe:transition-opacity">
                    Akademik
                </span>
                <svg class="h-4 w-4 motion-safe:transition-transform lg:opacity-0 lg:group-hover:opacity-100"
                     :class="isOpen('academy') ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="currentColor"><path d="M7 10l5 5 5-5H7z"/></svg>
            </button>

            <div id="nav-academy" x-show="isOpen('academy')" x-collapse.duration.300ms>
                <ul class="mt-1 space-y-1" role="list">
                    {{-- Programs --}}
                    @php $r = 'teacher.programs.*'; @endphp
                    <li>
                        <a href="{{ route('teacher.programs.index') }}"
                           class="relative group/item flex items-center gap-4 px-3 py-2.5 rounded-lg
                                  hover:bg-white/10 hover:shadow-[0_10px_25px_-10px_rgba(0,0,0,0.45)]
                                  focus:outline-none focus:ring-2 focus:ring-white/60 {{ $active($r) }}"
                           aria-current="{{ $aria($r) }}">
                            <svg class="h-6 w-6 shrink-0 {{ $icon($r) }} group-hover/item:scale-105 group-hover/item:-rotate-1"
                                 viewBox="0 0 24 24" fill="currentColor"><path d="M3 5h18v4H3V5Zm0 6h12v4H3v-4Zm0 6h18v2H3v-2Z"/></svg>
                            <span class="truncate lg:opacity-0 lg:group-hover:opacity-100">Programs</span>
                        </a>
                    </li>

                    {{-- Materials --}}
                    @php $r = 'teacher.materials.*'; @endphp
                    <li>
                        <a href="{{ route('teacher.materials.index') }}"
                           class="relative group/item flex items-center gap-4 px-3 py-2.5 rounded-lg
                                  hover:bg-white/10 hover:shadow-[0_10px_25px_-10px_rgba(0,0,0,0.45)]
                                  focus:outline-none focus:ring-2 focus:ring-white/60 {{ $active($r) }}"
                           aria-current="{{ $aria($r) }}">
                            <svg class="h-6 w-6 shrink-0 {{ $icon($r) }} group-hover/item:scale-105"
                                 viewBox="0 0 24 24" fill="currentColor"><path d="M6 2h12v2H6V2ZM4 6h16v12H4V6Zm2 2v8h12V8H6Z"/></svg>
                            <span class="truncate lg:opacity-0 lg:group-hover:opacity-100">Materials</span>
                        </a>
                    </li>

                    {{-- Assignments --}}
                    @php $r = 'teacher.assignments.*'; @endphp
                    <li>
                        <a href="{{ route('teacher.assignments.index') }}"
                           class="relative group/item flex items-center gap-4 px-3 py-2.5 rounded-lg
                                  hover:bg-white/10 hover:shadow-[0_10px_25px_-10px_rgba(0,0,0,0.45)]
                                  focus:outline-none focus:ring-2 focus:ring-white/60 {{ $active($r) }}"
                           aria-current="{{ $aria($r) }}">
                            <svg class="h-6 w-6 shrink-0 {{ $icon($r) }} group-hover/item:scale-105 group-hover/item:rotate-1"
                                 viewBox="0 0 24 24" fill="currentColor"><path d="M7 17h10v2H7v-2Zm0-8h10v6H7V9Zm0-6h10v4H7V3Z"/></svg>
                            <span class="truncate lg:opacity-0 lg:group-hover:opacity-100">Assignments</span>
                        </a>
                    </li>

                    {{-- Schedules --}}
                    @php $r = 'teacher.schedules.*'; @endphp
                    <li>
                        <a href="{{ route('teacher.schedules.index') }}"
                           class="relative group/item flex items-center gap-4 px-3 py-2.5 rounded-lg
                                  hover:bg-white/10 hover:shadow-[0_10px_25px_-10px_rgba(0,0,0,0.45)]
                                  focus:outline-none focus:ring-2 focus:ring-white/60 {{ $active($r) }}"
                           aria-current="{{ $aria($r) }}">
                            <svg class="h-6 w-6 shrink-0 {{ $icon($r) }} group-hover/item:scale-105"
                                 viewBox="0 0 24 24" fill="currentColor"><path d="M7 2v2H5a2 2 0 0 0-2 2v2h18V6a2 2 0 0 0-2-2h-2V2h-2v2H9V2H7Zm14 8H3v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V10Z"/></svg>
                            <span class="truncate lg:opacity-0 lg:group-hover:opacity-100">Schedules</span>
                        </a>
                    </li>

                    {{-- ✅ Classrooms --}}
                    @php $r = 'teacher.classrooms.*'; @endphp
                    <li>
                        <a href="{{ route('teacher.classrooms.index') }}"
                           class="relative group/item flex items-center gap-4 px-3 py-2.5 rounded-lg
                                  hover:bg-white/10 hover:shadow-[0_10px_25px_-10px_rgba(0,0,0,0.45)]
                                  focus:outline-none focus:ring-2 focus:ring-white/60 {{ $active($r) }}"
                           aria-current="{{ $aria($r) }}">
                            <svg class="h-6 w-6 shrink-0 {{ $icon($r) }} group-hover/item:scale-105"
                                 viewBox="0 0 24 24" fill="currentColor">
                                <path d="M4 6h16a2 2 0 0 1 2 2v10H2V8a2 2 0 0 1 2-2Zm8 8 6 4H6l6-4Zm0-2L6 8h12l-6 4Z"/>
                            </svg>
                            <span class="truncate lg:opacity-0 lg:group-hover:opacity-100">Classrooms</span>
                        </a>
                    </li>
                </ul>
            </div>
        </section>

        {{-- Students --}}
        <section>
            <button type="button"
                    class="flex w-full items-center justify-between px-3 py-2 text-xs font-semibold uppercase tracking-wider text-sky-200
                           focus:outline-none focus:ring-2 focus:ring-white/60"
                    @click="toggle('students')" :aria-expanded="isOpen('students')" aria-controls="nav-students">
                <span class="whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100">Students</span>
                <svg class="h-4 w-4 motion-safe:transition-transform lg:opacity-0 lg:group-hover:opacity-100"
                     :class="isOpen('students') ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="currentColor"><path d="M7 10l5 5 5-5H7z"/></svg>
            </button>
            <div id="nav-students" x-show="isOpen('students')" x-collapse.duration.300ms>
                <ul class="mt-1 space-y-1" role="list">
                    @php $r = 'teacher.students.*'; @endphp
                    <li>
                        <a href="{{ route('teacher.students.index') }}"
                           class="relative group/item flex items-center gap-4 px-3 py-2.5 rounded-lg
                                  hover:bg-white/10 hover:shadow-[0_10px_25px_-10px_rgba(0,0,0,0.45)]
                                  focus:outline-none focus:ring-2 focus:ring-white/60 {{ $active($r) }}"
                           aria-current="{{ $aria($r) }}">
                            <svg class="h-6 w-6 shrink-0 {{ $icon($r) }} group-hover/item:scale-105"
                                 viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.76 0 5-2.24 5-5S14.76 2 12 2 7 4.24 7 7s2.24 5 5 5Zm0 2c-3.87 0-7 3.13-7 7v1h14v-1c0-3.87-3.13-7-7-7Z"/></svg>
                            <span class="truncate lg:opacity-0 lg:group-hover:opacity-100">All Students</span>
                        </a>
                    </li>
                </ul>
            </div>
        </section>

        {{-- Reports --}}
        <section>
            <button type="button"
                    class="flex w-full items-center justify-between px-3 py-2 text-xs font-semibold uppercase tracking-wider text-sky-200
                           focus:outline-none focus:ring-2 focus:ring-white/60"
                    @click="toggle('reports')" :aria-expanded="isOpen('reports')" aria-controls="nav-reports">
                <span class="whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100">Reports</span>
                <svg class="h-4 w-4 motion-safe:transition-transform lg:opacity-0 lg:group-hover:opacity-100"
                     :class="isOpen('reports') ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="currentColor"><path d="M7 10l5 5 5-5H7z"/></svg>
            </button>
            <div id="nav-reports" x-show="isOpen('reports')" x-collapse.duration.300ms>
                <ul class="mt-1 space-y-1" role="list">
                    @php $r = 'teacher.reports.index'; @endphp
                    <li>
                        <a href="{{ route($r) }}"
                           class="relative group/item flex items-center gap-4 px-3 py-2.5 rounded-lg
                                  hover:bg-white/10 hover:shadow-[0_10px_25px_-10px_rgba(0,0,0,0.45)]
                                  focus:outline-none focus:ring-2 focus:ring-white/60 {{ $active($r) }}"
                           aria-current="{{ $aria($r) }}">
                            <svg class="h-6 w-6 shrink-0 {{ $icon($r) }} group-hover/item:scale-105"
                                 viewBox="0 0 24 24" fill="currentColor"><path d="M3 3h18v2H3V3Zm0 14h8v4H3v-4Zm10 0h8v4h-8v-4ZM3 7h18v8H3V7Z"/></svg>
                            <span class="truncate lg:opacity-0 lg:group-hover:opacity-100">Overview</span>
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
                        class="relative group/item w-full text-left flex items-center gap-4 px-3 py-2.5 rounded-lg
                               hover:bg-white/10 hover:shadow-[0_10px_25px_-10px_rgba(0,0,0,0.45)]
                               motion-safe:transition focus:outline-none focus:ring-2 focus:ring-white/60">
                    <svg class="h-6 w-6 shrink-0 text-sky-100 group-hover/item:scale-105 group-hover/item:rotate-3"
                         viewBox="0 0 24 24" fill="currentColor"><path d="M10 17l1.41-1.41L8.83 13H21v-2H8.83l2.58-2.59L10 7l-5 5 5 5Zm-7 4h9v-2H3V5h9V3H3a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2Z"/></svg>
                    <span class="truncate lg:opacity-0 lg:group-hover:opacity-100">Keluar</span>
                </button>
            </form>
        </div>
    </div>
</nav>
