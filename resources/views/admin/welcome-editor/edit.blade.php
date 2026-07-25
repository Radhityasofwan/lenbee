@extends('layouts.app')
@section('title', 'Edit: '.ucfirst(str_replace('_',' ',$section->section_key)))
@section('content')
@php $content = old('content', $section->content); @endphp

<div class="max-w-4xl">
 <a href="{{ route('admin.welcome.index') }}" class="text-sm font-bold text-slate-500 hover:text-slate-700 mb-4 inline-block">← Kembali ke Editor</a>
 <h1 class="text-2xl font-extrabold text-slate-800 mb-6">✏️ Edit: {{ ucfirst(str_replace('_',' ',$section->section_key)) }}</h1>

 <form method="POST" action="{{ route('admin.welcome.update', $section) }}" enctype="multipart/form-data" class="space-y-6">
  @csrf @method('PUT')

  {{-- Validation errors banner --}}
  @if ($errors->any())
  <div class="rounded-2xl border-2 border-[#D4C4B0] bg-[#F5EEE5] p-5">
   <h3 class="font-extrabold text-[#7A6548] mb-2">⚠️ Ada {{ count($errors) }} masalah:</h3>
   <ul class="list-disc list-inside text-sm font-semibold text-[#C49A72] space-y-1">
    @foreach ($errors->all() as $error)
     <li>{{ $error }}</li>
    @endforeach
   </ul>
  </div>
  @endif

  {{-- Active toggle --}}
  <div class="student-card">
   <label class="flex items-center gap-3 cursor-pointer">
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" name="is_active" value="1" {{ $section->is_active ? 'checked' : '' }} class="w-5 h-5 rounded-lg border-2 border-[#f0ece6] text-coral-500 focus:ring-coral-300">
    <span class="text-sm font-bold text-slate-700">Section Aktif? (tampil di halaman Welcome)</span>
   </label>
  </div>

  {{-- Common fields --}}
  @if($section->section_key !== 'stats')
  <div class="student-card">
   <label class="block text-sm font-bold text-slate-700 mb-1">Judul Section</label>
   <input name="title" value="{{ old('title',$section->title) }}" class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm font-semibold focus:border-coral-300 outline-none transition-colors">
  </div>
  <div class="student-card">
   <label class="block text-sm font-bold text-slate-700 mb-1">Subtitle / Deskripsi</label>
   <textarea name="subtitle" rows="3" class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm font-semibold focus:border-coral-300 outline-none transition-colors resize-y">{{ old('subtitle',$section->subtitle) }}</textarea>
  </div>
  @endif

  {{-- ═══════════ HERO ═══════════ --}}
  @if($section->section_key === 'hero')
  <div class="student-card"><h3 class="font-extrabold text-slate-800 mb-3">🎯 Hero Content</h3>
   <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div><label class="text-xs font-bold text-slate-500">Badge Text</label><input name="content[badge]" value="{{ $content['badge'] ?? '' }}" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm font-semibold outline-none"></div>
    <div><label class="text-xs font-bold text-slate-500">CTA Primary</label><input name="content[cta_primary]" value="{{ $content['cta_primary'] ?? '' }}" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm font-semibold outline-none"></div>
    <div><label class="text-xs font-bold text-slate-500">CTA Secondary</label><input name="content[cta_secondary]" value="{{ $content['cta_secondary'] ?? '' }}" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm font-semibold outline-none"></div>
   </div>
   <div class="grid grid-cols-2 gap-4 mt-4">
    <div><label class="text-xs font-bold text-slate-500">Stat 1 - Value</label><input name="content[stat1_value]" value="{{ $content['stat1_value'] ?? '' }}" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm font-semibold outline-none"></div>
    <div><label class="text-xs font-bold text-slate-500">Stat 1 - Label</label><input name="content[stat1_label]" value="{{ $content['stat1_label'] ?? '' }}" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm font-semibold outline-none"></div>
    <div><label class="text-xs font-bold text-slate-500">Stat 2 - Value</label><input name="content[stat2_value]" value="{{ $content['stat2_value'] ?? '' }}" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm font-semibold outline-none"></div>
    <div><label class="text-xs font-bold text-slate-500">Stat 2 - Label</label><input name="content[stat2_label]" value="{{ $content['stat2_label'] ?? '' }}" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm font-semibold outline-none"></div>
   </div>
  </div>
  @endif

  {{-- ═══════════ FEATURES ═══════════ --}}
  @if($section->section_key === 'features')
  <h3 class="font-extrabold text-slate-800">✨ 6 Feature Cards</h3>
  @foreach($content as $i => $feat)
  <div class="student-card">
   <p class="text-sm font-bold text-slate-500 mb-3">Feature #{{ $i+1 }}</p>
   <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
    <div><label class="text-[10px] font-bold text-slate-400">Icon Slug</label><input name="content[{{ $i }}][icon]" value="{{ $feat['icon'] ?? '' }}" placeholder="book, star, grad, edit, coin, building" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm font-semibold outline-none"></div>
    <div><label class="text-[10px] font-bold text-slate-400">Color</label><select name="content[{{ $i }}][color]" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm font-semibold outline-none"><option value="coral" {{ ($feat['color']??'')==='coral'?'selected':'' }}>Coral</option><option value="sky" {{ ($feat['color']??'')==='sky'?'selected':'' }}>Sky</option><option value="mint" {{ ($feat['color']??'')==='mint'?'selected':'' }}>Mint</option><option value="sun" {{ ($feat['color']??'')==='sun'?'selected':'' }}>Sun</option><option value="lavender" {{ ($feat['color']??'')==='lavender'?'selected':'' }}>Lavender</option><option value="peach" {{ ($feat['color']??'')==='peach'?'selected':'' }}>Peach</option></select></div>
    <div class="sm:col-span-2"><label class="text-[10px] font-bold text-slate-400">Title</label><input name="content[{{ $i }}][title]" value="{{ $feat['title'] ?? '' }}" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm font-semibold outline-none"></div>
   </div>
   <div class="mt-2"><label class="text-[10px] font-bold text-slate-400">Description</label><textarea name="content[{{ $i }}][desc]" rows="2" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm font-semibold outline-none resize-y">{{ $feat['desc'] ?? '' }}</textarea></div>
  </div>
  @endforeach
  @endif

  {{-- ═══════════ STEPS ═══════════ --}}
  @if($section->section_key === 'steps')
  <h3 class="font-extrabold text-slate-800">🔄 5 Workflow Steps</h3>
  @foreach($content as $i => $step)
  <div class="student-card">
   <p class="text-sm font-bold text-slate-500 mb-2">Step #{{ $i+1 }}</p>
   <div class="grid grid-cols-3 gap-3">
    <div><label class="text-[10px] font-bold text-slate-400">Number</label><input name="content[{{ $i }}][num]" value="{{ $step['num'] ?? ($i+1) }}" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm font-semibold outline-none"></div>
    <div class="col-span-2"><label class="text-[10px] font-bold text-slate-400">Title</label><input name="content[{{ $i }}][title]" value="{{ $step['title'] ?? '' }}" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm font-semibold outline-none"></div>
   </div>
   <div class="mt-2"><label class="text-[10px] font-bold text-slate-400">Description</label><input name="content[{{ $i }}][desc]" value="{{ $step['desc'] ?? '' }}" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm font-semibold outline-none"></div>
  </div>
  @endforeach
  @endif

  {{-- ═══════════ PRICING ═══════════ --}}
  @if($section->section_key === 'pricing')
  <h3 class="font-extrabold text-slate-800">💎 4 Paket Harga</h3>
  @foreach(['D'=>'Basic','C'=>'Privat','B'=>'Lembaga','A'=>'Sekolah'] as $key => $label)
  @php $pkg = $content[$key] ?? []; @endphp
  <div class="student-card">
   <p class="text-sm font-bold {{ ($pkg['popular']??false) ? 'text-coral-500' : 'text-slate-500' }} mb-3">Paket {{ $key }} — {{ $label }} {{ ($pkg['popular']??false) ? '⭐ POPULER' : '' }}</p>
   <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
    <div><label class="text-[10px] font-bold text-slate-400">Nama</label><input name="content[{{ $key }}][name]" value="{{ $pkg['name'] ?? '' }}" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm font-semibold outline-none"></div>
    <div><label class="text-[10px] font-bold text-slate-400">Deskripsi</label><input name="content[{{ $key }}][desc]" value="{{ $pkg['desc'] ?? '' }}" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm font-semibold outline-none"></div>
    <div><label class="text-[10px] font-bold text-slate-400">Harga Tahunan (Rp)</label><input name="content[{{ $key }}][price]" type="number" value="{{ $pkg['price'] ?? 0 }}" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm font-semibold outline-none"></div>
    <div><label class="text-[10px] font-bold text-slate-400">Badge</label><input name="content[{{ $key }}][badge]" value="{{ $pkg['badge'] ?? '' }}" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm font-semibold outline-none"></div>
   </div>
   <div class="mt-2 grid grid-cols-2 gap-2">
    <div><label class="text-[10px] font-bold text-slate-400">Popular?</label><select name="content[{{ $key }}][popular]" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm font-semibold outline-none"><option value="0" {{ !($pkg['popular']??false) ? 'selected' : '' }}>Tidak</option><option value="1" {{ ($pkg['popular']??false) ? 'selected' : '' }}>Ya (Star)</option></select></div>
   </div>
   <div class="mt-3"><label class="text-[10px] font-bold text-slate-400">Fitur (pisahkan dengan koma)</label>
    <textarea name="content[{{ $key }}][features_text]" rows="2" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm font-semibold outline-none resize-y" placeholder="1 Akun Teacher, Student Tak Terbatas, Materi & Tugas Dasar">{{ implode(', ', $pkg['features'] ?? []) }}</textarea>
   </div>
  </div>
  @endforeach
  @endif

  {{-- ═══════════ SCREENSHOTS (UPLOAD) ═══════════ --}}
  @if($section->section_key === 'screenshots')
  <h3 class="font-extrabold text-slate-800">📸 Upload Screenshots per Role</h3>
  @foreach(['admin'=>'System Admin','owner'=>'Owner','teacher'=>'Teacher','student'=>'Student','parent'=>'Parent'] as $role => $label)
  <div class="student-card">
   <p class="text-sm font-bold text-slate-700 mb-3">{{ $label }}</p>
   {{-- Show existing screenshots --}}
   @php $shots = $content[$role] ?? []; @endphp
   @if(!empty($shots))
   <div class="grid grid-cols-3 gap-3 mb-4">
    @foreach($shots as $idx => $shot)
    <div class="relative rounded-xl overflow-hidden border-2 border-[#f0ece6]">
     <img src="{{ $shot['url'] ?? asset('storage/'.$shot['path']) }}" alt="{{ $shot['label'] ?? '' }}" class="w-full aspect-video object-cover">
     <label class="absolute top-1 left-1 text-[10px] bg-white/90 px-2 py-0.5 rounded-lg font-bold cursor-pointer">
      <input type="checkbox" name="delete_screenshots[{{ $role }}][]" value="{{ $idx }}"> Hapus
     </label>
    </div>
    @endforeach
   </div>
   @endif
   {{-- Upload new --}}
   <label class="text-[10px] font-bold text-slate-400">Upload Gambar Baru (max 10MB, semua format gambar)</label>
   <input type="file" name="screenshots[{{ $role }}][]" accept="image/*" multiple class="w-full rounded-xl border-2 border-dashed border-[#f0ece6] px-4 py-4 text-sm file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-bold file:bg-coral-50 file:text-coral-600 hover:file:bg-coral-100">
   <p class="text-xs text-slate-400 mt-1">Format: JPG, PNG, GIF, WebP, SVG, BMP, AVIF, TIFF, HEIC. Maksimal 10MB per file.</p>
   @error("screenshots.{$role}.*")<p class="text-xs font-bold text-[#C49A72] mt-1">{{ $message }}</p>@enderror
  </div>
  @endforeach
  @endif

  {{-- ═══════════ VIDEO ═══════════ --}}
  @if($section->section_key === 'video')
  <div class="student-card">
   <label class="block text-sm font-bold text-slate-700 mb-1">🎬 YouTube Video</label>
   <input name="content[youtube_id]" value="{{ $content['youtube_id'] ?? '' }}" placeholder="dQw4w9WgXcQ" class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm font-semibold outline-none">
   <p class="text-xs text-slate-400 mt-1">Bisa paste <strong>ID video</strong> atau <strong>URL lengkap</strong>. Contoh:</p>
   <ul class="text-xs text-slate-400 mt-1 list-disc list-inside space-y-0.5">
    <li>ID: <code class="bg-slate-100 px-1 rounded">dQw4w9WgXcQ</code></li>
    <li>URL: <code class="bg-slate-100 px-1 rounded">https://youtube.com/watch?v=dQw4w9WgXcQ</code></li>
    <li>Short: <code class="bg-slate-100 px-1 rounded">https://youtu.be/dQw4w9WgXcQ</code></li>
   </ul>
   @php
     $previewId = $content['youtube_id'] ?? '';
     if (!empty($previewId) && $previewId !== 'PLACEHOLDER_ID') {
         $previewId = \App\Http\Controllers\Admin\WelcomeEditorController::extractYoutubeIdStatic($previewId);
     }
   @endphp
   @if(!empty($previewId) && $previewId !== 'PLACEHOLDER_ID')
   <div class="mt-3 rounded-xl overflow-hidden"><iframe width="100%" height="200" src="https://www.youtube.com/embed/{{ $previewId }}" frameborder="0" allow="autoplay;encrypted-media;fullscreen" allowfullscreen></iframe></div>
   @endif
  </div>
  @endif

  {{-- ═══════════ TESTIMONIALS ═══════════ --}}
  @if($section->section_key === 'testimonials')
  <h3 class="font-extrabold text-slate-800">💬 3 Testimonials</h3>
  @for($i=0;$i<3;$i++)
  @php $t = $content[$i] ?? []; @endphp
  <div class="student-card">
   <p class="text-sm font-bold text-slate-500 mb-3">Testimonial #{{ $i+1 }}</p>
   <div class="grid grid-cols-2 gap-3">
    <div><label class="text-[10px] font-bold text-slate-400">Nama</label><input name="content[{{ $i }}][name]" value="{{ $t['name'] ?? '' }}" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm font-semibold outline-none"></div>
    <div><label class="text-[10px] font-bold text-slate-400">Jabatan/Lembaga</label><input name="content[{{ $i }}][role]" value="{{ $t['role'] ?? '' }}" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm font-semibold outline-none"></div>
   </div>
   <div class="mt-2"><label class="text-[10px] font-bold text-slate-400">Isi Testimoni</label><textarea name="content[{{ $i }}][text]" rows="3" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm font-semibold outline-none resize-y">{{ $t['text'] ?? '' }}</textarea></div>
   <div class="mt-1"><label class="text-[10px] font-bold text-slate-400">Stars (1-5)</label><input name="content[{{ $i }}][stars]" type="number" min="1" max="5" value="{{ $t['stars'] ?? 5 }}" class="w-20 rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm font-semibold outline-none"></div>
  </div>
  @endfor
  @endif

  {{-- ═══════════ STATS ═══════════ --}}
  @if($section->section_key === 'stats')
  <h3 class="font-extrabold text-slate-800">📊 4 Stat Items</h3>
  @for($i=0;$i<4;$i++)
  @php $s = $content[$i] ?? []; @endphp
  <div class="student-card flex gap-3 items-end">
   <div class="flex-1"><label class="text-[10px] font-bold text-slate-400">Value</label><input name="content[{{ $i }}][value]" value="{{ $s['value'] ?? '' }}" placeholder="50+" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm font-semibold outline-none"></div>
   <div class="flex-[2]"><label class="text-[10px] font-bold text-slate-400">Label</label><input name="content[{{ $i }}][label]" value="{{ $s['label'] ?? '' }}" placeholder="Lembaga Aktif" class="w-full rounded-xl border-2 border-[#f0ece6] px-3 py-2.5 text-sm font-semibold outline-none"></div>
  </div>
  @endfor
  @endif

  {{-- Submit --}}
  <div class="flex items-center gap-4 pt-4">
   <button type="submit" class="student-btn student-btn-primary text-base">💾 Simpan Semua Perubahan</button>
   <a href="{{ route('admin.welcome.index') }}" class="student-btn student-btn-outline">Batal</a>
  </div>
 </form>
</div>
@endsection
