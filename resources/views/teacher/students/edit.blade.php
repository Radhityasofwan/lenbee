@extends('layouts.app')
@section('title', 'Edit: '.$student->name)
@section('content')
<div class="max-w-xl">
  <a href="{{ route('teacher.students.index') }}" class="text-sm font-bold text-slate-500 hover:text-slate-700 mb-4 inline-block">← Kembali</a>
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-extrabold text-slate-800">✏️ {{ $student->name }}</h1>
    <form method="POST" action="{{ route('teacher.students.destroy', $student) }}" onsubmit="return confirm('Hapus siswa ini?')">
      @csrf @method('DELETE')
      <button class="text-sm font-bold text-[#C49A72] hover:text-[#7A6548]">🗑 Hapus</button>
    </form>
  </div>

  <form method="POST" action="{{ route('teacher.students.update', $student) }}" class="space-y-5">
    @csrf @method('PUT')
    <div class="student-card">
      <label class="block text-sm font-bold text-slate-700 mb-1">Nama Lengkap <span class="text-[#C49A72]">*</span></label>
      <input name="name" value="{{ old('name', $student->name) }}" required class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm font-semibold outline-none focus:border-[#C4A882]">
      @error('name')<p class="text-xs font-bold text-[#C49A72] mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="student-card">
      <label class="block text-sm font-bold text-slate-700 mb-1">Email <span class="text-[#C49A72]">*</span></label>
      <input name="email" type="email" value="{{ old('email', $student->email) }}" required class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm font-semibold outline-none focus:border-[#C4A882]">
      @error('email')<p class="text-xs font-bold text-[#C49A72] mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="student-card">
      <label class="block text-sm font-bold text-slate-700 mb-1">Password <span class="text-slate-400">(kosongkan jika tidak diubah)</span></label>
      <input name="password" type="password" class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm font-semibold outline-none focus:border-[#C4A882]">
      <p class="text-xs text-slate-400 mt-1">Minimal 8 karakter. Biarkan kosong untuk mempertahankan password lama.</p>
      @error('password')<p class="text-xs font-bold text-[#C49A72] mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="student-card">
      <label class="block text-sm font-bold text-slate-700 mb-1">WhatsApp</label>
      <input name="whatsapp" value="{{ old('whatsapp', $student->whatsapp) }}" placeholder="6281234567890" class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm font-semibold outline-none focus:border-[#C4A882]">
    </div>
    {{-- Billing Cycle --}}
    <div class="student-card rounded-2xl border-2 border-[#f0ece6] p-4 space-y-2">
      <label class="block text-sm font-bold text-slate-700">
        Tanggal Mulai Billing
        <span class="ml-1 text-xs font-normal text-slate-400">(opsional)</span>
      </label>
      <p class="text-xs text-slate-400">
        Siklus tagihan otomatis. Contoh: <strong>5</strong> → tagihan setiap tanggal 5 (5 Jul–4 Agu, dst).
        Kosongkan untuk rolling 35 hari.
      </p>
      <div class="flex items-center gap-3">
        <span class="text-sm text-slate-500">Setiap tanggal</span>
        <input type="number" name="billing_start_day"
          value="{{ old('billing_start_day', $student->billing_start_day) }}"
          min="1" max="28" placeholder="—"
          class="w-24 rounded-xl border-2 border-[#f0ece6] px-3 py-2 text-sm font-bold text-center outline-none focus:border-[#C4A882]">
        <span class="text-sm text-slate-500">setiap bulan</span>
        @if($student->billing_start_day)
        <span class="text-xs text-[#B8A080] font-semibold">
          (aktif: tgl {{ $student->billing_start_day }})
        </span>
        @endif
      </div>
      @error('billing_start_day')<p class="text-xs font-bold text-[#C49A72] mt-1">{{ $message }}</p>@enderror
    </div>

    <div class="flex items-center gap-2">
      <input type="hidden" name="is_active" value="0">
      <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $student->is_active)) class="w-5 h-5 rounded-lg border-2 border-[#f0ece6] text-[#C4A882]">
      <span class="text-sm font-bold text-slate-700">Akun Aktif</span>
    </div>
    <button type="submit" class="px-6 py-3 rounded-2xl text-white font-bold shadow-md hover:shadow-lg transition-all" style="background:var(--grad-oak-walnut)">💾 Simpan Perubahan</button>
  </form>
</div>
@endsection
