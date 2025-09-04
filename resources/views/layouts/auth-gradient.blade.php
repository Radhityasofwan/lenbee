{{-- resources/views/layouts/auth-gradient.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $title ?? config('app.name','LENBEE') }} — Auth</title>

  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700&display=swap" rel="stylesheet"/>
  @vite(['resources/css/app.css','resources/js/app.js'])

  <style>[x-cloak]{display:none!important}</style>
</head>
<body class="font-sans antialiased text-white">
      {{-- BACKGROUND: ocean/mint + grain --}}
  <div class="fixed inset-0 -z-10">
    {{-- Mesh biru-hijau (tanpa rona pink) --}}
    <div class="absolute inset-0 bg-gradient-ocean-mesh-soft-26"></div>

    {{-- Tambah radial glow biru & hijau agar lebih “colorful kebiruan” --}}
    <div class="absolute inset-0 pointer-events-none">
      <div class="absolute -top-24 -left-16 h-[38rem] w-[38rem] rounded-full blur-[110px] opacity-[.35]
                  bg-[radial-gradient(closest-side,rgba(59,130,246,.65),transparent_70%)]"></div>
      <div class="absolute -bottom-24 -right-20 h-[40rem] w-[40rem] rounded-full blur-[120px] opacity-[.35]
                  bg-[radial-gradient(closest-side,rgba(16,185,129,.55),transparent_70%)]"></div>
    </div>

    {{-- grain/noise halus --}}
    <div class="absolute -inset-[50%] opacity-10 mix-blend-overlay"
         style="
           background-image:url('data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAQAAAAEACAQAAABx2e5vAAAAH0lEQVR42u3BMQEAAADCoPVPbQ8HAAAAAAAAAAAAAAAAAHgB0Z4AAa5CQb8AAAAASUVORK5CYII=');
           animation:grain 8s steps(10) infinite;"></div>
    <style>
      @keyframes grain {
        0%,100% { transform: translate(0,0) }
        10%{ transform: translate(-5%,-10%) }
        20%{ transform: translate(-15%,5%) }
        30%{ transform: translate(7%,-25%) }
        40%{ transform: translate(-5%,25%) }
        50%{ transform: translate(-15%,10%) }
        60%{ transform: translate(15%,0) }
        70%{ transform: translate(0,15%) }
        80%{ transform: translate(3%,35%) }
        90%{ transform: translate(-10%,10%) }
      }
    </style>
  </div>


  <div class="min-h-screen relative grid place-items-center px-4">
    <div class="w-full max-w-5xl">
      {{-- PANEL UTAMA --}}
      <div class="grid grid-cols-1 md:grid-cols-2 overflow-hidden
                  rounded-3xl bg-black/55 backdrop-blur-xl ring-1 ring-white/10 shadow-2xl">
        @yield('left')
        @yield('right')
      </div>
    </div>

    {{-- soft glow di luar panel --}}
    <div class="pointer-events-none absolute -z-10 inset-0">
      <div class="absolute mx-auto left-0 right-0 -bottom-10 h-40 w-[70%] rounded-full blur-3xl opacity-50 bg-gradient-ocean"></div>
    </div>
  </div>
</body>
</html>
