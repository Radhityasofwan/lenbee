<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lenbee - Les Privat Modern & Platform LMS</title>
  <meta name="description" content="Belajar Lebih Personal, Fleksibel, dan Terarah bersama Lenbee. Layanan les privat online & offline Jabodetabek, serta penyedia LMS modern.">

  {{-- Fonts: Poppins (body) + Plus Jakarta Sans (display) --}}
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|poppins:400,500,600,700&display=swap" rel="stylesheet" />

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

    /* ================= HONEYCOMB / BEE ELEMENT ================= */
    .hexagon {
      clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);
    }

    /* ================= LIQUID GLASS EFFECT ================= */
    .liquid-glass {
      background: rgba(255, 255, 255, 0.45);
      backdrop-filter: blur(16px) saturate(180%);
      -webkit-backdrop-filter: blur(16px) saturate(180%);
      border: 1px solid rgba(255, 255, 255, 0.8);
      box-shadow: 0 8px 32px 0 rgba(245, 158, 11, 0.05); /* Amber shadow */
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .dark .liquid-glass {
      background: rgba(15, 23, 42, 0.5);
      border: 1px solid rgba(255, 255, 255, 0.08);
      box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
    }
    .liquid-glass-hover:hover {
      box-shadow: 0 15px 45px 0 rgba(245, 158, 11, 0.15);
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
    
    /* Text Gradient */
    .text-gradient-vibrant {
      background: linear-gradient(135deg, #f59e0b 0%, #f43f5e 50%, #3b82f6 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .text-gradient-amber {
      background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
  </style>

  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
  class="antialiased min-h-screen bg-slate-50 dark:bg-slate-950 text-neutral-800 dark:text-neutral-100 overflow-x-hidden selection:bg-amber-500 selection:text-white"
  x-data="{
    menu: false,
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
  <!-- Amber/Yellow Blob (Honey/Bee Theme) -->
  <div class="absolute -top-20 -left-20 w-[60vw] max-w-[600px] h-[60vw] max-h-[600px] bg-amber-300/40 dark:bg-amber-900/20 rounded-full mix-blend-multiply dark:mix-blend-lighten filter blur-[100px] opacity-70 animate-blob"></div>
  <!-- Sky Blue Blob -->
  <div class="absolute top-[20%] -right-20 w-[50vw] max-w-[500px] h-[50vw] max-h-[500px] bg-sky-300/40 dark:bg-sky-900/20 rounded-full mix-blend-multiply dark:mix-blend-lighten filter blur-[100px] opacity-70 animate-blob animation-delay-2000"></div>
  <!-- Rose/Pink Blob -->
  <div class="absolute -bottom-32 left-[15%] w-[70vw] max-w-[700px] h-[70vw] max-h-[700px] bg-rose-300/30 dark:bg-rose-900/20 rounded-full mix-blend-multiply dark:mix-blend-lighten filter blur-[120px] opacity-60 animate-blob animation-delay-4000"></div>
</div>

<a href="#main" class="sr-only focus:not-sr-only">Lewati ke konten utama</a>

@php
  $waBase = 'https://wa.me/62895383392364';
  $qs = [
    'konsultasi'  => 'Halo Lenbee, saya ingin KONSULTASI GRATIS tentang les privat untuk anak saya.',
    'cariguru'    => 'Halo, saya sedang MENCARI GURU les privat. Bisa dibantu infonya?',
    'lms_demo'    => 'Halo tim Lenbee, saya pengajar/lembaga, tertarik jadwalkan DEMO aplikasi LMS.',
    'lms_harga'   => 'Halo, mohon info HARGA & Paket LMS Lenbee untuk lembaga saya.',
  ];
@endphp

{{-- ===================== NAVBAR ===================== --}}
<header class="fixed top-4 w-full z-50 px-4 sm:px-6 transition-all duration-300">
  <div class="max-w-7xl mx-auto liquid-glass rounded-full px-4 sm:px-6 h-16 flex items-center justify-between shadow-sm border border-white/50">
    <a href="#home" class="inline-flex items-center gap-3 group">
      {{-- Honeycomb Logo --}}
      <span class="hexagon h-10 w-10 bg-gradient-to-tr from-amber-400 to-orange-500 text-white grid place-items-center shadow-lg group-hover:rotate-12 transition-transform">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
      </span>
      <span class="font-display text-xl font-extrabold tracking-tight text-neutral-900 dark:text-white">Lenbee</span>
    </a>

    <nav class="hidden lg:flex items-center gap-6 font-medium">
      <a href="#tentang" class="text-sm text-neutral-700 dark:text-neutral-300 hover:text-amber-500 transition-colors">Tentang</a>
      <a href="#program" class="text-sm text-neutral-700 dark:text-neutral-300 hover:text-amber-500 transition-colors">Program</a>
      <a href="#metode"  class="text-sm text-neutral-700 dark:text-neutral-300 hover:text-amber-500 transition-colors">Metode</a>
      <a href="#guru"    class="text-sm text-neutral-700 dark:text-neutral-300 hover:text-amber-500 transition-colors">Guru</a>
      <a href="#lms"     class="text-sm font-bold text-sky-600 dark:text-sky-400 hover:text-sky-500 transition-colors">LMS Platform</a>
    </nav>

    <div class="flex items-center gap-2 sm:gap-3">
      @if (Route::has('login'))
        @auth
          <a href="{{ url('/dashboard') }}" class="hidden sm:inline-flex px-5 py-2 rounded-full bg-white/60 dark:bg-slate-800/60 hover:bg-white text-sm font-semibold transition-colors shadow-sm">Dashboard</a>
        @else
          <a href="{{ route('login') }}" class="hidden sm:inline-flex px-4 py-2 rounded-full hover:bg-black/5 text-sm font-semibold transition-colors">Masuk</a>
        @endauth
      @endif
      <a href="#daftar" class="hidden sm:inline-flex px-5 py-2 rounded-full bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 text-sm font-bold shadow-lg hover:scale-105 transition-transform">
        Daftar Sekarang
      </a>

      {{-- Mobile Menu Button --}}
      <button type="button" class="lg:hidden p-2 rounded-full hover:bg-black/5 dark:hover:bg-white/10 focus:outline-none" @click="menu=!menu">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path x-show="!menu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
          <path x-show="menu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
    </div>
  </div>

  {{-- Mobile nav dropdown --}}
  <div x-show="menu" x-cloak x-collapse class="lg:hidden mt-2 max-w-7xl mx-auto">
    <div class="liquid-glass rounded-3xl p-4 space-y-1 flex flex-col shadow-lg">
      @foreach (['home'=>'Beranda', 'tentang'=>'Tentang Lenbee', 'program'=>'Program Belajar', 'metode'=>'Metode', 'guru'=>'Tutor/Guru', 'daftar'=>'Cara Daftar', 'lms'=>'Platform LMS (B2B)'] as $href => $lbl)
        <a href="#{{ $href }}" @click="menu=false" class="px-4 py-3 rounded-xl font-medium hover:bg-white/50 dark:hover:bg-slate-800/50">{{ $lbl }}</a>
      @endforeach
      <hr class="border-black/5 dark:border-white/10 my-2">
      @auth
        <a href="{{ url('/dashboard') }}" class="px-4 py-3 rounded-xl font-bold bg-white text-center">Dashboard Aplikasi</a>
      @else
        <a href="{{ route('login') }}" class="px-4 py-3 rounded-xl font-medium text-center bg-white/50">Login Aplikasi LMS</a>
      @endauth
    </div>
  </div>
</header>

<main id="main">

  {{-- ===================== 1. HERO SECTION ===================== --}}
  <section id="home" class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 px-4 sm:px-6 max-w-7xl mx-auto flex flex-col lg:flex-row items-center gap-12 min-h-[90vh]">
    <div class="flex-1 space-y-8 reveal-on-scroll z-10" x-intersect="$el.classList.add('is-revealed')">
      <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full liquid-glass text-sm font-semibold shadow-sm border border-amber-200 dark:border-amber-900 text-amber-700 dark:text-amber-400">
        <span class="flex h-2.5 w-2.5 rounded-full bg-amber-500 animate-pulse"></span>
        Les Privat Modern & Terpercaya
      </div>
      
      <h1 class="font-display text-5xl lg:text-7xl font-extrabold tracking-tight leading-[1.15]">
        Belajar Lebih <span class="text-gradient-amber">Personal</span>, Fleksibel & Terarah.
      </h1>
      
      <p class="text-lg text-neutral-600 dark:text-neutral-300 max-w-xl leading-relaxed font-medium">
        Layanan les privat online dan offline (visit ke rumah) untuk anak pra-sekolah hingga SMP, dengan guru profesional sesuai bidang dan karakter anak.
      </p>

      <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 pt-2">
        <a href="{{ $waBase }}?text={{ rawurlencode($qs['konsultasi']) }}" target="_blank" class="w-full sm:w-auto text-center px-8 py-4 rounded-full bg-amber-500 text-white font-bold shadow-[0_8px_30px_rgba(245,158,11,0.3)] hover:scale-105 hover:bg-amber-600 transition-all duration-300 text-lg flex items-center justify-center gap-2">
          💬 Konsultasi Gratis
        </a>
        <a href="#program" class="w-full sm:w-auto text-center px-8 py-4 rounded-full liquid-glass liquid-glass-hover font-bold text-neutral-800 dark:text-white flex justify-center items-center gap-2 text-lg">
          📚 Lihat Program
        </a>
      </div>

      <div class="flex flex-wrap items-center gap-3 pt-6">
        <span class="px-3 py-1 bg-white/60 dark:bg-slate-800/60 rounded-lg text-xs font-semibold shadow-sm">📍 Area Jabodetabek</span>
        <span class="px-3 py-1 bg-white/60 dark:bg-slate-800/60 rounded-lg text-xs font-semibold shadow-sm">💻 Online & Offline</span>
        <span class="px-3 py-1 bg-white/60 dark:bg-slate-800/60 rounded-lg text-xs font-semibold shadow-sm">👨‍🏫 Guru Profesional</span>
        <span class="px-3 py-1 bg-white/60 dark:bg-slate-800/60 rounded-lg text-xs font-semibold shadow-sm">📖 Calistung & Agama</span>
      </div>
    </div>

    <div class="flex-1 relative w-full max-w-lg mx-auto reveal-on-scroll z-10" x-intersect.margin.100px="$el.classList.add('is-revealed')">
      <!-- Decorative Images/Shapes -->
      <div class="relative w-full aspect-square">
        <div class="absolute inset-0 hexagon bg-gradient-to-tr from-amber-200 to-amber-500 opacity-20 transform rotate-6 scale-105"></div>
        <div class="absolute inset-0 hexagon overflow-hidden border-8 border-white/50 dark:border-slate-800/50 shadow-2xl">
          <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="" class="w-full h-full object-cover">
        </div>
        <!-- Floating Badges -->
        <div class="absolute -left-6 top-1/4 liquid-glass px-4 py-3 rounded-2xl flex items-center gap-3 shadow-xl animate-[bounce_4s_infinite]">
          <span class="text-3xl">⭐</span>
          <div><div class="font-bold text-sm">Rating 4.9/5</div><div class="text-xs text-neutral-500">Dari Orang Tua</div></div>
        </div>
        <div class="absolute -right-6 bottom-1/4 liquid-glass px-4 py-3 rounded-2xl flex items-center gap-3 shadow-xl animate-[bounce_5s_infinite_reverse]">
          <span class="text-3xl">📱</span>
          <div><div class="font-bold text-sm">LMS Digital</div><div class="text-xs text-neutral-500">Pantau progres</div></div>
        </div>
      </div>
    </div>
  </section>

  {{-- ===================== 2. TENTANG LENBEE ===================== --}}
  <section id="tentang" class="py-24 relative z-10 bg-white/40 dark:bg-slate-900/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
      <div class="text-center max-w-3xl mx-auto mb-16 reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
        <h2 class="font-display text-3xl md:text-4xl font-extrabold">Tentang <span class="text-amber-500">Lenbee</span></h2>
        <p class="mt-4 text-neutral-600 dark:text-neutral-300 text-lg">Hadir sebagai lembaga private modern yang menggabungkan pendekatan personal yang manusiawi, teknologi digital, dan kualitas pengajar profesional.</p>
      </div>

      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @php
          $values = [
            ['icon'=>'🎯', 'title'=>'Personal & Sesuai Kebutuhan', 'desc'=>'Pola belajar disesuaikan dengan gaya belajar dan kecepatan tangkap setiap anak.'],
            ['icon'=>'🧩', 'title'=>'Guru Mencocokkan Karakter', 'desc'=>'Kami mencarikan guru yang tidak hanya pintar, tapi juga cocok dengan karakter murid.'],
            ['icon'=>'🏡', 'title'=>'Belajar Fleksibel', 'desc'=>'Pilih metode senyaman Anda: Guru datang ke rumah (visit) atau via online (video call).'],
            ['icon'=>'📈', 'title'=>'Monitoring Digital', 'desc'=>'Progres belajar, nilai tugas, dan absensi terekap rapi dalam aplikasi LMS Lenbee.'],
            ['icon'=>'🕌', 'title'=>'Ramah Anak & Islami', 'desc'=>'Pendekatan yang membangun adab baik, terstruktur, dan lingkungan belajar yang positif.'],
          ];
        @endphp
        @foreach($values as $v)
          <div class="liquid-glass rounded-[2rem] p-8 liquid-glass-hover reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
            <div class="hexagon w-16 h-16 bg-amber-100 dark:bg-amber-900/50 flex items-center justify-center text-3xl mb-6 shadow-sm">{{ $v['icon'] }}</div>
            <h3 class="font-display font-bold text-xl mb-3">{{ $v['title'] }}</h3>
            <p class="text-neutral-600 dark:text-neutral-400 text-sm leading-relaxed">{{ $v['desc'] }}</p>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ===================== 3. PROGRAM & JENJANG KELAS ===================== --}}
  <section id="program" class="py-24 relative z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
      
      <!-- Jenjang Kelas Badges -->
      <div class="text-center mb-16 reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
        <h2 class="font-display text-3xl md:text-4xl font-extrabold mb-6">Target Jenjang Kelas</h2>
        <div class="flex flex-wrap justify-center gap-3">
          <span class="px-5 py-2.5 bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-300 rounded-full font-bold shadow-sm">Pra-Sekolah</span>
          <span class="px-5 py-2.5 bg-orange-100 text-orange-700 dark:bg-orange-900/40 dark:text-orange-300 rounded-full font-bold shadow-sm">Taman Kanak-Kanak (TK)</span>
          <span class="px-5 py-2.5 bg-sky-100 text-sky-700 dark:bg-sky-900/40 dark:text-sky-300 rounded-full font-bold shadow-sm">SD Kelas 1 - 6</span>
          <span class="px-5 py-2.5 bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300 rounded-full font-bold shadow-sm">SMP Kelas 7 - 9</span>
        </div>
        <p class="mt-4 text-sm text-neutral-500">Menerima murid Laki-laki & Perempuan.</p>
      </div>

      <!-- Program Kategori -->
      <h2 class="font-display text-3xl md:text-4xl font-extrabold text-center mb-10 reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">Pilihan Program Belajar</h2>
      
      <div class="grid md:grid-cols-3 gap-8">
        <!-- Calistung -->
        <div class="liquid-glass rounded-[2rem] p-8 reveal-on-scroll border-t-4 border-rose-500" x-intersect="$el.classList.add('is-revealed')">
          <div class="text-4xl mb-4">🖍️</div>
          <h3 class="font-display font-bold text-2xl mb-4">Calistung</h3>
          <p class="text-sm text-neutral-600 dark:text-neutral-400 mb-6">Pondasi penting untuk anak usia dini dengan metode fun learning.</p>
          <ul class="space-y-3 font-medium text-sm">
            <li class="flex items-center gap-2"><span class="text-rose-500">✔️</span> Membaca lancar</li>
            <li class="flex items-center gap-2"><span class="text-rose-500">✔️</span> Menulis rapi & benar</li>
            <li class="flex items-center gap-2"><span class="text-rose-500">✔️</span> Berhitung dasar</li>
            <li class="flex items-center gap-2"><span class="text-rose-500">✔️</span> Persiapan masuk SD</li>
          </ul>
        </div>

        <!-- Pelajaran Umum -->
        <div class="liquid-glass rounded-[2rem] p-8 reveal-on-scroll border-t-4 border-sky-500" x-intersect="$el.classList.add('is-revealed')" style="transition-delay: 100ms;">
          <div class="text-4xl mb-4">🔬</div>
          <h3 class="font-display font-bold text-2xl mb-4">Pelajaran Umum</h3>
          <p class="text-sm text-neutral-600 dark:text-neutral-400 mb-6">Mendampingi anak memahami materi sekolah dan tugas harian.</p>
          <ul class="space-y-3 font-medium text-sm">
            <li class="flex items-center gap-2"><span class="text-sky-500">✔️</span> Matematika & Logika</li>
            <li class="flex items-center gap-2"><span class="text-sky-500">✔️</span> Bahasa Inggris / Indonesia</li>
            <li class="flex items-center gap-2"><span class="text-sky-500">✔️</span> IPA & IPS Terpadu</li>
            <li class="flex items-center gap-2"><span class="text-sky-500">✔️</span> Mapel sekolah lainnya</li>
          </ul>
        </div>

        <!-- Agama Islam -->
        <div class="liquid-glass rounded-[2rem] p-8 reveal-on-scroll border-t-4 border-emerald-500" x-intersect="$el.classList.add('is-revealed')" style="transition-delay: 200ms;">
          <div class="text-4xl mb-4">📖</div>
          <h3 class="font-display font-bold text-2xl mb-4">Agama Islam</h3>
          <p class="text-sm text-neutral-600 dark:text-neutral-400 mb-6">Menanamkan nilai-nilai Islami dan kemampuan membaca Al-Qur'an.</p>
          <ul class="space-y-3 font-medium text-sm">
            <li class="flex items-center gap-2"><span class="text-emerald-500">✔️</span> Tahsin / Baca Al-Qur'an</li>
            <li class="flex items-center gap-2"><span class="text-emerald-500">✔️</span> Hafalan Doa & Hadits</li>
            <li class="flex items-center gap-2"><span class="text-emerald-500">✔️</span> Fiqh Dasar & Aqidah</li>
            <li class="flex items-center gap-2"><span class="text-emerald-500">✔️</span> Adab Islami harian</li>
          </ul>
        </div>
      </div>

    </div>
  </section>

  {{-- ===================== 4. METODE BELAJAR ===================== --}}
  <section id="metode" class="py-24 relative z-10 bg-white/40 dark:bg-slate-900/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
      <div class="text-center max-w-2xl mx-auto mb-16 reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
        <h2 class="font-display text-3xl md:text-4xl font-extrabold">Metode Pembelajaran</h2>
        <p class="mt-4 text-neutral-600 dark:text-neutral-300">Pilih kenyamanan belajar yang paling sesuai dengan ritme keluarga Anda.</p>
      </div>

      <div class="grid md:grid-cols-2 gap-8 max-w-5xl mx-auto">
        <!-- Online -->
        <div class="liquid-glass rounded-[2.5rem] p-10 flex flex-col items-center text-center reveal-on-scroll liquid-glass-hover" x-intersect="$el.classList.add('is-revealed')">
          <div class="w-32 h-32 mb-6 hexagon overflow-hidden bg-sky-100 flex items-center justify-center p-4">
            <img src="https://cdn-icons-png.flaticon.com/512/3655/3655169.png" alt="" class="w-full h-full object-contain">
          </div>
          <h3 class="font-display text-2xl font-bold mb-3">Tatap Muka Online</h3>
          <p class="text-neutral-600 dark:text-neutral-400 mb-6">Belajar fleksibel dari mana saja melalui Video Call interaktif (Zoom/Google Meet). Materi, tugas, dan ujian diakses langsung melalui sistem LMS Digital Lenbee.</p>
          <span class="mt-auto px-4 py-1.5 bg-sky-100 text-sky-700 dark:bg-sky-900/40 rounded-full text-xs font-bold uppercase tracking-wider">Seluruh Indonesia</span>
        </div>

        <!-- Offline -->
        <div class="liquid-glass rounded-[2.5rem] p-10 flex flex-col items-center text-center reveal-on-scroll liquid-glass-hover border-2 border-amber-400/50" x-intersect="$el.classList.add('is-revealed')">
          <div class="w-32 h-32 mb-6 hexagon overflow-hidden bg-amber-100 flex items-center justify-center p-4">
             <img src="https://cdn-icons-png.flaticon.com/512/3063/3063162.png" alt="" class="w-full h-full object-contain">
          </div>
          <h3 class="font-display text-2xl font-bold mb-3">Visit ke Rumah (Offline)</h3>
          <p class="text-neutral-600 dark:text-neutral-400 mb-6">Guru datang langsung ke rumah murid untuk pendampingan yang lebih intensif, fokus, dan personal touch. Aman, ramah, dan termonitor.</p>
          <div class="mt-auto flex flex-wrap justify-center gap-2">
            <span class="px-3 py-1 bg-amber-100 text-amber-700 dark:bg-amber-900/40 rounded-md text-[10px] font-bold uppercase tracking-wider">Jakarta</span>
            <span class="px-3 py-1 bg-amber-100 text-amber-700 dark:bg-amber-900/40 rounded-md text-[10px] font-bold uppercase tracking-wider">Bogor</span>
            <span class="px-3 py-1 bg-amber-100 text-amber-700 dark:bg-amber-900/40 rounded-md text-[10px] font-bold uppercase tracking-wider">Depok</span>
            <span class="px-3 py-1 bg-amber-100 text-amber-700 dark:bg-amber-900/40 rounded-md text-[10px] font-bold uppercase tracking-wider">Tangerang</span>
            <span class="px-3 py-1 bg-amber-100 text-amber-700 dark:bg-amber-900/40 rounded-md text-[10px] font-bold uppercase tracking-wider">Bekasi</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- ===================== 5. GURU / TUTOR ===================== --}}
  <section id="guru" class="py-24 relative z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 grid lg:grid-cols-2 gap-12 items-center">
      <div class="reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
        <h2 class="font-display text-3xl md:text-4xl font-extrabold mb-6">Tutor Pilihan Terbaik untuk Anak Anda</h2>
        <p class="text-lg text-neutral-600 dark:text-neutral-300 mb-8">Lenbee menyediakan pengajar yang telah melewati seleksi ketat. Kami memastikan guru tidak hanya menguasai materi, tapi juga punya empati tinggi.</p>
        
        <ul class="space-y-5">
          <li class="flex items-start gap-4">
            <div class="flex-shrink-0 w-10 h-10 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center text-xl">🎓</div>
            <div>
              <h4 class="font-bold text-lg">Profesional & Berpengalaman</h4>
              <p class="text-sm text-neutral-500 mt-1">Menguasai bidang pelajaran yang diajarkan dan metode penyampaian yang efektif.</p>
            </div>
          </li>
          <li class="flex items-start gap-4">
            <div class="flex-shrink-0 w-10 h-10 rounded-full bg-sky-100 text-sky-600 flex items-center justify-center text-xl">🤝</div>
            <div>
              <h4 class="font-bold text-lg">Sabar & Komunikatif</h4>
              <p class="text-sm text-neutral-500 mt-1">Memahami psikologi anak sehingga proses belajar tidak menjadi beban tekanan.</p>
            </div>
          </li>
          <li class="flex items-start gap-4">
            <div class="flex-shrink-0 w-10 h-10 rounded-full bg-fuchsia-100 text-fuchsia-600 flex items-center justify-center text-xl">🧩</div>
            <div>
              <h4 class="font-bold text-lg">Metode Sesuai Karakter</h4>
              <p class="text-sm text-neutral-500 mt-1">Fleksibel mengubah gaya mengajar sesuai dengan kecepatan dan minat belajar siswa.</p>
            </div>
          </li>
        </ul>

        <a href="{{ $waBase }}?text={{ rawurlencode($qs['cariguru']) }}" target="_blank" class="mt-10 inline-flex px-8 py-3.5 rounded-full bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 font-bold shadow-lg hover:scale-105 transition-transform text-center">
          Pesan Jadwal Guru Sekarang
        </a>
      </div>

      <div class="relative reveal-on-scroll" x-intersect.margin.100px="$el.classList.add('is-revealed')">
        <div class="absolute inset-0 bg-gradient-to-tr from-amber-400 to-rose-400 rounded-[3rem] transform rotate-3 scale-105 opacity-50 blur-lg"></div>
        <div class="liquid-glass rounded-[3rem] p-2 relative overflow-hidden shadow-2xl">
           <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="" class="rounded-[2.5rem] w-full h-auto object-cover aspect-[4/3]">
        </div>
      </div>
    </div>
  </section>

  {{-- ===================== 6. CARA DAFTAR ===================== --}}
  <section id="daftar" class="py-24 relative z-10 bg-white/40 dark:bg-slate-900/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
      <h2 class="font-display text-3xl md:text-4xl font-extrabold text-center mb-16 reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">Alur Pendaftaran Simpel</h2>

      <div class="relative max-w-4xl mx-auto">
        <!-- Line background (Desktop) -->
        <div class="hidden md:block absolute top-1/2 left-0 w-full h-1 bg-amber-200 dark:bg-amber-900/50 -translate-y-1/2 z-0"></div>

        <div class="grid grid-cols-1 md:grid-cols-5 gap-6 md:gap-4 relative z-10">
          
          <div class="flex flex-col items-center text-center reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
            <div class="w-14 h-14 rounded-full bg-white dark:bg-slate-800 shadow-xl border-4 border-amber-400 flex items-center justify-center font-bold text-xl mb-4 relative z-10">1</div>
            <h4 class="font-bold text-sm mb-2">Konsultasi</h4>
            <p class="text-xs text-neutral-500">Ceritakan kendala & kebutuhan belajar anak.</p>
          </div>

          <div class="flex flex-col items-center text-center reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')" style="transition-delay: 100ms;">
            <div class="w-14 h-14 rounded-full bg-white dark:bg-slate-800 shadow-xl border-4 border-amber-400 flex items-center justify-center font-bold text-xl mb-4 relative z-10">2</div>
            <h4 class="font-bold text-sm mb-2">Pilih Program</h4>
            <p class="text-xs text-neutral-500">Tentukan program & durasi les (online/visit).</p>
          </div>

          <div class="flex flex-col items-center text-center reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')" style="transition-delay: 200ms;">
            <div class="w-14 h-14 rounded-full bg-white dark:bg-slate-800 shadow-xl border-4 border-amber-400 flex items-center justify-center font-bold text-xl mb-4 relative z-10">3</div>
            <h4 class="font-bold text-sm mb-2">Pencocokan Guru</h4>
            <p class="text-xs text-neutral-500">Lenbee siapkan CV tutor terbaik untuk Anda.</p>
          </div>

          <div class="flex flex-col items-center text-center reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')" style="transition-delay: 300ms;">
            <div class="w-14 h-14 rounded-full bg-white dark:bg-slate-800 shadow-xl border-4 border-amber-400 flex items-center justify-center font-bold text-xl mb-4 relative z-10">4</div>
            <h4 class="font-bold text-sm mb-2">Penjadwalan</h4>
            <p class="text-xs text-neutral-500">Pilih hari & jam belajar yang disepakati.</p>
          </div>

          <div class="flex flex-col items-center text-center reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')" style="transition-delay: 400ms;">
            <div class="w-14 h-14 rounded-full bg-amber-500 text-white shadow-xl border-4 border-amber-200 flex items-center justify-center font-bold text-xl mb-4 relative z-10">5</div>
            <h4 class="font-bold text-sm mb-2">Mulai Belajar</h4>
            <p class="text-xs text-neutral-500">Proses belajar dimulai, pantau nilai via aplikasi.</p>
          </div>

        </div>
      </div>

      <div class="text-center mt-16">
        <a href="{{ $waBase }}?text={{ rawurlencode($qs['konsultasi']) }}" target="_blank" class="inline-flex px-10 py-4 rounded-full bg-amber-500 text-white font-bold text-lg shadow-xl hover:bg-amber-600 transition-all hover:-translate-y-1">
          Daftar Les Sekarang
        </a>
      </div>
    </div>
  </section>

  {{-- ===================== 7. LMS PLATFORM (B2B / EDUCATOR) ===================== --}}
  <section id="lms" class="py-24 relative z-10 overflow-hidden">
    <!-- Diagonal background cut -->
    <div class="absolute inset-0 bg-gradient-to-br from-sky-900 to-indigo-950 transform -skew-y-3 scale-110 z-0"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 relative z-10 text-white">
      <div class="text-center max-w-3xl mx-auto mb-16 reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-sky-500/20 text-sky-300 text-xs font-bold tracking-widest border border-sky-400/30 uppercase mb-6">
          Khusus Edukator & Lembaga
        </div>
        <h2 class="font-display text-3xl md:text-5xl font-extrabold mb-6">Butuh Sistem LMS Seperti Ini?</h2>
        <p class="text-lg text-sky-100/80">Lenbee juga menyewakan platform Learning Management System (LMS) modern ini bagi Anda guru privat independen, mentor, e-course, maupun yayasan sekolah besar.</p>
      </div>

      @php
        $pricing = [
          'D' => [
            'name' => 'Paket D', 'desc' => 'Basic Individual', 
            'm12'=>250000, 
            'badge' => 'DISKON 60%', 'popular'=>false, 'color' => 'sky',
            'features' => ['1 Akun Guru', 'Siswa Tak Terbatas', 'Materi & Tugas', 'Penilaian Auto']
          ],
          'C' => [
            'name' => 'Paket C', 'desc' => 'Privat / E-Course', 
            'm12'=>350000, 
            'badge' => 'TERPOPULER', 'popular'=>true, 'color' => 'amber',
            'features' => ['Semua fitur Basic', 'Akun Parent (Ortu)', 'Sertifikat Digital', 'Misi Gamifikasi']
          ],
          'B' => [
            'name' => 'Paket B', 'desc' => 'Lembaga / Kursus', 
            'm12'=>699000, 
            'badge' => 'DISKON 77%', 'popular'=>false, 'color' => 'sky',
            'features' => ['Semua fitur Privat', 'Akun Owner/Admin', 'Multi Instruktur', 'Invoice & Tagihan']
          ],
          'A' => [
            'name' => 'Paket A', 'desc' => 'Sekolah Skala Besar', 
            'm12'=>1199999, 
            'badge' => 'TERLENGKAP', 'popular'=>false, 'color' => 'fuchsia',
            'features' => ['Semua fitur Lembaga', 'Multi-Tenant (Cabang)', 'Super Admin Panel', 'Audit & Laporan']
          ],
        ];
      @endphp

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch">
        @foreach($pricing as $key => $p)
          <div class="relative flex flex-col rounded-[2rem] bg-white/10 backdrop-blur-xl transition-all duration-300 border border-white/10
                       {{ $p['popular'] ? 'ring-2 ring-amber-400 shadow-[0_0_30px_rgba(251,191,36,0.3)] scale-[1.03] z-10' : 'hover:bg-white/15 hover:-translate-y-1' }} reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">

            @if($p['popular'] || $p['badge'] === 'TERLENGKAP')
            <div class="absolute -top-4 left-1/2 -translate-x-1/2 px-4 py-1 {{ $p['popular'] ? 'bg-amber-500' : 'bg-fuchsia-500' }} text-white text-[10px] font-bold tracking-widest rounded-full shadow-md whitespace-nowrap uppercase">
              {{ $p['badge'] }}
            </div>
            @endif

            <div class="p-6 flex-1 flex flex-col">
              <h3 class="font-display text-xl font-bold text-center text-white">{{ $p['name'] }}</h3>
              <p class="text-xs text-sky-200 text-center mb-6">{{ $p['desc'] }}</p>

              <div class="text-center mb-6 pb-6 border-b border-white/10">
                <div class="text-3xl font-extrabold text-white">
                  Rp {{ number_format(round($p['m12']/12),0,',','.') }}<span class="text-xs font-medium text-sky-200">/bln</span>
                </div>
                <div class="text-[10px] text-sky-300 mt-1">Bila ditagih tahunan</div>
              </div>

              <ul class="space-y-3 mb-8 flex-1 text-xs font-medium text-sky-100">
                @foreach($p['features'] as $feature)
                  <li class="flex items-start gap-2">
                    <svg class="w-4 h-4 text-{{ $p['color'] }}-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                    <span>{{ $feature }}</span>
                  </li>
                @endforeach
              </ul>

              <div class="mt-auto space-y-2">
                @if (Route::has('register'))
                  <a href="{{ route('register', ['package' => $key, 'duration' => 'm12']) }}" class="w-full block py-2.5 rounded-xl font-bold text-center text-sm transition-all {{ $p['popular'] ? 'bg-amber-500 text-neutral-900 hover:bg-amber-400' : 'bg-white/20 hover:bg-white/30 text-white' }}">
                    Pilih Paket
                  </a>
                @endif
              </div>
            </div>
          </div>
        @endforeach
      </div>

      <div class="text-center mt-12 reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
         <a href="{{ $waBase }}?text={{ rawurlencode($qs['lms_demo']) }}" target="_blank" class="inline-flex items-center gap-2 text-sm text-sky-300 hover:text-white underline underline-offset-4 transition-colors">
            Atau diskusikan kebutuhan sistem lembaga Anda bersama kami →
         </a>
      </div>
    </div>
  </section>

  {{-- ===================== 8. KONTAK & FOOTER ===================== --}}
  <section id="kontak" class="py-20 relative z-10 bg-neutral-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 grid md:grid-cols-2 gap-12">
      <div>
        <h2 class="font-display text-3xl font-extrabold mb-6">Mulai Perjalanan Belajar Bersama Lenbee</h2>
        <p class="text-neutral-400 mb-8 max-w-md">Kami siap menjawab pertanyaan Anda seputar program les privat anak maupun layanan sewa platform LMS edukasi.</p>
        
        <div class="space-y-4">
          <a href="{{ $waBase }}?text={{ rawurlencode($qs['konsultasi']) }}" target="_blank" class="flex items-center gap-4 group">
            <div class="w-12 h-12 rounded-full bg-neutral-800 group-hover:bg-amber-500 flex items-center justify-center transition-colors">📱</div>
            <div>
              <div class="text-xs text-neutral-500">WhatsApp CS</div>
              <div class="font-bold group-hover:text-amber-500 transition-colors">0895-3833-92364</div>
            </div>
          </a>
          <a href="mailto:halo@lenbee.com" class="flex items-center gap-4 group">
            <div class="w-12 h-12 rounded-full bg-neutral-800 group-hover:bg-amber-500 flex items-center justify-center transition-colors">✉️</div>
            <div>
              <div class="text-xs text-neutral-500">Email Resmi</div>
              <div class="font-bold group-hover:text-amber-500 transition-colors">halo@lenbee.com</div>
            </div>
          </a>
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-neutral-800 flex items-center justify-center">🗺️</div>
            <div>
              <div class="text-xs text-neutral-500">Area Layanan Visit</div>
              <div class="font-bold">Jakarta, Bogor, Depok, Tangerang, Bekasi</div>
            </div>
          </div>
        </div>
      </div>

      <div class="bg-neutral-800/50 rounded-[2rem] p-8 border border-neutral-700">
        <h3 class="font-bold text-xl mb-6 text-center">Tinggalkan Pesan</h3>
        {{-- Dummy Form --}}
        <form onsubmit="event.preventDefault(); window.open('{{ $waBase }}?text=Halo Lenbee, nama saya ' + document.getElementById('fn').value + '. ' + document.getElementById('msg').value, '_blank');" class="space-y-4">
          <div>
            <input id="fn" type="text" placeholder="Nama Lengkap" required class="w-full bg-neutral-900 border border-neutral-700 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-amber-500 focus:border-transparent outline-none">
          </div>
          <div>
            <textarea id="msg" rows="4" placeholder="Pertanyaan / Kebutuhan Anda..." required class="w-full bg-neutral-900 border border-neutral-700 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-amber-500 focus:border-transparent outline-none"></textarea>
          </div>
          <button type="submit" class="w-full py-3.5 bg-amber-500 text-neutral-900 font-bold rounded-xl hover:bg-amber-400 transition-colors">
            Kirim ke WhatsApp Kami
          </button>
        </form>
      </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 mt-20 pt-8 border-t border-neutral-800 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-neutral-500">
      <div>
        <span class="font-bold text-neutral-300">Lenbee</span> © {{ date('Y') }}. Hak Cipta Dilindungi.
      </div>
      <div class="flex gap-4">
        <a href="#" class="hover:text-amber-500 transition-colors">Syarat & Ketentuan</a>
        <a href="#" class="hover:text-amber-500 transition-colors">Kebijakan Privasi</a>
      </div>
    </div>
  </section>
</main>

{{-- ===================== FLOATING BUTTONS (Theme & WA) ===================== --}}
<div x-data="{ waOpen: false }" class="fixed bottom-6 right-6 z-50 flex flex-col items-center gap-4">
  {{-- THEME TOGGLE --}}
  <button @click="theme.toggle()" class="p-3 rounded-2xl bg-white/80 dark:bg-slate-800/80 backdrop-blur border border-black/10 dark:border-white/10 hover:scale-110 transition-transform shadow-lg">
    <span class="sr-only">Toggle theme</span>
    <svg x-show="!theme.isDark" class="w-6 h-6 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
    <svg x-show="theme.isDark" x-cloak class="w-6 h-6 text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg>
  </button>

  {{-- WHATSAPP --}}
  <div class="relative">
    <div x-show="waOpen" x-cloak x-transition.opacity class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" @click="waOpen = false"></div>

    <div x-show="waOpen" x-cloak 
         x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-8 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100" 
         x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 scale-100" x-transition:leave-end="opacity-0 translate-y-8 scale-95"
         class="absolute bottom-full mb-4 w-[320px] max-w-[85vw] rounded-3xl p-2 liquid-glass right-0 origin-bottom-right shadow-2xl z-50">
      <div class="p-4 bg-white dark:bg-slate-900 rounded-2xl shadow-inner border border-black/5 dark:border-white/5">
        <div class="text-sm font-bold mb-3 flex items-center gap-2">
          <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Halo! Ada yang bisa kami bantu?
        </div>
        <div class="grid grid-cols-1 gap-2">
          <a class="px-4 py-3 rounded-xl text-sm font-medium bg-emerald-500 text-white hover:bg-emerald-600 transition-colors flex items-center gap-2" href="{{ $waBase }}?text={{ rawurlencode($qs['konsultasi']) }}" target="_blank">🧑‍🎓 Daftar Les Privat Anak</a>
          <a class="px-4 py-3 rounded-xl text-sm font-medium bg-amber-500 text-white hover:bg-amber-600 transition-colors flex items-center gap-2" href="{{ $waBase }}?text={{ rawurlencode($qs['lms_demo']) }}" target="_blank">💻 Minat Sewa Aplikasi LMS</a>
        </div>
      </div>
    </div>

    <button type="button" @click="waOpen = !waOpen" class="w-16 h-16 rounded-full bg-emerald-500 shadow-xl flex items-center justify-center hover:scale-110 transition-transform focus:outline-none ring-4 ring-emerald-500/30">
      <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.347-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.876 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
    </button>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
</body>
</html>