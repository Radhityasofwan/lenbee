@props([
    'message' => 'Anda memiliki perubahan yang belum disimpan. Apakah Anda yakin ingin meninggalkan halaman ini?'
])

{{-- 
    Komponen ini menyediakan modal konfirmasi yang dikontrol oleh variabel AlpineJS 
    'showConfirmModal' dan 'destinationUrl' dari elemen induknya.
--}}
<div x-show="showConfirmModal" 
     x-cloak 
     class="fixed inset-0 z-50 flex items-center justify-center bg-black/50" 
     @keydown.escape.window="showConfirmModal = false">
    
    <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md" @click.outside="showConfirmModal = false">
        <h3 class="text-lg font-bold text-slate-800">Konfirmasi</h3>
        <p class="mt-2 text-sm text-slate-600">{{ $message }}</p>
        <div class="mt-6 flex justify-end gap-4">
            <button @click="showConfirmModal = false" class="px-4 py-2 border border-slate-300 text-slate-700 font-semibold rounded-lg hover:bg-slate-50 transition">
                Batal
            </button>
            <button @click="isDirty = false; window.location.href = destinationUrl" class="px-4 py-2 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-500 transition">
                Ya, Lanjutkan
            </button>
        </div>
    </div>
</div>
