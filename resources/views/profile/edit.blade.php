@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    {{-- Header Halaman --}}
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            {{ __('Profile') }}
        </h2>
        <p class="text-sm text-slate-500">
            Perbarui informasi profil, tanda tangan digital, dan kata sandi akun Anda.
        </p>
    </div>

    {{-- Area Konten --}}
    <div class="space-y-6">

        {{-- Form Update Informasi Profil --}}
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border border-slate-200">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        {{-- Foto Profil (BARU) --}}
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border border-slate-200">
        <div class="max-w-xl">
            @include('profile.partials.avatar')
        </div>
        </div>

        {{-- Tanda Tangan Digital --}}
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border border-slate-200">
            <div class="max-w-xl">
                @include('profile.partials.signature')
            </div>
        </div>

        {{-- Form Update Kata Sandi --}}
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border border-slate-200">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        {{-- Form Hapus Akun --}}
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border border-slate-200">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
@endsection
