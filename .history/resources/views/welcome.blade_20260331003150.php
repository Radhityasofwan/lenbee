{{-- resources/views/welcome.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ config('app.name', 'LENBEE') }}</title>

  {{-- Fonts: Poppins (body) + Plus Jakarta Sans (display) --}}
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

  {{-- Script untuk mencegah FOUC (Flash of Unstyled Content) pada dark mode --}}
  <script>
    if (localStorage.darkMode === 'true' || (!('darkMode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
      document.documentElement.classList.add('dark');
    } else {
      document.documentElement.classList.remove('dark');
    }
  </script>

  <style>
    [x-cloak]{display:none!important}
    .font-display{font-family:"Plus Jakarta Sans","Poppins",ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont}

    /* Styles for scroll animations */
    .reveal-on-scroll {
      opacity: 0;
      transform: translateY(20px);
      transition: opacity 0.6s ease-out, transform 0.6s ease-out;
      will-change: opacity, transform;
    }
    .is-revealed {
      opacity: 1;
      transform: translateY(0);
    }
  </style>

  {{-- App assets --}}
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
  class="font-sans antialiased min-h-screen bg-gradient-ocean-mesh-soft-26 text-neutral-800 dark:text-neutral-100"
  x-data="{
    menu: false,
    role:'teacher',
    pkg:'C',
    est:{program:false,materi:false,tugas:false,absen:false},
    theme: {
      isDark: document.documentElement.classList.contains('dark'),
      toggle() {
        this.isDark = !this.isDark;
        localStorage.setItem('darkMode', this.isDark);
        document.documentElement.classList.toggle('dark', this.isDark);
      }
    }
  }"
  x-effect="document.documentElement.classList.toggle('overflow-hidden', menu)"
>
<a href="#main" class="skip-link">Lewati ke konten utama</a>

@php
  $waBase = 'https://wa.me/62895383392364';
  $qs = [
    'demo'        => 'Halo tim LENBEE 👋, saya ingin jadwalkan DEMO sesuai kebutuhan kami.',
    'harga'       => 'Halo, mohon kirimkan HARGA & paket LENBEE (beserta dukungan implementasi).',
    'setup'       => 'Bagaimana ALUR SETUP awal & migrasi data dari sistem lama ke LENBEE?',
    'fitur'       => 'Tolong kirimkan DAFTAR FITUR: Auth & Role, Program, Materi, Tugas, Jadwal, Sertifikat, Tagihan, Multi-tenant.',
    'penilaian'   => 'Mau tanya mekanisme PENILAIAN (otomatis/manual, rubrik, dan rekap nilai).',
    'kehadiran'   => 'Minta contoh alur ABSENSI & rekap kehadiran di LENBEE.',
    'sertifikat'  => 'Bagaimana skema SERTIFIKAT otomatis setelah lulus program?',
    'tagihan'     => 'Apakah LENBEE dukung FAKTUR & TRANSAKSI? Minta contoh alurnya.',
    'tenant'      => 'Apakah LENBEE mendukung MULTI-TENANCY? Tunjukkan cara memisah data antar sekolah.',
    'paketA'      => 'Kami tertarik PAKET A (Sekolah skala besar) — mohon penjelasan detail & demo.',
    'paketB'      => 'Kami tertarik PAKET B (Lembaga skala menengah) — mohon penjelasan detail & demo.',
    'paketC'      => 'Saya tertarik PAKET C (Perorangan/les privat) — mohon penjelasan detail & demo.',
    'paketD'      => 'Saya tertarik PAKET D (Basic teacher-student) — mohon penjelasan detail & demo.',
  ];
@endphp

{{-- ===================== NAVBAR ===================== --}}
<header class="sticky top-0 z-40 bg-white/65 dark:bg-slate-950/50 backdrop-blur-xl border-b border-white/60 dark:border-white/10">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
    <a href="{{ url('/') }}" class="inline-flex items-center gap-2">
      <span class="h-9 w-9 rounded-xl bg-gradient-ocean text-white grid place-items-center shadow">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
          <path d="M12 3 1 8l11 5 9-4.09V16h2V8L12 3Zm0 13L5 12v4l7 3 7-3v-4l-7 4Z"/>
        </svg>
      </span>
      <span class="text-base sm:text-lg font-semibold tracking-tight">{{ config('app.name','LENBEE') }}</span>
    </a>

    <nav class="hidden sm:flex items-center gap-4">
      <a href="#fitur"  class="text-sm text-neutral-600 dark:text-neutral-300 hover:text-sky-600">Fitur</a>
      <a href="#paket"  class="text-sm text-neutral-600 dark:text-neutral-300 hover:text-sky-600">Paket</a>
      <a href="#alur"   class="text-sm text-neutral-600 dark:text-neutral-300 hover:text-sky-600">Alur</a>
      <a href="#role"   class="text-sm text-neutral-600 dark:text-neutral-300 hover:text-sky-600">Peran</a>
      <a href="#faq"    class="text-sm text-neutral-600 dark:text-neutral-300 hover:text-sky-600">FAQ</a>
    </nav>

    <div class="flex items-center gap-2">
      @if (Route::has('login'))
        @auth
          <a href="{{ url('/dashboard') }}"
             class="hidden sm:inline-flex px-4 py-2 rounded-full glass bg-white/70 dark:bg-slate-900/50 text-sm hover:bg-white/90 dark:hover:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-sky-400">
            Dashboard
          </a>
        @else
          <a href="{{ route('login') }}"
             class="hidden sm:inline-flex px-4 py-2 rounded-full glass bg-white/70 dark:bg-slate-900/50 text-sm hover:bg-white/90 dark:hover:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-sky-400">
            Log in
          </a>
          @if (Route::has('register'))
            <a href="{{ route('register') }}"
               class="hidden sm:inline-flex px-4 py-2 rounded-full bg-gradient-ocean text-white text-sm font-semibold transition hover:translate-y-[-1px] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-400">
              Daftar
            </a>
          @endif
        @endauth
      @endif

      <button type="button" class="sm:hidden p-2 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-400"
              @click="menu=!menu" :aria-expanded="menu.toString()" aria-controls="mobileNav">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path x-show="!menu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
          <path x-show="menu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
    </div>
  </div>

  {{-- Mobile nav --}}
  <div id="mobileNav" x-show="menu" x-cloak x-transition class="sm:hidden border-t border-white/60 dark:border-white/10">
    <div class="max-w-7xl mx-auto px-4 py-3 space-y-2">
      @foreach (['fitur'=>'Fitur','paket'=>'Paket','alur'=>'Alur','role'=>'Peran','faq'=>'FAQ'] as $href => $lbl)
        <a href="#{{ $href }}" class="block px-3 py-2 rounded-lg hover:bg-white/60 dark:hover:bg-white/10">{{ $lbl }}</a>
      @endforeach

      @if (Route::has('login'))
        @auth
          <a href="{{ url('/dashboard') }}" class="block px-3 py-2 rounded-lg glass bg-white/70 dark:bg-slate-900/50">Dashboard</a>
        @else
          <a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg glass bg-white/70 dark:bg-slate-900/50">Log in</a>
          @if (Route::has('register'))
            <a href="{{ route('register') }}" class="block px-3 py-2 rounded-lg bg-gradient-ocean text-white">Daftar</a>
          @endif
        @endauth
      @endif
    </div>
  </div>
</header>

<main id="main">
  {{-- ===================== HERO ===================== --}}
  <section class="relative isolate" x-data="{ scrollY: 0 }" @scroll.window="scrollY = window.scrollY">
    <div class="absolute inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute -top-24 -left-20 h-[38rem] w-[38rem] rounded-full blur-[110px] opacity-[.35] bg-[radial-gradient(closest-side,rgba(59,130,246,.65),transparent_70%)]"
             :style="`transform: translateY(${scrollY * 0.2}px)`"></div>
        <div class="absolute -bottom-24 -right-20 h-[40rem] w-[40rem] rounded-full blur-[120px] opacity-[.35] bg-[radial-gradient(closest-side,rgba(16,185,129,.55),transparent_70%)]"
             :style="`transform: translateY(${scrollY * 0.1}px)`"></div>
    </div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 sm:py-14 grid md:grid-cols-2 gap-8 items-center">
      <header class="space-y-4 reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-neutral-600/90 dark:text-neutral-300/90">Learning Management System</p>
        <h1 class="font-display text-[30px] md:text-5xl font-extrabold tracking-tight text-neutral-900 dark:text-white">
          Mulai dengan <span class="text-gradient-ocean">LMS Lenbee</span>
        </h1>
        <p class="text-neutral-700 dark:text-neutral-200 text-sm sm:text-base max-w-xl">
          Kelola program, materi, tugas, jadwal, absensi, sertifikat, hingga tagihan—semua dalam satu platform yang cepat, modern, dan responsif.
        </p>

        <div class="flex flex-wrap gap-2">
          @if (Route::has('register'))
            <a href="{{ route('register') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-primary-600 hover:bg-primary-700 text-white font-semibold focus:outline-none focus:ring-2 focus:ring-info-400 transition hover:-translate-y-0.5">
              Daftar Sekarang
            </a>
          @endif
          @if (Route::has('login'))
            <a href="{{ route('login') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg glass bg-white/70 dark:bg-slate-900/60 hover:bg-white/90 dark:hover:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-info-400 transition hover:-translate-y-0.5">
              Masuk
            </a>
          @endif
          <a href="{{ $waBase }}?text={{ rawurlencode($qs['demo']) }}"
             class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gradient-ocean text-white font-semibold hover:translate-y-[-1px] transition focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-400">
            🌟 Jadwalkan Demo
          </a>
        </div>

        <div class="grid grid-cols-3 gap-3 text-center">
          <div class="glass rounded-xl p-3 bg-white/70 dark:bg-slate-900/50 transition hover:scale-105">
            <div class="text-lg font-bold text-neutral-900 dark:text-white">500+</div>
            <div class="text-[11px] uppercase tracking-wider text-neutral-500 dark:text-neutral-400">Siswa</div>
          </div>
          <div class="glass rounded-xl p-3 bg-white/70 dark:bg-slate-900/50 transition hover:scale-105">
            <div class="text-lg font-bold text-neutral-900 dark:text-white">120</div>
            <div class="text-[11px] uppercase tracking-wider text-neutral-500 dark:text-neutral-400">Kursus</div>
          </div>
          <div class="glass rounded-xl p-3 bg-white/70 dark:bg-slate-900/50 transition hover:scale-105">
            <div class="text-lg font-bold text-neutral-900 dark:text-white">98%</div>
            <div class="text-[11px] uppercase tracking-wider text-neutral-500 dark:text-neutral-400">Tuntas</div>
          </div>
        </div>
      </header>

      <aside class="md:justify-self-end w-full max-w-lg reveal-on-scroll" x-intersect.margin.100px="$el.classList.add('is-revealed')">
        <div class="rounded-2xl p-5 bg-white/85 dark:bg-slate-900/60 glass shadow-lg space-y-4">
          <div class="font-medium">Seberapa siap migrasi?</div>
          <div class="grid grid-cols-2 gap-3 text-sm">
            <label class="rounded-xl p-3 bg-gradient-ocean-soft-18 flex items-center gap-2 cursor-pointer transition hover:scale-[1.03]">
              <input type="checkbox" class="rounded border-neutral-300 dark:border-slate-700 dark:bg-slate-800" x-model="est.program">
              <span>Program/Kursus siap</span>
            </label>
            <label class="rounded-xl p-3 bg-gradient-brand-soft-18 flex items-center gap-2 cursor-pointer transition hover:scale-[1.03]">
              <input type="checkbox" class="rounded border-neutral-300 dark:border-slate-700 dark:bg-slate-800" x-model="est.materi">
              <span>Materi terkumpul</span>
            </label>
            <label class="rounded-xl p-3 bg-gradient-ocean-soft-18 flex items-center gap-2 cursor-pointer transition hover:scale-[1.03]">
              <input type="checkbox" class="rounded border-neutral-300 dark:border-slate-700 dark:bg-slate-800" x-model="est.tugas">
              <span>Tugas & rubrik</span>
            </label>
            <label class="rounded-xl p-3 bg-gradient-brand-soft-18 flex items-center gap-2 cursor-pointer transition hover:scale-[1.03]">
              <input type="checkbox" class="rounded border-neutral-300 dark:border-slate-700 dark:bg-slate-800" x-model="est.absen">
              <span>Absensi berjalan</span>
            </label>
          </div>
          @php $total = 4; @endphp
          <div class="rounded-xl p-4 surface-soft border border-white/60 dark:border-white/10">
            <div class="text-xs text-neutral-500 dark:text-neutral-400 mb-1">Skor kesiapan</div>
            <div class="w-full h-3 rounded-full bg-neutral-200/70 dark:bg-neutral-700/50 overflow-hidden">
              <div class="h-3 bg-gradient-ocean transition-all duration-500"
                   :style="`width: ${ ( (est.program?1:0) + (est.materi?1:0) + (est.tugas?1:0) + (est.absen?1:0) ) / {{ $total }} * 100 }%`"></div>
            </div>
            <div class="mt-1 text-xs"
                 x-text="`${ Math.round( ( (est.program?1:0) + (est.materi?1:0) + (est.tugas?1:0) + (est.absen?1:0) ) / {{ $total }} * 100 ) }% siap`"></div>
          </div>
          <a href="{{ $waBase }}?text={{ rawurlencode($qs['setup']) }}"
             class="inline-flex w-full justify-center items-center gap-2 px-4 py-2 rounded-lg bg-primary-600 hover:bg-primary-700 text-white font-semibold focus:outline-none focus:ring-2 focus:ring-info-400 transition hover:-translate-y-0.5">
            Konsultasi Migrasi via WhatsApp
          </a>
        </div>
      </aside>
    </div>
  </section>

  {{-- ===================== FITUR ===================== --}}
  <section id="fitur" class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-4">
      <article class="rounded-2xl p-6 bg-white/80 dark:bg-slate-900/60 glass transition hover:-translate-y-1 reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
        <h3 class="font-semibold text-neutral-900 dark:text-white">Auth & Role</h3>
        <p class="mt-1 text-sm text-neutral-700 dark:text-neutral-300">Login/registrasi aman; peran admin, owner, guru, siswa, orang tua.</p>
      </article>
      <article class="rounded-2xl p-6 bg-gradient-ocean-soft-18 transition hover:-translate-y-1 reveal-on-scroll" x-intersect.margin.-50px="$el.classList.add('is-revealed')">
        <h3 class="font-semibold">Program & Materi</h3>
        <p class="mt-1 text-sm text-neutral-800 dark:text-neutral-200">Susun kurikulum, unggah video/dokumen, atur akses.</p>
      </article>
      <article class="rounded-2xl p-6 bg-white/80 dark:bg-slate-900/60 glass transition hover:-translate-y-1 reveal-on-scroll" x-intersect.margin.-100px="$el.classList.add('is-revealed')">
        <h3 class="font-semibold text-neutral-900 dark:text-white">Tugas & Penilaian</h3>
        <p class="mt-1 text-sm text-neutral-700 dark:text-neutral-300">Otomatis untuk objektif; rubrik & komentar untuk esai.</p>
      </article>
      <article class="rounded-2xl p-6 bg-gradient-ocean-soft-18 transition hover:-translate-y-1 reveal-on-scroll" x-intersect.margin.-150px="$el.classList.add('is-revealed')">
        <h3 class="font-semibold">Jadwal, Absensi, Sertifikat, Tagihan</h3>
        <p class="mt-1 text-sm text-neutral-800 dark:text-neutral-200">Absensi real-time; sertifikat otomatis; tagihan transparan.</p>
      </article>
    </div>
  </section>

  {{-- ===================== PAKET ===================== --}}
  <section id="paket" class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
    <div class="rounded-3xl p-6 bg-white/70 dark:bg-slate-900/50 glass reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
      <h2 class="font-display text-2xl md:text-3xl font-bold text-center text-neutral-900 dark:text-white">Pilih Paket Sesuai Skala</h2>
      <p class="mt-2 text-center text-sm sm:text-base text-neutral-600 dark:text-neutral-300 max-w-2xl mx-auto">
        Nuansa biru konsisten seperti halaman registrasi — fleksibel untuk sekolah besar, lembaga menengah, hingga perorangan/les privat.
      </p>

      <div class="mt-5 flex justify-center">
        <div class="inline-flex rounded-full p-1 glass bg-white/80 dark:bg-slate-900/60">
          <button @click="pkg='A'" :class="pkg==='A' ? 'bg-gradient-ocean text-white' : 'text-neutral-700 dark:text-neutral-300'" class="px-3 py-1.5 rounded-full text-sm transition">Paket A</button>
          <button @click="pkg='B'" :class="pkg==='B' ? 'bg-primary-600 text-white' : 'text-neutral-700 dark:text-neutral-300'" class="px-3 py-1.5 rounded-full text-sm transition">Paket B</button>
          <button @click="pkg='C'" :class="pkg==='C' ? 'bg-gradient-ocean text-white' : 'text-neutral-700 dark:text-neutral-300'" class="px-3 py-1.5 rounded-full text-sm transition">Paket C</button>
          <button @click="pkg='D'" :class="pkg==='D' ? 'bg-primary-600 text-white' : 'text-neutral-700 dark:text-neutral-300'" class="px-3 py-1.5 rounded-full text-sm transition">Paket D</button>
        </div>
      </div>

      <div class="mt-6 grid gap-4 max-w-4xl mx-auto">
        {{-- Paket A --}}
        <div x-show="pkg==='A'" x-cloak class="rounded-2xl p-5 bg-white/90 dark:bg-slate-900/70 glass">
          <h3 class="font-semibold text-lg">Paket A — Sekolah Skala Besar</h3>
          <p class="mt-1 text-sm text-neutral-700 dark:text-neutral-300">
            Cocok untuk sekolah/organisasi dengan banyak unit & kontrol akses kompleks. Mendukung
            <b>multi-tenancy</b> untuk banyak <b>owner/tenant</b> dalam satu instalasi.
          </p>
          <div class="mt-3 text-xs sm:text-sm">
            <div class="mb-1 font-medium">Role:</div>
            <div class="flex flex-wrap gap-1.5">
              @foreach (['Admin','Owner','Teacher','Student','Parent'] as $r)
                <span class="px-2 py-1 rounded-full bg-gradient-ocean-soft-26">{{ $r }}</span>
              @endforeach
            </div>
          </div>
          <ul class="mt-3 text-sm text-neutral-700 dark:text-neutral-300 space-y-1">
            <li>• Multi-sekolah/tenant, data terisolasi.</li>
            <li>• Kontrol akses ketat, pelaporan lintas tenant.</li>
            <li>• Semua fitur LENBEE lengkap.</li>
          </ul>
          <div class="mt-4 flex flex-wrap gap-2">
            <a href="{{ $waBase }}?text={{ rawurlencode($qs['paketA']) }}" class="px-4 py-2 rounded-lg bg-gradient-ocean text-white text-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-400 transition hover:-translate-y-0.5">Diskusikan Paket A</a>
            @if (Route::has('register'))
              <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-primary-600 hover:bg-primary-700 text-white text-sm focus:outline-none focus:ring-2 focus:ring-info-400 transition hover:-translate-y-0.5">Daftar Sekarang</a>
            @endif
          </div>
        </div>

        {{-- Paket B --}}
        <div x-show="pkg==='B'" x-cloak class="rounded-2xl p-5 bg-white/90 dark:bg-slate-900/70 glass">
          <h3 class="font-semibold text-lg">Paket B — Lembaga Skala Menengah</h3>
          <p class="mt-1 text-sm text-neutral-700 dark:text-neutral-300">
            Ideal untuk kursus/lembaga pelatihan dengan beberapa program berjalan paralel. Fokus operasional harian.
          </p>
          <div class="mt-3 text-xs sm:text-sm">
            <div class="mb-1 font-medium">Role:</div>
            <div class="flex flex-wrap gap-1.5">
              @foreach (['Owner','Teacher','Student','Parent'] as $r)
                <span class="px-2 py-1 rounded-full bg-primary-50/70 dark:bg-slate-800/60">{{ $r }}</span>
              @endforeach
            </div>
          </div>
          <ul class="mt-3 text-sm text-neutral-700 dark:text-neutral-300 space-y-1">
            <li>• Manajemen program & kelas efektif.</li>
            <li>• Materi, tugas, penilaian, jadwal & absensi lengkap.</li>
            <li>• Tagihan/transaksi sederhana & transparan.</li>
          </ul>
          <div class="mt-4 flex flex-wrap gap-2">
            <a href="{{ $waBase }}?text={{ rawurlencode($qs['paketB']) }}" class="px-4 py-2 rounded-lg bg-primary-600 hover:bg-primary-700 text-white text-sm focus:outline-none focus:ring-2 focus:ring-info-400 transition hover:-translate-y-0.5">Diskusikan Paket B</a>
            @if (Route::has('register'))
              <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg glass bg-white/80 dark:bg-slate-900/60 text-sm focus:outline-none focus:ring-2 focus:ring-info-400 transition hover:-translate-y-0.5">Daftar Sekarang</a>
            @endif
          </div>
        </div>

        {{-- Paket C --}}
        <div x-show="pkg==='C'" x-cloak class="rounded-2xl p-5 bg-white/90 dark:bg-slate-900/70 glass">
          <h3 class="font-semibold text-lg">Paket C — Perorangan (Les Privat Independen)</h3>
          <p class="mt-1 text-sm text-neutral-700 dark:text-neutral-300">
            Ringkas & hemat untuk mentor independen yang butuh alur belajar rapi.
          </p>
          <div class="mt-3 text-xs sm:text-sm">
            <div class="mb-1 font-medium">Role:</div>
            <div class="flex flex-wrap gap-1.5">
              @foreach (['Teacher','Student','Parent'] as $r)
                <span class="px-2 py-1 rounded-full bg-gradient-ocean-soft-26">{{ $r }}</span>
              @endforeach
            </div>
          </div>
          <ul class="mt-3 text-sm text-neutral-700 dark:text-neutral-300 space-y-1">
            <li>• Atur materi & tugas untuk beberapa murid.</li>
            <li>• Penilaian & progres mudah dipantau.</li>
            <li>• Komunikasi orang tua terarah.</li>
          </ul>
          <div class="mt-4 flex flex-wrap gap-2">
            <a href="{{ $waBase }}?text={{ rawurlencode($qs['paketC']) }}" class="px-4 py-2 rounded-lg bg-gradient-ocean text-white text-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-400 transition hover:-translate-y-0.5">Diskusikan Paket C</a>
            @if (Route::has('register'))
              <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-primary-600 hover:bg-primary-700 text-white text-sm focus:outline-none focus:ring-2 focus:ring-info-400 transition hover:-translate-y-0.5">Daftar Sekarang</a>
            @endif
          </div>
        </div>

        {{-- Paket D --}}
        <div x-show="pkg==='D'" x-cloak class="rounded-2xl p-5 bg-white/90 dark:bg-slate-900/70 glass">
          <h3 class="font-semibold text-lg">Paket D — Perorangan (Basic)</h3>
          <p class="mt-1 text-sm text-neutral-700 dark:text-neutral-300">
            Paling sederhana: <b>Teacher</b> & <b>Student</b>. Fokus ke materi, tugas, dan progres—tanpa ribet.
          </p>
          <div class="mt-3 text-xs sm:text-sm">
            <div class="mb-1 font-medium">Role:</div>
            <div class="flex flex-wrap gap-1.5">
              @foreach (['Teacher','Student'] as $r)
                <span class="px-2 py-1 rounded-full bg-primary-50/70 dark:bg-slate-800/60">{{ $r }}</span>
              @endforeach
            </div>
          </div>
          <ul class="mt-3 text-sm text-neutral-700 dark:text-neutral-300 space-y-1">
            <li>• Mulai cepat untuk kelas kecil/pribadi.</li>
            <li>• Materi, tugas, penilaian dasar cukup.</li>
            <li>• Bisa upgrade kapan saja.</li>
          </ul>
          <div class="mt-4 flex flex-wrap gap-2">
            <a href="{{ $waBase }}?text={{ rawurlencode($qs['paketD']) }}" class="px-4 py-2 rounded-lg bg-primary-600 hover:bg-primary-700 text-white text-sm focus:outline-none focus:ring-2 focus:ring-info-400 transition hover:-translate-y-0.5">Diskusikan Paket D</a>
            @if (Route::has('register'))
              <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg glass bg-white/80 dark:bg-slate-900/60 text-sm focus:outline-none focus:ring-2 focus:ring-info-400 transition hover:-translate-y-0.5">Daftar Sekarang</a>
            @endif
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- ===================== ALUR IMPLEMENTASI ===================== --}}
  <section id="alur" class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
    <div class="rounded-3xl p-6 bg-white/70 dark:bg-slate-900/50 glass reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
      <h2 class="font-display text-2xl md:text-3xl font-bold text-center text-neutral-900 dark:text-white">Alur Implementasi</h2>
      <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl p-4 bg-white/85 dark:bg-slate-900/60 glass transition hover:-translate-y-1">
          <div class="text-sm font-medium">1) Kickoff & Setup Role</div>
          <p class="mt-1 text-sm text-neutral-700 dark:text-neutral-300">Definisikan admin/owner/teacher/student/parent sesuai paket.</p>
          <a href="{{ $waBase }}?text={{ rawurlencode($qs['demo']) }}"
             class="mt-3 inline-flex px-3 py-1.5 rounded-lg bg-primary-600 hover:bg-primary-700 text-white text-xs focus:outline-none focus:ring-2 focus:ring-info-400">Jadwalkan demo</a>
        </div>
        <div class="rounded-2xl p-4 bg-white/85 dark:bg-slate-900/60 glass transition hover:-translate-y-1">
          <div class="text-sm font-medium">2) Bangun Kurikulum</div>
          <p class="mt-1 text-sm text-neutral-700 dark:text-neutral-300">Buat program, unggah materi, susun tugas & rubrik.</p>
          <a href="{{ $waBase }}?text={{ rawurlencode($qs['fitur']) }}"
             class="mt-3 inline-flex px-3 py-1.5 rounded-lg surface-soft border border-white/60 dark:border-white/10 text-xs focus:outline-none focus:ring-2 focus:ring-info-400">Lihat fitur</a>
        </div>
        <div class="rounded-2xl p-4 bg-white/85 dark:bg-slate-900/60 glass transition hover:-translate-y-1">
          <div class="text-sm font-medium">3) Jalankan & Pantau</div>
          <p class="mt-1 text-sm text-neutral-700 dark:text-neutral-300">Absensi, penilaian, sertifikat; tagihan & laporan transparan.</p>
          <a href="{{ $waBase }}?text={{ rawurlencode($qs['harga']) }}"
             class="mt-3 inline-flex px-3 py-1.5 rounded-lg bg-gradient-ocean text-white text-xs focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-400">Minta harga</a>
        </div>
      </div>
    </div>
  </section>

  {{-- ===================== PERAN ===================== --}}
  <section id="role" class="max-w-7xl mx-auto px-4 sm:px-6 py-10 reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
    <h2 class="font-display text-2xl md:text-3xl font-bold text-center text-neutral-900 dark:text-white">Apa yang Anda Dapatkan?</h2>

    <div class="mt-4 flex justify-center">
      <div class="inline-flex rounded-full p-1 glass bg-white/80 dark:bg-slate-900/60">
        <button @click="role='admin'"   :class="role==='admin'   ? 'bg-primary-600 text-white' : 'text-neutral-700 dark:text-neutral-300'" class="px-3 py-1.5 rounded-full text-sm transition">Admin</button>
        <button @click="role='teacher'" :class="role==='teacher' ? 'bg-gradient-ocean text-white' : 'text-neutral-700 dark:text-neutral-300'" class="px-3 py-1.5 rounded-full text-sm transition">Guru</button>
        <button @click="role='student'" :class="role==='student' ? 'bg-primary-600 text-white' : 'text-neutral-700 dark:text-neutral-300'" class="px-3 py-1.5 rounded-full text-sm transition">Siswa</button>
        <button @click="role='parent'"  :class="role==='parent'  ? 'bg-gradient-ocean text-white' : 'text-neutral-700 dark:text-neutral-300'" class="px-3 py-1.5 rounded-full text-sm transition">Orang Tua</button>
      </div>
    </div>

    <div class="mt-4 grid gap-3 max-w-3xl mx-auto">
      <div x-show="role==='admin'" x-cloak class="rounded-xl p-4 bg-white/85 dark:bg-slate-900/60 glass text-sm">
        Kelola tenant/sekolah (Paket A), branding, peran & akses, tagihan/transaksi, laporan global.
      </div>
      <div x-show="role==='teacher'" x-cloak class="rounded-xl p-4 bg-gradient-ocean-soft-18 text-sm">
        Susun program, unggah materi, atur tugas & rubrik, nilai cepat, pantau progres & kehadiran.
      </div>
      <div x-show="role==='student'" x-cloak class="rounded-xl p-4 bg-white/85 dark:bg-slate-900/60 glass text-sm">
        Akses materi, kumpulkan tugas, cek nilai & sertifikat; jadwal jelas, notifikasi tenggat.
      </div>
      <div x-show="role==='parent'" x-cloak class="rounded-xl p-4 bg-gradient-ocean-soft-18 text-sm">
        Pantau progres & kehadiran anak, terima pengumuman penting, transparansi nilai.
      </div>
    </div>

    <div class="mt-5 text-center">
      <div class="flex flex-wrap justify-center gap-2">
        @if (Route::has('register'))
          <a href="{{ route('register') }}" class="inline-flex px-5 py-2.5 rounded-lg bg-primary-600 hover:bg-primary-700 text-white font-semibold focus:outline-none focus:ring-2 focus:ring-info-400 transition hover:-translate-y-0.5">Daftar Sekarang</a>
        @endif
        <a href="{{ $waBase }}?text={{ rawurlencode('Kami ingin tur sesuai peran (Admin/Guru/Siswa/Orang Tua).') }}"
           class="inline-flex px-5 py-2.5 rounded-lg glass bg-white/80 dark:bg-slate-900/60 focus:outline-none focus:ring-2 focus:ring-info-400 transition hover:-translate-y-0.5">Minta tur per peran</a>
      </div>
    </div>
  </section>

  {{-- ===================== CTA BESAR ===================== --}}
  <section class="max-w-7xl mx-auto px-4 sm:px-6 pb-12">
    <div class="rounded-3xl p-8 text-center bg-white/70 dark:bg-slate-900/50 glass reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
      <h2 class="font-display text-2xl md:text-3xl font-bold text-neutral-900 dark:text-white">Mulai hari ini, belajar jadi lebih terarah.</h2>
      <p class="mt-2 text-neutral-700 dark:text-neutral-300">Konsultasi cepat via WhatsApp atau daftar untuk mencoba langsung.</p>
      <div class="mt-5 flex items-center justify-center gap-2">
        <a href="{{ $waBase }}?text={{ rawurlencode($qs['demo']) }}"
           class="inline-flex px-5 py-2.5 rounded-lg bg-gradient-ocean text-white font-semibold transition hover:translate-y-[-1px] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-400">Konsultasi WhatsApp</a>
        @if (Route::has('register'))
          <a href="{{ route('register') }}"
             class="inline-flex px-5 py-2.5 rounded-lg bg-primary-600 hover:bg-primary-700 text-white font-semibold focus:outline-none focus:ring-2 focus:ring-info-400 transition hover:-translate-y-0.5">Daftar Sekarang</a>
        @endif
      </div>
    </div>
  </section>

  {{-- ===================== FAQ ===================== --}}
  <section id="faq" class="max-w-7xl mx-auto px-4 sm:px-6 pb-14">
    <h2 class="font-display text-2xl md:text-3xl font-bold text-center text-neutral-900 dark:text-white reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">Pertanyaan yang Sering Diajukan</h2>
    <div class="mt-6 space-y-3 reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
      <details class="rounded-xl p-4 bg-white/80 dark:bg-slate-900/60 glass transition hover:bg-white/90 dark:hover:bg-slate-900/80">
        <summary class="cursor-pointer font-medium">Apakah mendukung multi-tenancy?</summary>
        <p class="mt-2 text-sm text-neutral-700 dark:text-neutral-300">Ya—khusus Paket A. Setiap sekolah/organisasi punya ruang data terpisah dalam satu instalasi.</p>
      </details>
      <details class="rounded-xl p-4 bg-white/80 dark:bg-slate-900/60 glass transition hover:bg-white/90 dark:hover:bg-slate-900/80">
        <summary class="cursor-pointer font-medium">Perbedaan Paket C dan D?</summary>
        <p class="mt-2 text-sm text-neutral-700 dark:text-neutral-300">Paket C menyertakan peran orang tua (Teacher–Student–Parent). Paket D paling basic (Teacher–Student).</p>
      </details>
      <details class="rounded-xl p-4 bg-white/80 dark:bg-slate-900/60 glass transition hover:bg-white/90 dark:hover:bg-slate-900/80">
        <summary class="cursor-pointer font-medium">Bagaimana penilaian otomatis & manual?</summary>
        <p class="mt-2 text-sm text-neutral-700 dark:text-neutral-300">Soal objektif dinilai otomatis; esai menggunakan rubrik & komentar terstruktur. Rekap nilai dapat diunduh.</p>
      </details>
      <details class="rounded-xl p-4 bg-white/80 dark:bg-slate-900/60 glass transition hover:bg-white/90 dark:hover:bg-slate-900/80">
        <summary class="cursor-pointer font-medium">Apakah ada dukungan implementasi?</summary>
        <p class="mt-2 text-sm text-neutral-700 dark:text-neutral-300">Kami dampingi setup, migrasi data, dan pelatihan guru hingga lancar.</p>
      </details>
    </div>
    <div class="mt-5 text-center reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
      <a href="{{ $waBase }}?text={{ rawurlencode('Kami ingin konsultasi paket & implementasi LENBEE lebih lanjut.') }}"
         class="inline-flex px-5 py-2.5 rounded-lg bg-gradient-ocean text-white font-semibold focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-400 transition hover:-translate-y-0.5">Tanya tim kami</a>
    </div>
  </section>
</main>

{{-- ===================== FLOATING BUTTONS ===================== --}}
@php
  $waIconUrl = asset('storage/images/icon-whatsapp.webp');
  $waBase    = 'https://wa.me/62895383392364';
@endphp

<div x-data="{ waOpen: false }" class="fixed bottom-5 right-5 z-50 flex flex-col items-center gap-3">
  {{-- THEME TOGGLE --}}
  <button @click="theme.toggle()"
          class="p-2 w-12 h-12 flex items-center justify-center rounded-full bg-white/80 dark:bg-slate-800/80 backdrop-blur-sm border border-white/60 dark:border-white/10 text-neutral-800 dark:text-neutral-200 hover:bg-white/95 dark:hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 transition shadow-lg">
    <span class="sr-only">Toggle theme</span>
    <svg x-show="!theme.isDark" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
    </svg>
    <svg x-show="theme.isDark" x-cloak class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
    </svg>
  </button>

  {{-- WHATSAPP CONTAINER --}}
  <div class="relative">
    {{-- backdrop --}}
    <div x-show="waOpen" x-cloak x-transition.opacity
         class="fixed inset-0 bg-black/20 backdrop-blur-sm" @click="waOpen = false" aria-hidden="true"></div>

    {{-- panel --}}
    <div x-show="waOpen" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-4"
         class="absolute bottom-full mb-3 w-[320px] max-w-[92vw] rounded-2xl p-3 glass bg-white/95 dark:bg-slate-900/95 shadow-xl ring-1 ring-black/5 dark:ring-white/10 right-0">
      <div class="text-xs font-semibold mb-2 text-neutral-700 dark:text-neutral-300">Butuh bantuan cepat?</div>
      <div class="grid grid-cols-1 gap-2">
        <a class="px-3 py-2 rounded-lg text-sm bg-primary-600 text-white text-center hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-info-400"
           href="{{ $waBase }}">💬 Buka chat WhatsApp</a>
        <a class="px-3 py-2 rounded-lg text-sm bg-gradient-ocean-soft-26 hover:bg-gradient-ocean focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-400"
           href="{{ $waBase.'?text='.rawurlencode($qs['demo']) }}">
          🌟 Jadwalkan Demo
        </a>
        <a class="px-3 py-2 rounded-lg text-sm bg-primary-600/10 text-primary-700 dark:text-primary-300 hover:bg-primary-600/20 focus:outline-none focus:ring-2 focus:ring-info-400"
           href="{{ $waBase.'?text='.rawurlencode($qs['harga']) }}">
          💸 Minta Harga & Paket
        </a>
        <a class="px-3 py-2 rounded-lg text-sm bg-gradient-ocean-soft-26 hover:bg-gradient-ocean focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-400"
           href="{{ $waBase.'?text='.rawurlencode($qs['fitur']) }}">
          📋 Tanya Fitur Lengkap
        </a>
        <a class="px-3 py-2 rounded-lg text-sm glass bg-white/80 dark:bg-slate-900/60 hover:bg-white/90 dark:hover:bg-slate-800/80 focus:outline-none focus:ring-2 focus:ring-info-400"
           href="{{ $waBase.'?text='.rawurlencode('Kami ingin konsultasi paket & implementasi LENBEE lebih lanjut.') }}">
          🧭 Konsultasi Implementasi
        </a>
      </div>
    </div>

    {{-- FAB --}}
    <button type="button"
            @click="waOpen = !waOpen"
            :aria-expanded="waOpen.toString()"
            class="wa3d-imgbtn focus:outline-none"
            aria-label="Chat via WhatsApp">
      <img src="{{ $waIconUrl }}" alt="WhatsApp"
           class="wa3d-img" width="64" height="64" loading="lazy">
    </button>
  </div>
</div>

<style>
  .wa3d-imgbtn{
    --wa-size:64px; --wa-r:22px;
    width:var(--wa-size); height:var(--wa-size);
    border:0; padding:0; background:transparent;
    border-radius:var(--wa-r);
    display:grid; place-items:center;
    transition: transform .15s ease, box-shadow .15s ease;
  }
  .wa3d-imgbtn:hover{ transform:translateY(-2px); }
  .wa3d-imgbtn:active{ transform:translateY(0) scale(.98); }

  .wa3d-img{
    width:100%; height:100%;
    object-fit:contain; object-position:center center;
    border-radius:22px; display:block;
    image-rendering:auto;
  }
</style>

{{-- ===================== FOOTER ===================== --}}
<footer class="border-t border-white/60 dark:border-white/10 py-6">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 text-sm flex flex-col sm:flex-row items-center justify-between gap-2">
    <div class="text-neutral-600 dark:text-neutral-400">© {{ date('Y') }} {{ config('app.name','LENBEE') }} — Empowering modern education.</div>
    <div class="text-neutral-600 dark:text-neutral-400">Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})</div>
  </div>
</footer>

{{-- AlpineJS Intersect Plugin for scroll animations --}}
<script src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
</body>
</html>

