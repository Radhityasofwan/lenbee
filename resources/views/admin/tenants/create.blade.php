{{-- Create Tenant — simplified, clear --}}
@extends('layouts.app')

@section('title', 'Tambah Lembaga')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

 {{-- Header --}}
 <div class="flex items-center justify-between">
  <div>
   <h1 class="text-2xl font-extrabold text-slate-800">🏢 Tambah Lembaga Baru</h1>
   <p class="text-sm text-slate-500 mt-1">Daftarkan lembaga/organisasi baru ke sistem Lenbee.</p>
  </div>
  <a href="{{ route('admin.tenants.index') }}" class="px-4 py-2.5 rounded-2xl bg-white border-2 border-[#f0ece6] text-sm font-bold text-slate-500 hover:bg-slate-50 transition-colors">← Kembali</a>
 </div>

 @if ($errors->any())
 <div class="rounded-2xl border-2 border-[#E8DFD0] bg-[#F5EEE5] p-4">
  <p class="font-bold text-[#7A6548] text-sm mb-1">⚠️ Periksa kembali:</p>
  <ul class="list-disc pl-5 space-y-0.5 text-xs text-[#C49A72]">
   @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
  </ul>
 </div>
 @endif

 <form action="{{ route('admin.tenants.store') }}" method="POST" class="space-y-5">
  @csrf

  {{-- Nama --}}
  <div class="bg-white rounded-2xl border-2 border-[#f0ece6] shadow-sm p-5">
   <label class="block text-sm font-bold text-slate-700 mb-2">Nama Lembaga <span class="text-[#C49A72]">*</span></label>
   <input name="name" type="text" maxlength="100" required value="{{ old('name') }}"
    placeholder="Contoh: Bimbel Cendekia, EnglishCamp Bandung"
    class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm font-semibold outline-none focus:border-[#C4A882] transition-colors">
   <p class="text-xs text-slate-400 mt-2">Nama resmi lembaga/organisasi. Akan ditampilkan di seluruh sistem.</p>
   @error('name')<p class="text-xs text-[#C49A72] mt-1 font-bold">{{ $message }}</p>@enderror
  </div>

  {{-- Domain (optional, for future multi-domain) --}}
  <div class="bg-white rounded-2xl border-2 border-[#f0ece6] shadow-sm p-5">
   <label class="block text-sm font-bold text-slate-700 mb-2">Domain <span class="text-slate-400 text-xs font-normal">(opsional — untuk fitur multi-domain)</span></label>
   <input name="domain" type="text" maxlength="255" value="{{ old('domain') }}"
    placeholder="contoh: cendekia.lenbee.site"
    class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm font-semibold outline-none focus:border-[#C4A882] transition-colors">
   <p class="text-xs text-slate-400 mt-2">💡 <strong>Saat ini tidak wajib.</strong> Fitur ini untuk masa depan jika setiap lembaga ingin domain sendiri. Biarkan kosong jika tidak yakin.</p>
   @error('domain')<p class="text-xs text-[#C49A72] mt-1 font-bold">{{ $message }}</p>@enderror
  </div>

  {{-- Database name (optional) --}}
  <div class="bg-white rounded-2xl border-2 border-[#f0ece6] shadow-sm p-5">
   <label class="block text-sm font-bold text-slate-700 mb-2">Nama Database <span class="text-slate-400 text-xs font-normal">(opsional — untuk fitur multi-database)</span></label>
   <input name="database_name" type="text" maxlength="100" value="{{ old('database_name') }}"
    placeholder="contoh: db_cendekia"
    class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm font-semibold outline-none focus:border-[#C4A882] transition-colors">
   <p class="text-xs text-slate-400 mt-2">💡 <strong>Saat ini tidak wajib.</strong> Semua lembaga berbagi 1 database yang sama. Fitur ini untuk masa depan jika setiap lembaga butuh database terpisah. Biarkan kosong jika tidak yakin.</p>
   @error('database_name')<p class="text-xs text-[#C49A72] mt-1 font-bold">{{ $message }}</p>@enderror
  </div>

  {{-- Active --}}
  <div class="bg-white rounded-2xl border-2 border-[#f0ece6] shadow-sm p-5">
   <label class="flex items-center gap-3 cursor-pointer">
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" name="is_active" value="1" {{ old('is_active', 1) ? 'checked' : '' }}
     class="w-5 h-5 rounded-lg border-2 border-[#f0ece6] text-[#88A8B8] focus:ring-[#88A8B8]">
    <span class="text-sm font-bold text-slate-700">Aktifkan lembaga</span>
   </label>
   <p class="text-xs text-slate-400 mt-2">Lembaga nonaktif tidak bisa diakses oleh user.</p>
  </div>

  {{-- Actions --}}
  <div class="flex items-center gap-3 pt-2">
   <button type="submit" class="px-6 py-3 rounded-2xl text-white font-bold shadow-md hover:shadow-lg transition-all text-sm"
    style="background:var(--grad-oak-walnut)">💾 Simpan Lembaga</button>
   <a href="{{ route('admin.tenants.index') }}" class="px-5 py-3 rounded-2xl bg-white border-2 border-[#f0ece6] text-sm font-bold text-slate-500 hover:bg-slate-50 transition-colors">Batal</a>
  </div>
 </form>
</div>
@endsection
