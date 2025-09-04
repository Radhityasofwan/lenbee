{{-- resources/views/auth/login.blade.php --}}
@extends('layouts.auth-panel')

@php
  // pastikan: php artisan storage:link (file di storage/app/public/images/login.jpg)
  $preview = \Illuminate\Support\Facades\Storage::url('images/login.jpg');
@endphp

@section('panel')
  {{-- Wrapper dalam panel: tambahkan ring & inner shadow bernuansa primary --}}
  <div class="relative rounded-[36px] md:rounded-[44px] overflow-hidden
              ring-1 ring-primary-500/10 shadow-[inset_0_1px_0_rgba(255,255,255,.04)]">

    {{-- GRID: mobile = stacked (img -> form), desktop = 2 kolom --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-0">

      {{-- Gambar: ditampilkan juga di mobile --}}
      <div class="relative">
        <img src="{{ $preview }}" alt="Preview"
             class="h-48 sm:h-56 md:h-full w-full object-cover
                    rounded-t-[36px] md:rounded-t-none md:rounded-l-[44px]" />
        {{-- overlay halus --}}
        <div class="absolute inset-0 bg-gradient-to-b from-black/10 via-black/0 to-black/40 md:bg-gradient-to-r md:from-black/20 md:via-black/0 md:to-black/40"></div>

        {{-- tag brand --}}
        <div class="absolute bottom-4 left-4 flex items-center gap-2">
          <span class="inline-flex h-8 w-8 rounded-lg bg-gradient-ocean items-center justify-center text-white shadow ring-1 ring-white/20">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M12 3 2 8l10 5 8-4v6h2V8l-10-5Zm0 13-6-3v4l6 3 6-3v-4l-6 3Z"/>
            </svg>
          </span>
          <span class="text-sm font-medium">LMS Lenbee</span>
        </div>
      </div>

      {{-- Form Panel — biru gradasi ala card pricelist + bottom outline shadow --}}
<div class="relative overflow-hidden
            px-5 sm:px-7 md:px-10 py-7 md:py-10
            rounded-2xl bg-gradient-ocean text-white
            backdrop-blur-xl ring-1 ring-primary-500/30">

  {{-- Shadow/Glow di BAWAH panel (outline), bukan di input --}}
  <div class="pointer-events-none absolute inset-x-8 -bottom-5 h-12
              rounded-full blur-3xl opacity-55 bg-gradient-ocean"></div>

  <h1 class="text-2xl md:text-[26px] font-semibold">Selamat datang kembali</h1>
  <p class="mt-1 text-sm text-white/80">Masukkan detail Anda untuk melanjutkan.</p>

  <x-auth-session-status class="mt-3" :status="session('status')" />

  <form x-data="{ show:false, loading:false }"
        x-on:submit="loading=true"
        method="POST" action="{{ route('login') }}"
        class="mt-6 space-y-4">
    @csrf

    {{-- Email --}}
    <div>
      <label for="email" class="sr-only">Email</label>
      <div class="relative">
        <input id="email" type="email" name="email" :value="old('email')" required
               autocomplete="username" placeholder="Email address"
               class="peer w-full rounded-xl
                      bg-white/92 text-neutral-900 placeholder-neutral-500
                      border border-white/40 focus:border-primary-300
                      focus:ring-2 focus:ring-primary-300
                      py-3 pl-11 pr-3 transition" />
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5
                    text-primary-500 transition-colors
                    peer-focus:text-primary-400"
             viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
          <path d="M20 4H4a2 2 0 0 0-2 2v.35l10 6 10-6V6a2 2 0 0 0-2-2Zm0 4.8-8.6 5.16a1 1 0 0 1-1.05 0L4 8.8V18a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8.8Z"/>
        </svg>
      </div>
      <x-input-error :messages="$errors->get('email')" class="mt-1" />
    </div>

    {{-- Password --}}
    <div>
      <label for="password" class="sr-only">Password</label>
      <div class="relative">
        <input id="password" name="password" x-bind:type="show ? 'text' : 'password'" required
               autocomplete="current-password" placeholder="Password"
               class="peer w-full rounded-xl
                      bg-white/92 text-neutral-900 placeholder-neutral-500
                      border border-white/40 focus:border-primary-300
                      focus:ring-2 focus:ring-primary-300
                      py-3 pl-11 pr-11 transition" />
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5
                    text-primary-500 transition-colors
                    peer-focus:text-primary-400"
             viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
          <path d="M18 8h-1V6a5 5 0 0 0-10 0v2H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V10a2 2 0 0 0-2-2Zm-6 9a2 2 0 1 1 0-4 2 2 0 0 1 0 4Zm3-9H9V6a3 3 0 1 1 6 0v2Z"/>
        </svg>

        {{-- toggle show/hide --}}
        <button type="button" x-on:click="show=!show"
                class="absolute right-3 top-1/2 -translate-y-1/2 text-neutral-600 hover:text-neutral-800">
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

    {{-- CTA konsisten dengan pricelist --}}
    <x-primary-button
      class="w-full justify-center rounded-xl py-3 text-[15px] font-semibold
             bg-primary-600 hover:bg-primary-700 text-white
             ring-1 ring-white/10 shadow-[0_10px_30px_rgba(37,99,235,.28)]
             focus:ring-2 focus:ring-primary-300 disabled:opacity-70"
      x-bind:disabled="loading">
      <span x-show="!loading">Lanjutkan dengan Email</span>
      <span x-show="loading" x-cloak class="inline-flex items-center gap-2">
        <svg class="w-5 h-5 animate-spin" viewBox="0 0 24 24" fill="none">
          <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-opacity=".25" stroke-width="4"/>
          <path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="4"/>
        </svg>
        Processing…
      </span>
    </x-primary-button>

    {{-- Link daftar --}}
    <p class="text-sm text-white/85 mt-8">
      Belum punya akun? <a href="{{ route('register') }}" class="font-medium underline">Daftar sekarang</a>
    </p>
  </form>
</div>
@endsection
