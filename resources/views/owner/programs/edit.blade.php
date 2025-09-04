@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold">Edit Program</h1>
    <p class="text-sm text-gray-500">Perbarui informasi program.</p>
</div>

<div class="bg-white border border-gray-200 rounded-2xl p-6 max-w-3xl">
    <form method="POST" action="{{ route('owner.programs.update', $program->id) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm text-gray-600 mb-1">Judul Program</label>
            <input type="text" name="name" value="{{ old('name', $program->title) }}" required
                   class="w-full rounded-lg border-gray-300 focus:ring-0">
            @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm text-gray-600 mb-1">Deskripsi</label>
            <textarea name="description" rows="5" class="w-full rounded-lg border-gray-300 focus:ring-0"
                      placeholder="Deskripsi singkat program...">{{ old('description', $program->description) }}</textarea>
            @error('description') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm text-gray-600 mb-1">Status</label>
            <select name="is_active" class="w-full rounded-lg border-gray-300 focus:ring-0">
                <option value="1" {{ old('is_active', (int)$program->is_active) === 1 ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ old('is_active', (int)$program->is_active) === 0 ? 'selected' : '' }}>Nonaktif</option>
            </select>
            @error('is_active') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="pt-2 flex items-center gap-2">
            <a href="{{ route('owner.programs.index') }}"
               class="px-4 py-2 rounded-lg border border-gray-300 hover:bg-gray-50">Batal</a>
            <button type="submit"
                    class="px-4 py-2 rounded-lg bg-gray-900 text-white hover:bg-black">Update</button>
        </div>
    </form>
</div>
@endsection
