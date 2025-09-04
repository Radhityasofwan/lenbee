@extends('layouts.app')

@section('title', 'Classrooms')

@section('content')
@php
    $q         = trim($q ?? request('q',''));
    $tenantId  = (int) ($tenantId ?? request('tenant_id'));
    $classrooms = $classrooms ?? collect();
@endphp

<div class="space-y-8">
    <x-hero.conic variant="cool" density="soft" position="top-left" layout="split"
        title="Classrooms (Global)"
        :subtitle="'Kelola kelas lintas tenant. Wali kelas admin terkunci saat membuat.'"
        class="rounded-3xl">
        <x-slot:actions>
            <a href="{{ route('admin.classrooms.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-500 text-white text-sm font-semibold hover:bg-brand-600">
                Buat Kelas
            </a>
        </x-slot:actions>
    </x-hero.conic>

    <x-section.conic variant="default" density="soft" position="top-right" class="space-y-6">
        <form method="get" class="grid grid-cols-1 sm:grid-cols-3 gap-3 max-w-4xl">
            <div>
                <x-forms.select name="tenant_id" :value="$tenantId">
                    <option value="">— Semua Tenant —</option>
                    @foreach(($tenants ?? []) as $t)
                        <option value="{{ $t->id }}" @selected((int)$tenantId === (int)$t->id)>{{ $t->name }}</option>
                    @endforeach
                </x-forms.select>
            </div>
            <div class="sm:col-span-2">
                <x-forms.search-input name="q" :value="$q" placeholder="Cari nama kelas…"
                    :reset-href="route('admin.classrooms.index')"/>
            </div>
        </form>

        @if(($classrooms->count() ?? 0) > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="text-left text-slate-500">
                            <th class="py-2 pr-3">Nama</th>
                            <th class="py-2 pr-3">Tenant</th>
                            <th class="py-2 pr-3">Wali</th>
                            <th class="py-2 pr-3">Anggota</th>
                            <th class="py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach ($classrooms as $c)
                            <tr class="hover:bg-white/60 dark:hover:bg-slate-800/60">
                                <td class="py-2 pr-3 font-medium">{{ $c->name }}</td>
                                <td class="py-2 pr-3">{{ $c->tenant->name ?? '—' }}</td>
                                <td class="py-2 pr-3">{{ $c->homeroomTeacher->name ?? '—' }}</td>
                                <td class="py-2 pr-3">{{ number_format((int) $c->users_count) }}</td>
                                <td class="py-2">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('admin.classrooms.edit', $c) }}"
                                           class="px-3 py-1.5 text-xs font-semibold rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10">
                                            Kelola
                                        </a>
                                        <form action="{{ route('admin.classrooms.destroy', $c) }}" method="post"
                                              onsubmit="return confirm('Hapus kelas {{ $c->name }}?');">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="px-3 py-1.5 text-xs font-semibold rounded-full bg-rose-500 text-white hover:bg-rose-600">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if (method_exists($classrooms, 'hasPages') && $classrooms->hasPages())
                    <div class="mt-6">{{ $classrooms->withQueryString()->links() }}</div>
                @endif
            </div>
        @else
            <p class="text-sm text-slate-500 dark:text-slate-400">Tidak ada data.</p>
        @endif
    </x-section.conic>
</div>
@endsection
