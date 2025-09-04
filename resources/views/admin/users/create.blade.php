{{-- resources/views/admin/users/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')
<div class="space-y-6 max-w-3xl mx-auto">

    {{-- Header kecil + aksen conic --}}
    <x-section.conic variant="cool" density="soft" position="top-left" class="p-5 sm:p-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">
                    Tambah Pengguna
                </h1>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                    Lengkapi informasi pengguna baru. Kolom bertanda <span class="font-medium">wajib</span>.
                </p>
            </div>
            <a href="{{ route('admin.users.index') }}"
               class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-sm surface-soft ring-1 ring-slate-900/5 hover:bg-white/60 dark:hover:bg-slate-800/60 focus:outline-none focus:ring-2 focus:ring-brand-400">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M10 19 3 12l7-7 1.41 1.41L6.83 11H21v2H6.83l4.58 4.59L10 19z"/></svg>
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

    {{-- FORM --}}
    <form
        action="{{ route('admin.users.store') }}"
        method="POST"
        class="glass surface-soft ring-1 ring-slate-900/5 rounded-2xl p-5 sm:p-6 shadow-sm space-y-5"
        x-data="{
            role: '{{ old('role', $roles[0] ?? 'student') }}',
            get isSysAdmin(){ return this.role === 'system_admin' }
        }"
        novalidate
    >
        @csrf

        {{-- Nama --}}
        <div>
            <label for="name" class="block text-sm font-medium text-slate-700 dark:text-slate-200">
                Nama <span class="text-rose-500">*</span>
            </label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required
                class="mt-1 block w-full rounded-xl bg-white/70 dark:bg-slate-900/40 border border-slate-200/70 dark:border-slate-700/60 px-3 py-2 text-sm text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-transparent"
                aria-required="true" aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                aria-describedby="{{ $errors->has('name') ? 'name-error' : '' }}">
            @error('name') <p id="name-error" class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-200">
                Email <span class="text-rose-500">*</span>
            </label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                class="mt-1 block w-full rounded-xl bg-white/70 dark:bg-slate-900/40 border border-slate-200/70 dark:border-slate-700/60 px-3 py-2 text-sm text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-transparent"
                aria-required="true" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                aria-describedby="{{ $errors->has('email') ? 'email-error' : '' }}">
            @error('email') <p id="email-error" class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
        </div>

        {{-- Password & Konfirmasi --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4" x-data="{show1:false, show2:false}">
            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 dark:text-slate-200">
                    Password <span class="text-rose-500">*</span>
                </label>
                <div class="relative mt-1">
                    <input :type="show1 ? 'text' : 'password'" id="password" name="password" required
                        class="block w-full rounded-xl bg-white/70 dark:bg-slate-900/40 border border-slate-200/70 dark:border-slate-700/60 px-3 py-2 text-sm text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-transparent"
                        autocomplete="new-password">
                    <button type="button" @click="show1=!show1"
                        class="absolute inset-y-0 right-2 my-1 px-2 rounded-lg surface-soft ring-1 ring-slate-900/5 text-slate-600 dark:text-slate-300 hover:bg-white/60 dark:hover:bg-slate-800/60 focus:outline-none focus:ring-2 focus:ring-brand-400"
                        :aria-pressed="show1.toString()">
                        <svg x-show="!show1" class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 5C5 5 2 12 2 12s3 7 10 7 10-7 10-7-3-7-10-7Zm0 12a5 5 0 1 1 0-10 5 5 0 0 1 0 10Z"/></svg>
                        <svg x-show="show1" x-cloak class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M3 4.27 1.59 5.68l3.09 3.09C3.44 10.25 2 12 2 12s3 7 10 7c2.18 0 4.02-.63 5.58-1.56l3.74 3.74 1.41-1.41L3 4.27Z"/></svg>
                    </button>
                </div>
                @error('password') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-slate-700 dark:text-slate-200">
                    Konfirmasi Password <span class="text-rose-500">*</span>
                </label>
                <div class="relative mt-1">
                    <input :type="show2 ? 'text' : 'password'" id="password_confirmation" name="password_confirmation" required
                        class="block w-full rounded-xl bg-white/70 dark:bg-slate-900/40 border border-slate-200/70 dark:border-slate-700/60 px-3 py-2 text-sm text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-transparent"
                        autocomplete="new-password">
                    <button type="button" @click="show2=!show2"
                        class="absolute inset-y-0 right-2 my-1 px-2 rounded-lg surface-soft ring-1 ring-slate-900/5 text-slate-600 dark:text-slate-300 hover:bg-white/60 dark:hover:bg-slate-800/60 focus:outline-none focus:ring-2 focus:ring-brand-400"
                        :aria-pressed="show2.toString()">
                        <svg x-show="!show2" class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 5C5 5 2 12 2 12s3 7 10 7 10-7 10-7-3-7-10-7Z"/></svg>
                        <svg x-show="show2" x-cloak class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="m3 4.27-1.4 1.41 19.1 19.1 1.4-1.41"/></svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Role & Tenant --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="role" class="block text-sm font-medium text-slate-700 dark:text-slate-200">
                    Role <span class="text-rose-500">*</span>
                </label>
                <select id="role" name="role" x-model="role" required
                    class="mt-1 block w-full rounded-xl bg-white/70 dark:bg-slate-900/40 border border-slate-200/70 dark:border-slate-700/60 px-3 py-2 text-sm text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-transparent">
                    @foreach($roles as $r)
                        <option value="{{ $r }}" @selected(old('role') === $r)>{{ \App\Enums\Role::from($r)->label() }}</option>
                    @endforeach
                </select>
                @error('role') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="tenant_id" class="block text-sm font-medium text-slate-700 dark:text-slate-200">
                    Tenant
                </label>
                <select id="tenant_id" name="tenant_id"
                    :disabled="isSysAdmin" :class="isSysAdmin ? 'opacity-60 cursor-not-allowed' : ''"
                    class="mt-1 block w-full rounded-xl bg-white/70 dark:bg-slate-900/40 border border-slate-200/70 dark:border-slate-700/60 px-3 py-2 text-sm text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-transparent">
                    <option value="">— Tidak ada (khusus System Admin) —</option>
                    @foreach($tenants as $t)
                        <option value="{{ $t->id }}" @selected(old('tenant_id') == $t->id)>{{ $t->name }}</option>
                    @endforeach
                </select>
                @error('tenant_id') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Status & Verified --}}
        <div class="flex flex-wrap items-center gap-6">
            <input type="hidden" name="is_active" value="0">
            <label class="inline-flex items-center gap-2 text-sm text-slate-700 dark:text-slate-200">
                <input type="checkbox" name="is_active" value="1"
                       class="rounded border-slate-300 text-brand-600 focus:ring-brand-400"
                       {{ old('is_active', 1) ? 'checked' : '' }}>
                Aktif
            </label>

            <input type="hidden" name="verified" value="0">
            <label class="inline-flex items-center gap-2 text-sm text-slate-700 dark:text-slate-200">
                <input type="checkbox" name="verified" value="1"
                       class="rounded border-slate-300 text-brand-600 focus:ring-brand-400"
                       {{ old('verified') ? 'checked' : '' }}>
                Tandai email terverifikasi
            </label>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.users.index') }}"
               class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm text-slate-600 dark:text-slate-300 surface-soft ring-1 ring-slate-900/5 hover:bg-white/60 dark:hover:bg-slate-800/60 focus:outline-none focus:ring-2 focus:ring-brand-400">
                Batal
            </a>
            <button type="submit"
                class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-medium bg-brand-500 text-white hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M5 12h14v2H5zM5 7h14v2H5zM5 17h10v2H5z"/></svg>
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
