@extends('layouts.app')

@section('title', 'Edit Kelas (Admin)')

@section('content')
@php
    /** @var \App\Models\Classroom $classroom */
    $classroom = $classroom ?? null;
    $members   = $members ?? collect();
    $name      = old('name', $classroom->name ?? '');
@endphp

<div class="space-y-8">
    <x-hero.conic
        variant="cool"
        density="soft"
        position="top-left"
        layout="split"
        :title="'Edit Kelas: ' . ($classroom->name ?? '—')"
        :subtitle="'Tenant: ' . ($classroom->tenant->name ?? '—')"
        class="rounded-3xl"
    >
        <x-slot:actions>
            <a href="{{ route('admin.classrooms.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 text-sm font-semibold hover:bg-white/60 dark:hover:bg-slate-800/60">
                Kembali
            </a>
        </x-slot:actions>
    </x-hero.conic>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- FORM EDIT --}}
        <x-section.conic variant="default" density="soft" position="top-right" class="lg:col-span-1">
            <form method="post" action="{{ route('admin.classrooms.update', $classroom) }}" class="space-y-6">
                @csrf @method('PUT')

                <div>
                    <label class="block text-sm font-medium mb-1">Nama Kelas <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" required value="{{ $name }}"
                           class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white/80 dark:bg-slate-800/70 focus:ring-brand-400 focus:border-brand-400">
                    @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="text-xs text-slate-500 dark:text-slate-400">
                    <strong>Wali Kelas:</strong>
                    {{ optional($classroom->homeroomTeacher)->name ?? '—' }} (terkunci di Admin)
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-brand-500 text-white font-semibold hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400">
                        Simpan Perubahan
                    </button>
                    <form method="post" action="{{ route('admin.classrooms.destroy', $classroom) }}" onsubmit="return confirm('Hapus kelas ini?')">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-rose-500 text-white font-semibold hover:bg-rose-600 focus:outline-none">
                            Hapus
                        </button>
                    </form>
                </div>
            </form>
        </x-section.conic>

        {{-- KELOLA ANGGOTA --}}
        <x-section.conic variant="warm" density="soft" position="bottom-left" class="lg:col-span-2 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base md:text-lg font-semibold text-slate-800 dark:text-white">Anggota Kelas</h3>
                <form method="post" action="{{ route('admin.classrooms.members.add', $classroom) }}" class="flex items-center gap-2">
                    @csrf
                    <input type="number" name="user_id" min="1" placeholder="ID User"
                           class="w-40 rounded-lg border-slate-300 dark:border-slate-700 bg-white/80 dark:bg-slate-800/70 focus:ring-brand-400 focus:border-brand-400"
                           required>
                    <button type="submit"
                            class="inline-flex items-center px-3 py-1.5 rounded-lg bg-emerald-500 text-white text-xs font-semibold hover:bg-emerald-600">
                        Tambah
                    </button>
                </form>
            </div>

            @if($members->count())
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left text-slate-500">
                                <th class="py-2 pr-3">Nama</th>
                                <th class="py-2 pr-3">Email</th>
                                <th class="py-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach($members as $m)
                                <tr>
                                    <td class="py-2 pr-3 font-medium">{{ $m->name }}</td>
                                    <td class="py-2 pr-3">{{ $m->email }}</td>
                                    <td class="py-2">
                                        <form method="post" action="{{ route('admin.classrooms.members.remove', [$classroom, $m]) }}"
                                              onsubmit="return confirm('Hapus {{ $m->name }} dari kelas?')">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1.5 text-xs font-semibold rounded-full bg-rose-500 text-white hover:bg-rose-600">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if(method_exists($members, 'hasPages') && $members->hasPages())
                        <div class="mt-4">{{ $members->links() }}</div>
                    @endif
                </div>
            @else
                <p class="text-sm text-slate-500 dark:text-slate-400">Belum ada anggota.</p>
            @endif
        </x-section.conic>
    </div>
</div>
@endsection
