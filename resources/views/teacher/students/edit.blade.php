@extends('layouts.app')
@section('title', 'Edit: '.$student->name)
@section('content')
<div class="max-w-xl">
  <a href="{{ route('teacher.students.index') }}" class="text-sm font-bold text-slate-500 hover:text-slate-700 mb-4 inline-block">← Kembali</a>
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-extrabold text-slate-800">✏️ {{ $student->name }}</h1>
    <form method="POST" action="{{ route('teacher.students.destroy', $student) }}" onsubmit="return confirm('Hapus siswa ini?')">
      @csrf @method('DELETE')
      <button class="text-sm font-bold text-red-500 hover:text-red-700">🗑 Hapus</button>
    </form>
  </div>

  <form method="POST" action="{{ route('teacher.students.update', $student) }}" class="space-y-5">
    @csrf @method('PUT')
    <div class="student-card">
      <label class="block text-sm font-bold text-slate-700 mb-1">Nama Lengkap <span class="text-red-400">*</span></label>
      <input name="name" value="{{ old('name', $student->name) }}" required class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm font-semibold outline-none focus:border-amber-300">
      @error('name')<p class="text-xs font-bold text-red-500 mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="student-card">
      <label class="block text-sm font-bold text-slate-700 mb-1">Email <span class="text-red-400">*</span></label>
      <input name="email" type="email" value="{{ old('email', $student->email) }}" required class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm font-semibold outline-none focus:border-amber-300">
      @error('email')<p class="text-xs font-bold text-red-500 mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="student-card">
      <label class="block text-sm font-bold text-slate-700 mb-1">Password <span class="text-slate-400">(kosongkan jika tidak diubah)</span></label>
      <input name="password" type="password" class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm font-semibold outline-none focus:border-amber-300">
      <p class="text-xs text-slate-400 mt-1">Minimal 8 karakter. Biarkan kosong untuk mempertahankan password lama.</p>
      @error('password')<p class="text-xs font-bold text-red-500 mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="student-card">
      <label class="block text-sm font-bold text-slate-700 mb-1">WhatsApp</label>
      <input name="whatsapp" value="{{ old('whatsapp', $student->whatsapp) }}" placeholder="6281234567890" class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm font-semibold outline-none focus:border-amber-300">
    </div>
    <div class="flex items-center gap-2">
      <input type="hidden" name="is_active" value="0">
      <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $student->is_active)) class="w-5 h-5 rounded-lg border-2 border-[#f0ece6] text-amber-500">
      <span class="text-sm font-bold text-slate-700">Akun Aktif</span>
    </div>
    <button type="submit" class="px-6 py-3 rounded-2xl text-white font-bold shadow-md hover:shadow-lg transition-all" style="background:linear-gradient(135deg,#FBBF24,#F59E0B)">💾 Simpan Perubahan</button>
  </form>
</div>
@endsection
