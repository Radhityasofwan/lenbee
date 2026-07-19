@extends('layouts.app')
@section('title', 'Tambah Siswa')
@section('content')
<div class="max-w-xl">
  <a href="{{ route('teacher.students.index') }}" class="text-sm font-bold text-slate-500 hover:text-slate-700 mb-4 inline-block">← Kembali</a>
  <h1 class="text-2xl font-extrabold text-slate-800 mb-6">👤 Tambah Siswa Baru</h1>

  <form method="POST" action="{{ route('teacher.students.store') }}" class="space-y-5">
    @csrf
    <div class="student-card">
      <label class="block text-sm font-bold text-slate-700 mb-1">Nama Lengkap <span class="text-red-400">*</span></label>
      <input name="name" value="{{ old('name') }}" required class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm font-semibold outline-none focus:border-amber-300">
      @error('name')<p class="text-xs font-bold text-red-500 mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="student-card">
      <label class="block text-sm font-bold text-slate-700 mb-1">Email <span class="text-red-400">*</span></label>
      <input name="email" type="email" value="{{ old('email') }}" required class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm font-semibold outline-none focus:border-amber-300">
      @error('email')<p class="text-xs font-bold text-red-500 mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="student-card">
      <label class="block text-sm font-bold text-slate-700 mb-1">Password <span class="text-red-400">*</span></label>
      <input name="password" type="password" required class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm font-semibold outline-none focus:border-amber-300">
      <p class="text-xs text-slate-400 mt-1">Minimal 8 karakter.</p>
      @error('password')<p class="text-xs font-bold text-red-500 mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="student-card">
      <label class="block text-sm font-bold text-slate-700 mb-1">WhatsApp</label>
      <input name="whatsapp" value="{{ old('whatsapp') }}" placeholder="6281234567890" class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm font-semibold outline-none focus:border-amber-300">
      <p class="text-xs text-slate-400 mt-1">Format: 628xxxxxxxxxx.</p>
    </div>
    <button type="submit" class="px-6 py-3 rounded-2xl text-white font-bold shadow-md hover:shadow-lg transition-all" style="background:linear-gradient(135deg,#FBBF24,#F59E0B)">💾 Simpan Siswa</button>
  </form>
</div>
@endsection
