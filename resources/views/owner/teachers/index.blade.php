@extends('layouts.app')

@section('content')
@php
    $q = $q ?? request('q', '');
    $status = $status ?? request('status', 'all');
@endphp

{{-- Page Header --}}
<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Daftar Guru</h1>
            <p class="text-sm text-gray-500">Kelola akun guru pada tenant ini.</p>
        </div>
        <a href="{{ route('owner.teachers.create') }}"
           class="inline-flex items-center h-10 px-4 rounded-xl bg-gray-900 text-white hover:bg-black">
            + Tambah Guru
        </a>
    </div>
</div>

{{-- Filter / Toolbar Card --}}
<div class="bg-white border border-gray-200 rounded-2xl p-4 mb-5">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3">
        <div class="md:col-span-7">
            <label class="block text-xs font-medium text-gray-600 mb-1">Cari</label>
            <input type="text" name="q" value="{{ $q }}" placeholder="Nama atau email"
                   class="w-full h-10 rounded-lg border-gray-300 focus:ring-0">
        </div>
        <div class="md:col-span-3">
            <label class="block text-xs font-medium text-gray-600 mb-1">Status</label>
            <select name="status" class="w-full h-10 rounded-lg border-gray-300 focus:ring-0">
                <option value="all" {{ $status==='all' ? 'selected' : '' }}>Semua</option>
                <option value="active" {{ $status==='active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ $status==='inactive' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>
        <div class="md:col-span-2 flex items-end">
            <button type="submit"
                    class="w-full h-10 inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white hover:bg-gray-50">
                Terapkan
            </button>
        </div>
    </form>
</div>

{{-- Table Card --}}
<div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
    @if ($teachers->count() === 0)
        <div class="p-10 text-center">
            <div class="mx-auto mb-2 h-10 w-10 rounded-full bg-gray-100 flex items-center justify-center">
                <svg class="h-5 w-5 text-gray-400" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a7 7 0 0 1 7 7v1h1a2 2 0 1 1 0 4h-1v1a7 7 0 0 1-14 0v-1H4a2 2 0 1 1 0-4h1V9a7 7 0 0 1 7-7Z"/></svg>
            </div>
            <p class="text-sm text-gray-600">Belum ada data guru yang cocok.</p>
            <div class="mt-4">
                <a href="{{ route('owner.teachers.create') }}"
                   class="inline-flex items-center h-10 px-4 rounded-xl bg-gray-900 text-white hover:bg-black">
                    + Tambah Guru
                </a>
            </div>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr class="text-left text-gray-600">
                        <th class="py-3 px-4 font-medium">Nama</th>
                        <th class="py-3 px-4 font-medium">Email</th>
                        <th class="py-3 px-4 font-medium w-28">Status</th>
                        <th class="py-3 px-4 font-medium w-64">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($teachers as $t)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4 font-medium text-gray-900">{{ $t->name }}</td>
                            <td class="py-3 px-4 text-gray-700">{{ $t->email }}</td>
                            <td class="py-3 px-4">
                                @if ($t->is_active)
                                    <span class="inline-flex items-center px-2 py-0.5 text-xs rounded-full bg-green-100 text-green-700">Aktif</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 text-xs rounded-full bg-gray-100 text-gray-600">Nonaktif</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('owner.teachers.edit', $t->id) }}"
                                       class="px-3 py-1.5 text-xs rounded-lg border border-gray-300 hover:bg-gray-50">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('owner.teachers.toggle-status', $t->id) }}"
                                          onsubmit="return confirm('Ubah status guru ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="px-3 py-1.5 text-xs rounded-lg border border-gray-300 hover:bg-gray-50">
                                            {{ $t->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('owner.teachers.destroy', $t->id) }}"
                                          onsubmit="return confirm('Hapus guru ini? Tindakan tidak dapat dibatalkan.')">
                                        @csrf
                                        @method('DELETE')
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

        {{-- Pagination --}}
        <div class="p-3 border-t border-gray-200">
            {{ $teachers->onEachSide(1)->links() }}
        </div>
    @endif
</div>
@endsection
