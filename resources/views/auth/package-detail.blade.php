{{-- resources/views/auth/package-detail.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Paket — LMS Lenbee</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-ocean-mesh-soft-26">
  <div class="max-w-5xl mx-auto px-6 py-10">
    {{-- Banner promo (opsional) --}}
    <div class="rounded-2xl bg-gradient-brand-soft-26 text-white px-6 py-4 mb-8 flex items-center justify-between">
      <div class="font-semibold">Jangan lewatkan!</div>
      <div class="text-sm md:text-base font-medium">+ 2 bulan akses GRATIS di paket tahunan</div>
    </div>

    <h1 class="text-3xl md:text-4xl font-extrabold text-neutral-900 mb-6">Keranjang Anda</h1>

    <div class="grid md:grid-cols-2 gap-8">
      {{-- Kolom kiri: detail paket --}}
      <div class="rounded-2xl border border-neutral-200 bg-white shadow p-6">
        <div class="flex items-center justify-between">
          <div>
            <h2 class="text-xl font-bold text-primary-600">{{ $package['name'] }}</h2>
            <p class="text-neutral-600">{{ $package['desc'] }}</p>
          </div>
          <span class="px-3 py-1 text-xs font-bold rounded-full
                       {{ $package['highlight'] ? 'bg-primary-600 text-white' : 'bg-gradient-brand text-white' }}">
            {{ $package['badge'] }}
          </span>
        </div>

        {{-- Durasi --}}
        <div class="mt-6">
          <label for="duration" class="block text-sm font-medium text-neutral-700 mb-1">Durasi</label>
          <div class="flex items-center gap-3">
            <select id="duration"
              class="rounded-md border-neutral-300 focus:border-primary-500 focus:ring-primary-500"
              onchange="updateDetailPrice()">
              <option value="m1"  @selected($defaultDuration==='m1')>1 bulan</option>
              <option value="m3"  @selected($defaultDuration==='m3')>3 bulan</option>
              <option value="m6"  @selected($defaultDuration==='m6')>6 bulan</option>
              <option value="m12" @selected($defaultDuration==='m12')>12 bulan</option>
            </select>

            <span id="save-badge"
                  class="hidden text-xs font-semibold rounded-full px-3 py-1 bg-success-600 text-white">
              HEMAT
            </span>
          </div>
          <p class="text-xs text-neutral-500 mt-1">Bisa dibatalkan kapan saja.</p>
        </div>

        {{-- Harga --}}
        <div class="mt-6 border-t border-neutral-200 pt-4">
          <div class="text-neutral-400 line-through text-sm">Rp {{ number_format($package['normal'],0,',','.') }}</div>
          <div id="price" class="text-3xl font-extrabold text-primary-600">
            Rp {{ number_format($package['m12'],0,',','.') }}
          </div>
          <p id="price-note" class="text-sm text-neutral-500">
            Rp {{ number_format(round($package['m12']/12),0,',','.') }}/bulan
          </p>
        </div>

        {{-- Benefit (warna biru elegan, bukan ceklis hijau) --}}
        <ul class="mt-6 space-y-3 text-sm text-neutral-800">
          <li class="flex gap-3 items-start">
            <span class="mt-0.5 inline-flex h-5 w-5 items-center justify-center rounded-full bg-gradient-ocean text-white">
              <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="currentColor"><path d="M9 16.17l-3.88-3.88a1 1 0 10-1.41 1.41l4.59 4.59a1 1 0 001.41 0l9.59-9.59a1 1 0 10-1.41-1.41L9 16.17z"/></svg>
            </span>
            Role: {{ $package['roles'] }}
          </li>
          @foreach(($package['extras'] ?? []) as $line)
            <li class="flex gap-3 items-start">
              <span class="mt-0.5 inline-flex h-5 w-5 items-center justify-center rounded-full bg-gradient-ocean text-white">
                <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="currentColor"><path d="M9 16.17l-3.88-3.88a1 1 0 10-1.41 1.41l4.59 4.59a1 1 0 001.41 0l9.59-9.59a1 1 0 10-1.41-1.41L9 16.17z"/></svg>
              </span>
              {{ $line }}
            </li>
          @endforeach
          <li class="flex gap-3 items-start">
            <span class="mt-0.5 inline-flex h-5 w-5 items-center justify-center rounded-full bg-gradient-ocean text-white">
              <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="currentColor"><path d="M9 16.17l-3.88-3.88a1 1 0 10-1.41 1.41l4.59 4.59a1 1 0 001.41 0l9.59-9.59a1 1 0 10-1.41-1.41L9 16.17z"/></svg>
            </span>
            Akses mobile, dashboard interaktif, pelaporan progres
          </li>
          <li class="flex gap-3 items-start">
            <span class="mt-0.5 inline-flex h-5 w-5 items-center justify-center rounded-full bg-gradient-ocean text-white">
              <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="currentColor"><path d="M9 16.17l-3.88-3.88a1 1 0 10-1.41 1.41l4.59 4.59a1 1 0 001.41 0l9.59-9.59a1 1 0 10-1.41-1.41L9 16.17z"/></svg>
            </span>
            Dukungan onboarding & support teknis (chat)
          </li>
        </ul>
      </div>

      {{-- Kolom kanan: Ringkasan --}}
      <div class="rounded-2xl border border-neutral-200 bg-white shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Daftar pesanan</h3>
        <div class="space-y-2 text-sm">
          <div class="flex justify-between"><span>{{ $package['name'] }}</span><span id="summary-plan">{{ $package['desc'] }}</span></div>
          <div class="flex justify-between"><span>Durasi</span><span id="summary-duration">12 bulan</span></div>
          <div class="flex justify-between"><span>Harga</span><span id="summary-price">Rp {{ number_format($package['m12'],0,',','.') }}</span></div>
        </div>
        <hr class="my-4">
        <div class="flex justify-between text-lg font-bold text-primary-600">
          <span>Subtotal</span>
          <span id="subtotal">Rp {{ number_format($package['m12'],0,',','.') }}</span>
        </div>

        <button onclick="goToRegister()"
                class="w-full mt-6 py-3 rounded-lg bg-primary-600 hover:bg-primary-700 active:scale-[0.99] text-white font-semibold transition-all">
          Lanjutkan ke Registrasi & WhatsApp
        </button>
      </div>
    </div>
  </div>

  <script>
    const PKG = @json($package);
    const DUR_LABEL = { m1: '1 bulan', m3: '3 bulan', m6: '6 bulan', m12: '12 bulan' };
    const fmt = new Intl.NumberFormat('id-ID');

    function updateDetailPrice() {
      const dur = document.getElementById('duration').value;
      const price = PKG[dur];
      document.getElementById('price').innerText = 'Rp ' + fmt.format(price);
      document.getElementById('price-note').innerText = fmt.format(Math.round(price / (dur==='m12' ? 12 : (dur==='m6'?6:(dur==='m3'?3:1))))) + '/bulan';
      document.getElementById('summary-duration').innerText = DUR_LABEL[dur];
      document.getElementById('summary-price').innerText = 'Rp ' + fmt.format(price);
      document.getElementById('subtotal').innerText = 'Rp ' + fmt.format(price);

      // Badge hemat muncul untuk paket panjang
      const save = document.getElementById('save-badge');
      if (dur === 'm6' || dur === 'm12') {
        save.classList.remove('hidden');
        save.textContent = dur === 'm12' ? 'HEMAT MAKSIMAL' : 'LEBIH HEMAT';
      } else {
        save.classList.add('hidden');
      }
    }

    function goToRegister() {
      const dur = document.getElementById('duration').value;
      window.location.href = `{{ route('register') }}?package={{ $package['key'] }}&duration=${dur}`;
    }

    // init
    document.addEventListener('DOMContentLoaded', updateDetailPrice);
  </script>
</body>
</html>
