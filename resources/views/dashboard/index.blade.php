@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Welcome Section -->
    <div class="mb-8">
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl p-8 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold mb-2">
                        Selamat datang, {{ auth()->user()->name }}!
                    </h1>
                    <p class="text-indigo-100 text-lg">
                        @if(auth()->user()->isSystemAdmin())
                            Kelola seluruh sistem LMS-Mini
                        @elseif(auth()->user()->isOwner())
                            Kelola institusi {{ auth()->user()->tenant->name }}
                        @elseif(auth()->user()->isTeacher())
                            Kelola program dan siswa Anda
                        @else
                            Selamat belajar di platform LMS-Mini
                        @endif
                    </p>
                </div>
                <div class="hidden md:block">
                    <div class="w-24 h-24 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                        <svg class="w-12 h-12 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(auth()->user()->isSystemAdmin())
        @include('dashboard.partials.system-admin')
    @elseif(auth()->user()->isOwner())
        @include('dashboard.partials.owner')
    @elseif(auth()->user()->isTeacher())
        @include('dashboard.partials.teacher')
    @else
        @include('dashboard.partials.student')
    @endif
</div>
@endsection

