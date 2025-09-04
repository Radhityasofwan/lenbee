{{-- resources/views/test.blade.php --}}
@extends('layouts.app')

@section('title', 'Design Test Page')

@section('actions')
  <div class="flex items-center justify-end">
    <x-theme-toggle />
  </div>
@endsection

@section('content')
<div class="space-y-12">

  {{-- 🎓 Elegan & Bersahabat: Card standar --}}
  <section class="space-y-3">
    <h2 class="text-xl font-semibold">Card Elegan</h2>
    <div class="rounded-2xl shadow-lg bg-white dark:bg-slate-800 p-6">
      <p class="text-slate-600 dark:text-slate-300">
        Card sederhana dengan shadow & rounded besar untuk sentuhan ramah.
      </p>
    </div>
  </section>

  {{-- 🎨 Palet Colorful: Brand, Secondary, Accent --}}
  <section class="space-y-3">
    <h2 class="text-xl font-semibold">Palet Warna</h2>
    <div class="grid grid-cols-3 gap-4">
      <div class="h-20 rounded-xl bg-brand-500 text-white flex items-center justify-center">Brand 500</div>
      <div class="h-20 rounded-xl bg-secondary-500 text-white flex items-center justify-center">Secondary 500</div>
      <div class="h-20 rounded-xl bg-accent-400 text-slate-800 flex items-center justify-center">Accent 400</div>
    </div>
  </section>

  {{-- ✨ Glassmorphism --}}
  <section class="space-y-3">
    <h2 class="text-xl font-semibold">Glassmorphism</h2>
    <div class="backdrop-blur-lg bg-white/40 dark:bg-slate-700/40 border border-white/30 dark:border-slate-600/30 rounded-2xl shadow-xl p-6">
      <p class="text-slate-700 dark:text-slate-200">Efek kaca transparan + blur + border semi transparan.</p>
    </div>
  </section>

  {{-- 📱 Grid Responsif --}}
  <section class="space-y-3">
    <h2 class="text-xl font-semibold">Grid Responsif</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
      <div class="h-16 rounded-lg bg-brand-100 dark:bg-brand-800"></div>
      <div class="h-16 rounded-lg bg-brand-200 dark:bg-brand-700"></div>
      <div class="h-16 rounded-lg bg-brand-300 dark:bg-brand-600"></div>
    </div>
  </section>

  {{-- 🚀 Typography & Line Clamp --}}
  <section class="space-y-3">
    <h2 class="text-xl font-semibold">Tipografi & Ringkas Teks</h2>
    <article class="prose max-w-none dark:prose-invert">
      <h3>Contoh Typografi</h3>
      <p class="line-clamp-3">
        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut
        labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco
        laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in
        voluptate velit esse cillum dolore eu fugiat nulla pariatur.
      </p>
      <ul>
        <li>Item list pertama</li>
        <li>Item list kedua</li>
      </ul>
    </article>
  </section>

  {{-- 🟣 Background Colorful Showcase (3 pola siap pakai) --}}
  <section class="space-y-6">
    <h2 class="text-xl font-semibold">Background Colorful (Showcase)</h2>

    {{-- A. Gradient + Blurred Blobs --}}
    <div class="relative overflow-hidden rounded-3xl p-8 ring-1 ring-black/5">
      <div class="absolute inset-0 bg-gradient-to-b from-brand-200 via-sky-100 to-white dark:from-slate-900 dark:via-slate-900 dark:to-slate-900"></div>
      {{-- blobs --}}
      <div class="absolute -top-16 -left-16 h-64 w-64 bg-secondary-400/40 blur-3xl rounded-full"></div>
      <div class="absolute -bottom-20 -right-10 h-72 w-72 bg-accent-400/40 blur-3xl rounded-full"></div>

      <div class="relative">
        <h3 class="text-2xl font-bold text-slate-800 dark:text-white">Gradient + Blobs</h3>
        <p class="text-slate-600 dark:text-slate-300 max-w-2xl">
          Latar belakang gradien lembut ditambah blob blur warna-warni (secondary & accent).
        </p>
      </div>
    </div>

    {{-- B. Radial Gradient Center Glow --}}
    <div class="relative overflow-hidden rounded-3xl p-8 ring-1 ring-black/5
                bg-[radial-gradient(1000px_600px_at_50%_-10%,theme(colors.brand.300/0.35),transparent_60%)]
                dark:bg-[radial-gradient(1000px_600px_at_50%_-10%,theme(colors.brand.700/0.35),transparent_60%)]">
      <div class="relative">
        <h3 class="text-2xl font-bold text-slate-800 dark:text-white">Radial Glow</h3>
        <p class="text-slate-600 dark:text-slate-300 max-w-2xl">
          Sorotan radial di bagian atas untuk memberi nuansa fokus modern.
        </p>
      </div>
    </div>

    {{-- C. Conic Gradient Accent Ring --}}
    <div class="relative overflow-hidden rounded-3xl p-8 ring-1 ring-black/5">
      <div class="absolute inset-0 opacity-70
                  bg-[conic-gradient(from_120deg_at_50%_50%,theme(colors.brand.400/0.10),theme(colors.secondary.400/0.15),theme(colors.accent.400/0.10),theme(colors.brand.400/0.10))]">
      </div>
      <div class="relative">
        <h3 class="text-2xl font-bold text-slate-800 dark:text-white">Conic Accent</h3>
        <p class="text-slate-600 dark:text-slate-300 max-w-2xl">
          Aksen cincin conic-gradient yang halus untuk area hero atau header halaman.
        </p>
      </div>
    </div>
  </section>

  {{-- 🧪 Button animasi --}}
  <section class="space-y-3">
    <h2 class="text-xl font-semibold">Button Hover & Fokus</h2>
    <button
      class="px-6 py-3 rounded-xl bg-gradient-to-r from-sky-400 to-blue-600 text-white font-semibold
             motion-safe:transition transform hover:scale-105 focus:outline-none focus:ring-4 focus:ring-brand-300">
      Uji Hover & Fokus
    </button>
  </section>

</div>
@endsection
