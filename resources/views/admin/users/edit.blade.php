{{-- resources/views/admin/users/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('content')
<div class="space-y-6 max-w-3xl mx-auto">

    {{-- Hero/heading kecil dengan aksen conic --}}
    <x-section.conic variant="cool" density="soft" position="top-left" class="p-5 sm:p-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">
                    Edit Pengguna
                </h1>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                    Perbarui detail akun. Kolom bertanda <span class="font-medium">wajib</span>.
                </p>
            </div>
            <a href="{{ route('admin.users.index') }}"
               class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-sm surface-soft ring-1 ring-slate-900/5 hover:bg-white/60 dark:hover:bg-slate-800/60 transition-colors">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M10 19l-7-7 7-7 1.41 1.41L6.83 11H21v2H6.83l4.58 4.59L10 19Z"/></svg>
                Kembali
            </a>
        </div>
    </x-section.conic>

    {{-- Kartu form dengan gaya glass --}}
    <form
        action="{{ route('admin.users.update', $user) }}"
        method="POST"
        class="glass rounded-2xl surface-soft ring-1 ring-slate-900/5 p-5 sm:p-6 shadow-sm space-y-5"
        novalidate
        x-data="{ showPass:false, showPass2:false }"
    >
        @csrf
        @method('PUT')

        {{-- Nama --}}
        <div>
            <label for="name" class="block text-sm font-medium text-slate-700 dark:text-slate-200">
                Nama <span class="text-rose-500">*</span>
            </label>
            <input
                id="name" name="name" type="text"
                value="{{ old('name', $user->name) }}" required
                aria-required="true"
                @class([
                    'mt-1 block w-full rounded-xl',
                    'bg-white/70 dark:bg-slate-900/40',
                    'border border-slate-200/70 dark:border-slate-700/60',
                    'px-3 py-2 text-sm text-slate-800 dark:text-slate-100',
                    'placeholder-slate-400',
                    'focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-transparent',
                    'aria-invalid:ring-2 aria-invalid:ring-rose-400' => $errors->has('name'),
                ])
                aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                aria-describedby="{{ $errors->has('name') ? 'name-error' : '' }}"
            >
            @error('name')
                <p id="name-error" class="mt-1 text-xs text-rose-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-200">
                Email <span class="text-rose-500">*</span>
            </label>
            <input
                id="email" name="email" type="email"
                value="{{ old('email', $user->email) }}" required
                aria-required="true"
                @class([
                    'mt-1 block w-full rounded-xl',
                    'bg-white/70 dark:bg-slate-900/40',
                    'border border-slate-200/70 dark:border-slate-700/60',
                    'px-3 py-2 text-sm text-slate-800 dark:text-slate-100',
                    'placeholder-slate-400',
                    'focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-transparent',
                ])
                aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                aria-describedby="{{ $errors->has('email') ? 'email-error' : '' }}"
            >
            @error('email')
                <p id="email-error" class="mt-1 text-xs text-rose-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 dark:text-slate-200">
                    Password Baru <span class="text-slate-400 font-normal">(opsional)</span>
                </label>
                <div class="relative mt-1">
                    <input
                        :type="showPass ? 'text' : 'password'"
                        id="password" name="password"
                        class="block w-full rounded-xl bg-white/70 dark:bg-slate-900/40 border border-slate-200/70 dark:border-slate-700/60 px-3 py-2 text-sm text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-transparent"
                        autocomplete="new-password"
                        aria-describedby="{{ $errors->has('password') ? 'password-error' : 'password-help' }}"
                    >
                    <button type="button" @click="showPass=!showPass" class="absolute inset-y-0 right-2 my-1 px-2 rounded-lg surface-soft ring-1 ring-slate-900/5 text-slate-600 dark:text-slate-300 hover:bg-white/60 dark:hover:bg-slate-800/60 focus:outline-none focus:ring-2 focus:ring-brand-400" :aria-pressed="showPass.toString()">
                        <svg x-show="!showPass" class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 5c-7 0-10 7-10 7s3 7 10 7 10-7 10-7-3-7-10-7Zm0 12a5 5 0 1 1 0-10 5 5 0 0 1 0 10Z"/></svg>
                        <svg x-show="showPass" x-cloak class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M3 4.27 1.59 5.68l3.09 3.09C3.44 10.25 2 12 2 12s3 7 10 7c2.18 0 4.02-.63 5.58-1.56l3.74 3.74 1.41-1.41L3 4.27Zm8.06 8.06a2 2 0 0 1-2.82-2.82l2.82 2.82ZM12 7a5 5 0 0 1 5 5c0 .57-.1 1.12-.3 1.62l3.06 3.06C21.86 14.98 22 12 22 12s-3-7-10-7c-1.02 0-1.97.15-2.86.41l2.2 2.2C11.58 7.23 11.78 7 12 7Z"/></svg>
                    </button>
                </div>
                @error('password')
                    <p id="password-error" class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                @else
                    <p id="password-help" class="mt-1 text-xs text-slate-500 dark:text-slate-400">Biarkan kosong jika tidak ingin mengubah password.</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-slate-700 dark:text-slate-200">
                    Konfirmasi Password
                </label>
                <div class="relative mt-1">
                    <input
                        :type="showPass2 ? 'text' : 'password'"
                        id="password_confirmation" name="password_confirmation" autocomplete="new-password"
                        class="block w-full rounded-xl bg-white/70 dark:bg-slate-900/40 border border-slate-200/70 dark:border-slate-700/60 px-3 py-2 text-sm text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-transparent"
                    >
                    <button type="button" @click="showPass2=!showPass2" class="absolute inset-y-0 right-2 my-1 px-2 rounded-lg surface-soft ring-1 ring-slate-900/5 text-slate-600 dark:text-slate-300 hover:bg-white/60 dark:hover:bg-slate-800/60 focus:outline-none focus:ring-2 focus:ring-brand-400" :aria-pressed="showPass2.toString()">
                        <svg x-show="!showPass2" class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 5c-7 0-10 7-10 7s3 7 10 7 10-7 10-7-3-7-10-7Zm0 12a5 5 0 1 1 0-10 5 5 0 0 1 0 10Z"/></svg>
                        <svg x-show="showPass2" x-cloak class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M3 4.27 1.59 5.68l3.09 3.09C3.44 10.25 2 12 2 12s3 7 10 7c2.18 0 4.02-.63 5.58-1.56l3.74 3.74 1.41-1.41L3 4.27Zm8.06 8.06a2 2 0 0 1-2.82-2.82l2.82 2.82ZM12 7a5 5 0 0 1 5 5c0 .57-.1 1.12-.3 1.62l3.06 3.06C21.86 14.98 22 12 22 12s-3-7-10-7c-1.02 0-1.97.15-2.86.41l2.2 2.2C11.58 7.23 11.78 7 12 7Z"/></svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.users.index') }}"
               class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm text-slate-600 dark:text-slate-300 surface-soft ring-1 ring-slate-900/5 hover:bg-white/60 dark:hover:bg-slate-800/60 focus:outline-none focus:ring-2 focus:ring-brand-400">
                Batal
            </a>
            <button type="submit"
                class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-medium bg-brand-500 text-white hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M5 12h14v2H5zM5 7h14v2H5zM5 17h10v2H5z"/></svg>
                Update
            </button>
        </div>
    </form>
</div>
@endsection
