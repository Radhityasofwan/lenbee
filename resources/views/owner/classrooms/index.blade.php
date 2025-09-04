@extends('layouts.app')

@section('title', 'Kelola Kelas')

@section('content')
@php
    $classrooms = $classrooms ?? collect();
@endphp

<div class="space-y-8">
    <x-hero.conic
        variant="cool"
        density="soft"
        position="top-left"
        layout="split"
        title="Kelas (Tenant)"
        :subtitle="'Daftar seluruh kelas di tenant Anda.'"
        class="rounded-3xl"
    >
        <x-slot:actions>
            @if (Route::has('owner.classrooms.create'))
                <a href="{{ route('owner.classrooms.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-500 text-white text-sm font-semibold hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
                    Buat Kelas
                </a>
            @endif
        </x-slot:actions>
    </x-hero.conic>

    <x-section.conic variant="default" density="soft" position="top-right">
        @if($classrooms->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($classrooms as $c)
                    @php
                        $wali = $c->homeroomTeacher ?? null;
                        $avatarPath = $wali?->avatar_path ?? null;
                        $avatarUrl  = $avatarPath ? Illuminate\Support\Facades\Storage::disk('public')->url($avatarPath) : null;
                        $initials   = collect(explode(' ', trim((string)($wali?->name ?? ''))))->filter()->map(fn($p)=>mb_substr($p,0,1))->take(2)->implode('');
                    @endphp
                    <div class="surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 rounded-2xl p-5">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="h-10 w-10 rounded-full bg-slate-200 dark:bg-slate-700 overflow-hidden ring-2 ring-white">
                                @if($avatarUrl)
                                    <img src="{{ $avatarUrl }}" alt="{{ $wali?->name }}" class="h-full w-full object-cover"/>
                                @else
                                    <div class="h-full w-full flex items-center justify-center text-slate-600 dark:text-slate-200 text-xs">
                                        {{ $initials ?: 'W' }}
                                    </div>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <div class="font-semibold truncate">{{ $c->name }}</div>
                                <div class="text-xs text-slate-500 dark:text-slate-400 truncate">
                                    Wali: {{ $wali?->name ?? '—' }}
                                </div>
                            </div>
                        </div>

                        <div class="text-xs text-slate-500 dark:text-slate-400 mb-4">
                            Anggota: {{ number_format($c->users_count) }}
                        </div>

                        <div class="flex gap-2">
                            <a href="{{ route('owner.classrooms.edit', $c) }}"
                               class="px-3 py-1.5 text-xs font-semibold rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 hover:bg-white/60 dark:hover:bg-slate-800/60">
                                Kelola
                            </a>
                            <form method="post" action="{{ route('owner.classrooms.destroy', $c) }}"
                                  onsubmit="return confirm('Hapus kelas {{ $c->name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="px-3 py-1.5 text-xs font-semibold rounded-full bg-rose-500 text-white hover:bg-rose-600">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-slate-500 dark:text-slate-400">Belum ada kelas.</p>
        @endif
    </x-section.conic>
</div>
@endsection
