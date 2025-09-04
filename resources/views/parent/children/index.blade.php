{{-- resources/views/parent/children/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Children')

@section('content')
<div class="space-y-6">

    <x-section.conic variant="cool" density="soft" position="top-left" class="p-5 sm:p-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Anak</h1>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                    Daftar anak yang tertaut ke akun Anda.
                </p>
            </div>
            @if (Route::has('parent.children.link'))
            <a href="{{ route('parent.children.link') }}"
               class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-sm bg-brand-500 text-white hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M11 11V5h2v6h6v2h-6v6h-2v-6H5v-2h6Z"/></svg>
                Tautkan Anak
            </a>
            @endif
        </div>
    </x-section.conic>

    @if($children->isEmpty())
        <x-section.conic variant="default" density="soft" position="center" class="p-8 text-center">
            <p class="text-sm text-slate-600 dark:text-slate-300">
                Belum ada anak yang tertaut ke akun ini.
            </p>
            @if (Route::has('parent.children.link'))
            <div class="mt-4">
                <a href="{{ route('parent.children.link') }}"
                   class="inline-flex items-center gap-2 rounded-full bg-brand-500 text-white px-4 py-2 text-sm font-medium hover:bg-brand-600">
                    Tautkan Sekarang
                </a>
            </div>
            @endif
        </x-section.conic>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($children as $child)
                <a href="{{ route('parent.children.show', $child) }}"
                   class="glass surface-soft ring-1 ring-slate-900/5 rounded-2xl p-4 hover:bg-white/60 dark:hover:bg-slate-800/50 transition-colors">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="font-medium text-slate-800 dark:text-slate-100">{{ $child->name }}</div>
                            <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $child->email }}</div>
                        </div>
                        <span class="shrink-0 inline-flex items-center gap-1 rounded-full bg-brand-100 text-brand-700 dark:bg-brand-500/20 dark:text-brand-300 px-2 py-0.5 text-xs">
                            <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span> Aktif
                        </span>
                    </div>
                    @if (!empty($child->program_name))
                        <div class="mt-3 text-xs text-slate-500 dark:text-slate-400">
                            Program: <span class="font-medium">{{ $child->program_name }}</span>
                        </div>
                    @endif
                </a>
            @endforeach
        </div>
        <div>
            {{ $children->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection
