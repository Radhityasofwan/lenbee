{{-- resources/views/auth/register.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register — LMS Lenbee</title>
  @vite(['resources/css/app.css','resources/js/app.js'])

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
</head>
<body class="min-h-screen bg-gradient-ocean-mesh-soft-26 text-neutral-800 dark:text-neutral-100">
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
    
    {{-- TOMBOL THEME TOGGLE --}}
    <div class="absolute top-4 right-4 z-10">
      <button @click="theme.toggle()"
              class="p-2 rounded-full bg-white/50 dark:bg-slate-800/50 backdrop-blur-sm border border-white/60 dark:border-white/10 text-neutral-800 dark:text-neutral-200 hover:bg-white/80 dark:hover:bg-slate-800/80 focus:outline-none focus:ring-2 focus:ring-primary-500 transition">
        <span class="sr-only">Toggle theme</span>
        <svg x-show="!theme.isDark" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
        </svg>
        <svg x-show="theme.isDark" x-cloak class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
        </svg>
      </button>
    </div>

    {{-- Hero --}}
    <section class="max-w-7xl mx-auto px-6 py-16 text-center reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
      <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight text-neutral-900 dark:text-white">
        Mulai dengan <span class="text-gradient-ocean">LMS Lenbee</span>
      </h1>
      <p class="mt-4 text-neutral-600 dark:text-neutral-300 max-w-2xl mx-auto text-lg">
        Pilih paket sesuai kebutuhanmu lalu isi formulir singkat. Setelah submit, kamu akan dialihkan ke WhatsApp untuk konfirmasi.
      </p>
    </section>

    {{-- Pricing Cards ala Hostinger style, dengan highlight TERPOPULER --}}
    <section class="max-w-7xl mx-auto px-6 pb-12 reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
      @php
        $pricing = [
          'A' => ['name' => 'Paket A', 'desc' => 'Sekolah Skala Besar', 'annual' => 1199999, 'm1'=>140000, 'm3'=>378000, 'm6'=>672000, 'm12'=>1199999, 'badge' => 'DISKON 40%', 'popular'=>false],
          'B' => ['name' => 'Paket B', 'desc' => 'Lembaga Skala Menengah', 'annual' => 699000,  'm1'=>90000,  'm3'=>243000, 'm6'=>432000, 'm12'=>699000,  'badge' => 'DISKON 77%', 'popular'=>false],
          'C' => ['name' => 'Paket C', 'desc' => 'Perorangan / Les Privat', 'annual' => 350000,  'm1'=>50000,  'm3'=>135000, 'm6'=>240000, 'm12'=>350000,  'badge' => 'TERPOPULER', 'popular'=>true],
          'D' => ['name' => 'Paket D', 'desc' => 'Basic Individual',       'annual' => 250000,  'm1'=>35000,  'm3'=>90000,  'm6'=>162000, 'm12'=>250000,  'badge' => 'DISKON 60%', 'popular'=>false],
        ];
      @endphp

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch">
        @foreach($pricing as $key => $p)
          <div class="relative flex flex-col rounded-2xl bg-white dark:bg-slate-900/50 transition-all duration-300
                       {{ $p['popular']
                           ? 'border-primary-400 dark:border-primary-500 ring-2 ring-primary-300 dark:ring-primary-500/50 shadow-2xl scale-[1.03]'
                           : 'border-neutral-200 dark:border-slate-800 shadow hover:shadow-xl hover:-translate-y-1' }}">

            {{-- Top band / Popular ribbon (full-width seperti referensi) --}}
            <div class="absolute -top-5 left-1/2 -translate-x-1/2 w-[82%] {{ $p['popular'] ? 'bg-primary-600' : 'bg-gradient-ocean' }} text-white text-xs font-bold tracking-wide py-2 rounded-full shadow">
              <div class="text-center">{{ $p['badge'] }}</div>
            </div>

            <div class="p-6 flex-1 flex flex-col">
              <h3 class="text-xl font-bold text-neutral-900 dark:text-white text-center">{{ $p['name'] }}</h3>
              <p class="text-sm text-neutral-500 dark:text-neutral-400 text-center">{{ $p['desc'] }}</p>

              <div class="mt-5 text-center">
                <div class="text-4xl font-extrabold text-primary-600 dark:text-primary-400">Rp {{ number_format($p['m12'],0,',','.') }}<span class="text-base font-medium text-neutral-500 dark:text-neutral-400">/tahun</span></div>
                <div class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">Mulai dari Rp {{ number_format(round($p['m12']/12),0,',','.') }}/bulan</div>
              </div>

              <ul class="mt-6 space-y-2 text-sm text-neutral-800 dark:text-neutral-200 flex-1">
                @php
                  $rows = [
                    'Bulanan: Rp '.number_format($p['m1'],0,',','.'),
                    '3 Bulan: Rp '.number_format($p['m3'],0,',','.'),
                    '6 Bulan: Rp '.number_format($p['m6'],0,',','.'),
                    '12 Bulan: Rp '.number_format($p['m12'],0,',','.'),
                  ];
                @endphp
                @foreach($rows as $row)
                  <li class="flex items-center gap-3 leading-tight">
                    <span class="shrink-0 inline-flex h-5 w-5 items-center justify-center rounded-full bg-gradient-ocean text-white ring-2 ring-white shadow">
                      <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="currentColor" aria-hidden="true"><path d="M9 16.17l-3.88-3.88a1 1 0 10-1.41 1.41l4.59 4.59a1 1 0 001.41 0l9.59-9.59a1 1 0 10-1.41-1.41L9 16.17z"/></svg>
                    </span>
                    <span class="text-[15px]">{{ $row }}</span>
                  </li>
                @endforeach
              </ul>

              <button type="button"
                      class="mt-6 inline-flex items-center justify-center rounded-lg px-4 py-2 text-white font-semibold focus:outline-none focus:ring-2 focus:ring-primary-500
                             {{ $p['popular'] ? 'bg-primary-600 hover:bg-primary-700' : 'bg-gradient-ocean hover:bg-gradient-brand-to-tr' }}"
                      onclick="window.softVisit('{{ route('package.detail',$key) }}', { action: 'advance' })">
                Pilih Paket
              </button>
            </div>
          </div>
        @endforeach
      </div>
    </section>

    <section id="form-section" class="max-w-5xl mx-auto px-6 pb-20 reveal-on-scroll" x-intersect="$el.classList.add('is-revealed')">
      <div class="rounded-2xl border border-neutral-200 dark:border-slate-800 bg-white dark:bg-slate-900/50 shadow">
        <div class="p-6 border-b border-neutral-100 dark:border-slate-800">
          <h2 class="text-2xl font-semibold text-neutral-900 dark:text-white">Form Registrasi</h2>
          <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">Isi data berikut. Setelah submit, kamu akan diarahkan ke WhatsApp untuk konfirmasi.</p>
        </div>

        <form id="lenbee-form" class="p-6 space-y-5" onsubmit="return handleSubmit(event)">
          @csrf
          <div class="grid md:grid-cols-2 gap-4">
            <div>
              <x-input-label for="name" value="Nama Lengkap" />
              <x-text-input id="name" type="text" name="name" class="mt-1 block w-full" required />
            </div>
            <div>
              <x-input-label for="dob" value="Tanggal Lahir" />
              <x-text-input id="dob" type="date" name="dob" class="mt-1 block w-full" required />
            </div>
          </div>

          <div class="grid md:grid-cols-2 gap-4">
            <div>
              <x-input-label for="email" value="Email" />
              <x-text-input id="email" type="email" name="email" class="mt-1 block w-full" required />
            </div>
            <div>
              <x-input-label for="whatsapp" value="No. WhatsApp Aktif" />
              <x-text-input id="whatsapp" type="tel" name="whatsapp" placeholder="62xxxxxxxxxx" class="mt-1 block w-full" required />
              <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">Gunakan format internasional tanpa 0 (contoh: 62812xxxxxxx)</p>
            </div>
          </div>

          <div>
            <x-input-label for="org" value="Asal Instansi / Organisasi" />
            <x-text-input id="org" type="text" name="org" class="mt-1 block w-full" required />
          </div>

          <div class="grid md:grid-cols-3 gap-4">
            <div>
              <x-input-label for="package" value="Paket" />
              <select id="package" name="package" class="mt-1 block w-full rounded-md border-neutral-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white focus:border-primary-500 focus:ring-primary-500" required>
                <option value="" disabled selected>Pilih paket</option>
                <option value="A">Paket A</option>
                <option value="B">Paket B</option>
                <option value="C">Paket C</option>
                <option value="D">Paket D</option>
              </select>
            </div>
            <div>
              <x-input-label for="duration" value="Durasi" />
              <select id="duration" name="duration" class="mt-1 block w-full rounded-md border-neutral-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white focus:border-primary-500 focus:ring-primary-500" required>
                <option value="" disabled selected>Pilih durasi</option>
                <option value="m1">1 Bulan</option>
                <option value="m3">3 Bulan</option>
                <option value="m6">6 Bulan</option>
                <option value="m12">12 Bulan</option>
              </select>
            </div>
            <div>
              <x-input-label for="price_preview" value="Estimasi Harga" />
              <x-text-input id="price_preview" type="text" class="mt-1 block w-full bg-neutral-50 dark:bg-slate-800" disabled />
            </div>
          </div>

          <div>
            <x-input-label for="notes" value="Catatan Tambahan" />
            <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full rounded-md border-neutral-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white focus:border-primary-500 focus:ring-primary-500"></textarea>
          </div>

          <div class="flex items-center justify-between pt-2">
            <a href="{{ route('login') }}" class="text-sm text-neutral-500 hover:text-neutral-700 dark:hover:text-neutral-300 underline">Sudah punya akun? Masuk</a>
            <button type="submit" class="inline-flex items-center gap-2 rounded-lg px-4 py-2 text-white font-semibold bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-info-400">
              Kirim & Konfirmasi via WhatsApp
            </button>
          </div>
        </form>
      </div>
    </section>
  </div>

  {{-- PERBAIKAN: Menggunakan nomor WA yang benar secara langsung untuk menghindari masalah .env --}}
  @php $WA_NUMBER = '62895383392364'; @endphp

  <script>
    const PRICING = {
      A: { m1: 140000, m3: 378000, m6: 672000, m12: 1199999 },
      B: { m1:  90000, m3: 243000, m6: 432000, m12:  699000 },
      C: { m1:  50000, m3: 135000, m6: 240000, m12:  350000 },
      D: { m1:  35000, m3:  90000, m6: 162000, m12:  250000 },
    };
    const formatter = new Intl.NumberFormat('id-ID');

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
      const dob = document.getElementById('dob').value;
      const email = document.getElementById('email').value.trim();
      const wa = document.getElementById('whatsapp').value.trim();
      const org = document.getElementById('org').value.trim();
      const pkg = document.getElementById('package').value;
      const dur = document.getElementById('duration').value;
      const notes = document.getElementById('notes').value.trim();
      if(!PRICING[pkg] || !PRICING[pkg][dur]){ alert('Pilih paket dan durasi terlebih dahulu.'); return false; }
      const price = PRICING[pkg][dur];
      const durLabel = {m1:'1 Bulan', m3:'3 Bulan', m6:'6 Bulan', m12:'12 Bulan'}[dur];
      const lines = [
        `Halo Admin Lenbee, saya ingin daftar.`,
        `Nama: ${name}`,
        `TTL: ${dob}`,
        `Email: ${email}`,
        `WA: ${wa}`,
        `Instansi: ${org}`,
        `Paket: ${pkg}`,
        `Durasi: ${durLabel}`,
        `Estimasi Harga: Rp ${formatter.format(price)}`,
        notes ? `Catatan: ${notes}` : null,
      ].filter(Boolean);
      const text = encodeURIComponent(lines.join('\n'));
      const phone = @json($WA_NUMBER);
      window.location.href = `https://wa.me/${phone}?text=${text}`;
      return false;
    }

    // Prefill dari package-detail
    document.addEventListener('app:page-load', () => {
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
      if (pkg || dur) {
        document.getElementById('form-section').scrollIntoView({ behavior: 'smooth' });
      }
    });
  </script>
  
  {{-- AlpineJS Intersect Plugin for scroll animations --}}
  <script src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
</body>
</html>

