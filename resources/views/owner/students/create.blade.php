@extends('layouts.app')

@section('content')
<div class="mb-6">
 <h1 class="text-2xl font-bold">Tambah Siswa</h1>
 <p class="text-sm text-gray-500">Buat akun siswa baru.</p>
</div>

<div class="bg-white border border-gray-200 rounded-2xl p-6 max-w-2xl">
 <form method="POST" action="{{ route('owner.students.store') }}" class="space-y-4">
 @csrf

 <div>
  <label class="block text-sm text-gray-600 mb-1">Nama</label>
  <input type="text" name="name" value="{{ old('name') }}" required
   class="w-full rounded-lg border-gray-300 focus:ring-0">
  @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
 </div>

 <div>
  <label class="block text-sm text-gray-600 mb-1">Email</label>
  <input type="email" name="email" value="{{ old('email') }}" required
   class="w-full rounded-lg border-gray-300 focus:ring-0">
  @error('email') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
 </div>

 <div>
  <label class="block text-sm text-gray-600 mb-1">No. WhatsApp</label>
  <input type="tel" name="whatsapp" value="{{ old('whatsapp') }}" required
   placeholder="62xxxxxxxxxx"
   class="w-full rounded-lg border-gray-300 focus:ring-0">
  <p class="text-xs text-gray-500 mt-1">Gunakan format 62xxxxxxxxxx (tanpa spasi) agar pengingat invoice bisa dikirim.</p>
  @error('whatsapp') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
 </div>

 <div>
  <label class="block text-sm text-gray-600 mb-1">Password</label>
  <input type="password" name="password" required minlength="8"
   class="w-full rounded-lg border-gray-300 focus:ring-0">
  @error('password') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
 </div>

 <div class="pt-2 flex items-center gap-2">
  <a href="{{ route('owner.students.index') }}"
  class="px-4 py-2 rounded-lg border border-gray-300 hover:bg-gray-50">Batal</a>
  <button type="submit"
   class="px-4 py-2 rounded-lg bg-gray-900 text-white hover:bg-black">Simpan</button>
 </div>
 </form>
</div>
@endsection
