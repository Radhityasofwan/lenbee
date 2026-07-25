@extends('layouts.app')

@section('content')
<div class="mb-6">
 <h1 class="text-2xl font-bold">Tambah Orang Tua</h1>
 <p class="text-sm text-gray-500">Buat akun orang tua baru.</p>
</div>

<div class="bg-white border border-gray-200 rounded-2xl p-6 max-w-2xl">
 <form method="POST" action="{{ route('owner.parents.store') }}" class="space-y-4">
 @csrf

 <div>
  <label class="block text-sm text-gray-600 mb-1">Nama</label>
  <input type="text" name="name" value="{{ old('name') }}" required
   class="w-full rounded-lg border-gray-300 focus:ring-0">
  @error('name') <p class="text-sm text-[#C49A72] mt-1">{{ $message }}</p> @enderror
 </div>

 <div>
  <label class="block text-sm text-gray-600 mb-1">Email</label>
  <input type="email" name="email" value="{{ old('email') }}" required
   class="w-full rounded-lg border-gray-300 focus:ring-0">
  @error('email') <p class="text-sm text-[#C49A72] mt-1">{{ $message }}</p> @enderror
 </div>

 <div>
  <label class="block text-sm text-gray-600 mb-1">No. WhatsApp</label>
  <input type="tel" name="whatsapp" value="{{ old('whatsapp') }}" required
   placeholder="62xxxxxxxxxx"
   class="w-full rounded-lg border-gray-300 focus:ring-0">
  <p class="text-xs text-gray-500 mt-1">Gunakan format 62xxxxxxxxxx (tanpa spasi) agar pengingat invoice bisa dikirim.</p>
  @error('whatsapp') <p class="text-sm text-[#C49A72] mt-1">{{ $message }}</p> @enderror
 </div>

 <div>
  <label class="block text-sm text-gray-600 mb-1">Password</label>
  <input type="password" name="password" required minlength="8"
   class="w-full rounded-lg border-gray-300 focus:ring-0">
  @error('password') <p class="text-sm text-[#C49A72] mt-1">{{ $message }}</p> @enderror
 </div>

 <div>
  <label class="block text-sm text-gray-600 mb-1">Hubungkan Anak (opsional)</label>
  @php $selectedChildren = (array) old('child_ids', []); @endphp
  <div class="rounded-lg border border-gray-300 p-3 max-h-52 overflow-y-auto space-y-2">
  @forelse ($students as $s)
   <label class="flex items-start gap-3 text-sm text-gray-700">
   <input type="checkbox" name="child_ids[]" value="{{ $s->id }}"
    class="mt-0.5 rounded border-gray-300 text-gray-900 focus:ring-0"
    @checked(in_array($s->id, $selectedChildren, true))>
   <span>
    <span class="font-semibold text-gray-900">{{ $s->name }}</span>
    <span class="text-gray-500">— {{ $s->email }}</span>
   </span>
   </label>
  @empty
   <div class="text-sm text-gray-500">Belum ada data siswa untuk dihubungkan.</div>
  @endforelse
  </div>
  <p class="text-xs text-gray-500 mt-2">Centang lebih dari satu anak sesuai kebutuhan.</p>
  @error('child_ids') <p class="text-sm text-[#C49A72] mt-1">{{ $message }}</p> @enderror
  @error('child_ids.*') <p class="text-sm text-[#C49A72] mt-1">{{ $message }}</p> @enderror
 </div>

 <div class="pt-2 flex items-center gap-2">
  <a href="{{ route('owner.parents.index') }}"
  class="px-4 py-2 rounded-lg border border-gray-300 hover:bg-gray-50">Batal</a>
  <button type="submit"
   class="px-4 py-2 rounded-lg bg-gray-900 text-white hover:bg-black">Simpan</button>
 </div>
 </form>
</div>
@endsection
