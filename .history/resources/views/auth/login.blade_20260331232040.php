{{-- resources/views/auth/login.blade.php --}}
@extends('layouts.auth-panel')

@section('panel')
  <div class="relative rounded-[36px] md:rounded-[44px] overflow-hidden ring-1 ring-slate-200/60">
    <div class="grid grid-cols-1 lg:grid-cols-2">

      {{-- Left: Education narrative --}}
      <div class="relative p-6 sm:p-8 md:p-10 text-white">
        <div class="absolute inset-0 bg-[linear-gradient(160deg,rgba(15,23,42,.97),rgba(12,32,53,.96),rgba(15,23,42,.98))]"></div>
        <div class="absolute inset-0 opacity-50 bg-[radial-gradient(120%_90%_at_20%_10%,rgba(56,189,248,.25),transparent_60%),radial-gradient(120%_90%_at_90%_90%,rgba(16,185,129,.18),transparent_60%)]"></div>

        <div class="relative z-10 space-y-6">
          <div class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold tracking-wide">
            <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
            Portal Sekolah
          </div>

          <div class="space-y-2">
            <div class="inline-flex items-center gap-2">
              <span class="inline-flex h-10 w-10 rounded-xl bg-white/10 text-white items-center justify-center font-bold">LB</span>
              <span class="text-sm font-medium text-white/80">Lenbee Learning</span>
            </div>
            <h2 class="text-3xl sm:text-[34px] font-semibold leading-tight">
              Ruang belajar digital yang rapi dan mudah dipahami.
            </h2>
            <p class="text-sm text-white/80 max-w-md">
              Kelola kelas, materi, tugas, dan jadwal sekolah dalam satu tempat yang tenang dan terstruktur.
            </p>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
            <div class="rounded-2xl bg-white/8 ring-1 ring-white/10 p-3">
              <div class="text-white/70">Kelas & Siswa</div>
              <div class="text-sm text-white/80">Tersusun rapi per tingkat</div>
            </div>
            <div class="rounded-2xl bg-white/8 ring-1 ring-white/10 p-3">
              <div class="text-white/70">Materi & Tugas</div>
              <div class="text-sm text-white/80">Jelas, konsisten, mudah ditinjau</div>
            </div>
          </div>

          {{-- Illustration --}}
          <div class="relative mt-2">
            <div class="relative rounded-3xl bg-white/6 ring-1 ring-white/10 p-5">
              <svg viewBox="0 0 520 220" class="w-full h-auto text-white/90">
                <defs>
                  <linearGradient id="g1" x1="0" x2="1" y1="0" y2="1">
                    <stop offset="0" stop-color="#7dd3fc"/>
                    <stop offset="1" stop-color="#34d399"/>
                  </linearGradient>
                </defs>
                <rect x="18" y="26" rx="18" ry="18" width="180" height="140" fill="url(#g1)" opacity=".18"/>
                <rect x="230" y="26" rx="18" ry="18" width="270" height="140" fill="url(#g1)" opacity=".12"/>
                <circle cx="110" cy="70" r="28" fill="url(#g1)" opacity=".7"/>
                <path d="M70 135h80v10H70z" fill="white" opacity=".6"/>
                <path d="M250 70h210v12H250z" fill="white" opacity=".55"/>
                <path d="M250 98h160v10H250z" fill="white" opacity=".45"/>
                <path d="M250 126h120v10H250z" fill="white" opacity=".35"/>
                <path d="M340 164c-28 0-50 22-50 50h100c0-28-22-50-50-50z" fill="white" opacity=".12"/>
              </svg>
              <div class="absolute -top-3 -right-3 rounded-2xl bg-white/10 px-3 py-1 text-[11px] uppercase tracking-wider ring-1 ring-white/15">
                Ruang Kelas Digital
              </div>
            </div>
          </div>

          <div class="flex flex-wrap gap-2 text-[11px] text-white/70">
            <span class="rounded-full bg-white/10 px-3 py-1 ring-1 ring-white/10">Administrasi Mudah</span>
            <span class="rounded-full bg-white/10 px-3 py-1 ring-1 ring-white/10">Jadwal Teratur</span>
            <span class="rounded-full bg-white/10 px-3 py-1 ring-1 ring-white/10">Laporan Jelas</span>
          </div>
        </div>
      </div>

      {{-- Right: Login form --}}
      <div class="relative p-6 sm:p-8 md:p-10 bg-white text-slate-900">

        <div class="relative z-10 space-y-6">
          <div>
            <h1 class="text-2xl sm:text-[26px] font-semibold text-slate-900">Masuk ke Portal Sekolah</h1>
            <p class="mt-1 text-sm text-slate-600">Gunakan akun resmi sekolah/organisasi Anda.</p>
          </div>

          <x-auth-session-status class="mt-2" :status="session('status')" />

          <form x-data="{ show:false }"
                method="POST" action="{{ route('login') }}"
                class="space-y-4">
            @csrf

            {{-- Email --}}
            <div>
              <label for="email" class="text-xs font-semibold text-slate-600">Email</label>
              <div class="relative mt-1">
                <input id="email" type="email" name="email" :value="old('email')" required
                       autocomplete="username" placeholder="nama@sekolah.id"
                       class="peer w-full rounded-xl bg-white text-slate-900 placeholder-slate-400
                              border border-slate-200 focus:border-sky-400
                              focus:ring-2 focus:ring-sky-200 py-3 pl-11 pr-3" />
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400 peer-focus:text-sky-500"
                     viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                  <path d="M20 4H4a2 2 0 0 0-2 2v.35l10 6 10-6V6a2 2 0 0 0-2-2Zm0 4.8-8.6 5.16a1 1 0 0 1-1.05 0L4 8.8V18a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8.8Z"/>
                </svg>
              </div>
              <x-input-error :messages="$errors->get('email')" class="mt-1" />
            </div>

            {{-- Password --}}
            <div>
              <label for="password" class="text-xs font-semibold text-slate-600">Password</label>
              <div class="relative mt-1">
                <input id="password" name="password" x-bind:type="show ? 'text' : 'password'" required
                       autocomplete="current-password" placeholder="••••••••"
                       class="peer w-full rounded-xl bg-white text-slate-900 placeholder-slate-400
                              border border-slate-200 focus:border-sky-400
                              focus:ring-2 focus:ring-sky-200 py-3 pl-11 pr-11" />
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400 peer-focus:text-sky-500"
                     viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                  <path d="M18 8h-1V6a5 5 0 0 0-10 0v2H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V10a2 2 0 0 0-2-2Zm-6 9a2 2 0 1 1 0-4 2 2 0 0 1 0 4Zm3-9H9V6a3 3 0 1 1 6 0v2Z"/>
                </svg>
                <button type="button" x-on:click="show=!show"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-700">
                  <svg x-show="!show" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 5C5 5 2 12 2 12s3 7 10 7 10-7 10-7-3-7-10-7Zm0 12a5 5 0 1 1 0-10 5 5 0 0 1 0 10Z"/>
                  </svg>
                  <svg x-show="show" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M3 4.27 4.28 3 21 19.72 19.73 21l-2.2-2.2A12.1 12.1 0 0 1 12 19C5 19 2 12 2 12a20.7 20.7 0 0 1 5.08-6.62L3 4.27ZM12 7a5 5 0 0 1 5 5c0 .58-.1 1.14-.29 1.65L13.35 10.3A3 3 0 0 0 12 10a3 3 0 0 0-3 3c0 .35.06.68.17 1L7.36 12.54A5 5 0 0 1 12 7Z"/>
                  </svg>
                </button>
              </div>
              <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>

            <div class="flex items-center justify-between text-xs text-slate-600">
              <div class="flex items-center gap-2">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                Aman & terenkripsi
              </div>
              @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="font-semibold text-sky-600 hover:text-sky-700">Lupa password?</a>
              @endif
            </div>

            <x-primary-button
              class="w-full justify-center rounded-xl py-3 text-[15px] font-semibold
                     bg-slate-900 hover:bg-slate-800 text-white
                     ring-1 ring-slate-900/10 focus:ring-2 focus:ring-sky-200">
              Masuk
            </x-primary-button>

            <p class="text-sm text-slate-600">
              Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-slate-900 underline">Daftar sekarang</a>
            </p>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection
