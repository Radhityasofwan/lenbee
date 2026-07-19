<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ config('app.name', 'LENBEE') }} - LMS Modern & Menyenangkan</title>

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
    .liquid-glass:hover {
      box-shadow: 0 15px 45px 0 rgba(31, 38, 135, 0.1);
      transform: translateY(-4px);
    }
    .dark .liquid-glass:hover {
      box-shadow: 0 15px 45px 0 rgba(0, 0, 0, 0.5);
    }

    /* ================= COLORFUL BLOBS ANIMATION ================= */
    @keyframes blob {
      0% { transform: translate(0px, 0px) scale(1); }
      33% { transform: translate(30px, -50px) scale(1.1); }
      66% { transform: translate(-20px, 20px) scale(0.9); }
      100% { transform: translate(0px, 0px) scale(1); }
    }
    .animate-blob {
      animation: blob 10s infinite alternate cubic-bezier(0.4, 0, 0.2, 1);
    }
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

{{-- ===================== COLORFUL BACKGROUND BLOBS ===================== --}}
<div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
  <!-- Top Pink/Purple Blob -->
  <div class="absolute -top-20 -left-20 w-[60vw] max-w-[600px] h-[60vw] max-h-[600px] bg-fuchsia-300/40 dark:bg-fuchsia-900/30 rounded-full mix-blend-multiply dark:mix-blend-lighten filter blur-[100px] opacity-70 animate-blob"></div>
  <!-- Right Cyan Blob -->
  <div class="absolute top-[10%] -right-20 w-[50vw] max-w-[500px] h-[50vw] max-h-[500px] bg-cyan-300/40 dark:bg-cyan-900/30 rounded-full mix-blend-multiply dark:mix-blend-lighten filter blur-[100px] opacity-70 animate-blob animation-delay-2000"></div>
  <!-- Bottom Emerald Blob -->
  <div class="absolute -bottom-32 left-[10%] w-[70vw] max-w-[700px] h-[70vw] max-h-[700px] bg-emerald-300/30 dark:bg-emerald-900/20 rounded-full mix-blend-multiply dark:mix-blend-lighten filter blur-[120px] opacity-60 animate-blob animation-delay-4000"></div>
</div>

<a href="#main" class="sr-only focus:not-sr-only">Lewati ke konten utama</a>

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
<header class="sticky top-4 z-40 max-w-7xl mx-auto px-4 sm:px-6">
  <div class="liquid-glass rounded-full px-6 h-16 flex items-center justify-between">
    <a href="{{ url('/') }}" class="inline-flex items-center gap-3 group">
      <span class="h-10 w-10 rounded-2xl bg-gradient-to-tr from-blue-500 to-fuchsia-500 text-white grid place-items-center shadow-lg group-hover:scale-105 transition-transform">
        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
          <path d="M12 3 1 8l11 5 9-4.09V16h2V8L12 3Zm0 13L5 12v4l7 3 7-3v-4l-7 4Z"/>
        </svg>
      </span>
      <span class="font-display text-lg font-bold tracking-tight text-neutral-900 dark:text-white">{{ config('app.name','LENBEE') }}</span>
    </a>

    <nav class="hidden sm:flex items-center gap-8 font-medium">
      <a href="#fitur"  class="text-sm text-neutral-600 dark:text-neutral-300 hover:text-fuchsia-500 transition-colors">Fitur</a>
      <a href="#alur"   class="text-sm text-neutral-600 dark:text-neutral-300 hover:text-fuchsia-500 transition-colors">Alur Kerja</a>
      <a href="#paket"  class="text-sm text-neutral-600 dark:text-neutral-300 hover:text-fuchsia-500 transition-colors">Paket</a>
      <a href="#faq"    class="text-sm text-neutral-600 dark:text-neutral-300 hover:text-fuchsia-500 transition-colors">FAQ</a>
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
            <a href="{{ route('register') }}" class="hidden sm:inline-flex px-5 py-2.5 rounded-full bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 text-sm font-bold shadow-lg hover:scale-105 transition-transform">
              Daftar Gratis
            </a>
          @endif
        @endauth
      @endif

      {{-- Mobile Menu Button --}}
      <button type="button" class="sm:hidden p-2 rounded-full hover:bg-black/5 dark:hover:bg-white/10 focus:outline-none" @click="menu=!menu">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path x-show="!menu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
          <path x-show="menu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
    </div>
  </div>

  {{-- Mobile nav dropdown --}}
  <div x-show="menu" x-cloak x-collapse class="sm:hidden mt-2">
    <div class="liquid-glass rounded-2xl p-4 space-y-2 flex flex-col">
      @foreach (['fitur'=>'Fitur','alur'=>'Alur Kerja','paket'=>'Paket','faq'=>'FAQ'] as $href => $lbl)
        <a href="#{{ $href }}" @click="menu=false" class="px-4 py-3 rounded-xl font-medium hover:bg-white/50 dark:hover:bg-slate-800/50">{{ $lbl }}</a>
      @endforeach
      <hr class="border-black/5 dark:border-white/10 my-2">
      @if (Route::has('login'))
        @auth
          <a href="{{ url('/dashboard') }}" class="px-4 py-3 rounded-xl font-medium bg-white/50 dark:bg-slate-800/50 text-center">Dashboard</a>
        @else
          <a href="{{ route('login') }}" class="px-4 py-3 rounded-xl font-medium text-center hover:bg-white/50 dark:hover:bg-slate-800/50">Masuk</a>
          @if (Route::has('register'))
            <a href="{{ route('register') }}" class="px-4 py-3 rounded-xl font-bold bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 text-center shadow-md">Daftar Gratis</a>
          @endif
        @endauth
      @endif
    </div>
  </div>
</header>

<main id="main">
  {{-- ===================== HERO ===================== --}}
  <section class="max-w-7xl mx-auto px-4 sm:px-6 py-20 lg:py-32 grid lg:grid-cols-2 gap-12 items-center min-h-[85vh]">
    <header class="space-y-8 reveal-on-scroll z-10" x-intersect="$el.classList.add('is-revealed')">
      <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full liquid-glass text-sm font-semibold">
        <span class="flex h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
        Platform LMS Multi-Tenant Modern
      </div>
      
      <h1 class="font-display text-5xl lg:text-7xl font-extrabold tracking-tight leading-[1.1]">
        Belajar & Mengajar <br>
        <span class="text-gradient-vibrant">Lebih Menyenangkan.</span>
      </h1>
      
      <p class="text-lg text-neutral-600 dark:text-neutral-300 max-w-xl leading-relaxed">
        Kelola kelas, bagikan materi, nilai tugas, pantau kehadiran, hingga terbitkan sertifikat digital otomatis dalam satu platform yang responsif dan manusiawi.
      </p>

      <div class="flex flex-wrap items-center gap-4">
        @if (Route::has('register'))
          <a href="{{ route('register') }}" class="px-8 py-4 rounded-2xl bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 font-bold shadow-[0_8px_30px_rgb(0,0,0,0.12)] hover:scale-105 hover:shadow-2xl transition-all duration-300">
            Mulai Gratis Sekarang 🚀
          </a>
        @endif
        <a href="{{ $waBase }}?text={{ rawurlencode($qs['demo']) }}" class="px-8 py-4 rounded-2xl liquid-glass font-bold text-neutral-800 dark:text-white flex items-center gap-2 hover:scale-105 transition-all duration-300">
          Jadwalkan Demo 📅
        </a>
      </div>

      <div class="flex items-center gap-6 pt-4 border-t border-black/5 dark:border-white/10">
        <div>
          <div class="text-3xl font-display font-extrabold text-neutral-900 dark:text-white">500+</div>
          <div class="text-sm font-medium text-neutral-500">Sekolah & Lembaga</div>
        </div>
        <div class="w-px h-10 bg-black/10 dark:bg-white/10"></div>
        <div>
          <div class="text-3xl font-display font-extrabold text-neutral-900 dark:text-white">10k+</div>
          <div class="text-sm font-medium text-neutral-500">Siswa Aktif</div>
        </div>
      </div>
    </header>

    <aside class="relative w-full max-w-lg mx-auto lg:ml-auto reveal-on-scroll z-10" x-intersect.margin.100px="$el.classList.add('is-revealed')">
      <!-- 3D/Floating Effect Container -->
      <div class="liquid-glass rounded-3xl p-8 space-y-6">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="font-display font-bold text-xl">Cek Kesiapan Anda 🎯</h3>
            <p class="text-sm text-neutral-500">Seberapa siap lembaga Anda go-digital?</p>
          </div>
          <div class="h-12 w-12 rounded-full bg-fuchsia-100 dark:bg-fuchsia-900/50 flex items-center justify-center text-2xl">
            🚀
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <label class="rounded-2xl p-4 bg-white/50 dark:bg-slate-800/50 flex items-center gap-3 cursor-pointer hover:bg-white dark:hover:bg-slate-800 transition-colors shadow-sm">
            <input type="checkbox" class="w-5 h-5 rounded border-neutral-300 text-fuchsia-500 focus:ring-fuchsia-500" x-model="est.program">
            <span class="font-medium text-sm">Program Siap</span>
          </label>
          <label class="rounded-2xl p-4 bg-white/50 dark:bg-slate-800/50 flex items-center gap-3 cursor-pointer hover:bg-white dark:hover:bg-slate-800 transition-colors shadow-sm">
            <input type="checkbox" class="w-5 h-5 rounded border-neutral-300 text-cyan-500 focus:ring-cyan-500" x-model="est.materi">
            <span class="font-medium text-sm">Materi Tersedia</span>
          </label>
          <label class="rounded-2xl p-4 bg-white/50 dark:bg-slate-800/50 flex items-center gap-3 cursor-pointer hover:bg-white dark:hover:bg-slate-800 transition-colors shadow-sm">
            <input type="checkbox" class="w-5 h-5 rounded border-neutral-300 text-emerald-500 focus:ring-emerald-500" x-model="est.tugas">
            <span class="font-medium text-sm">Tugas & Rubrik</span>
          </label>
          <label class="rounded-2xl p-4 bg-white/50 dark:bg-slate-800/50 flex items-center gap-3 cursor-pointer hover:bg-white dark:hover:bg-slate-800 transition-colors shadow-sm">
            <input type="checkbox" class="w-5 h-5 rounded border-neutral-300 text-blue-500 focus:ring-blue-500" x-model="est.absen">
            <span class="font-medium text-sm">Butuh Absensi</span>
          </label>
        </div>

        @php $total = 4; @endphp
        <div class="pt-4 border-t border-black/5 dark:border-white/10">
          <div class="flex justify-between text-sm font-medium mb-2">
            <span>Skor Kesiapan Digital</span>
            <span x-text="`${ Math.round( ( (est.program?1:0) + (est.materi?1:0) + (est.tugas?1:0) + (est.absen?1:0) ) / {{ $total }} * 100 ) }%`"></span>
          </div>
          <div class="w-full h-4 rounded-full bg-neutral-200 dark:bg-slate-700 overflow-hidden shadow-inner">
            <div class="h-full bg-gradient-to-r from-blue-500 via-fuchsia-500 to-pink-500 transition-all duration-700 ease-out"
                 :style="`width: ${ ( (est.program?1:0) + (est.materi?1:0) + (est.tugas?1:0) + (est.absen?1:0) ) / {{ $total }} * 100 }%`"></div>
          </div>
        </div>

        <a href="{{ $waBase }}?text={{ rawurlencode($qs['setup']) }}" class="block w-full text-center px-4 py-3 rounded-xl bg-neutral-100 dark:bg-slate-800 hover:bg-neutral-200 dark:hover:bg-slate-700 font-semibold transition-colors text-sm">
          Konsultasi Bantuan Migrasi →
        </a>
      </div>
    </aside>
  </section>

  {{-- ===================== ALUR KERJA (END-TO-END) ===================== --}}
  <section id="alur" class="py-24 relative z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
      <div class="text-center max-w-2xl mx-auto reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
        <h2 class="font-display text-3xl md:text-4xl font-extrabold">Satu Alur Bersih untuk Semua</h2>
        <p class="mt-4 text-neutral-600 dark:text-neutral-300">Lenbee dirancang dengan alur kerja <i>end-to-end</i> yang jelas. Dari pengaturan awal hingga siswa lulus dan mendapatkan sertifikat.</p>
      </div>

      <div class="mt-16 grid sm:grid-cols-2 lg:grid-cols-5 gap-6">
        <!-- Step 1 -->
        <div class="liquid-glass rounded-3xl p-6 text-center reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
          <div class="w-16 h-16 mx-auto rounded-2xl bg-blue-100 dark:bg-blue-900/50 flex items-center justify-center text-3xl mb-4 shadow-sm">🏢</div>
          <h3 class="font-display font-bold text-lg">1. Setup Tenant</h3>
          <p class="mt-2 text-sm text-neutral-600 dark:text-neutral-400">Admin membuat sekolah/cabang, atur guru, siswa & orang tua.</p>
        </div>
        <!-- Step 2 -->
        <div class="liquid-glass rounded-3xl p-6 text-center reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')" style="transition-delay: 100ms;">
          <div class="w-16 h-16 mx-auto rounded-2xl bg-fuchsia-100 dark:bg-fuchsia-900/50 flex items-center justify-center text-3xl mb-4 shadow-sm">📚</div>
          <h3 class="font-display font-bold text-lg">2. Kurikulum</h3>
          <p class="mt-2 text-sm text-neutral-600 dark:text-neutral-400">Guru menyusun materi pelajaran, jadwal pertemuan, dan tugas.</p>
        </div>
        <!-- Step 3 -->
        <div class="liquid-glass rounded-3xl p-6 text-center reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')" style="transition-delay: 200ms;">
          <div class="w-16 h-16 mx-auto rounded-2xl bg-emerald-100 dark:bg-emerald-900/50 flex items-center justify-center text-3xl mb-4 shadow-sm">✍️</div>
          <h3 class="font-display font-bold text-lg">3. Proses Belajar</h3>
          <p class="mt-2 text-sm text-neutral-600 dark:text-neutral-400">Siswa belajar, mengisi absensi, dan mengerjakan ujian/tugas.</p>
        </div>
        <!-- Step 4 -->
        <div class="liquid-glass rounded-3xl p-6 text-center reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')" style="transition-delay: 300ms;">
          <div class="w-16 h-16 mx-auto rounded-2xl bg-orange-100 dark:bg-orange-900/50 flex items-center justify-center text-3xl mb-4 shadow-sm">👨‍👩‍👧</div>
          <h3 class="font-display font-bold text-lg">4. Pantau (Ortu)</h3>
          <p class="mt-2 text-sm text-neutral-600 dark:text-neutral-400">Orang tua memantau progres anak & tagihan dari dasbor sendiri.</p>
        </div>
        <!-- Step 5 -->
        <div class="liquid-glass rounded-3xl p-6 text-center reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')" style="transition-delay: 400ms;">
          <div class="w-16 h-16 mx-auto rounded-2xl bg-yellow-100 dark:bg-yellow-900/50 flex items-center justify-center text-3xl mb-4 shadow-sm">🎓</div>
          <h3 class="font-display font-bold text-lg">5. Sertifikasi</h3>
          <p class="mt-2 text-sm text-neutral-600 dark:text-neutral-400">Sertifikat otomatis terbit lengkap dengan QR Code verifikasi publik.</p>
        </div>
      </div>
    </div>
  </section>

  {{-- ===================== FITUR (PERAN) ===================== --}}
  <section id="fitur" class="py-24 relative z-10 bg-white/30 dark:bg-slate-900/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
        <div class="max-w-2xl">
          <h2 class="font-display text-3xl md:text-4xl font-extrabold">Pengalaman Khusus Tiap Peran</h2>
          <p class="mt-4 text-neutral-600 dark:text-neutral-300">Setiap pengguna mendapatkan dasbor yang disesuaikan secara presisi agar mereka bisa fokus pada tugas utamanya.</p>
        </div>
        
        <!-- Tab Controls -->
        <div class="inline-flex p-1.5 liquid-glass rounded-2xl">
          <button @click="role='admin'" :class="role==='admin' ? 'bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 shadow-md' : 'hover:bg-black/5 dark:hover:bg-white/10'" class="px-5 py-2 rounded-xl font-medium transition-all duration-300">Admin</button>
          <button @click="role='teacher'" :class="role==='teacher' ? 'bg-blue-500 text-white shadow-md' : 'hover:bg-black/5 dark:hover:bg-white/10'" class="px-5 py-2 rounded-xl font-medium transition-all duration-300">Guru</button>
          <button @click="role='student'" :class="role==='student' ? 'bg-emerald-500 text-white shadow-md' : 'hover:bg-black/5 dark:hover:bg-white/10'" class="px-5 py-2 rounded-xl font-medium transition-all duration-300">Siswa</button>
          <button @click="role='parent'" :class="role==='parent' ? 'bg-orange-500 text-white shadow-md' : 'hover:bg-black/5 dark:hover:bg-white/10'" class="px-5 py-2 rounded-xl font-medium transition-all duration-300">Ortu</button>
        </div>
      </div>

      <!-- Tab Contents -->
      <div class="mt-12">
        <div x-show="role==='admin'" x-cloak x-transition.opacity.duration.400ms class="liquid-glass rounded-3xl p-8 md:p-12 border-t-4 border-neutral-900 dark:border-white">
          <div class="flex items-center gap-4 mb-6">
            <span class="text-5xl">👑</span>
            <h3 class="font-display text-2xl font-bold">Kontrol Penuh Sistem</h3>
          </div>
          <p class="text-lg text-neutral-600 dark:text-neutral-300 mb-6">Kelola seluruh aspek lembaga. Buat multi-cabang (tenant), atur izin pengguna, kelola keuangan, serta fitur <i>impersonate</i> untuk membantu pengguna lain tanpa meminta password mereka.</p>
          <ul class="grid sm:grid-cols-2 gap-3 font-medium">
            <li class="flex items-center gap-2">✅ Multi-Tenancy Management</li>
            <li class="flex items-center gap-2">✅ User Roles & Access Control</li>
            <li class="flex items-center gap-2">✅ Tagihan & Laporan Keuangan</li>
            <li class="flex items-center gap-2">✅ Audit Logs</li>
          </ul>
        </div>

        <div x-show="role==='teacher'" x-cloak x-transition.opacity.duration.400ms class="liquid-glass rounded-3xl p-8 md:p-12 border-t-4 border-blue-500">
          <div class="flex items-center gap-4 mb-6">
            <span class="text-5xl">👩‍🏫</span>
            <h3 class="font-display text-2xl font-bold">Fokus Pada Pengajaran</h3>
          </div>
          <p class="text-lg text-neutral-600 dark:text-neutral-300 mb-6">Buat program studi, atur jadwal, hingga pembuatan kuis dengan <i>Assignment Builder</i> yang mendukung soal pilihan ganda, essay, hingga menjodohkan.</p>
          <ul class="grid sm:grid-cols-2 gap-3 font-medium">
            <li class="flex items-center gap-2">✅ Manajemen Program & Materi</li>
            <li class="flex items-center gap-2">✅ Assignment Builder Modern</li>
            <li class="flex items-center gap-2">✅ Penilaian Otomatis & Rubrik</li>
            <li class="flex items-center gap-2">✅ Absensi Kehadiran Kelas</li>
          </ul>
        </div>

        <div x-show="role==='student'" x-cloak x-transition.opacity.duration.400ms class="liquid-glass rounded-3xl p-8 md:p-12 border-t-4 border-emerald-500">
          <div class="flex items-center gap-4 mb-6">
            <span class="text-5xl">🎒</span>
            <h3 class="font-display text-2xl font-bold">Belajar Lebih Interaktif</h3>
          </div>
          <p class="text-lg text-neutral-600 dark:text-neutral-300 mb-6">Siswa dapat melihat materi dengan nyaman, mengumpulkan tugas tepat waktu, dan mengejar "Misi" (Gamifikasi) untuk meningkatkan semangat belajar.</p>
          <ul class="grid sm:grid-cols-2 gap-3 font-medium">
            <li class="flex items-center gap-2">✅ Dasbor Belajar Intuitif</li>
            <li class="flex items-center gap-2">✅ Misi & Gamifikasi Belajar</li>
            <li class="flex items-center gap-2">✅ Notifikasi Tenggat Tugas</li>
            <li class="flex items-center gap-2">✅ Sertifikat Kelulusan Otomatis</li>
          </ul>
        </div>

        <div x-show="role==='parent'" x-cloak x-transition.opacity.duration.400ms class="liquid-glass rounded-3xl p-8 md:p-12 border-t-4 border-orange-500">
          <div class="flex items-center gap-4 mb-6">
            <span class="text-5xl">☕</span>
            <h3 class="font-display text-2xl font-bold">Pantau Tanpa Khawatir</h3>
          </div>
          <p class="text-lg text-neutral-600 dark:text-neutral-300 mb-6">Beri ketenangan kepada orang tua dengan akses transparan ke nilai anak, jadwal kehadiran, serta tagihan administrasi langsung dari satu layar.</p>
          <ul class="grid sm:grid-cols-2 gap-3 font-medium">
            <li class="flex items-center gap-2">✅ Ringkasan Progres Anak</li>
            <li class="flex items-center gap-2">✅ Pantau Absensi & Nilai</li>
            <li class="flex items-center gap-2">✅ Cek & Bayar Tagihan Invoices</li>
            <li class="flex items-center gap-2">✅ Komunikasi Terarah</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  {{-- ===================== PAKET HARGA ===================== --}}
  <section id="paket" class="py-24 relative z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
      <div class="text-center max-w-2xl mx-auto mb-16 reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
        <h2 class="font-display text-3xl md:text-4xl font-extrabold">Paket Untuk Berbagai Skala</h2>
        <p class="mt-4 text-neutral-600 dark:text-neutral-300">Pilih kapabilitas sesuai kebutuhan Anda, dari pengajar individu hingga yayasan multi-sekolah.</p>
      </div>

      <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Paket D -->
        <div class="liquid-glass rounded-3xl p-8 flex flex-col hover:scale-105 transition-transform duration-300 reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
          <h3 class="font-bold text-xl mb-2">Paket D (Basic)</h3>
          <p class="text-sm text-neutral-500 mb-6">Guru & Siswa. Fokus materi & tugas.</p>
          <ul class="space-y-3 mb-8 flex-1 text-sm font-medium">
            <li class="flex gap-2"><span>✔️</span> 1 Akun Guru</li>
            <li class="flex gap-2"><span>✔️</span> Akun Siswa Tak Terbatas</li>
            <li class="flex gap-2"><span>✔️</span> Materi & Penilaian</li>
          </ul>
          <a href="{{ $waBase }}?text={{ rawurlencode($qs['paketD']) }}" class="w-full py-3 rounded-xl bg-white/50 dark:bg-slate-800/50 text-center font-bold hover:bg-neutral-900 hover:text-white dark:hover:bg-white dark:hover:text-black transition-colors">Pilih Basic</a>
        </div>

        <!-- Paket C -->
        <div class="liquid-glass relative rounded-3xl p-8 flex flex-col border-2 border-fuchsia-500 shadow-[0_0_40px_-10px_rgba(217,70,239,0.4)] hover:scale-105 transition-transform duration-300 reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')" style="transition-delay: 100ms;">
          <div class="absolute -top-4 left-1/2 -translate-x-1/2 px-4 py-1 bg-gradient-to-r from-fuchsia-500 to-pink-500 text-white text-xs font-bold rounded-full uppercase tracking-wider">Terpopuler</div>
          <h3 class="font-bold text-xl mb-2">Paket C (Privat)</h3>
          <p class="text-sm text-neutral-500 mb-6">Tambah akses untuk Orang Tua.</p>
          <ul class="space-y-3 mb-8 flex-1 text-sm font-medium">
            <li class="flex gap-2"><span>✔️</span> Semua fitur Basic</li>
            <li class="flex gap-2"><span>✔️</span> Akun Parent (Orang Tua)</li>
            <li class="flex gap-2"><span>✔️</span> Sertifikat Kelulusan</li>
          </ul>
          <a href="{{ $waBase }}?text={{ rawurlencode($qs['paketC']) }}" class="w-full py-3 rounded-xl bg-gradient-to-r from-fuchsia-500 to-pink-500 text-white text-center font-bold shadow-lg hover:shadow-xl transition-all">Pilih Privat</a>
        </div>

        <!-- Paket B -->
        <div class="liquid-glass rounded-3xl p-8 flex flex-col hover:scale-105 transition-transform duration-300 reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')" style="transition-delay: 200ms;">
          <h3 class="font-bold text-xl mb-2">Paket B (Lembaga)</h3>
          <p class="text-sm text-neutral-500 mb-6">Ada fitur Owner & Keuangan.</p>
          <ul class="space-y-3 mb-8 flex-1 text-sm font-medium">
            <li class="flex gap-2"><span>✔️</span> Semua fitur Privat</li>
            <li class="flex gap-2"><span>✔️</span> Akun Owner / Admin</li>
            <li class="flex gap-2"><span>✔️</span> Multi Guru / Instruktur</li>
            <li class="flex gap-2"><span>✔️</span> Invoicing & Tagihan</li>
          </ul>
          <a href="{{ $waBase }}?text={{ rawurlencode($qs['paketB']) }}" class="w-full py-3 rounded-xl bg-white/50 dark:bg-slate-800/50 text-center font-bold hover:bg-neutral-900 hover:text-white dark:hover:bg-white dark:hover:text-black transition-colors">Pilih Lembaga</a>
        </div>

        <!-- Paket A -->
        <div class="liquid-glass rounded-3xl p-8 flex flex-col hover:scale-105 transition-transform duration-300 reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')" style="transition-delay: 300ms;">
          <h3 class="font-bold text-xl mb-2">Paket A (Sekolah)</h3>
          <p class="text-sm text-neutral-500 mb-6">Multi-Tenant untuk Yayasan besar.</p>
          <ul class="space-y-3 mb-8 flex-1 text-sm font-medium">
            <li class="flex gap-2"><span>✔️</span> Semua fitur Lembaga</li>
            <li class="flex gap-2"><span>✔️</span> Multi-Tenant (Banyak Cabang)</li>
            <li class="flex gap-2"><span>✔️</span> Super Admin Dashboard</li>
            <li class="flex gap-2"><span>✔️</span> Laporan Lintas Cabang</li>
          </ul>
          <a href="{{ $waBase }}?text={{ rawurlencode($qs['paketA']) }}" class="w-full py-3 rounded-xl bg-white/50 dark:bg-slate-800/50 text-center font-bold hover:bg-neutral-900 hover:text-white dark:hover:bg-white dark:hover:text-black transition-colors">Pilih Sekolah</a>
        </div>
      </div>
    </div>
  </section>

  {{-- ===================== FAQ ===================== --}}
  <section id="faq" class="py-24 relative z-10">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">
      <h2 class="font-display text-3xl md:text-4xl font-extrabold text-center mb-12 reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">Pertanyaan Populer</h2>
      
      <div class="space-y-4 reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
        <details class="group liquid-glass rounded-2xl [&_summary::-webkit-details-marker]:hidden">
          <summary class="flex cursor-pointer items-center justify-between gap-1.5 p-6 font-semibold text-lg">
            Apakah sertifikat yang diterbitkan bisa diverifikasi?
            <span class="shrink-0 transition duration-300 group-open:-rotate-180">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
            </span>
          </summary>
          <div class="px-6 pb-6 text-neutral-600 dark:text-neutral-300">
            Ya. Setiap sertifikat digital yang dibuat akan memiliki QR Code dan URL validasi publik yang unik. Institusi luar atau perusahaan dapat memindai QR tersebut untuk melihat halaman verifikasi resmi dari Lenbee.
          </div>
        </details>

        <details class="group liquid-glass rounded-2xl [&_summary::-webkit-details-marker]:hidden">
          <summary class="flex cursor-pointer items-center justify-between gap-1.5 p-6 font-semibold text-lg">
            Apakah data sekolah saya bercampur dengan sekolah lain?
            <span class="shrink-0 transition duration-300 group-open:-rotate-180">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
            </span>
          </summary>
          <div class="px-6 pb-6 text-neutral-600 dark:text-neutral-300">
            Sama sekali tidak. Lenbee dibangun dengan arsitektur **Multi-Tenant**. Artinya, setiap organisasi (tenant) memiliki ruang lingkup database dan file yang terisolasi 100%. Data Anda aman.
          </div>
        </details>

        <details class="group liquid-glass rounded-2xl [&_summary::-webkit-details-marker]:hidden">
          <summary class="flex cursor-pointer items-center justify-between gap-1.5 p-6 font-semibold text-lg">
            Bagaimana jika sekolah saya belum punya kurikulum digital sama sekali?
            <span class="shrink-0 transition duration-300 group-open:-rotate-180">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
            </span>
          </summary>
          <div class="px-6 pb-6 text-neutral-600 dark:text-neutral-300">
            Tim kami siap melakukan pendampingan! Mulai dari proses *setup* awal, memindahkan soal ujian dari Excel ke sistem Lenbee, hingga pelatihan guru agar terbiasa mengelola kelas *online*.
          </div>
        </details>
      </div>
    </div>
  </section>

  {{-- ===================== CTA BESAR ===================== --}}
  <section class="max-w-7xl mx-auto px-4 sm:px-6 pb-24 relative z-10">
    <div class="rounded-[3rem] p-12 md:p-20 text-center bg-gradient-to-tr from-blue-600 via-fuchsia-600 to-pink-600 text-white shadow-2xl reveal-on-scroll overflow-hidden relative" x-intersect="$el.classList.add('is-revealed')">
      <!-- Decor -->
      <div class="absolute top-0 right-0 w-64 h-64 bg-white/20 blur-3xl rounded-full"></div>
      <div class="absolute bottom-0 left-0 w-64 h-64 bg-black/20 blur-3xl rounded-full"></div>

      <h2 class="font-display text-4xl md:text-5xl font-extrabold relative z-10">Siap Elevasi Cara Belajar Anda?</h2>
      <p class="mt-6 text-lg md:text-xl text-white/90 max-w-2xl mx-auto relative z-10">Lupakan administrasi yang memusingkan. Beralih ke LMS modern hari ini dan rasakan bedanya dari hari pertama.</p>
      
      <div class="mt-10 flex flex-col sm:flex-row justify-center gap-4 relative z-10">
        @if (Route::has('register'))
          <a href="{{ route('register') }}" class="px-8 py-4 rounded-2xl bg-white text-fuchsia-600 font-bold hover:scale-105 shadow-xl transition-transform text-lg">
            Mulai Gratis Sekarang
          </a>
        @endif
        <a href="{{ $waBase }}?text={{ rawurlencode($qs['demo']) }}" class="px-8 py-4 rounded-2xl bg-black/20 backdrop-blur-md text-white font-bold hover:bg-black/30 border border-white/30 transition-colors text-lg">
          Hubungi Tim Kami
        </a>
      </div>
    </div>
  </section>
</main>

{{-- ===================== FLOATING BUTTONS ===================== --}}
@php
  $waIconUrl = asset('storage/images/icon-whatsapp.webp');
  $waBase    = 'https://wa.me/62895383392364';
@endphp

<div x-data="{ waOpen: false }" class="fixed bottom-6 right-6 z-50 flex flex-col items-center gap-4">
  {{-- THEME TOGGLE --}}
  <button @click="theme.toggle()"
          class="p-3 rounded-2xl liquid-glass hover:scale-110 transition-transform">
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
         class="absolute bottom-full mb-4 w-[320px] max-w-[85vw] rounded-3xl p-2 liquid-glass right-0 origin-bottom-right">
      <div class="p-4 bg-white dark:bg-slate-900 rounded-2xl shadow-inner">
        <div class="text-sm font-bold mb-3 flex items-center gap-2">
          <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span> CS Online
        </div>
        <div class="grid grid-cols-1 gap-2">
          <a class="px-4 py-3 rounded-xl text-sm font-medium bg-emerald-500 text-white hover:bg-emerald-600 transition-colors flex items-center gap-2" href="{{ $waBase }}">💬 Chat Langsung</a>
          <a class="px-4 py-3 rounded-xl text-sm font-medium bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors flex items-center gap-2" href="{{ $waBase.'?text='.rawurlencode($qs['demo']) }}">🌟 Jadwalkan Demo</a>
          <a class="px-4 py-3 rounded-xl text-sm font-medium bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors flex items-center gap-2" href="{{ $waBase.'?text='.rawurlencode($qs['harga']) }}">💸 Tanya Harga</a>
        </div>
      </div>
    </div>

    <button type="button" @click="waOpen = !waOpen" class="w-16 h-16 rounded-full bg-emerald-500 shadow-xl flex items-center justify-center hover:scale-110 transition-transform focus:outline-none">
      <!-- Default WhatsApp Icon (Bisa pakai SVG kalau image tidak ada) -->
      <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.347-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.876 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
    </button>
  </div>
</div>

{{-- ===================== FOOTER ===================== --}}
<footer class="border-t border-black/5 dark:border-white/10 py-8 relative z-10">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col md:flex-row items-center justify-between gap-4">
    <div class="text-neutral-500 text-sm">
      <span class="font-bold text-neutral-800 dark:text-neutral-200">{{ config('app.name','LENBEE') }}</span> © {{ date('Y') }}. Empowering modern education.
    </div>
    <div class="text-neutral-400 text-xs">
      Laravel v{{ Illuminate\Foundation\Application::VERSION }} / PHP v{{ PHP_VERSION }}
    </div>
  </div>
</footer>

{{-- AlpineJS Intersect Plugin for scroll animations --}}
<script src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
</body>
</html>