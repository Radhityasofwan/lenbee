@extends('layouts.app')

@section('content')
@php
    $q = $q ?? request('q', '');
@endphp

<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Program</h1>
            <p class="text-sm text-gray-500">Kelola program pembelajaran pada tenant ini.</p>
        </div>
        <a href="{{ route('owner.programs.create') }}"
           class="inline-flex items-center h-10 px-4 rounded-xl bg-gray-900 text-white hover:bg-black">
            + Tambah Program
        </a>
    </div>
</div>

<div class="bg-white border border-gray-200 rounded-2xl p-4 mb-5">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3">
        <div class="md:col-span-10">
            <label class="block text-xs font-medium text-gray-600 mb-1">Cari</label>
            <input type="text" name="q" value="{{ $q }}" placeholder="Judul program"
                   class="w-full h-10 rounded-lg border-gray-300 focus:ring-0">
        </div>
        <div class="md:col-span-2 flex items-end">
            <button type="submit"
                    class="w-full h-10 inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white hover:bg-gray-50">
                Terapkan
            </button>
        </div>
    </form>
</div>

<div class="bg-white border border-gray-200 rounded-2xl overflow-hidden" x-data="bulkPrograms()">
    @if ($programs->count() === 0)
        <div class="p-10 text-center">
            <div class="mx-auto mb-2 h-10 w-10 rounded-full bg-gray-100 flex items-center justify-center">
                <svg class="h-5 w-5 text-gray-400" viewBox="0 0 24 24" fill="currentColor"><path d="M3 5h18v4H3V5Zm0 6h12v4H3v-4Zm0 6h18v2H3v-2Z"/></svg>
            </div>
            <p class="text-sm text-gray-600">Belum ada program yang cocok.</p>
            <div class="mt-4">
                <a href="{{ route('owner.programs.create') }}"
                   class="inline-flex items-center h-10 px-4 rounded-xl bg-gray-900 text-white hover:bg-black">
                    + Tambah Program
                </a>
            </div>
        </div>
    @else
        {{-- Bulk bar --}}
        <div class="px-4 py-3 border-b border-gray-200 bg-gray-50 flex flex-col md:flex-row md:items-center gap-3">
            <div class="text-sm text-gray-600">
                <span x-text="selected.length"></span> dipilih
            </div>
            <form method="POST" action="{{ route('owner.programs.bulk') }}" class="flex flex-wrap items-center gap-2 ml-auto">
                @csrf
                <input type="hidden" name="ids" :value="JSON.stringify(selected)">
                <select name="action" class="h-9 rounded-lg border-gray-300" x-model="action">
                    <option value="" disabled>Pilih aksi</option>
                    <option value="activate">Aktifkan</option>
                    <option value="deactivate">Nonaktifkan</option>
                    <option value="delete">Hapus</option>
                </select>
                <button type="submit"
                        :disabled="selected.length === 0 || !action"
                        class="h-9 px-3 rounded-lg text-white"
                        :class="(selected.length === 0 || !action) ? 'bg-gray-300 cursor-not-allowed' : 'bg-gray-900 hover:bg-black'">
                    Terapkan
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr class="text-left text-gray-600">
                        <th class="py-3 px-4 w-10">
                            <input type="checkbox" @change="toggleAll($event)" class="rounded border-gray-300">
                        </th>
                        <th class="py-3 px-4 font-medium">Judul</th>
                        <th class="py-3 px-4 font-medium">Deskripsi</th>
                        <th class="py-3 px-4 font-medium w-28">Status</th>
                        <th class="py-3 px-4 font-medium w-52">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($programs as $p)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4">
                                <input type="checkbox"
                                       value="{{ $p->id }}"
                                       @change="toggleOne({{ $p->id }}, $event)"
                                       class="rounded border-gray-300">
                            </td>
                            <td class="py-3 px-4 font-medium text-gray-900">{{ $p->title }}</td>
                            <td class="py-3 px-4 text-gray-700">
                                <span class="line-clamp-2">{{ $p->description }}</span>
                            </td>
                            <td class="py-3 px-4">
                                @if ($p->is_active)
                                    <span class="inline-flex items-center px-2 py-0.5 text-xs rounded-full bg-green-100 text-green-700">Aktif</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 text-xs rounded-full bg-gray-100 text-gray-600">Nonaktif</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('owner.programs.edit', $p->id) }}"
                                       class="px-3 py-1.5 text-xs rounded-lg border border-gray-300 hover:bg-gray-50">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('owner.programs.destroy', $p->id) }}"
                                          onsubmit="return confirm('Hapus program ini? Tindakan tidak dapat dibatalkan.')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 text-xs rounded-lg border border-red-300 text-red-600 hover:bg-red-50">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-3 border-t border-gray-200">
            {{ $programs->onEachSide(1)->links() }}
        </div>
    @endif
</div>

{{-- Alpine helpers --}}
<script>
function bulkPrograms(){
    return {
        selected: [],
        action: '',
        toggleOne(id, e){
            if (e.target.checked) {
                if (!this.selected.includes(id)) this.selected.push(id);
            } else {
                this.selected = this.selected.filter(x => x !== id);
            }
        },
        toggleAll(e){
            const check = e.target.checked;
            const boxes = e.target.closest('table').querySelectorAll('tbody input[type="checkbox"]');
            this.selected = [];
            boxes.forEach(b => {
                b.checked = check;
                if (check) this.selected.push(parseInt(b.value));
            });
        },
    }
}
</script>
@endsection
