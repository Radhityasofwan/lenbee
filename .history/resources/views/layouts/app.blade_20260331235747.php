{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @hasSection('title') @yield('title') — {{ config('app.name', 'LMS-Mini') }}
        @else {{ $title ?? config('app.name', 'LMS-Mini') }} @endif
    </title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
    <style>
        [x-cloak]{display:none!important}
        .skip-link{position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden}
        .skip-link:focus{position:fixed;z-index:50;left:1rem;top:1rem;width:auto;height:auto;padding:.5rem .75rem;border-radius:.5rem;background:#111827;color:#fff}
    </style>
</head>
<body
    class="font-sans antialiased bg-slate-50 text-slate-900 dark:bg-slate-900 dark:text-slate-100"
    style="--sidebar-w: 4rem;"
    :style="{ '--sidebar-w': $store.sidebar.expanded ? '15rem' : '4rem' }"
    x-data="{
        mobileOpen: false,
        isDesktop: window.innerWidth >= 1024
    }"
    @resize.window="isDesktop = window.innerWidth >= 1024"
    x-init="$store.sidebar.init && $store.sidebar.init()"
    x-effect="
        document.documentElement.classList.toggle('overflow-hidden', mobileOpen && !isDesktop);
        document.documentElement.classList.toggle('dark', $store.theme?.isDark === true);
    "
>
<a href="#main" class="skip-link">Lewati ke konten utama</a>

{{-- Global loader (Turbo-aware) --}}
<div id="global-loader" aria-hidden="true"
     class="fixed inset-0 z-[60] pointer-events-none opacity-0 transition-opacity duration-200">
    <div class="h-1 w-full bg-transparent">
        <div class="h-1 w-2/3 bg-gradient-brand shadow-[0_0_12px_rgba(59,130,246,0.45)] animate-pulse"></div>
    </div>
    <span class="sr-only">Loading…</span>
</div>

{{-- ========== Toast Global (Satu Notifikasi) ========== --}}
<x-toast />
@php
  $flashText = null; $flashType = null;
  if ($errors->any()) {
      $flashText = $errors->first();
      $flashType = 'error';
  } elseif (session('success')) {
      $flashText = session('success');
      $flashType = 'success';
  } elseif (session('status')) {
      $flashText = session('status');
      $flashType = 'info';
  }
@endphp
@if ($flashText)
  <div x-data x-init="$nextTick(() => $store.toast.show(@js($flashText), @js($flashType)))"></div>
@endif
{{-- ================================================ --}}

{{-- Global conic background lembut --}}
<div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
    <div class="absolute -top-24 -right-24 md:-top-32 md:-right-32 conic-vars conic-brand conic-size-xl conic-soft mask-fade opacity-70 md:opacity-80 blur-2xl md:blur-xl motion-safe:animate-[spin_60s_linear_infinite] motion-reduce:animate-none"></div>
    <div class="absolute -bottom-24 -left-24 md:-bottom-32 md:-left-32 conic-vars conic-info  conic-size-lg  conic-soft mask-fade opacity-60 md:opacity-70 blur-3xl md:blur-2xl motion-safe:animate-[spin_75s_linear_infinite] motion-reduce:animate-none"></div>
</div>

<div class="min-h-screen flex">
    {{-- Sidebar --}}
    <aside
        class="group peer text-slate-100
               fixed top-0 left-0 h-screen z-50 lg:z-auto lg:sticky lg:top-0
               overflow-hidden lg:w-[var(--sidebar-w)]
               bg-gradient-to-b from-brand-950 via-slate-950 to-secondary-950
               border-r border-white/5 shadow-[0_12px_30px_rgba(15,23,42,0.45)]
               motion-safe:transition-all motion-safe:duration-300 ease-in-out lg:translate-x-0"
        :class="{ '-translate-x-full': !mobileOpen && !isDesktop, 'expanded': $store.sidebar.expanded }"
        x-cloak
        tabindex="-1"
        x-trap="mobileOpen && !isDesktop"
        aria-label="Main sidebar"
        @mouseenter="$store.sidebar.set(true)"
        @mouseleave="$store.sidebar.set(false)"
    >
        @include('layouts.navigation')
    </aside>

    {{-- Overlay mobile --}}
    <div
        x-show="mobileOpen"
        x-cloak
        class="fixed inset-0 bg-black/50 z-40 lg:hidden"
        x-transition.opacity
        @click="mobileOpen = false"
        aria-hidden="true"
    ></div>

    <div class="flex-1 flex flex-col motion-safe:transition-all motion-safe:duration-300 ease-in-out">
        {{-- HEADER --}}
        @php
            $u = Auth::user();
            $roleRaw = match (true) {
                $u?->role instanceof \BackedEnum => $u->role->value,
                default                          => (string) ($u->role ?? 'guest'),
            };
            $roleKey = strtolower($roleRaw);
            $qaRole  = match ($roleKey) {
                'system_admin' => 'admin',
                'admin'        => 'owner',
                'owner'        => 'owner',
                'teacher'      => 'teacher',
                'student'      => 'student',
                'parent'       => 'parent',
                default        => null,
            };
            $qaItems = $qaRole ? config("quick_actions.$qaRole", []) : [];
        @endphp

        <header class="relative sticky top-0 z-30 bg-white/85 dark:bg-slate-900/60 backdrop-blur-lg shadow-sm h-16 flex items-center px-3 sm:px-5">
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-brand-50/70 via-secondary-50/40 to-transparent dark:from-slate-800/60 dark:via-slate-800/30"></div>

            <button
                type="button"
                class="relative z-10 lg:hidden inline-flex items-center justify-center p-2 rounded-md text-slate-600 dark:text-slate-200 hover:bg-slate-100/80 dark:hover:bg-slate-800/70 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400"
                @click="mobileOpen = !mobileOpen"
                :aria-expanded="(mobileOpen && !isDesktop).toString()"
                aria-controls="main"
                aria-label="Toggle sidebar"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <div class="relative z-10 hidden sm:block flex-1 mx-3">
                <x-topbar-search />
            </div>

            <div class="relative z-10 ml-auto flex items-center gap-2 sm:gap-3">
                <x-quick-actions :items="$qaItems" />

                @auth
                    @php
                        $avatarUrl   = $u?->avatar_url ?? null;
                        $displayName = $u?->name ?? 'User';
                        $initials    = collect(preg_split('/\s+/', trim((string) $displayName)))->filter()->map(fn($p) => mb_substr($p,0,1))->take(2)->implode('');
                    @endphp

                    @if (Route::has('profile.edit'))
                        <a href="{{ route('profile.edit') }}" class="inline-flex items-center focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 rounded-full" title="Profil Saya">
                            @if($avatarUrl)
                                <img src="{{ $avatarUrl }}" alt="Avatar" class="h-8 w-8 rounded-full ring-2 ring-white object-cover"/>
                            @else
                                <span class="h-8 w-8 rounded-full bg-slate-200 dark:bg-slate-700 text-slate-600 dark:text-slate-200 text-xs flex items-center justify-center ring-2 ring-white">{{ $initials }}</span>
                            @endif
                        </a>
                    @endif

                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button type="button" class="flex items-center text-sm font-medium text-slate-700 dark:text-slate-100 hover:text-blue-600 dark:hover:text-blue-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 motion-safe:transition-colors">
                                <span class="mr-2 hidden sm:inline">{{ $displayName }}</span>
                                <svg class="w-4 h-4 text-slate-600 dark:text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            @if (Route::has('profile.edit'))
                                <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
                            @endif
                            @if (Route::has('logout'))
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm leading-5 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 focus:outline-none">{{ __('Log Out') }}</button>
                                </form>
                            @endif
                        </x-slot>
                    </x-dropdown>
                @endauth
            </div>
        </header>

        @if (session()->has('impersonator_id'))
            <div class="px-4 sm:px-6 pt-3">
                <div class="rounded-xl border border-amber-200/70 bg-amber-50/80 dark:bg-amber-900/20 dark:border-amber-700/60 px-4 py-3 flex flex-wrap items-center gap-3">
                    <div class="text-sm text-amber-800 dark:text-amber-200">
                        Anda sedang login sebagai <span class="font-semibold">{{ auth()->user()->name }}</span>.
                        <span class="text-amber-700/80 dark:text-amber-300/80">Akun asli: {{ session('impersonator_name') }}</span>
                    </div>
                    <form method="POST" action="{{ route('impersonate.stop') }}" class="ml-auto">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold bg-amber-600 text-white hover:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500">
                            Hentikan Impersonasi
                        </button>
                    </form>
                </div>
            </div>
        @endif

        {{-- HERO: hanya render jika halaman mendefinisikan @section('hero') --}}
        {{-- HERO --}}
@hasSection('hero')
    <div class="px-4 sm:px-6 pt-4">
        @yield('hero')
    </div>
@endif

{{-- TOOLBAR: pakai section jika ada; jika tidak, pakai filter-bar global --}}
@if (View::hasSection('toolbar'))
    <div class="px-4 sm:px-6">
        @yield('toolbar')
    </div>
@elseif (!($hideGlobalFilter ?? false))
    @if (!empty($showGlobalFilter) && $showGlobalFilter === true)
        <div class="px-4 sm:px-6">
            @include('partials.filter-bar', $filterBar ?? [])
        </div>
    @endif
@endif

<main id="main" class="p-4 sm:p-6 flex-1 overflow-y-auto space-y-6">
    @yield('actions')
    @yield('content')
</main>
    </div>
</div>

@stack('scripts')
@stack('modals')
</body>
</html>
