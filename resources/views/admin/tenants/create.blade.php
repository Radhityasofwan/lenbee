{{-- resources/views/admin/tenants/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Tambah Tenant')

@section('content')
<div class="space-y-6 max-w-3xl mx-auto">

    {{-- Header + aksen conic --}}
    <x-section.conic variant="cool" density="soft" position="top-left" class="p-5 sm:p-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">
                    Tambah Tenant Baru
                </h1>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                    Lengkapi informasi organisasi. Pastikan domain valid dan unik.
                </p>
            </div>
            <a href="{{ route('admin.tenants.index') }}"
               class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-sm surface-soft ring-1 ring-slate-900/5 hover:bg-white/60 dark:hover:bg-slate-800/60 focus:outline-none focus:ring-2 focus:ring-brand-400">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M10 19 3 12l7-7 1.41 1.41L6.83 11H21v2H6.83l4.58 4.59L10 19z"/></svg>
                Kembali
            </a>
        </div>
    </x-section.conic>

    {{-- Error global --}}
    @if ($errors->any())
        <div class="rounded-2xl border border-rose-300/70 bg-rose-50/80 dark:bg-rose-900/20 dark:border-rose-700/60 p-4 text-rose-700 dark:text-rose-300">
            <div class="font-medium mb-2">Periksa kembali input Anda:</div>
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form --}}
    <form
        action="{{ route('admin.tenants.store') }}" method="POST" autocomplete="off"
        class="glass surface-soft ring-1 ring-slate-900/5 rounded-2xl p-5 sm:p-6 shadow-sm space-y-5"
        x-data="{
            name: '{{ old('name') }}',
            domain: '{{ old('domain') }}',
            get preview(){ 
                const v = (this.domain||'').trim().toLowerCase().replace(/^https?:\/\//,'').replace(/\/+$/,'');
                return 'https://' + v;
            },
            normalize(){
                this.domain = (this.domain||'').trim().toLowerCase().replace(/^https?:\/\//,'').replace(/\/+$/,'');
            }
        }"
        @submit.prevent="normalize(); $el.submit()"
        novalidate
    >
        @csrf

        {{-- Nama Tenant --}}
        <div>
            <label for="name" class="block text-sm font-medium text-slate-700 dark:text-slate-200">
                Nama Tenant <span class="text-rose-500">*</span>
            </label>
            <input id="name" name="name" type="text" maxlength="100" required
                value="{{ old('name') }}"
                class="mt-1 block w-full rounded-xl bg-white/70 dark:bg-slate-900/40 border border-slate-200/70 dark:border-slate-700/60 px-3 py-2 text-sm text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-transparent"
                aria-required="true" aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                aria-describedby="{{ $errors->has('name') ? 'name-error' : '' }}">
            @error('name') <p id="name-error" class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
        </div>

        {{-- Domain --}}
        <div>
            <label for="domain" class="block text-sm font-medium text-slate-700 dark:text-slate-200">
                Domain (tanpa http/https) <span class="text-rose-500">*</span>
            </label>
            <div class="relative mt-1">
                <span class="absolute inset-y-0 left-0 grid place-items-center pl-3 pr-2 text-xs text-slate-500 dark:text-slate-400 select-none">
                    https://
                </span>
                <input id="domain" name="domain" type="text" maxlength="255" required
                    x-model="domain" @blur="normalize()"
                    placeholder="contoh: nisa.lms-lenbee.test"
                    class="block w-full rounded-xl bg-white/70 dark:bg-slate-900/40 border border-slate-200/70 dark:border-slate-700/60 pl-16 pr-3 py-2 text-sm text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-transparent"
                    pattern="^(?!https?:\/\/)(?!\/)[A-Za-z0-9.-]+\.[A-Za-z0-9.-]+$"
                    title="Masukkan hostname saja tanpa http/https, mis. nisa.lms-lenbee.test"
                    aria-required="true" aria-invalid="{{ $errors->has('domain') ? 'true' : 'false' }}"
                    aria-describedby="{{ $errors->has('domain') ? 'domain-error' : 'domain-help' }}">
            </div>
            @error('domain')
                <p id="domain-error" class="mt-1 text-xs text-rose-500">{{ $message }}</p>
            @else
                <p id="domain-help" class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                    Masukkan hostname saja. Contoh: <code>nisa.lms-lenbee.test</code>
                </p>
            @enderror
            <div class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                Pratinjau URL: <span class="font-medium text-slate-700 dark:text-slate-200" x-text="preview"></span>
            </div>
        </div>

        {{-- Nama Database --}}
        <div>
            <label for="database_name" class="block text-sm font-medium text-slate-700 dark:text-slate-200">
                Nama Database <span class="text-rose-500">*</span>
            </label>
            <input id="database_name" name="database_name" type="text" maxlength="100" required
                value="{{ old('database_name') }}"
                class="mt-1 block w-full rounded-xl bg-white/70 dark:bg-slate-900/40 border border-slate-200/70 dark:border-slate-700/60 px-3 py-2 text-sm text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-transparent"
                pattern="^[A-Za-z0-9_]+$" title="Hanya huruf, angka, atau underscore (_)"
                aria-required="true" aria-invalid="{{ $errors->has('database_name') ? 'true' : 'false' }}"
                aria-describedby="{{ $errors->has('database_name') ? 'db-error' : '' }}">
            @error('database_name') <p id="db-error" class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
        </div>

        {{-- Status Aktif --}}
        <div class="flex items-center gap-3">
            <input type="hidden" name="is_active" value="0">
            <label class="inline-flex items-center gap-2 text-sm text-slate-700 dark:text-slate-200">
                <input type="checkbox" name="is_active" value="1"
                       class="rounded border-slate-300 text-brand-600 focus:ring-brand-400"
                       {{ old('is_active', 1) ? 'checked' : '' }}>
                Aktifkan Tenant
            </label>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.tenants.index') }}"
               class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm text-slate-600 dark:text-slate-300 surface-soft ring-1 ring-slate-900/5 hover:bg-white/60 dark:hover:bg-slate-800/60 focus:outline-none focus:ring-2 focus:ring-brand-400">
                Batal
            </a>
            <button type="submit"
                class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-medium bg-brand-500 text-white hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M5 12h14v2H5zM5 7h14v2H5zM5 17h10v2H5z"/></svg>
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
