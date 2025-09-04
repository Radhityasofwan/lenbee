@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold">Edit Guru</h1>
    <p class="text-sm text-gray-500">Perbarui informasi akun guru.</p>
</div>

<div class="bg-white border border-gray-200 rounded-xl p-6 max-w-2xl">
    <form method="POST" action="{{ route('owner.teachers.update', $teacher->id) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm text-gray-600 mb-1">Nama</label>
            <input type="text" name="name" value="{{ old('name', $teacher->name) }}" required
                   class="w-full rounded-lg border-gray-300 focus:ring-0">
            @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm text-gray-600 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email', $teacher->email) }}" required
                   class="w-full rounded-lg border-gray-300 focus:ring-0">
            @error('email') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm text-gray-600 mb-1">Password (opsional)</label>
            <input type="password" name="password" placeholder="Biarkan kosong jika tidak diubah"
                   class="w-full rounded-lg border-gray-300 focus:ring-0" minlength="8">
            @error('password') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm text-gray-600 mb-1">Status</label>
            <select name="is_active" class="w-full rounded-lg border-gray-300 focus:ring-0">
                <option value="1" {{ old('is_active', (int)$teacher->is_active) === 1 ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ old('is_active', (int)$teacher->is_active) === 0 ? 'selected' : '' }}>Nonaktif</option>
            </select>
            @error('is_active') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="pt-2 flex items-center gap-2">
            <a href="{{ route('owner.teachers.index') }}"
               class="px-4 py-2 rounded-lg border border-gray-300 hover:bg-gray-50">Batal</a>
            <button type="submit"
                    class="px-4 py-2 rounded-lg bg-gray-900 text-white hover:bg-black">Update</button>
        </div>
    </form>
</div>
@endsection
