@extends('layouts.auth-panel')

@section('panel')
  <div class="relative rounded-[2.5rem] overflow-hidden liquid-glass shadow-2xl border border-white/50 dark:border-slate-700/50">
    <div class="grid grid-cols-1 lg:grid-cols-2">

      {{-- Left: Education narrative / Visual --}}
      <div class="relative p-8 md:p-12 text-white flex flex-col justify-between overflow-hidden min-h-[400px]">
        {{-- Background Decoration --}}
        <div class="absolute inset-0 bg-gradient-to-br from-blue-600 via-fuchsia-600 to-pink-600"></div>
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-white/20 blur-3xl rounded-full pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-black/20 blur-3xl rounded-full pointer-events-none"></div>

        <div class="relative z-10">
          <a href="{{ url('/') }}" class="inline-flex items-center gap-2 group mb-8">
            <span class="h-10 w-10 rounded-2xl bg-white/20 backdrop-blur-md text-white grid place-items-center shadow-lg group-hover:scale-105 transition-transform border border-white/30">
              <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3 1 8l11 5 9-4.09V16h2V8L12 3Zm0 13L5 12v4l7 3 7-3v-4l-7 4Z"/></svg>
            </span>
            <span class="font-display text-2xl font-bold tracking-tight">{{ config('app.name', 'LENBEE') }}</span>
          </a>

          <h2 class="font-display text-4xl font-extrabold leading-[1.15] mb-4">
            Selamat Datang <br>Kembali.
          </h2>
          <p class="text-white/80 text-lg font-medium max-w-sm">
            Masuk ke dasbor Anda untuk melanjutkan proses belajar dan mengajar.
          </p>
        </div>

        <div class="relative z-10 mt-12 grid grid-cols-2 gap-4">
          <div class="bg-white/10 backdrop-blur-sm border border-white/20 rounded-2xl p-4">
            <div class="text-2xl mb-2">🚀</div>
            <div class="font-semibold text-sm">Akses Cepat</div>
            <div class="text-xs text-white/70 mt-1">Ke semua materi & tugas</div>
          </div>
          <div class="bg-white/10 backdrop-blur-sm border border-white/20 rounded-2xl p-4">
            <div class="text-2xl mb-2">📊</div>
            <div class="font-semibold text-sm">Pantau Progres</div>
            <div class="text-xs text-white/70 mt-1">Lihat perkembangan belajar</div>
          </div>
        </div>
      </div>

      {{-- Right: Login form --}}
      <div class="relative p-8 md:p-12 bg-white dark:bg-slate-900 text-slate-900 dark:text-white flex flex-col justify-center">

        <div class="relative z-10 w-full max-w-md mx-auto">
          <div class="mb-8">
            <h1 class="font-display text-3xl font-bold">Log in</h1>
            <p class="mt-2 text-neutral-500 dark:text-neutral-400">Masukkan kredensial akun Anda.</p>
          </div>

          <x-auth-session-status class="mb-4" :status="session('status')" />

          <form x-data="{ show:false }" method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            {{-- Email --}}
            <div>
              <label for="email" class="block text-sm font-semibold mb-1.5 text-neutral-700 dark:text-neutral-300">Email</label>
              <div class="relative">
                <input id="email" type="email" name="email" :value="old('email')" required autofocus
                       autocomplete="username" placeholder="nama@email.com"
                       class="w-full rounded-xl bg-neutral-50 dark:bg-slate-800/50 text-neutral-900 dark:text-white placeholder-neutral-400 dark:placeholder-slate-500
                              border border-neutral-200 dark:border-slate-700 focus:border-fuchsia-500 dark:focus:border-fuchsia-500
                              focus:ring-2 focus:ring-fuchsia-500/20 py-3.5 pl-11 pr-4 transition-all outline-none" />
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 h-5 w-5 text-neutral-400"
                     viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                  <path d="M20 4H4a2 2 0 0 0-2 2v.35l10 6 10-6V6a2 2 0 0 0-2-2Zm0 4.8-8.6 5.16a1 1 0 0 1-1.05 0L4 8.8V18a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8.8Z"/>
                </svg>
              </div>
              <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            {{-- Password --}}
            <div>
              <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-sm font-semibold text-neutral-700 dark:text-neutral-300">Password</label>
                @if (Route::has('password.request'))
                  <a href="{{ route('password.request') }}" class="text-sm font-medium text-fuchsia-600 dark:text-fuchsia-400 hover:text-fuchsia-500 transition-colors">Lupa Password?</a>
                @endif
              </div>
              <div class="relative">
                <input id="password" name="password" x-bind:type="show ? 'text' : 'password'" required
                       autocomplete="current-password" placeholder="••••••••"
                       class="w-full rounded-xl bg-neutral-50 dark:bg-slate-800/50 text-neutral-900 dark:text-white placeholder-neutral-400 dark:placeholder-slate-500
                              border border-neutral-200 dark:border-slate-700 focus:border-fuchsia-500 dark:focus:border-fuchsia-500
                              focus:ring-2 focus:ring-fuchsia-500/20 py-3.5 pl-11 pr-12 transition-all outline-none" />
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 h-5 w-5 text-neutral-400"
                     viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                  <path d="M18 8h-1V6a5 5 0 0 0-10 0v2H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V10a2 2 0 0 0-2-2Zm-6 9a2 2 0 1 1 0-4 2 2 0 0 1 0 4Zm3-9H9V6a3 3 0 1 1 6 0v2Z"/>
                </svg>
                <button type="button" x-on:click="show=!show"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-neutral-400 hover:text-neutral-600 dark:hover:text-neutral-300 focus:outline-none">
                  <svg x-show="!show" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 5C5 5 2 12 2 12s3 7 10 7 10-7 10-7-3-7-10-7Zm0 12a5 5 0 1 1 0-10 5 5 0 0 1 0 10Z"/>
                  </svg>
                  <svg x-show="show" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M3 4.27 4.28 3 21 19.72 19.73 21l-2.2-2.2A12.1 12.1 0 0 1 12 19C5 19 2 12 2 12a20.7 20.7 0 0 1 5.08-6.62L3 4.27ZM12 7a5 5 0 0 1 5 5c0 .58-.1 1.14-.29 1.65L13.35 10.3A3 3 0 0 0 12 10a3 3 0 0 0-3 3c0 .35.06.68.17 1L7.36 12.54A5 5 0 0 1 12 7Z"/>
                  </svg>
                </button>
              </div>
              <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            {{-- Remember Me --}}
            <div class="block">
                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                    <input id="remember_me" type="checkbox" class="rounded border-neutral-300 text-fuchsia-500 shadow-sm focus:ring-fuchsia-500 dark:border-slate-700 dark:bg-slate-900 dark:focus:ring-fuchsia-600 dark:focus:ring-offset-slate-900" name="remember">
                    <span class="ms-2 text-sm text-neutral-600 dark:text-neutral-400">Ingat saya</span>
                </label>
            </div>

            <button type="submit" class="w-full flex justify-center items-center py-3.5 px-4 border border-transparent rounded-xl shadow-md text-base font-bold text-white bg-gradient-to-r from-blue-600 to-fuchsia-600 hover:from-blue-700 hover:to-fuchsia-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-fuchsia-500 transition-all transform hover:scale-[1.02]">
              Masuk
            </button>

            @if (Route::has('register'))
            <p class="text-center text-sm text-neutral-600 dark:text-neutral-400 mt-6">
              Belum punya akun? <a href="{{ route('register') }}" class="font-bold text-neutral-900 dark:text-white hover:text-fuchsia-500 dark:hover:text-fuchsia-400 transition-colors">Daftar sekarang</a>
            </p>
            @endif
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection