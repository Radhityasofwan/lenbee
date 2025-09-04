{{-- resources/views/layouts/auth-panel.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $title ?? config('app.name','LENBEE') }} — Auth</title>

  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=Poppins:400,500,600,700&display=swap" rel="stylesheet"/>
  @vite(['resources/css/app.css','resources/js/app.js'])
  <style>[x-cloak]{display:none!important}</style>
</head>
<body class="font-sans antialiased text-white">

  {{-- BACKDROP biru-hijau --}}
  <div class="fixed inset-0 -z-30">
    <div class="absolute inset-0 bg-gradient-ocean-mesh-soft-26"></div>

    {{-- radial glow biru-hijau (STATIS, TANPA ANIMASI) --}}
    <div class="absolute inset-0 pointer-events-none">
      <div class="absolute -top-24 -left-20 h-[38rem] w-[38rem] rounded-full blur-[110px] opacity-[.35]
                  bg-[radial-gradient(closest-side,rgba(59,130,246,.65),transparent_70%)]"></div>
      <div class="absolute -bottom-24 -right-20 h-[40rem] w-[40rem] rounded-full blur-[120px] opacity-[.35]
                  bg-[radial-gradient(closest-side,rgba(16,185,129,.55),transparent_70%)]"></div>
    </div>

    {{-- grain/noise (STATIS, TANPA ANIMASI) --}}
    <div class="absolute -inset-[45%] opacity-[0.08] mix-blend-overlay"
         style="background-image:url('data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAQAAAAEACAQAAABx2e5vAAAAH0lEQVR42u3BMQEAAADCoPVPbQ8HAAAAAAAAAAAAAAAAAHgB0Z4AAa5CQb8AAAAASUVORK5CYII=');"></div>

    {{-- KEYFRAME BARU UNTUK ANIMASI "EFEK BUKU" --}}
    <style>
      @keyframes book-enter {
        from {
          opacity: 0;
          transform: perspective(1500px) rotateY(-90deg);
          transform-origin: left center;
        }
        to {
          opacity: 1;
          transform: perspective(1500px) rotateY(0deg);
          transform-origin: left center;
        }
      }
      .animate-book-enter {
        /* Menerapkan animasi dengan durasi 1s, ease-out, delay 0.2s, dan mempertahankan state akhir */
        animation: book-enter 1s ease-out 0.2s forwards;
      }
    </style>
  </div>

  {{-- MAIN WRAPPER (TANPA PARALLAX) --}}
  <div class="min-h-screen relative grid place-items-center px-4 md:-translate-y-6">
    {{-- PENERAPAN ANIMASI BARU --}}
    <div class="relative w-full max-w-5xl animate-book-enter">

      {{-- soft glow luar --}}
      <div class="pointer-events-none absolute -z-10 left-1/4 right-1/4 -bottom-8 h-44 rounded-[48px] blur-3xl opacity-70
                  bg-[radial-gradient(50%_60%_at_30%_60%,rgba(59,130,246,.55),transparent_70%),radial-gradient(50%_60%_at_70%_40%,rgba(16,185,129,.50),transparent_70%)]"></div>

      {{-- PANEL --}}
      <div class="relative overflow-hidden rounded-[36px] md:rounded-[44px]">
        <div class="backdrop-blur-2xl bg-neutral-950/85 ring-1 ring-white/15
                    shadow-[0_25px_80px_rgba(2,6,23,.55)]">
          @yield('panel')
        </div>

        {{-- inner highlight --}}
        <div class="pointer-events-none absolute inset-0 rounded-[36px] md:rounded-[44px] ring-1 ring-white/5"></div>
        <div class="pointer-events-none absolute -inset-px rounded-[36px] md:rounded-[44px]
                      bg-[radial-gradient(120%_90%_at_0%_-10%,rgba(255,255,255,.18),transparent_55%)]"></div>
        {{-- vignette kanan (OPASITAS DIKURANGI) --}}
        <div class="pointer-events-none absolute inset-0
                      bg-[radial-gradient(70%_100%_at_95%_50%,rgba(76,0,255,.25),transparent_45%)] opacity-30"></div>
      </div>
    </div>
  </div>

</body>
</html>

