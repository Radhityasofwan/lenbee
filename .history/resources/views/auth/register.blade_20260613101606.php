<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Mulai Langganan — LMS Lenbee</title>
  @vite(['resources/css/app.css','resources/js/app.js'])

  {{-- Fonts: Poppins (body) + Plus Jakarta Sans (display) --}}
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|poppins:400,500,600&display=swap" rel="stylesheet" />

  {{-- Script pencegah FOUC (Flash of Unstyled Content) --}}
  <script>
    if (localStorage.darkMode === 'true' || (!('darkMode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
      document.documentElement.classList.add('dark');
    } else {
      document.documentElement.classList.remove('dark');
    }
  </script>

  <style>
    [x-cloak]{display:none!important}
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
      transform: translateY(30px) scale(0.98);
      transition: opacity 0.8s ease-out, transform 0.8s cubic-bezier(0.17, 0.67, 0.83, 0.67);
      will-change: opacity, transform;
    }
    .is-revealed {
      opacity: 1;
      transform: translateY(0) scale(1);
    }

    /* Text Gradient */
    .text-gradient-vibrant {
      background: linear-gradient(135deg, #3b82f6 0%, #a855f7 50%, #ec4899 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
  </style>
</head>
<body class="min-h-screen bg-slate-50 dark:bg-slate-950 text-neutral-800 dark:text-neutral-100 overflow-x-hidden selection:bg-fuchsia-500 selection:text-white">
  
  {{-- ===================== COLORFUL BACKGROUND BLOBS ===================== --}}
  <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
    <div class="absolute -top-20 left-10 w-[50vw] max-w-[500px] h-[50vw] max-h-[500px] bg-blue-300/40 dark:bg-blue-900/30 rounded-full mix-blend-multiply dark:mix-blend-lighten filter blur-[100px] opacity-70 animate-blob"></div>
    <div class="absolute top-[20%] -right-20 w-[40vw] max-w-[400px] h-[40vw] max-h-[400px] bg-fuchsia-300/40 dark:bg-fuchsia-900/30 rounded-full mix-blend-multiply dark:mix-blend-lighten filter blur-[100px] opacity-70 animate-blob animation-delay-2000"></div>
    <div class="absolute -bottom-32 left-[30%] w-[60vw] max-w-[600px] h-[60vw] max-h-[600px] bg-emerald-300/30 dark:bg-emerald-900/20 rounded-full mix-blend-multiply dark:mix-blend-lighten filter blur-[120px] opacity-60 animate-blob animation-delay-4000"></div>
  </div>

  <div class="w-full relative" x-data="{
    theme: {
      isDark: document.documentElement.classList.contains('dark'),
      toggle() {
        this.isDark = !this.isDark;
        localStorage.setItem('darkMode', this.isDark);
        document.documentElement.classList.toggle('dark', this.isDark);
      }
    }
  }">
    
    {{-- TOP NAVBAR --}}
    <nav class="absolute top-0 w-full z-20 px-6 py-4">
      <div class="max-w-7xl mx-auto flex items-center justify-between">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-2 group">
          <span class="h-8 w-8 rounded-xl bg-gradient-to-tr from-blue-500 to-fuchsia-500 text-white grid place-items-center shadow-lg group-hover:scale-105 transition-transform">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3 1 8l11 5 9-4.09V16h2V8L12 3Zm0 13L5 12v4l7 3 7-3v-4l-7 4Z"/></svg>
          </span>
          <span class="font-display font-bold tracking-tight text-lg">{{ config('app.name', 'LENBEE') }}</span>
        </a>
        <div class="flex items-center gap-4">
          <a href="{{ url('/') }}" class="text-sm font-medium hover:text-fuchsia-500 transition-colors hidden sm:block">Kembali ke Beranda</a>
          <button @click="theme.toggle()" class="p-2 rounded-full liquid-glass hover:scale-110 transition-transform">
            <span class="sr-only">Toggle theme</span>
            <svg x-show="!theme.isDark" class="w-5 h-5 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
            <svg x-show="theme.isDark" x-cloak class="w-5 h-5 text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg>
          </button>
        </div>
      </div>
    </nav>

    {{-- HERO SECTION --}}
    <section class="max-w-4xl mx-auto px-6 pt-32 pb-16 text-center reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
      <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full liquid-glass text-xs font-semibold mb-6">
        <span class="flex h-2 w-2 rounded-full bg-fuchsia-500 animate-pulse"></span>
        Wujudkan E-Course & Kelas Impian Anda
      </div>
      <h1 class="font-display text-4xl md:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight">
        Fokus Ngajar & Bikin Konten,<br>
        <span class="text-gradient-vibrant">Biar Lenbee Urus Sisanya.</span>
      </h1>
      <p class="mt-6 text-neutral-600 dark:text-neutral-300 text-lg leading-relaxed max-w-2xl mx-auto">
        Platform LMS all-in-one yang dirancang untuk lembaga privat, kursus online, hingga tutor perorangan. Bebas ribet server, langsung pakai hari ini juga.
      </p>
    </section>

    {{-- VALUE PROPOSITION (USP) --}}
    <section class="max-w-7xl mx-auto px-6 pb-20 reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
      <div class="grid md:grid-cols-3 gap-6">
        <div class="liquid-glass p-6 rounded-3xl">
          <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/50 text-blue-600 dark:text-blue-400 rounded-2xl flex items-center justify-center mb-4">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
          </div>
          <h3 class="font-display font-bold text-lg mb-2">Manajemen Terpusat</h3>
          <p class="text-sm text-neutral-600 dark:text-neutral-400">Atur kurikulum, kelas, jadwal absensi, dan nilai ujian di satu tempat dengan antarmuka yang sangat mudah dipahami.</p>
        </div>
        <div class="liquid-glass p-6 rounded-3xl">
          <div class="w-12 h-12 bg-emerald-100 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400 rounded-2xl flex items-center justify-center mb-4">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" /></svg>
          </div>
          <h3 class="font-display font-bold text-lg mb-2">Gamifikasi & Sertifikat</h3>
          <p class="text-sm text-neutral-600 dark:text-neutral-400">Tingkatkan retensi siswa dengan sistem Misi (Gamifikasi) dan terbitkan sertifikat PDF otomatis ber-QR Code validasi publik.</p>
        </div>
        <div class="liquid-glass p-6 rounded-3xl">
          <div class="w-12 h-12 bg-orange-100 dark:bg-orange-900/50 text-orange-600 dark:text-orange-400 rounded-2xl flex items-center justify-center mb-4">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
          </div>
          <h3 class="font-display font-bold text-lg mb-2">Billing & Multi-Tenant</h3>
          <p class="text-sm text-neutral-600 dark:text-neutral-400">Kirim tagihan ke orang tua/siswa langsung dari sistem. Mendukung arsitektur multi-tenant jika Anda punya banyak cabang lembaga.</p>
        </div>
      </div>
    </section>

    {{-- PRICING CARDS --}}
    <section class="max-w-7xl mx-auto px-6 pb-20 reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
      <div class="text-center mb-10">
        <h2 class="font-display text-3xl font-bold">Investasi Fleksibel. <span class="text-fuchsia-500">Mulai dari Rp 35rb/bln.</span></h2>
        <p class="mt-2 text-neutral-500">Pilih paket, isi form di bawah, bayar, dan LMS Anda siap digunakan.</p>
      </div>

      @php
        $pricing = [
          'D' => [
            'name' => 'Paket D', 'desc' => 'Basic Individual', 'annual' => 250000, 
            'm1'=>35000, 'm3'=>90000, 'm6'=>162000, 'm12'=>250000, 
            'badge' => 'DISKON 60%', 'popular'=>false, 'color' => 'blue',
            'features' => ['1 Akun Teacher', 'Akun Student Tak Terbatas', 'Materi & Tugas Dasar', 'Penilaian Otomatis']
          ],
          'C' => [
            'name' => 'Paket C', 'desc' => 'Perorangan / Les Privat', 'annual' => 350000, 
            'm1'=>50000, 'm3'=>135000, 'm6'=>240000, 'm12'=>350000, 
            'badge' => 'PILIHAN FAVORIT', 'popular'=>true, 'color' => 'fuchsia',
            'features' => ['Semua fitur Paket D', 'Tambahan Akun Parent (Ortu)', 'Sertifikat Kelulusan Otomatis', 'Gamifikasi (Misi Belajar)']
          ],
          'B' => [
            'name' => 'Paket B', 'desc' => 'Lembaga / Kursus', 'annual' => 699000, 
            'm1'=>90000, 'm3'=>243000, 'm6'=>432000, 'm12'=>699000, 
            'badge' => 'DISKON 77%', 'popular'=>false, 'color' => 'blue',
            'features' => ['Semua fitur Paket C', 'Akun Owner / Admin', 'Multi Guru / Instruktur', 'Sistem Tagihan & Invoice']
          ],
          'A' => [
            'name' => 'Paket A', 'desc' => 'Sekolah / Yayasan Besar', 'annual' => 1199999, 
            'm1'=>140000, 'm3'=>378000, 'm6'=>672000, 'm12'=>1199999, 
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
                           : 'border border-neutral-200 dark:border-slate-800 shadow-lg hover:shadow-xl hover:-translate-y-1' }}">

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
                <div class="text-xs text-neutral-500 mt-1">Bila ditagih tahunan (Rp {{ number_format($p['m12'],0,',','.') }})</div>
              </div>

              <ul class="space-y-4 mb-8 flex-1 text-sm font-medium text-neutral-700 dark:text-neutral-300">
                @foreach($p['features'] as $feature)
                  <li class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-{{ $p['color'] }}-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                    <span>{{ $feature }}</span>
                  </li>
                @endforeach
              </ul>

              <button type="button"
                      class="w-full py-3 rounded-xl font-bold transition-all
                             {{ $p['popular'] ? 'bg-gradient-to-r from-fuchsia-500 to-pink-500 text-white shadow-lg hover:shadow-fuchsia-500/25' : 'bg-neutral-100 dark:bg-slate-800 hover:bg-neutral-200 dark:hover:bg-slate-700 text-neutral-900 dark:text-white' }}"
                      onclick="selectPackage('{{ $key }}')">
                Pilih Paket Ini
              </button>
            </div>
          </div>
        @endforeach
      </div>
    </section>

    {{-- REGISTRATION FORM --}}
    <section id="form-section" class="max-w-4xl mx-auto px-6 pb-24 reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
      <div class="liquid-glass rounded-[2.5rem] p-8 md:p-12 shadow-2xl relative overflow-hidden">
        
        <!-- Form Decor -->
        <div class="absolute top-0 right-0 w-64 h-64 bg-fuchsia-400/10 blur-3xl rounded-full pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-blue-400/10 blur-3xl rounded-full pointer-events-none"></div>

        <div class="text-center mb-10 relative z-10">
          <h2 class="font-display text-3xl font-extrabold text-neutral-900 dark:text-white">Amankan LMS Anda Sekarang</h2>
          <p class="mt-2 text-neutral-600 dark:text-neutral-400">Tim kami akan langsung menyiapkan instance khusus untuk Anda setelah konfirmasi via WhatsApp.</p>
        </div>

        <form id="lenbee-form" class="space-y-6 relative z-10" onsubmit="return handleSubmit(event)">
          @csrf
          
          <div class="grid md:grid-cols-2 gap-6">
            <div>
              <label for="name" class="block text-sm font-semibold mb-2">Nama Lengkap (Owner/PIC)</label>
              <input type="text" id="name" name="name" required class="w-full bg-white/60 dark:bg-slate-900/60 border border-neutral-200 dark:border-slate-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-fuchsia-500 focus:border-transparent transition-all outline-none">
            </div>
            <div>
              <label for="org" class="block text-sm font-semibold mb-2">Nama Instansi / E-Course / Merek</label>
              <input type="text" id="org" name="org" required class="w-full bg-white/60 dark:bg-slate-900/60 border border-neutral-200 dark:border-slate-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-fuchsia-500 focus:border-transparent transition-all outline-none">
            </div>
          </div>

          <div class="grid md:grid-cols-2 gap-6">
            <div>
              <label for="email" class="block text-sm font-semibold mb-2">Email Aktif</label>
              <input type="email" id="email" name="email" required class="w-full bg-white/60 dark:bg-slate-900/60 border border-neutral-200 dark:border-slate-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-fuchsia-500 focus:border-transparent transition-all outline-none">
            </div>
            <div>
              <label for="whatsapp" class="block text-sm font-semibold mb-2">No. WhatsApp</label>
              <input type="tel" id="whatsapp" name="whatsapp" placeholder="Contoh: 62812xxxx" required class="w-full bg-white/60 dark:bg-slate-900/60 border border-neutral-200 dark:border-slate-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-fuchsia-500 focus:border-transparent transition-all outline-none">
              <p class="mt-1.5 text-xs text-neutral-500">Awali dengan 62 (Tanpa angka 0 atau +).</p>
            </div>
          </div>

          <div class="grid md:grid-cols-3 gap-6 p-6 rounded-2xl bg-neutral-50/50 dark:bg-slate-800/30 border border-neutral-100 dark:border-slate-700/50">
            <div>
              <label for="package" class="block text-sm font-semibold mb-2 text-fuchsia-600 dark:text-fuchsia-400">Pilih Paket</label>
              <select id="package" name="package" required class="w-full bg-white dark:bg-slate-900 border border-neutral-200 dark:border-slate-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-fuchsia-500 focus:border-transparent outline-none cursor-pointer">
                <option value="" disabled selected>-- Pilih --</option>
                <option value="D">Paket D (Basic)</option>
                <option value="C">Paket C (Privat)</option>
                <option value="B">Paket B (Lembaga)</option>
                <option value="A">Paket A (Sekolah)</option>
              </select>
            </div>
            <div>
              <label for="duration" class="block text-sm font-semibold mb-2 text-fuchsia-600 dark:text-fuchsia-400">Durasi</label>
              <select id="duration" name="duration" required class="w-full bg-white dark:bg-slate-900 border border-neutral-200 dark:border-slate-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-fuchsia-500 focus:border-transparent outline-none cursor-pointer">
                <option value="" disabled selected>-- Pilih --</option>
                <option value="m1">1 Bulan</option>
                <option value="m3">3 Bulan (Lebih Hemat)</option>
                <option value="m6">6 Bulan</option>
                <option value="m12">12 Bulan (Paling Murah)</option>
              </select>
            </div>
            <div>
              <label for="price_preview" class="block text-sm font-semibold mb-2 text-neutral-500">Estimasi Tagihan</label>
              <input type="text" id="price_preview" class="w-full bg-neutral-100 dark:bg-slate-800/80 border border-transparent rounded-xl px-4 py-3 font-bold text-lg text-center" disabled placeholder="Rp 0">
            </div>
          </div>

          <div>
            <label for="notes" class="block text-sm font-semibold mb-2">Pesan Tambahan (Opsional)</label>
            <textarea id="notes" name="notes" rows="3" placeholder="Punya request domain khusus atau bantuan migrasi data?" class="w-full bg-white/60 dark:bg-slate-900/60 border border-neutral-200 dark:border-slate-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-fuchsia-500 focus:border-transparent transition-all outline-none"></textarea>
          </div>

          <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-4">
            <a href="{{ route('login') }}" class="text-sm font-medium text-neutral-500 hover:text-fuchsia-500 transition-colors underline underline-offset-4">Sudah punya LMS? Masuk disini</a>
            
            <button type="submit" class="w-full sm:w-auto inline-flex justify-center items-center gap-3 rounded-xl px-8 py-4 bg-gradient-to-r from-blue-600 via-fuchsia-600 to-pink-600 text-white font-bold text-lg hover:scale-105 shadow-lg shadow-fuchsia-500/30 transition-all duration-300">
              Kirim via WhatsApp
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.347-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.876 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
            </button>
          </div>
        </form>
      </div>
    </section>
  </div>

  @php $WA_NUMBER = '62895383392364'; @endphp

  <script>
    const PRICING = {
      A: { m1: 140000, m3: 378000, m6: 672000, m12: 1199999 },
      B: { m1:  90000, m3: 243000, m6: 432000, m12:  699000 },
      C: { m1:  50000, m3: 135000, m6: 240000, m12:  350000 },
      D: { m1:  35000, m3:  90000, m6: 162000, m12:  250000 },
    };
    
    const formatter = new Intl.NumberFormat('id-ID');

    function selectPackage(key) {
      document.getElementById('package').value = key;
      // Set durasi default ke tahunan (m12) agar pengguna langsung melihat estimasi promo terbaik
      if(!document.getElementById('duration').value) {
        document.getElementById('duration').value = 'm12'; 
      }
      updatePricePreview();
      document.getElementById('form-section').scrollIntoView({ behavior: 'smooth' });
    }

    function updatePricePreview(){
      const pkg = document.getElementById('package').value;
      const dur = document.getElementById('duration').value;
      const out = document.getElementById('price_preview');
      if(PRICING[pkg] && PRICING[pkg][dur]){
        out.value = 'Rp ' + formatter.format(PRICING[pkg][dur]);
      } else { out.value = ''; }
    }
    
    document.getElementById('package').addEventListener('change', updatePricePreview);
    document.getElementById('duration').addEventListener('change', updatePricePreview);

    function handleSubmit(e){
      e.preventDefault();
      const name = document.getElementById('name').value.trim();
      const email = document.getElementById('email').value.trim();
      const wa = document.getElementById('whatsapp').value.trim();
      const org = document.getElementById('org').value.trim();
      const pkg = document.getElementById('package').value;
      const dur = document.getElementById('duration').value;
      const notes = document.getElementById('notes').value.trim();
      
      if(!PRICING[pkg] || !PRICING[pkg][dur]){ 
        alert('Mohon pilih paket dan durasi berlangganan terlebih dahulu.'); 
        return false; 
      }
      
      const price = PRICING[pkg][dur];
      const durLabel = {m1:'1 Bulan', m3:'3 Bulan', m6:'6 Bulan', m12:'12 Bulan (Tahunan)'}[dur];
      
      // Formatting text to WhatsApp
      const lines = [
        `*Halo Tim Lenbee! 🚀*`,
        `Saya tertarik untuk berlangganan LMS Lenbee. Berikut detail data saya:`,
        ``,
        `👤 *Nama PIC:* ${name}`,
        `🏢 *Instansi/Brand:* ${org}`,
        `📧 *Email:* ${email}`,
        `📱 *WhatsApp:* ${wa}`,
        `📦 *Paket Pilihan:* Paket ${pkg}`,
        `⏳ *Durasi:* ${durLabel}`,
        `💵 *Estimasi:* Rp ${formatter.format(price)}`,
        ``,
        notes ? `📝 *Catatan:* ${notes}` : `Mohon panduannya untuk proses setup & pembayaran selanjutnya. Terima kasih!`
      ].filter(Boolean);

      const text = encodeURIComponent(lines.join('\n'));
      const phone = @json($WA_NUMBER);
      
      window.open(`https://wa.me/${phone}?text=${text}`, '_blank');
      return false;
    }

    // Prefill dari halaman utama (jika di-passing via URL parameters)
    document.addEventListener('DOMContentLoaded', () => {
      const q = new URLSearchParams(window.location.search);
      const pkg = q.get('package');
      const dur = q.get('duration');
      if (pkg && PRICING[pkg]) {
        document.getElementById('package').value = pkg;
      }
      if (dur && ['m1','m3','m6','m12'].includes(dur)) {
        document.getElementById('duration').value = dur;
      }
      updatePricePreview();
    });
  </script>
  
  {{-- AlpineJS Intersect Plugin for scroll animations --}}
  <script src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
</body>
</html>