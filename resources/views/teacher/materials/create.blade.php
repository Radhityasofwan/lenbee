{{-- Create Material — clean, modern, spacious --}}
@extends('layouts.app')

@section('title', 'Buat Materi Baru')

@section('content')
@php
 $ctx = request()->only(['classroom_id','student_id','program_id']);
 $programs = $programs ?? [];
 $progOld = (string) old('program_id', (string) request()->query('program_id', ''));
 $titleOld = old('title', '');
 $bodyOld = old('body', '');
 $youtubeOld = old('youtube_url', '');
 $instagramOld = old('instagram_url', '');
 $tiktokOld = old('tiktok_url', '');
@endphp

<div class="max-w-3xl mx-auto space-y-8">

 {{-- Header --}}
 <div class="flex flex-wrap items-center justify-between gap-3">
  <div>
   <h1 class="text-2xl font-extrabold text-slate-800">📝 Buat Materi Baru</h1>
   <p class="text-sm text-slate-500 mt-1">Setelah disimpan, buka <strong>Edit Materi</strong> untuk menambahkan <strong>soal kuis AI</strong>.</p>
  </div>
  <a href="{{ route('teacher.materials.index', $ctx) }}"
   class="px-4 py-2.5 rounded-2xl bg-white border-2 border-[#f0ece6] text-sm font-bold text-slate-500 hover:bg-slate-50 transition-colors">← Kembali</a>
 </div>

 <form method="POST" action="{{ route('teacher.materials.store', $ctx) }}" enctype="multipart/form-data" class="space-y-6">
  @csrf

  <div class="bg-white rounded-2xl border-2 border-[#f0ece6] shadow-sm p-6">
   <label class="block text-sm font-bold text-slate-700 mb-2">Program <span class="text-[#C49A72]">*</span></label>
   <select name="program_id" required class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm font-semibold outline-none focus:border-[#C4A882] transition-colors">
    <option value="" disabled {{ $progOld === '' ? 'selected' : '' }}>Pilih program</option>
    @forelse($programs as $id => $name)<option value="{{ $id }}" @selected($progOld===(string)$id)>{{ $name }}</option>@empty
    <option value="" disabled>Belum ada program</option>@endforelse
   </select>
   @error('program_id')<p class="text-xs text-[#C49A72] mt-1 font-bold">{{ $message }}</p>@enderror
  </div>

  <div class="bg-white rounded-2xl border-2 border-[#f0ece6] shadow-sm p-6">
   <label class="block text-sm font-bold text-slate-700 mb-2">Judul Materi <span class="text-[#C49A72]">*</span></label>
   <input name="title" type="text" value="{{ $titleOld }}" maxlength="255" required placeholder="Contoh: Pengenalan Aljabar"
    class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm font-semibold outline-none focus:border-[#C4A882] transition-colors">
   @error('title')<p class="text-xs text-[#C49A72] mt-1 font-bold">{{ $message }}</p>@enderror
  </div>

  <div class="bg-white rounded-2xl border-2 border-[#f0ece6] shadow-sm p-6">
   <label class="block text-sm font-bold text-slate-700 mb-2">Isi Materi (Teks)</label>
   <textarea name="body" rows="8" placeholder="Tulis konten materi di sini. Konten ini akan digunakan oleh AI untuk generate soal kuis."
    class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm font-semibold outline-none focus:border-[#C4A882] resize-y transition-colors">{{ $bodyOld }}</textarea>
   <p class="text-xs text-slate-400 mt-2">💡 Konten ini digunakan sebagai sumber untuk <strong>AI Generate Soal Kuis</strong>.</p>
   @error('body')<p class="text-xs text-[#C49A72] mt-1 font-bold">{{ $message }}</p>@enderror
  </div>

  {{-- Embed Links --}}
  <div class="bg-white rounded-2xl border-2 border-[#f0ece6] shadow-sm p-6">
   <h3 class="text-sm font-bold text-slate-700 mb-4">🔗 Link Embed (Opsional)</h3>
   <p class="text-xs text-slate-400 mb-4">Tambahkan link YouTube, Instagram, atau TikTok. Link ini akan tampil sebagai embed di halaman siswa.</p>

   <div class="space-y-4">
    <div>
     <label class="block text-xs font-semibold text-slate-600 mb-1">
      <span class="inline-flex items-center gap-1.5">▶️ YouTube URL</span>
     </label>
     <input name="youtube_url" type="url" value="{{ $youtubeOld }}" maxlength="500" placeholder="https://www.youtube.com/watch?v=..."
      class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm outline-none focus:border-[#D4C4B0] transition-colors">
     @error('youtube_url')<p class="text-xs text-[#C49A72] mt-1 font-bold">{{ $message }}</p>@enderror
    </div>
    <div>
     <label class="block text-xs font-semibold text-slate-600 mb-1">
      <span class="inline-flex items-center gap-1.5">📷 Instagram URL</span>
     </label>
     <input name="instagram_url" type="url" value="{{ $instagramOld }}" maxlength="500" placeholder="https://www.instagram.com/p/..."
      class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm outline-none focus:border-[#C4A882] transition-colors">
     @error('instagram_url')<p class="text-xs text-[#C49A72] mt-1 font-bold">{{ $message }}</p>@enderror
    </div>
    <div>
     <label class="block text-xs font-semibold text-slate-600 mb-1">
      <span class="inline-flex items-center gap-1.5">🎵 TikTok URL</span>
     </label>
     <input name="tiktok_url" type="url" value="{{ $tiktokOld }}" maxlength="500" placeholder="https://www.tiktok.com/@..."
      class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm outline-none focus:border-slate-800 transition-colors">
     @error('tiktok_url')<p class="text-xs text-[#C49A72] mt-1 font-bold">{{ $message }}</p>@enderror
    </div>
   </div>
  </div>

  <div class="bg-white rounded-2xl border-2 border-[#f0ece6] shadow-sm p-6">
   <label class="block text-sm font-bold text-slate-700 mb-2">📎 Unggah File (Opsional)</label>
   <input type="file" name="file" class="block w-full text-sm file:mr-3 file:py-2.5 file:px-5 file:rounded-xl file:border-0 file:font-bold file:bg-[#EDE6DC] file:text-[#6B5B4A] hover:file:bg-[#EDE6DC] transition-colors">
   <p class="text-xs text-slate-400 mt-2">Maks 100MB. PDF, DOC, PPT, gambar, video.</p>
   @error('file')<p class="text-xs text-[#C49A72] mt-1 font-bold">{{ $message }}</p>@enderror
  </div>

  <div class="bg-white rounded-2xl border-2 border-[#f0ece6] shadow-sm p-6">
   <label class="block text-sm font-bold text-slate-700 mb-2">Level Materi</label>
   <select name="level" class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm font-semibold outline-none focus:border-[#C4A882] transition-colors">
    <option value="">Ikut Level Program</option>
    <option value="basic" @selected(old('level')==='basic')>⭐ Basic</option>
    <option value="intermediate" @selected(old('level')==='intermediate')>🌟 Intermediate</option>
    <option value="advance" @selected(old('level')==='advance')>💎 Advance</option>
   </select>
  </div>

  <div class="flex flex-wrap items-center gap-3 pt-2">
   <button type="submit" class="px-6 py-3 rounded-2xl text-white font-bold shadow-md hover:shadow-lg transition-all text-sm"
    style="background:var(--grad-oak-walnut)">💾 Simpan Materi</button>
   <a href="{{ route('teacher.materials.index', $ctx) }}" class="px-5 py-3 rounded-2xl bg-white border-2 border-[#f0ece6] text-sm font-bold text-slate-500 hover:bg-slate-50 transition-colors">Batal</a>
  </div>
 </form>

 {{-- Quiz note --}}
 <div class="rounded-2xl bg-[#F0EAE4] border border-[#D4C4B0] p-5 flex items-start gap-4">
  <span class="text-2xl shrink-0">🤖</span>
  <div>
   <h4 class="text-sm font-extrabold text-[#7A6548]">AI Generate Soal Kuis</h4>
   <p class="text-xs text-[#C4A882] mt-1">Setelah materi disimpan, buka <strong>Edit Materi</strong> → scroll ke <strong>🤖 AI Generate Soal Kuis</strong>. AI akan membuat soal pilihan ganda otomatis <strong>hanya dari Judul + Isi Materi (Teks)</strong>. Link embed tidak digunakan sebagai sumber soal. Siswa harus <strong>lulus kuis (skor ≥ 90%)</strong> untuk menandai materi selesai.</p>
  </div>
 </div>

</div>
@endsection
