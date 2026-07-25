@extends('layouts.app')
@section('title', 'Tambah Siswa')
@section('content')
<div class="max-w-xl">
  <a href="{{ route('teacher.students.index') }}" class="text-sm font-bold text-slate-500 hover:text-slate-700 mb-4 inline-block">← Kembali</a>
  <h1 class="text-2xl font-extrabold text-slate-800 mb-6">👤 Tambah Siswa Baru</h1>

  <form method="POST" action="{{ route('teacher.students.store') }}" class="space-y-5">
    @csrf
    <div class="student-card">
      <label class="block text-sm font-bold text-slate-700 mb-1">Nama Lengkap <span class="text-[#C49A72]">*</span></label>
      <input name="name" value="{{ old('name') }}" required class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm font-semibold outline-none focus:border-[#C4A882]">
      @error('name')<p class="text-xs font-bold text-[#C49A72] mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="student-card">
      <label class="block text-sm font-bold text-slate-700 mb-1">Email <span class="text-[#C49A72]">*</span></label>
      <input name="email" type="email" value="{{ old('email') }}" required class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm font-semibold outline-none focus:border-[#C4A882]">
      @error('email')<p class="text-xs font-bold text-[#C49A72] mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="student-card">
      <label class="block text-sm font-bold text-slate-700 mb-1">Password <span class="text-[#C49A72]">*</span></label>
      <input name="password" type="password" required class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm font-semibold outline-none focus:border-[#C4A882]">
      <p class="text-xs text-slate-400 mt-1">Minimal 8 karakter.</p>
      @error('password')<p class="text-xs font-bold text-[#C49A72] mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="student-card">
      <label class="block text-sm font-bold text-slate-700 mb-1">WhatsApp</label>
      <input name="whatsapp" value="{{ old('whatsapp') }}" placeholder="6281234567890" class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm font-semibold outline-none focus:border-[#C4A882]">
      <p class="text-xs text-slate-400 mt-1">Format: 628xxxxxxxxxx.</p>
    </div>

    {{-- Billing Cycle --}}
    <div class="student-card rounded-2xl border-2 border-[#f0ece6] p-4 space-y-3">
      <div>
        <label class="block text-sm font-bold text-slate-700 mb-1">
          Tanggal Mulai Billing
          <span class="ml-1 text-xs font-normal text-slate-400">(opsional)</span>
        </label>
        <p class="text-xs text-slate-400 mb-2">
          Menentukan siklus penagihan siswa ini. Invoice akan otomatis dikelompokkan per siklus.<br>
          Contoh: isi <strong>5</strong> → siklus tagihan setiap tanggal 5 (5 Jul – 4 Agu, 5 Agu – 4 Sep, dst).
        </p>
        <div class="flex items-center gap-3">
          <span class="text-sm text-slate-500">Setiap tanggal</span>
          <input type="number" name="billing_start_day" value="{{ old('billing_start_day') }}"
            min="1" max="28" placeholder="—"
            class="w-24 rounded-xl border-2 border-[#f0ece6] px-3 py-2 text-sm font-bold text-center outline-none focus:border-[#C4A882]">
          <span class="text-sm text-slate-500">setiap bulan</span>
        </div>
        <p class="text-xs text-slate-400 mt-1">Kosongkan jika tidak perlu siklus tetap (gunakan 35 hari rolling).</p>
        @error('billing_start_day')<p class="text-xs font-bold text-[#C49A72] mt-1">{{ $message }}</p>@enderror
      </div>
    </div>

    <button type="submit" class="px-6 py-3 rounded-2xl text-white font-bold shadow-md hover:shadow-lg transition-all" style="background:var(--grad-oak-walnut)">💾 Simpan Siswa</button>
  </form>
</div>
@endsection
