@php($user = auth()->user())

<section>
    <header class="mb-4">
        <h3 class="text-lg font-medium text-slate-800">Foto Profil</h3>
        <p class="mt-1 text-sm text-slate-500">
            Unggah foto profil Anda (JPG/PNG/WEBP, maks 2MB). Foto ini tampil di header & area lain.
        </p>
    </header>

    @if (session('status') === 'avatar-updated')
        <div class="mb-4 rounded bg-green-50 text-green-700 px-3 py-2 text-sm">Foto profil berhasil diperbarui.</div>
    @elseif (session('status') === 'avatar-deleted')
        <div class="mb-4 rounded bg-green-50 text-green-700 px-3 py-2 text-sm">Foto profil dihapus.</div>
    @endif

    <div class="mb-4">
        <p class="text-xs text-slate-500 mb-1">Preview saat ini:</p>
        <img src="{{ $user->avatar_url }}" alt="Avatar" class="h-20 w-20 rounded-full object-cover border">
        @if($user->avatar_path)
            <form action="{{ route('profile.avatar.destroy') }}" method="post" class="mt-3"
                  onsubmit="return confirm('Hapus foto profil?');">
                @csrf @method('DELETE')
                <button type="submit" class="px-3 py-2 rounded bg-red-600 text-white text-sm hover:bg-red-700">
                    Hapus Foto
                </button>
            </form>
        @endif
    </div>

    <form action="{{ route('profile.avatar.update') }}" method="post" enctype="multipart/form-data" class="space-y-3">
        @csrf
        <div>
            <label for="avatar" class="block text-sm font-medium text-slate-700 mb-1">
                Pilih File (JPG/PNG/WEBP, maks 2MB)
            </label>
            <input id="avatar" name="avatar" type="file" accept="image/*"
                   class="block w-full text-sm file:mr-3 file:px-3 file:py-2 file:rounded file:border-0
                          file:bg-slate-800 file:text-white hover:file:bg-slate-700 border rounded
                          @error('avatar') border-red-500 @enderror">
            @error('avatar')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
                class="px-4 py-2 rounded bg-slate-800 text-white text-sm font-semibold hover:bg-slate-700">
            Simpan Foto
        </button>
    </form>
</section>
