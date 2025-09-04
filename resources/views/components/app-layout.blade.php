{{-- resources/views/components/app-layout.blade.php --}}
@props(['title' => config('app.name', 'LMS-Mini')])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }}</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    {{-- Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>[x-cloak]{display:none!important}</style>
</head>
<body class="font-sans antialiased bg-gray-100"
      x-data="{ mobileOpen:false, isDesktop: window.innerWidth >= 1024 }"
      @resize.window="isDesktop = window.innerWidth >= 1024; if(isDesktop) mobileOpen=false">

<div class="min-h-screen flex">

    {{-- SIDEBAR (drawer on mobile, column on desktop) --}}
    <aside
        class="fixed inset-y-0 left-0 z-40 w-64 border-r border-gray-200 bg-white transform transition-transform duration-200 ease-in-out
               lg:translate-x-0 lg:static lg:z-30 lg:min-h-screen lg:overflow-y-auto"
        :class="{ '-translate-x-full': !mobileOpen && !isDesktop }"
        x-cloak
    >
        @include('layouts.navigation')
    </aside>

    {{-- OVERLAY (mobile only) --}}
    <div x-show="mobileOpen && !isDesktop" x-cloak
         class="fixed inset-0 z-30 bg-black/40 lg:hidden"
         x-transition.opacity
         @click="mobileOpen=false">
    </div>

    {{-- MAIN COLUMN --}}
    <div class="flex-1 flex flex-col min-w-0 lg:ml-64">

        {{-- TOPBAR --}}
        <header class="sticky top-0 z-50 bg-white/90 backdrop-blur border-b border-gray-200 h-16">
            <div class="h-full flex items-center justify-between px-4">

                {{-- Toggle button (mobile) --}}
                <button type="button"
                        class="lg:hidden inline-flex items-center justify-center p-2 rounded-md text-gray-600 hover:bg-gray-100"
                        @click="mobileOpen = !mobileOpen"
                        aria-label="Toggle sidebar">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                {{-- Optional header slot --}}
                <div class="flex-1 min-w-0 px-2">
                    {{ $header ?? '' }}
                </div>

                {{-- Profile dropdown --}}
                <div class="ml-auto">
                    @auth
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button type="button" class="flex items-center text-sm focus:outline-none transition">
                                    <span class="mr-2">{{ Auth::user()->name }}</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link :href="route('profile.edit')">
                                    {{ __('Profile') }}
                                </x-dropdown-link>

                                {{-- Logout MUST be POST + CSRF (no anchor to avoid 419 even if JS is off) --}}
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                            class="w-full text-left px-4 py-2 text-sm leading-5 text-gray-700 hover:bg-gray-100 focus:outline-none">
                                        {{ __('Log Out') }}
                                    </button>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    @endauth
                </div>
            </div>
        </header>

        {{-- PAGE CONTENT --}}
        <main class="flex-1 min-w-0 p-6">
            @if (session('success'))
                <div class="mb-4 rounded-lg border border-green-200 bg-green-50 p-3 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('status'))
                <div class="mb-4 rounded-lg border border-blue-200 bg-blue-50 p-3 text-sm text-blue-800">
                    {{ session('status') }}
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
