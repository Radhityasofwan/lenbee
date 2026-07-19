<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ config('app.name', 'LENBEE') }} - Solusi LMS E-Course & Lembaga Privat</title>
  
  <meta name="description" content="Platform LMS all-in-one untuk e-course, lembaga privat, dan tutor perorangan. Kelola materi, ujian, gamifikasi, tagihan, hingga sertifikat otomatis tanpa ribet.">

  {{-- Fonts: Poppins (body) + Plus Jakarta Sans (display) --}}
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|poppins:400,500,600&display=swap" rel="stylesheet" />

  {{-- Script untuk mencegah FOUC pada dark mode --}}
  <script>
    if (localStorage.darkMode === 'true' || (!('darkMode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
      document.documentElement.classList.add('dark');
    } else {
      document.documentElement.classList.remove('dark');
    }
  </script>

  <style>
    [x-cloak] { display: none !important; }
    body { font-family: "Poppins", sans-serif; }
    .font-display { font-family: "Plus Jakarta Sans", sans-serif; }

    /* ================= LIQUID GLASS EFFECT ================= */
    .liquid-glass {
      background: rgba(255, 255, 255, 0.4);
      backdrop-filter: blur(16px) saturate(180%);
      -webkit-backdrop-filter: blur(16px) saturate(180%);
      border: 1px solid rgba(255, 255, 255, 0.7);
      box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.05);
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .dark .liquid-glass {
      background: rgba(15, 23, 42, 0.5);
      border: 1px solid rgba(255, 255, 255, 0.08);
      box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
    }
    .liquid-glass-hover:hover {
      box-shadow: 0 15px 45px 0 rgba(31, 38, 135, 0.1);
      transform: translateY(-4px);
    }
    .dark .liquid-glass-hover:hover {
      box-shadow: 0 15px 45px 0 rgba(0, 0, 0, 0.5);
    }

    /* ================= COLORFUL BLOBS ANIMATION ================= */
    @keyframes blob {
      0% { transform: translate(0px, 0px) scale(1); }
      33% { transform: translate(30px, -50px) scale(1.1); }
      66% { transform: translate(-20px, 20px) scale(0.9); }
      100% { transform: translate(0px, 0px) scale(1); }
    }
    .animate-blob { animation: blob 10s infinite alternate cubic-bezier(0.4, 0, 0.2, 1); }
    .animation-delay-2000 { animation-delay: 2s; }
    .animation-delay-4000 { animation-delay: 4s; }

    /* ================= SCROLL REVEAL ================= */
    .reveal-on-scroll {
      opacity: 0;
      transform: translateY(30px) scale(0.95);
      transition: opacity 0.8s ease-out, transform 0.8s cubic-bezier(0.17, 0.67, 0.83, 0.67);
      will-change: opacity, transform;
    }
    .is-revealed {
      opacity: 1;
      transform: translateY(0) scale(1);
    }
    
    /* Custom Text Gradient */
    .text-gradient-vibrant {
      background: linear-gradient(135deg, #3b82f6 0%, #a855f7 50%, #ec4899 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
  </style>

  {{-- App assets --}}
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
  class="antialiased min-h-screen bg-slate-50 dark:bg-slate-950 text-neutral-800 dark:text-neutral-100 overflow-x-hidden selection:bg-fuchsia-500 selection:text-white"
  x-data="{
    menu: false,
    role:'teacher',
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

{{-- ===================== COLORFUL BACKGROUND BLOBS ===================== --}}
<div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
  <div class="absolute -top-20 -left-20 w-[60vw] max-w-[600px] h-[60vw] max-h-[600px] bg-blue-300/40 dark:bg-blue-900/30 rounded-full mix-blend-multiply dark:mix-blend-lighten filter blur-[100px] opacity-70 animate-blob"></div>
  <div class="absolute top-[10%] -right-20 w-[50vw] max-w-[500px] h-[50vw] max-h-[500px] bg-fuchsia-300/40 dark:bg-fuchsia-900/30 rounded-full mix-blend-multiply dark:mix-blend-lighten filter blur-[100px] opacity-70 animate-blob animation-delay-2000"></div>
  <div class="absolute -bottom-32 left-[10%] w-[70vw] max-w-[700px] h-[70vw] max-h-[700px] bg-emerald-300/30 dark:bg-emerald-900/20 rounded-full mix-blend-multiply dark:mix-blend-lighten filter blur-[120px] opacity-60 animate-blob animation-delay-4000"></div>
</div>

<a href="#main" class="sr-only focus:not-sr-only">Lewati ke konten utama</a>

@php
  $waBase = 'https://wa.me/62895383392364';
  $qs = [
    'demo'        => 'Halo tim LENBEE 👋, saya tertarik dengan LMS ini. Bisa jadwalkan DEMO aplikasi?',
    'harga'       => 'Halo, mohon info lebih lanjut terkait HARGA & dukungan teknis Lenbee.',
    'setup'       => 'Bagaimana proses SETUP awal & migrasi kelas saya ke Lenbee?',
    'paketA'      => 'Halo, saya tertarik berlangganan PAKET A (Sekolah / Yayasan Besar). Mohon panduannya.',
    'paketB'      => 'Halo, saya tertarik berlangganan PAKET B (Lembaga / Kursus). Mohon panduannya.',
    'paketC'      => 'Halo, saya tertarik berlangganan PAKET C (Privat / E-Course). Mohon panduannya.',
    'paketD'      => 'Halo, saya tertarik berlangganan PAKET D (Basic Individual). Mohon panduannya.',
  ];
@endphp

{{-- ===================== NAVBAR ===================== --}}
<header class="sticky top-4 z-40 max-w-7xl mx-auto px-4 sm:px-6">
  <div class="liquid-glass rounded-full px-6 h-16 flex items-center justify-between shadow-sm">
    <a href="{{ url('/') }}" class="inline-flex items-center gap-3 group">
      <span class="h-10 w-10 rounded-2xl bg-gradient-to-tr from-blue-600 to-fuchsia-600 text-white grid place-items-center shadow-lg group-hover:scale-105 transition-transform">
        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3 1 8l11 5 9-4.09V16h2V8L12 3Zm0 13L5 12v4l7 3 7-3v-4l-7 4Z"/></svg>
      </span>
      <span class="font-display text-xl font-extrabold tracking-tight text-neutral-900 dark:text-white">{{ config('app.name','LENBEE') }}</span>
    </a>

    <nav class="hidden md:flex items-center gap-8 font-medium">
      <a href="#keunggulan" class="text-sm text-neutral-600 dark:text-neutral-300 hover:text-fuchsia-500 transition-colors">Keunggulan</a>
      <a href="#alur"       class="text-sm text-neutral-600 dark:text-neutral-300 hover:text-fuchsia-500 transition-colors">Alur Kerja</a>
      <a href="#peran"      class="text-sm text-neutral-600 dark:text-neutral-300 hover:text-fuchsia-500 transition-colors">Akses Peran</a>
      <a href="#paket"      class="text-sm text-neutral-600 dark:text-neutral-300 hover:text-fuchsia-500 transition-colors">Harga</a>
    </nav>

    <div class="flex items-center gap-3">
      @if (Route::has('login'))
        @auth
          <a href="{{ url('/dashboard') }}" class="hidden sm:inline-flex px-5 py-2.5 rounded-full bg-white/50 dark:bg-slate-800/50 hover:bg-white dark:hover:bg-slate-800 text-sm font-semibold transition-colors shadow-sm">
            Ke Dashboard
          </a>
        @else
          <a href="{{ route('login') }}" class="hidden sm:inline-flex px-5 py-2.5 rounded-full hover:bg-black/5 dark:hover:bg-white/10 text-sm font-semibold transition-colors">
            Masuk
          </a>
          @if (Route::has('register'))
            <a href="{{ route('register') }}" class="hidden sm:inline-flex px-5 py-2.5 rounded-full bg-gradient-to-r from-blue-600 to-fuchsia-600 text-white text-sm font-bold shadow-lg hover:scale-105 transition-transform">
              Mulai Gratis
            </a>
          @endif
        @endauth
      @endif

      {{-- Mobile Menu Button --}}
      <button type="button" class="md:hidden p-2 rounded-full hover:bg-black/5 dark:hover:bg-white/10 focus:outline-none" @click="menu=!menu">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path x-show="!menu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
          <path x-show="menu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
    </div>
  </div>

  {{-- Mobile nav dropdown --}}
  <div x-show="menu" x-cloak x-collapse class="md:hidden mt-2">
    <div class="liquid-glass rounded-3xl p-4 space-y-2 flex flex-col shadow-lg">
      @foreach (['keunggulan'=>'Keunggulan','alur'=>'Alur Kerja','peran'=>'Akses Peran','paket'=>'Harga'] as $href => $lbl)
        <a href="#{{ $href }}" @click="menu=false" class="px-4 py-3 rounded-xl font-medium hover:bg-white/50 dark:hover:bg-slate-800/50">{{ $lbl }}</a>
      @endforeach
      <hr class="border-black/5 dark:border-white/10 my-2">
      @if (Route::has('login'))
        @auth
          <a href="{{ url('/dashboard') }}" class="px-4 py-3 rounded-xl font-medium bg-white/50 dark:bg-slate-800/50 text-center">Dashboard</a>
        @else
          <a href="{{ route('login') }}" class="px-4 py-3 rounded-xl font-medium text-center hover:bg-white/50 dark:hover:bg-slate-800/50">Masuk</a>
          @if (Route::has('register'))
            <a href="{{ route('register') }}" class="px-4 py-3 rounded-xl font-bold bg-gradient-to-r from-blue-600 to-fuchsia-600 text-white text-center shadow-md">Mulai Gratis</a>
          @endif
        @endauth
      @endif
    </div>
  </div>
</header>

<main id="main">
  {{-- ===================== HERO SECTION ===================== --}}
  <section class="max-w-7xl mx-auto px-4 sm:px-6 py-20 lg:py-32 grid lg:grid-cols-12 gap-12 items-center min-h-[90vh]">
    <header class="lg:col-span-7 space-y-8 reveal-on-scroll z-10" x-intersect="$el.classList.add('is-revealed')">
      <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full liquid-glass text-sm font-semibold shadow-sm">
        <span class="flex h-2.5 w-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
        Platform LMS #1 untuk E-Course & Lembaga Privat
      </div>
      
      <h1 class="font-display text-5xl lg:text-7xl font-extrabold tracking-tight leading-[1.15]">
        Fokus Mengajar,<br>
        <span class="text-gradient-vibrant">Biar Lenbee Urus Sisanya.</span>
      </h1>
      
      <p class="text-lg text-neutral-600 dark:text-neutral-300 max-w-xl leading-relaxed font-medium">
        Tinggalkan Google Drive & Grup WA yang berantakan. Bangun e-course profesional Anda dengan sistem kelas, ujian otomatis, gamifikasi, tagihan, hingga penerbitan sertifikat dalam satu tempat.
      </p>

      <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 pt-2">
        @if (Route::has('register'))
          <a href="{{ route('register') }}" class="w-full sm:w-auto text-center px-8 py-4 rounded-2xl bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 font-bold shadow-xl hover:scale-105 transition-transform duration-300 text-lg">
            Mulai Tanpa Ribet 🚀
          </a>
        @endif
        <a href="{{ $waBase }}?text={{ rawurlencode($qs['demo']) }}" class="w-full sm:w-auto text-center px-8 py-4 rounded-2xl liquid-glass liquid-glass-hover font-bold text-neutral-800 dark:text-white flex justify-center items-center gap-2 text-lg">
          Jadwalkan Demo 📅
        </a>
      </div>

      <div class="flex flex-wrap items-center gap-x-8 gap-y-4 pt-6 border-t border-black/5 dark:border-white/10">
        <div>
          <div class="text-3xl font-display font-extrabold text-neutral-900 dark:text-white">Tak Ada</div>
          <div class="text-sm font-medium text-neutral-500">Biaya Setup Server</div>
        </div>
        <div class="w-px h-10 bg-black/10 dark:bg-white/10 hidden sm:block"></div>
        <div>
          <div class="text-3xl font-display font-extrabold text-neutral-900 dark:text-white">1 Hari</div>
          <div class="text-sm font-medium text-neutral-500">LMS Siap Dipakai</div>
        </div>
      </div>
    </header>

    {{-- Hero Interactive Card --}}
    <aside class="lg:col-span-5 relative w-full max-w-md mx-auto reveal-on-scroll z-10" x-intersect.margin.100px="$el.classList.add('is-revealed')">
      <div class="liquid-glass rounded-[2.5rem] p-8 space-y-6 shadow-2xl relative overflow-hidden border border-white/50 dark:border-white/10">
        <!-- Shine effect -->
        <div class="absolute top-0 left-0 w-full h-32 bg-gradient-to-b from-white/40 to-transparent dark:from-white/5 pointer-events-none"></div>

        <div class="flex items-center justify-between relative z-10">
          <div>
            <h3 class="font-display font-bold text-xl">Cek Kesiapan Migrasi 🎯</h3>
            <p class="text-sm text-neutral-500">Centang apa yang sudah Anda miliki</p>
          </div>
        </div>

        <div class="grid grid-cols-1 gap-3 relative z-10">
          <label class="rounded-2xl p-4 bg-white/60 dark:bg-slate-800/60 flex items-center gap-3 cursor-pointer hover:bg-white dark:hover:bg-slate-800 transition-colors shadow-sm border border-black/5 dark:border-white/5">
            <input type="checkbox" class="w-5 h-5 rounded border-neutral-300 text-fuchsia-500 focus:ring-fuchsia-500" x-model="est.program">
            <span class="font-semibold text-sm">Nama Program & Kurikulum</span>
          </label>
          <label class="rounded-2xl p-4 bg-white/60 dark:bg-slate-800/60 flex items-center gap-3 cursor-pointer hover:bg-white dark:hover:bg-slate-800 transition-colors shadow-sm border border-black/5 dark:border-white/5">
            <input type="checkbox" class="w-5 h-5 rounded border-neutral-300 text-blue-500 focus:ring-blue-500" x-model="est.materi">
            <span class="font-semibold text-sm">Materi (PDF / Tautan Video)</span>
          </label>
          <label class="rounded-2xl p-4 bg-white/60 dark:bg-slate-800/60 flex items-center gap-3 cursor-pointer hover:bg-white dark:hover:bg-slate-800 transition-colors shadow-sm border border-black/5 dark:border-white/5">
            <input type="checkbox" class="w-5 h-5 rounded border-neutral-300 text-emerald-500 focus:ring-emerald-500" x-model="est.tugas">
            <span class="font-semibold text-sm">Bank Soal & Kuis Latihan</span>
          </label>
        </div>

        @php $total = 3; @endphp
        <div class="pt-4 relative z-10">
          <div class="flex justify-between text-sm font-bold mb-2">
            <span>Progress Kesiapan</span>
            <span x-text="`${ Math.round( ( (est.program?1:0) + (est.materi?1:0) + (est.tugas?1:0) ) / {{ $total }} * 100 ) }%`"></span>
          </div>
          <div class="w-full h-4 rounded-full bg-neutral-200 dark:bg-slate-700 overflow-hidden shadow-inner">
            <div class="h-full bg-gradient-to-r from-blue-500 via-fuchsia-500 to-pink-500 transition-all duration-700 ease-out"
                 :style="`width: ${ ( (est.program?1:0) + (est.materi?1:0) + (est.tugas?1:0) ) / {{ $total }} * 100 }%`"></div>
          </div>
          <p class="text-xs text-neutral-500 mt-3 text-center" x-show="!est.program || !est.materi || !est.tugas">Belum lengkap? Tenang, tim kami bisa bantu setup awal.</p>
          <p class="text-xs text-emerald-600 dark:text-emerald-400 font-bold mt-3 text-center" x-show="est.program && est.materi && est.tugas" x-cloak>Luar biasa! LMS Anda bisa rilis hari ini.</p>
        </div>
      </div>
    </aside>
  </section>

  {{-- ===================== KEUNGGULAN (USP) ===================== --}}
  <section id="keunggulan" class="py-24 relative z-10 bg-white/30 dark:bg-slate-900/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
      <div class="text-center max-w-3xl mx-auto mb-16 reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
        <h2 class="font-display text-3xl md:text-4xl font-extrabold">Mengapa Beralih ke Lenbee?</h2>
        <p class="mt-4 text-neutral-600 dark:text-neutral-300 text-lg">Platform yang dibuat khusus untuk menyelesaikan kerumitan administrasi pengajar, sehingga Anda bisa fokus pada kualitas materi dan murid Anda.</p>
      </div>

      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- USP 1 -->
        <div class="liquid-glass rounded-3xl p-8 liquid-glass-hover reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
          <div class="w-14 h-14 bg-blue-100 dark:bg-blue-900/50 text-blue-600 dark:text-blue-400 rounded-2xl flex items-center justify-center mb-6 shadow-sm">
            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
          </div>
          <h3 class="font-display font-bold text-xl mb-3">Manajemen Terpusat</h3>
          <p class="text-neutral-600 dark:text-neutral-400">Tidak ada lagi link Zoom dan materi PDF yang berceceran di grup chat. Semuanya tersusun rapi dalam struktur Program & Kelas yang elegan.</p>
        </div>

        <!-- USP 2 -->
        <div class="liquid-glass rounded-3xl p-8 liquid-glass-hover reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')" style="transition-delay: 100ms;">
          <div class="w-14 h-14 bg-fuchsia-100 dark:bg-fuchsia-900/50 text-fuchsia-600 dark:text-fuchsia-400 rounded-2xl flex items-center justify-center mb-6 shadow-sm">
            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" /></svg>
          </div>
          <h3 class="font-display font-bold text-xl mb-3">Gamifikasi & Misi</h3>
          <p class="text-neutral-600 dark:text-neutral-400">Tingkatkan motivasi siswa hingga 80% dengan sistem "Misi Belajar". Siswa dapat mengumpulkan lencana (badge) setiap menyelesaikan target.</p>
        </div>

        <!-- USP 3 -->
        <div class="liquid-glass rounded-3xl p-8 liquid-glass-hover reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')" style="transition-delay: 200ms;">
          <div class="w-14 h-14 bg-emerald-100 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400 rounded-2xl flex items-center justify-center mb-6 shadow-sm">
            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
          </div>
          <h3 class="font-display font-bold text-xl mb-3">Sertifikat Digital Otomatis</h3>
          <p class="text-neutral-600 dark:text-neutral-400">Tidak perlu desain manual. Begitu siswa lulus ujian dengan nilai minimum, sertifikat PDF ber-QR Code validasi publik langsung terbit otomatis.</p>
        </div>

        <!-- USP 4 -->
        <div class="liquid-glass rounded-3xl p-8 liquid-glass-hover reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
          <div class="w-14 h-14 bg-orange-100 dark:bg-orange-900/50 text-orange-600 dark:text-orange-400 rounded-2xl flex items-center justify-center mb-6 shadow-sm">
            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg>
          </div>
          <h3 class="font-display font-bold text-xl mb-3">Assignment Builder</h3>
          <p class="text-neutral-600 dark:text-neutral-400">Buat kuis pilihan ganda, benar-salah, mencocokkan, hingga esai dengan mudah. Sistem akan menghitung skor objektif secara otomatis.</p>
        </div>

        <!-- USP 5 -->
        <div class="liquid-glass rounded-3xl p-8 liquid-glass-hover reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')" style="transition-delay: 100ms;">
          <div class="w-14 h-14 bg-rose-100 dark:bg-rose-900/50 text-rose-600 dark:text-rose-400 rounded-2xl flex items-center justify-center mb-6 shadow-sm">
            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
          </div>
          <h3 class="font-display font-bold text-xl mb-3">Tagihan & Invoicing</h3>
          <p class="text-neutral-600 dark:text-neutral-400">Buat tagihan biaya kursus/SPP dengan rapi, pantau status pembayaran, dan kirim pengingat (reminder) via WhatsApp langsung dari sistem.</p>
        </div>

        <!-- USP 6 -->
        <div class="liquid-glass rounded-3xl p-8 liquid-glass-hover reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')" style="transition-delay: 200ms;">
          <div class="w-14 h-14 bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400 rounded-2xl flex items-center justify-center mb-6 shadow-sm">
            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
          </div>
          <h3 class="font-display font-bold text-xl mb-3">Multi-Tenant (Scale-Up)</h3>
          <p class="text-neutral-600 dark:text-neutral-400">Punya banyak cabang atau sekolah? Data sepenuhnya terisolasi antar cabang, namun tetap bisa dipantau dari satu Dasbor Super Admin.</p>
        </div>
      </div>
    </div>
  </section>

  {{-- ===================== ALUR KERJA (END-TO-END) ===================== --}}
  <section id="alur" class="py-24 relative z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
      <div class="text-center max-w-2xl mx-auto reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
        <h2 class="font-display text-3xl md:text-4xl font-extrabold">Satu Alur Bersih untuk Semua</h2>
        <p class="mt-4 text-neutral-600 dark:text-neutral-300">Dirancang dengan alur kerja <i>end-to-end</i> yang logis. Dari pendaftaran hingga kelulusan tanpa hambatan administratif.</p>
      </div>

      <div class="mt-16 grid sm:grid-cols-2 lg:grid-cols-5 gap-6">
        <!-- Step 1 -->
        <div class="liquid-glass rounded-3xl p-6 text-center reveal-on-scroll liquid-glass-hover" x-intersect="$el.classList.add('is-revealed')">
          <div class="w-16 h-16 mx-auto rounded-2xl bg-blue-100 dark:bg-blue-900/50 flex items-center justify-center text-3xl mb-4 shadow-sm">🏢</div>
          <h3 class="font-display font-bold text-lg">1. Setup Tenant</h3>
          <p class="mt-2 text-sm text-neutral-600 dark:text-neutral-400">Admin membuat ruang kerja, mendaftarkan guru, siswa, dan mengatur tagihan.</p>
        </div>
        <!-- Step 2 -->
        <div class="liquid-glass rounded-3xl p-6 text-center reveal-on-scroll liquid-glass-hover" x-intersect="$el.classList.add('is-revealed')" style="transition-delay: 100ms;">
          <div class="w-16 h-16 mx-auto rounded-2xl bg-fuchsia-100 dark:bg-fuchsia-900/50 flex items-center justify-center text-3xl mb-4 shadow-sm">📚</div>
          <h3 class="font-display font-bold text-lg">2. Kurikulum</h3>
          <p class="mt-2 text-sm text-neutral-600 dark:text-neutral-400">Guru membuat kursus, mengunggah video/PDF, dan menyusun kuis interaktif.</p>
        </div>
        <!-- Step 3 -->
        <div class="liquid-glass rounded-3xl p-6 text-center reveal-on-scroll liquid-glass-hover" x-intersect="$el.classList.add('is-revealed')" style="transition-delay: 200ms;">
          <div class="w-16 h-16 mx-auto rounded-2xl bg-emerald-100 dark:bg-emerald-900/50 flex items-center justify-center text-3xl mb-4 shadow-sm">✍️</div>
          <h3 class="font-display font-bold text-lg">3. Proses Belajar</h3>
          <p class="mt-2 text-sm text-neutral-600 dark:text-neutral-400">Siswa belajar secara terarah, mengejar lencana misi, dan mengikuti ujian.</p>
        </div>
        <!-- Step 4 -->
        <div class="liquid-glass rounded-3xl p-6 text-center reveal-on-scroll liquid-glass-hover" x-intersect="$el.classList.add('is-revealed')" style="transition-delay: 300ms;">
          <div class="w-16 h-16 mx-auto rounded-2xl bg-orange-100 dark:bg-orange-900/50 flex items-center justify-center text-3xl mb-4 shadow-sm">👨‍👩‍👧</div>
          <h3 class="font-display font-bold text-lg">4. Pantau Ortu</h3>
          <p class="mt-2 text-sm text-neutral-600 dark:text-neutral-400">Orang tua mengecek perkembangan anak, nilai ujian, & membayar invoice.</p>
        </div>
        <!-- Step 5 -->
        <div class="liquid-glass rounded-3xl p-6 text-center reveal-on-scroll liquid-glass-hover" x-intersect="$el.classList.add('is-revealed')" style="transition-delay: 400ms;">
          <div class="w-16 h-16 mx-auto rounded-2xl bg-yellow-100 dark:bg-yellow-900/50 flex items-center justify-center text-3xl mb-4 shadow-sm">🎓</div>
          <h3 class="font-display font-bold text-lg">5. Sertifikasi</h3>
          <p class="mt-2 text-sm text-neutral-600 dark:text-neutral-400">Sertifikat kelulusan digital langsung terbit otomatis dan sah divalidasi.</p>
        </div>
      </div>
    </div>
  </section>

  {{-- ===================== AKSES PERAN ===================== --}}
  <section id="peran" class="py-24 relative z-10 bg-white/30 dark:bg-slate-900/30 border-y border-black/5 dark:border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
        <div class="max-w-2xl">
          <h2 class="font-display text-3xl md:text-4xl font-extrabold">UI Khusus untuk Setiap Peran</h2>
          <p class="mt-4 text-neutral-600 dark:text-neutral-300">Setiap pengguna mendapatkan dasbor yang rapi dan bebas distraksi, disesuaikan secara presisi agar mereka bisa fokus pada tugas utamanya.</p>
        </div>
        
        <!-- Tab Controls -->
        <div class="inline-flex p-1.5 liquid-glass rounded-2xl flex-wrap">
          <button @click="role='admin'"   :class="role==='admin'   ? 'bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 shadow-md' : 'hover:bg-black/5 dark:hover:bg-white/10'" class="px-5 py-2 rounded-xl font-semibold transition-all duration-300">Pemilik/Admin</button>
          <button @click="role='teacher'" :class="role==='teacher' ? 'bg-blue-500 text-white shadow-md' : 'hover:bg-black/5 dark:hover:bg-white/10'" class="px-5 py-2 rounded-xl font-semibold transition-all duration-300">Pengajar</button>
          <button @click="role='student'" :class="role==='student' ? 'bg-emerald-500 text-white shadow-md' : 'hover:bg-black/5 dark:hover:bg-white/10'" class="px-5 py-2 rounded-xl font-semibold transition-all duration-300">Peserta</button>
          <button @click="role='parent'"  :class="role==='parent'  ? 'bg-orange-500 text-white shadow-md' : 'hover:bg-black/5 dark:hover:bg-white/10'" class="px-5 py-2 rounded-xl font-semibold transition-all duration-300">Orang Tua</button>
        </div>
      </div>

      <!-- Tab Contents -->
      <div class="mt-12">
        <div x-show="role==='admin'" x-cloak x-transition.opacity.duration.400ms class="liquid-glass rounded-[2.5rem] p-8 md:p-12 border-t-4 border-neutral-900 dark:border-white shadow-xl">
          <div class="flex items-center gap-4 mb-6">
            <span class="text-5xl">👑</span>
            <h3 class="font-display text-2xl md:text-3xl font-bold">Kontrol Penuh Operasional</h3>
          </div>
          <p class="text-lg text-neutral-600 dark:text-neutral-300 mb-8 max-w-4xl">Pegang kendali atas pendaftaran, pembayaran tagihan (invoice), pengaturan multi-cabang (tenant), hingga audit aktivitas log. Memiliki hak impersonasi untuk melihat masalah dari sisi pengguna lain.</p>
          <div class="flex flex-wrap gap-3">
            <span class="px-4 py-2 bg-black/5 dark:bg-white/10 rounded-full text-sm font-medium">Manajemen Pengguna</span>
            <span class="px-4 py-2 bg-black/5 dark:bg-white/10 rounded-full text-sm font-medium">Laporan Keuangan</span>
            <span class="px-4 py-2 bg-black/5 dark:bg-white/10 rounded-full text-sm font-medium">Multi-Tenancy</span>
          </div>
        </div>

        <div x-show="role==='teacher'" x-cloak x-transition.opacity.duration.400ms class="liquid-glass rounded-[2.5rem] p-8 md:p-12 border-t-4 border-blue-500 shadow-xl">
          <div class="flex items-center gap-4 mb-6">
            <span class="text-5xl">👩‍🏫</span>
            <h3 class="font-display text-2xl md:text-3xl font-bold">Studio Kurikulum Kreatif</h3>
          </div>
          <p class="text-lg text-neutral-600 dark:text-neutral-300 mb-8 max-w-4xl">Tidak perlu repot urus teknis. Guru dapat fokus membuat kelas, merakit soal interaktif, mengunggah video, mencatat kehadiran, dan memberikan nilai (baik otomatis maupun manual via rubrik).</p>
          <div class="flex flex-wrap gap-3">
            <span class="px-4 py-2 bg-blue-500/10 text-blue-700 dark:text-blue-300 rounded-full text-sm font-medium">Assignment Builder</span>
            <span class="px-4 py-2 bg-blue-500/10 text-blue-700 dark:text-blue-300 rounded-full text-sm font-medium">Manajemen Absensi</span>
            <span class="px-4 py-2 bg-blue-500/10 text-blue-700 dark:text-blue-300 rounded-full text-sm font-medium">Atur Misi & Sertifikat</span>
          </div>
        </div>

        <div x-show="role==='student'" x-cloak x-transition.opacity.duration.400ms class="liquid-glass rounded-[2.5rem] p-8 md:p-12 border-t-4 border-emerald-500 shadow-xl">
          <div class="flex items-center gap-4 mb-6">
            <span class="text-5xl">🎒</span>
            <h3 class="font-display text-2xl md:text-3xl font-bold">Ruang Belajar Menyenangkan</h3>
          </div>
          <p class="text-lg text-neutral-600 dark:text-neutral-300 mb-8 max-w-4xl">Siswa dimanjakan dengan UI yang bersih, indikator progres yang jelas, sistem pengumpulan tugas tepat waktu, dan lencana pencapaian misi yang memicu rasa ingin belajar.</p>
          <div class="flex flex-wrap gap-3">
            <span class="px-4 py-2 bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 rounded-full text-sm font-medium">Akses Materi 24/7</span>
            <span class="px-4 py-2 bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 rounded-full text-sm font-medium">Gamifikasi Lencana</span>
            <span class="px-4 py-2 bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 rounded-full text-sm font-medium">Sertifikat Digital</span>
          </div>
        </div>

        <div x-show="role==='parent'" x-cloak x-transition.opacity.duration.400ms class="liquid-glass rounded-[2.5rem] p-8 md:p-12 border-t-4 border-orange-500 shadow-xl">
          <div class="flex items-center gap-4 mb-6">
            <span class="text-5xl">☕</span>
            <h3 class="font-display text-2xl md:text-3xl font-bold">Visibilitas Maksimal Orang Tua</h3>
          </div>
          <p class="text-lg text-neutral-600 dark:text-neutral-300 mb-8 max-w-4xl">Membantu lembaga privat memenangkan hati orang tua. Mereka dapat login ke dasbor khusus untuk memantau absensi anak, nilai ujian, progres kelulusan, hingga riwayat tagihan.</p>
          <div class="flex flex-wrap gap-3">
            <span class="px-4 py-2 bg-orange-500/10 text-orange-700 dark:text-orange-300 rounded-full text-sm font-medium">Pantau Nilai & Absen</span>
            <span class="px-4 py-2 bg-orange-500/10 text-orange-700 dark:text-orange-300 rounded-full text-sm font-medium">Cek Tagihan (Invoice)</span>
            <span class="px-4 py-2 bg-orange-500/10 text-orange-700 dark:text-orange-300 rounded-full text-sm font-medium">Komunikasi Transparan</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- ===================== PAKET HARGA (Sinkron dgn Register) ===================== --}}
  <section id="paket" class="py-24 relative z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
      <div class="text-center max-w-2xl mx-auto mb-16 reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
        <h2 class="font-display text-3xl md:text-4xl font-extrabold">Investasi Skalabel & Fleksibel</h2>
        <p class="mt-4 text-neutral-600 dark:text-neutral-300 text-lg">Berhenti berlangganan Zoom, Google Drive berbayar, dan plugin LMS yang ribet. Pilih paket hemat, mulai dari <span class="text-fuchsia-500 font-bold">Rp 35rb/bulan</span>.</p>
      </div>

      @php
        $pricing = [
          'D' => [
            'name' => 'Paket D', 'desc' => 'Basic Individual', 
            'm12'=>250000, 
            'badge' => 'DISKON 60%', 'popular'=>false, 'color' => 'blue',
            'features' => ['1 Akun Teacher', 'Akun Student Tak Terbatas', 'Materi & Tugas Dasar', 'Penilaian Otomatis']
          ],
          'C' => [
            'name' => 'Paket C', 'desc' => 'Perorangan / Les Privat', 
            'm12'=>350000, 
            'badge' => 'PILIHAN FAVORIT', 'popular'=>true, 'color' => 'fuchsia',
            'features' => ['Semua fitur Paket D', 'Tambahan Akun Parent (Ortu)', 'Sertifikat Kelulusan Otomatis', 'Gamifikasi (Misi Belajar)']
          ],
          'B' => [
            'name' => 'Paket B', 'desc' => 'Lembaga / Kursus', 
            'm12'=>699000, 
            'badge' => 'DISKON 77%', 'popular'=>false, 'color' => 'blue',
            'features' => ['Semua fitur Paket C', 'Akun Owner / Admin', 'Multi Guru / Instruktur', 'Sistem Tagihan & Invoice']
          ],
          'A' => [
            'name' => 'Paket A', 'desc' => 'Sekolah / Yayasan Besar', 
            'm12'=>1199999, 
            'badge' => 'TERLENGKAP', 'popular'=>false, 'color' => 'emerald',
            'features' => ['Semua fitur Paket B', 'Multi-Tenant (Banyak Cabang)', 'Dashboard Super Admin', 'Laporan Lintas Cabang']
          ],
        ];
      @endphp

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch">
        @foreach($pricing as $key => $p)
          <div class="relative flex flex-col rounded-[2rem] bg-white/70 dark:bg-slate-900/60 backdrop-blur-xl transition-all duration-300
                       {{ $p['popular']
                           ? 'border-2 border-fuchsia-400 dark:border-fuchsia-500 shadow-[0_0_40px_-10px_rgba(217,70,239,0.3)] scale-[1.03] z-10'
                           : 'border border-neutral-200 dark:border-slate-800 shadow-lg hover:shadow-xl hover:-translate-y-1' }} reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">

            {{-- Top Ribbon --}}
            <div class="absolute -top-4 left-1/2 -translate-x-1/2 px-6 py-1 {{ $p['popular'] ? 'bg-gradient-to-r from-fuchsia-500 to-pink-500' : 'bg-neutral-800 dark:bg-slate-700' }} text-white text-xs font-bold tracking-widest rounded-full shadow-md whitespace-nowrap">
              {{ $p['badge'] }}
            </div>

            <div class="p-8 flex-1 flex flex-col">
              <h3 class="font-display text-2xl font-bold text-center">{{ $p['name'] }}</h3>
              <p class="text-sm text-neutral-500 text-center mb-6">{{ $p['desc'] }}</p>

              <div class="text-center mb-6 pb-6 border-b border-black/5 dark:border-white/10">
                <div class="text-3xl font-extrabold text-neutral-900 dark:text-white">
                  Rp {{ number_format(round($p['m12']/12),0,',','.') }}<span class="text-sm font-medium text-neutral-500">/bln</span>
                </div>
                <div class="text-xs text-neutral-500 mt-1">Ditagih tahunan (Rp {{ number_format($p['m12'],0,',','.') }})</div>
              </div>

              <ul class="space-y-4 mb-8 flex-1 text-sm font-medium text-neutral-700 dark:text-neutral-300">
                @foreach($p['features'] as $feature)
                  <li class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-{{ $p['color'] }}-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                    <span>{{ $feature }}</span>
                  </li>
                @endforeach
              </ul>

              @if (Route::has('register'))
                <a href="{{ route('register', ['package' => $key, 'duration' => 'm12']) }}"
                   class="w-full block py-3 rounded-xl font-bold text-center transition-all
                          {{ $p['popular'] ? 'bg-gradient-to-r from-fuchsia-500 to-pink-500 text-white shadow-lg hover:shadow-fuchsia-500/25' : 'bg-neutral-100 dark:bg-slate-800 hover:bg-neutral-200 dark:hover:bg-slate-700 text-neutral-900 dark:text-white' }}">
                  Pilih Paket {{ $key }}
                </a>
              @endif
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ===================== FAQ ===================== --}}
  <section id="faq" class="py-24 relative z-10 bg-white/30 dark:bg-slate-900/30 border-t border-black/5 dark:border-white/5">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">
      <h2 class="font-display text-3xl md:text-4xl font-extrabold text-center mb-12 reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">Pertanyaan Populer</h2>
      
      <div class="space-y-4 reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
        <details class="group liquid-glass rounded-2xl [&_summary::-webkit-details-marker]:hidden">
          <summary class="flex cursor-pointer items-center justify-between gap-1.5 p-6 font-semibold text-lg">
            Berapa lama proses implementasi (setup) awal?
            <span class="shrink-0 transition duration-300 group-open:-rotate-180">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
            </span>
          </summary>
          <div class="px-6 pb-6 text-neutral-600 dark:text-neutral-300">
            Hanya butuh 1 hari kerja setelah pembayaran dikonfirmasi! Platform LMS tipe SaaS berbasis *cloud* kami menghilangkan kebutuhan instalasi manual di server Anda. Begitu akun diserahkan, Anda bisa langsung membuat kelas dan mengundang siswa.
          </div>
        </details>

        <details class="group liquid-glass rounded-2xl [&_summary::-webkit-details-marker]:hidden">
          <summary class="flex cursor-pointer items-center justify-between gap-1.5 p-6 font-semibold text-lg">
            Apakah sertifikat yang diterbitkan bisa diverifikasi keasliannya?
            <span class="shrink-0 transition duration-300 group-open:-rotate-180">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
            </span>
          </summary>
          <div class="px-6 pb-6 text-neutral-600 dark:text-neutral-300">
            Ya. Setiap sertifikat digital yang diterbitkan sistem (setelah siswa lulus) akan memiliki **QR Code dan URL validasi unik**. Pihak universitas atau perusahaan dapat memindai QR tersebut untuk melihat halaman verifikasi resmi bahwa siswa tersebut benar-benar lulus dari e-course Anda.
          </div>
        </details>

        <details class="group liquid-glass rounded-2xl [&_summary::-webkit-details-marker]:hidden">
          <summary class="flex cursor-pointer items-center justify-between gap-1.5 p-6 font-semibold text-lg">
            Apakah data saya aman dan tidak tercampur dengan pengguna lain?
            <span class="shrink-0 transition duration-300 group-open:-rotate-180">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
            </span>
          </summary>
          <div class="px-6 pb-6 text-neutral-600 dark:text-neutral-300">
            Sangat aman! Lenbee dibangun di atas arsitektur **Multi-Tenant (Paket A & B)**. Artinya, basis data, file materi, dan data siswa organisasi Anda akan diisolasi 100% dan tidak akan pernah bersinggungan dengan pengguna Lenbee lainnya.
          </div>
        </details>
      </div>
    </div>
  </section>

  {{-- ===================== CTA BESAR ===================== --}}
  <section class="max-w-7xl mx-auto px-4 sm:px-6 pb-24 relative z-10 mt-12">
    <div class="rounded-[3rem] p-12 md:p-20 text-center bg-gradient-to-tr from-blue-600 via-fuchsia-600 to-pink-600 text-white shadow-2xl reveal-on-scroll overflow-hidden relative" x-intersect="$el.classList.add('is-revealed')">
      <!-- Decor -->
      <div class="absolute top-0 right-0 w-64 h-64 bg-white/20 blur-3xl rounded-full pointer-events-none"></div>
      <div class="absolute bottom-0 left-0 w-64 h-64 bg-black/20 blur-3xl rounded-full pointer-events-none"></div>

      <h2 class="font-display text-4xl md:text-5xl font-extrabold relative z-10">Tingkatkan Valuasi E-Course Anda</h2>
      <p class="mt-6 text-lg md:text-xl text-white/90 max-w-2xl mx-auto relative z-10">Berikan pengalaman belajar eksklusif, profesional, dan menyenangkan bagi murid-murid Anda. Migrasi sekarang, kami bantu prosesnya sampai tuntas.</p>
      
      <div class="mt-10 flex flex-col sm:flex-row justify-center gap-4 relative z-10">
        @if (Route::has('register'))
          <a href="{{ route('register') }}" class="px-8 py-4 rounded-2xl bg-white text-fuchsia-600 font-bold hover:scale-105 shadow-xl transition-transform text-lg">
            Daftar Sekarang 🚀
          </a>
        @endif
        <a href="{{ $waBase }}?text={{ rawurlencode($qs['demo']) }}" class="px-8 py-4 rounded-2xl bg-black/20 backdrop-blur-md text-white font-bold hover:bg-black/30 border border-white/30 transition-colors text-lg flex justify-center items-center gap-2">
          Konsultasi WhatsApp
        </a>
      </div>
    </div>
  </section>
</main>

{{-- ===================== FLOATING BUTTONS (Theme & WA) ===================== --}}
@php
  $waIconUrl = asset('storage/images/icon-whatsapp.webp');
  $waBase    = 'https://wa.me/62895383392364';
@endphp

<div x-data="{ waOpen: false }" class="fixed bottom-6 right-6 z-50 flex flex-col items-center gap-4">
  {{-- THEME TOGGLE --}}
  <button @click="theme.toggle()"
          class="p-3 rounded-2xl liquid-glass liquid-glass-hover hover:scale-110 transition-transform">
    <span class="sr-only">Toggle theme</span>
    <svg x-show="!theme.isDark" class="w-6 h-6 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
    <svg x-show="theme.isDark" x-cloak class="w-6 h-6 text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg>
  </button>

  {{-- WHATSAPP CONTAINER --}}
  <div class="relative">
    <div x-show="waOpen" x-cloak x-transition.opacity class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" @click="waOpen = false"></div>

    <div x-show="waOpen" x-cloak 
         x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-8 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100" 
         x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 scale-100" x-transition:leave-end="opacity-0 translate-y-8 scale-95"
         class="absolute bottom-full mb-4 w-[320px] max-w-[85vw] rounded-3xl p-2 liquid-glass right-0 origin-bottom-right shadow-2xl">
      <div class="p-4 bg-white dark:bg-slate-900 rounded-2xl shadow-inner border border-black/5 dark:border-white/5">
        <div class="text-sm font-bold mb-3 flex items-center gap-2">
          <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Tim Sales & Support
        </div>
        <div class="grid grid-cols-1 gap-2">
          <a class="px-4 py-3 rounded-xl text-sm font-medium bg-emerald-500 text-white hover:bg-emerald-600 transition-colors flex items-center gap-2" href="{{ $waBase }}">💬 Chat Langsung</a>
          <a class="px-4 py-3 rounded-xl text-sm font-medium bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors flex items-center gap-2" href="{{ $waBase.'?text='.rawurlencode($qs['demo']) }}">🌟 Jadwalkan Demo Aplikasi</a>
          <a class="px-4 py-3 rounded-xl text-sm font-medium bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors flex items-center gap-2" href="{{ $waBase.'?text='.rawurlencode($qs['harga']) }}">💸 Tanya Detail Paket Harga</a>
        </div>
      </div>
    </div>

    <button type="button" @click="waOpen = !waOpen" class="w-16 h-16 rounded-full bg-emerald-500 shadow-xl flex items-center justify-center hover:scale-110 transition-transform focus:outline-none ring-4 ring-emerald-500/30">
      <!-- Default WhatsApp SVG Icon -->
      <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.347-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.876 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
    </button>
  </div>
</div>

{{-- ===================== FOOTER ===================== --}}
<footer class="border-t border-black/5 dark:border-white/10 py-8 relative z-10 bg-white/30 dark:bg-slate-900/30 backdrop-blur-sm">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col md:flex-row items-center justify-between gap-4">
    <div class="text-neutral-500 text-sm">
      <span class="font-bold text-neutral-800 dark:text-neutral-200">{{ config('app.name','LENBEE') }}</span> © {{ date('Y') }}. Dibangun untuk pendidikan modern.
    </div>
    <div class="text-neutral-400 text-xs">
      Ditenagai oleh Laravel v{{ Illuminate\Foundation\Application::VERSION }}
    </div>
  </div>
</footer>

{{-- AlpineJS Intersect Plugin for scroll animations --}}
<script src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
```eof