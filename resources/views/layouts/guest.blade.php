{{-- resources/views/layouts/guest.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name', 'LENBEE') }} — Auth</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none!important}</style>
</head>

<body class="font-sans antialiased bg-gray-50 text-slate-800 dark:bg-slate-900 dark:text-slate-100">
    <div class="relative min-h-screen flex flex-col items-center justify-center overflow-hidden">

        {{-- COLORFUL BACKDROP (halus, edukatif, mendukung dark mode) --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            {{-- layer dasar: gradasi lembut --}}
            <div class="absolute inset-0 bg-gradient-to-br from-brand-50 via-secondary-50 to-accent-50 dark:from-slate-900 dark:via-slate-900/90 dark:to-slate-950"></div>

            {{-- layer aksen: conic glow ringan --}}
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="conic-center conic-size-xl conic-soft conic-brand opacity-70 dark:opacity-40"></div>
            </div>

            {{-- layer blob subtle --}}
            <span class="absolute -top-28 -left-20 h-72 w-72 rounded-full bg-brand-400/20 blur-3xl"></span>
            <span class="absolute -bottom-32 -right-16 h-80 w-80 rounded-full bg-secondary-400/20 blur-3xl"></span>
            <span class="absolute top-1/3 -right-10 h-48 w-48 rounded-full bg-accent-400/20 blur-2xl"></span>
        </div>

        {{-- BRAND HEADER DI POJOK KIRI ATAS --}}
        <div class="absolute top-6 flex items-center gap-2">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2">
                <span class="h-10 w-10 rounded-xl bg-gradient-to-tr from-brand-500 to-sky-400 grid place-items-center text-white shadow">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12 3 1 8l11 5 9-4.09V16h2V8L12 3Zm0 13L5 12v4l7 3 7-3v-4l-7 4Z"/>
                    </svg>
                </span>
                <span class="text-lg font-semibold tracking-tight">
                    {{ config('app.name', 'LENBEE') }}
                </span>
            </a>
        </div>


      {{-- ==== AUTH CARD (glassmorphism) with MAX floating avatar ==== --}}
        <style>
        @keyframes pop-in {
            0%   { transform: translate(-50%, 8px) scale(.9); opacity: 0; }
            60%  { transform: translate(-50%, -4px) scale(1.04); opacity: 1; }
            100% { transform: translate(-50%, 0) scale(1); opacity: 1; }
        }
        @keyframes float {
            0%,100% { transform: translate(-50%, 0); }
            50%     { transform: translate(-50%, -6px); }
        }
        /* glow lembut di belakang avatar */
        .avatar-glow::after {
            content: "";
            position: absolute;
            inset: -10px;
            border-radius: 9999px;
            background: radial-gradient(ellipse at center,
                        rgba(56,189,248,.28), rgba(59,130,246,.18), transparent 60%);
            filter: blur(10px);
            z-index: -1;
        }
        /* hormati prefers-reduced-motion */
        @media (prefers-reduced-motion: reduce) {
            .anim-pop-in { animation: none !important; }
            .anim-float  { animation: none !important; }
        }
        </style>

        <div class="w-full max-w-md px-4 sm:px-0 relative">

        {{-- Floating avatar --}}
        <div
            class="absolute -top-12 left-1/2 z-10"
            style="animation: pop-in .6s cubic-bezier(.21,1,.21,1) both,
                            float 6s ease-in-out 1.1s infinite;
                transform: translate(-50%, 0);"
        >
            <div
            class="relative avatar-glow bg-gradient-to-tr from-brand-500 to-sky-400
                    rounded-full p-4 sm:p-5 shadow-2xl ring-4 ring-white/60
                    dark:ring-slate-800/60
                    transition-transform duration-300
                    hover:scale-105 active:scale-95"
            title="Profil"
            >
            <svg class="w-8 h-8 sm:w-9 sm:h-9 text-white" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M12 12a5 5 0 1 0-5-5 5 5 0 0 0 5 5Zm0 2c-4 0-7 3-7 7v1h14v-1c0-4-3-7-7-7Z"/>
            </svg>
            </div>
        </div>

        {{-- Kartu login --}}
        <div
            class="w-full px-6 pt-20 pb-10 glass rounded-2xl
                bg-white/60 dark:bg-slate-900/50
                border border-white/60 dark:border-slate-700/60
                shadow-2xl backdrop-blur-md"
        >
            {{ $slot }}
        </div>
        </div>


            {{-- foot: link register --}}
            @if (Route::has('register'))
                <div class="mt-6 text-center">
                    <p class="text-sm text-slate-600 dark:text-slate-300">
                        Belum punya akun?
                        <a href="{{ route('register') }}"
                           class="font-semibold text-brand-600 hover:text-brand-700 dark:text-brand-400 dark:hover:text-brand-300 underline">
                            Daftar sekarang
                        </a>
                    </p>
                </div>
            @endif
        </div>

        {{-- COPYRIGHT STRIP --}}
        <div class="mt-8 mb-4 text-xs text-slate-500 dark:text-slate-400">
            © {{ date('Y') }} {{ config('app.name', 'LENBEE') }} — Empowering modern education
        </div>
    </div>
</body>
</html>
