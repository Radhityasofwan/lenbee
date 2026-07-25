{{-- Admin: App Identity Settings --}}
@extends('layouts.app')
@section('title', 'Identitas Aplikasi')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

 {{-- Header --}}
 <div>
  <h1 class="text-2xl font-extrabold text-slate-800">🎨 Identitas Aplikasi</h1>
  <p class="text-sm text-slate-500 mt-1">Logo, ikon, nama, warna brand — berlaku di semua halaman & PWA.</p>
 </div>

 @if(session('success'))
 <div class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-green-50 border border-green-200 text-green-800 text-sm font-semibold">
  <svg class="w-5 h-5 text-green-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
  {{ session('success') }}
 </div>
 @endif

 <form method="POST" action="{{ route('admin.app-identity.update') }}" enctype="multipart/form-data" class="space-y-5">
  @csrf @method('PUT')

  {{-- === IDENTITAS TEKS === --}}
  <div class="bg-white rounded-3xl ring-1 ring-slate-900/8 p-6 space-y-4">
   <h2 class="text-base font-bold text-slate-700 flex items-center gap-2">
    <span class="w-7 h-7 rounded-xl bg-[#F0EAE4] flex items-center justify-center text-sm">📝</span>
    Nama & Deskripsi
   </h2>

   <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
     <label class="block text-xs font-bold text-slate-600 mb-1">Nama Aplikasi <span class="text-red-400">*</span></label>
     <input type="text" name="app_name" value="{{ old('app_name', $settings['app_name'] ?? 'LMS Lenbee') }}" required
      class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm focus:outline-none focus:border-[#C4A882] focus:ring-2 focus:ring-[#C4A882]/20">
     @error('app_name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
     <label class="block text-xs font-bold text-slate-600 mb-1">Nama Pendek (PWA) <span class="text-red-400">*</span></label>
     <input type="text" name="app_short_name" value="{{ old('app_short_name', $settings['app_short_name'] ?? 'Lenbee') }}" required maxlength="30"
      class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm focus:outline-none focus:border-[#C4A882] focus:ring-2 focus:ring-[#C4A882]/20">
     <p class="text-[11px] text-slate-400 mt-1">Tampil di home screen HP (max 30 karakter)</p>
     @error('app_short_name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
    </div>
   </div>

   <div>
    <label class="block text-xs font-bold text-slate-600 mb-1">Deskripsi</label>
    <input type="text" name="app_description" value="{{ old('app_description', $settings['app_description'] ?? '') }}" maxlength="255"
     class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm focus:outline-none focus:border-[#C4A882] focus:ring-2 focus:ring-[#C4A882]/20">
   </div>
  </div>

  {{-- === WARNA BRAND === --}}
  <div class="bg-white rounded-3xl ring-1 ring-slate-900/8 p-6 space-y-4">
   <h2 class="text-base font-bold text-slate-700 flex items-center gap-2">
    <span class="w-7 h-7 rounded-xl bg-[#F0EAE4] flex items-center justify-center text-sm">🎨</span>
    Warna Brand
   </h2>

   <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    @php
    $colorFields = [
     'app_theme_color' => ['label' => 'Warna Tema (Sidebar, aksen)', 'default' => '#D4A870'],
     'app_bg_color'    => ['label' => 'Warna Background', 'default' => '#F7F2EC'],
    ];
    @endphp
    @foreach($colorFields as $field => $cfg)
    @php $val = old($field, $settings[$field] ?? $cfg['default']); @endphp
    <div x-data="{ color: '{{ $val }}' }">
     <label class="block text-xs font-bold text-slate-600 mb-1">{{ $cfg['label'] }}</label>
     <div class="flex items-center gap-2">
      <label class="relative cursor-pointer">
       <input type="color" x-model="color" name="{{ $field }}" value="{{ $val }}"
        class="sr-only" id="picker-{{ $field }}">
       <span class="flex w-10 h-10 rounded-xl border-2 border-slate-200 shadow-sm cursor-pointer"
             :style="`background:${color}`"
             @click="$el.previousElementSibling.click()"></span>
      </label>
      <input type="text" x-model="color"
       @input.debounce.200ms="if(/^#[0-9A-Fa-f]{6}$/.test($event.target.value)) color = $event.target.value.toUpperCase()"
       class="flex-1 rounded-xl border-2 border-[#f0ece6] px-3 py-2 text-sm font-mono focus:outline-none focus:border-[#C4A882] uppercase">
     </div>
    </div>
    @endforeach
   </div>
  </div>

  {{-- === LOGO & IKON === --}}
  <div class="bg-white rounded-3xl ring-1 ring-slate-900/8 p-6 space-y-5">
   <h2 class="text-base font-bold text-slate-700 flex items-center gap-2">
    <span class="w-7 h-7 rounded-xl bg-[#F0EAE4] flex items-center justify-center text-sm">🖼️</span>
    Logo & Ikon
   </h2>

   @php
   $fileFields = [
    ['field'=>'app_logo',    'key'=>'app_logo_path',    'label'=>'Logo Aplikasi',  'hint'=>'PNG/SVG/WebP — ditampilkan di header & sidebar. Maks 2MB.', 'ratio'=>'bebas', 'type'=>'logo',    'accept'=>'image/png,image/svg+xml,image/webp,image/jpeg'],
    ['field'=>'app_favicon', 'key'=>'app_favicon_path', 'label'=>'Favicon',        'hint'=>'PNG/ICO 32×32 atau 64×64. Tampil di tab browser.', 'ratio'=>'1:1',   'type'=>'favicon', 'accept'=>'image/png,image/x-icon,image/jpeg'],
    ['field'=>'app_icon_192','key'=>'app_icon_192_path','label'=>'Ikon PWA 192px', 'hint'=>'PNG 192×192 — ikon di home screen Android.', 'ratio'=>'1:1',   'type'=>'icon192', 'accept'=>'image/png,image/jpeg'],
    ['field'=>'app_icon_512','key'=>'app_icon_512_path','label'=>'Ikon PWA 512px', 'hint'=>'PNG 512×512 — ikon splash screen.', 'ratio'=>'1:1',   'type'=>'icon512', 'accept'=>'image/png,image/jpeg'],
   ];
   @endphp

   @foreach($fileFields as $f)
   @php $existingPath = $settings[$f['key']] ?? null; @endphp
   <div class="flex flex-col sm:flex-row sm:items-start gap-4 pb-5 border-b border-slate-100 last:border-0 last:pb-0">
    {{-- Preview --}}
    <div class="shrink-0 w-20 h-20 rounded-2xl bg-slate-50 border-2 border-dashed border-slate-200 flex items-center justify-center overflow-hidden">
     @if($existingPath)
      <img src="{{ asset('storage/'.$existingPath) }}" alt="{{ $f['label'] }}" class="w-full h-full object-contain p-1">
     @else
      <svg class="w-8 h-8 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
     @endif
    </div>
    {{-- Info + input --}}
    <div class="flex-1 min-w-0">
     <p class="text-sm font-bold text-slate-700">{{ $f['label'] }}</p>
     <p class="text-xs text-slate-400 mt-0.5 mb-2">{{ $f['hint'] }}</p>
     <input type="file" name="{{ $f['field'] }}" accept="{{ $f['accept'] }}"
      class="block w-full text-sm text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#F0EAE4] file:text-[#6B5B4A] hover:file:bg-[#EDE6DC] file:cursor-pointer">
     @if($existingPath)
     <form method="POST" action="{{ route('admin.app-identity.delete', $f['type']) }}" class="inline mt-1">
      @csrf @method('DELETE')
      <button type="submit" class="text-[11px] text-red-500 hover:text-red-700 font-semibold"
       onclick="return confirm('Hapus {{ $f['label'] }}?')">Hapus file</button>
     </form>
     @endif
     @error($f['field'])<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
    </div>
   </div>
   @endforeach
  </div>

  {{-- Submit --}}
  <div class="flex justify-end">
   <button type="submit" class="btn btn-primary">
    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
    Simpan Pengaturan
   </button>
  </div>

 </form>
</div>
@endsection
