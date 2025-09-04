@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="space-y-6">
    {{-- ==================== HERO ==================== --}}
    <x-hero.dashboard
        title="Manajemen Pengguna"
        subtitle="Kelola semua akun pengguna, mulai dari aktivasi, perubahan peran, hingga penonaktifan akun."
    >
        <div class="grid grid-cols-2 gap-4 text-center">
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($totalUsers ?? 0) }}</div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Total Pengguna</div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($activeUsers ?? 0) }}</div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Pengguna Aktif</div>
            </div>
        </div>

        <x-slot:actions>
            <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-500 text-white font-medium hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition-colors">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M11 11V5h2v6h6v2h-6v6h-2v-6H5v-2h6Z"/></svg>
                <span>Tambah Pengguna</span>
            </a>
        </x-slot:actions>
    </x-hero.dashboard>

    {{-- ==================== DAFTAR PENGGUNA (TABEL) ==================== --}}
    <x-section.conic variant="cool" density="soft" position="bottom-right">
        {{-- Header Tabel: Pencarian --}}
        <div class="mb-4">
            <form method="GET" action="{{ route('admin.users.index') }}" class="relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10.5 3.75a6.75 6.75 0 1 0 0 13.5 6.75 6.75 0 0 0 0-13.5ZM2.25 10.5a8.25 8.25 0 1 1 14.59 5.28l4.69 4.69a.75.75 0 1 1-1.06 1.06l-4.69-4.69A8.25 8.25 0 0 1 2.25 10.5Z" clip-rule="evenodd" /></svg>
                <input 
                    type="text" 
                    name="q" 
                    value="{{ $q ?? '' }}" 
                    placeholder="Cari berdasarkan nama atau email..."
                    class="w-full sm:w-80 rounded-full border-slate-200 dark:border-slate-700 bg-white/80 dark:bg-slate-900/60 pl-9 pr-4 py-2 text-sm focus:ring-brand-500 focus:border-brand-500"
                >
            </form>
        </div>

        {{-- Tabel Data --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm table-auto">
                <thead class="border-b border-slate-200/80 dark:border-slate-700/60">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium text-slate-500 dark:text-slate-400">Nama</th>
                        <th class="px-4 py-3 text-left font-medium text-slate-500 dark:text-slate-400">Peran</th>
                        <th class="px-4 py-3 text-left font-medium text-slate-500 dark:text-slate-400">Tenant</th>
                        <th class="px-4 py-3 text-left font-medium text-slate-500 dark:text-slate-400">Status</th>
                        <th class="px-4 py-3 text-left font-medium text-slate-500 dark:text-slate-400">Dibuat Pada</th>
                        <th class="px-4 py-3 text-left font-medium text-slate-500 dark:text-slate-400">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/80 dark:divide-slate-700/60">
                    @forelse($users as $user)
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/30">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                @php
                                    $avatarUrl   = $user->avatar_url;
                                    $initials    = collect(preg_split('/\s+/', trim($user->name)))->filter()->map(fn($p) => mb_substr($p,0,1))->take(2)->implode('');
                                @endphp
                                @if($avatarUrl)
                                    <img src="{{ $avatarUrl }}" alt="Avatar" class="h-8 w-8 rounded-full object-cover"/>
                                @else
                                    <span class="h-8 w-8 rounded-full bg-slate-200 dark:bg-slate-700 text-slate-600 dark:text-slate-200 text-xs flex items-center justify-center">{{ $initials }}</span>
                                @endif
                                <div>
                                    <div class="font-medium text-slate-800 dark:text-slate-100">{{ $user->name }}</div>
                                    <div class="text-xs text-slate-500 dark:text-slate-400">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-200">
                                {{ $user->role?->getLabel() ?? '—' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $user->tenant->name ?? '—' }}</td>
                        <td class="px-4 py-3">
                            @if($user->is_active)
                                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-xs font-medium bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-300">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-xs font-medium bg-rose-100 dark:bg-rose-500/20 text-rose-700 dark:text-rose-300">
                                    <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span> Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-slate-500 dark:text-slate-400">{{ optional($user->created_at)->isoFormat('DD MMM YYYY') }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center gap-4">
                                <a href="{{ route('admin.users.edit', $user) }}" class="font-medium text-brand-600 dark:text-brand-400 hover:underline">Edit</a>
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Anda yakin ingin menghapus pengguna ini secara permanen?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-medium text-rose-600 dark:text-rose-400 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-10 text-slate-500 dark:text-slate-400">
                            Tidak ada pengguna yang cocok dengan pencarian Anda.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Paginasi --}}
        @if ($users->hasPages())
            <div class="mt-4 px-2">
                {{ $users->links() }}
            </div>
        @endif
    </x-section.conic>
</div>
@endsection