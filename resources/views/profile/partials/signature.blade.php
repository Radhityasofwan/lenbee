@php($user = auth()->user())

<section>
    <header class="mb-4">
        <h3 class="text-lg font-medium text-slate-800">Tanda Tangan Digital</h3>
        <p class="mt-1 text-sm text-slate-500">
            Unggah gambar tanda tangan (disarankan PNG latar transparan). Tanda tangan akan tampil pada verifikasi sertifikat.
        </p>
    </header>

    @if (session('status'))
        <div class="mb-4 rounded bg-green-50 text-green-700 px-3 py-2 text-sm">
            {{ session('status') }}
        </div>
    @endif

    <div class="mb-4">
        <p class="text-xs text-slate-500 mb-1">Preview saat ini:</p>
        @if ($user->signature_path)
            <img src="{{ Storage::url($user->signature_path) }}" alt="Tanda Tangan"
                 class="h-20 object-contain border rounded p-2 bg-white">
            <form action="{{ route('profile.signature.destroy') }}" method="post" class="mt-3"
                  onsubmit="return confirm('Hapus tanda tangan ini?');">
                @csrf @method('DELETE')
                <button type="submit"
                        class="px-3 py-2 rounded bg-red-600 text-white text-sm hover:bg-red-700">
                    Hapus Tanda Tangan
                </button>
            </form>
        @else
            <div class="h-20 flex items-center justify-center border rounded bg-slate-50 text-slate-400 text-sm">
                (Belum ada tanda tangan)
            </div>
        @endif
    </div>

    <form action="{{ route('profile.signature.update') }}" method="post" enctype="multipart/form-data" class="space-y-3">
        @csrf
        <div>
            <label for="signature" class="block text-sm font-medium text-slate-700 mb-1">
                Pilih File (PNG/JPG, maks 1MB)
            </label>
            <input id="signature" name="signature" type="file" accept="image/png,image/jpeg"
                   class="block w-full text-sm file:mr-3 file:px-3 file:py-2 file:rounded file:border-0
                          file:bg-slate-800 file:text-white hover:file:bg-slate-700 border rounded
                          @error('signature') border-red-500 @enderror">
            @error('signature')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
            <p class="text-xs text-slate-500 mt-2">
                Rekomendasi ukuran: lebar ~800px, tinggi ~200px (proporsional).
            </p>
        </div>

        <button type="submit"
                class="px-4 py-2 rounded bg-slate-800 text-white text-sm font-semibold hover:bg-slate-700">
            Simpan Tanda Tangan
        </button>
    </form>
</section>
