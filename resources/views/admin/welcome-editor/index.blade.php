@extends('layouts.app')

@section('title', 'Editor Halaman Welcome')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800">🎨 Editor Halaman Welcome</h1>
            <p class="text-sm text-slate-500 font-semibold mt-1">Kelola setiap section di halaman utama Lenbee.</p>
        </div>
        <div class="flex gap-2 items-center">
            {{-- Seed = POST, bukan GET — gunakan form bukan <a> --}}
            <form method="POST" action="{{ route('admin.welcome.seed') }}" onsubmit="return confirm('Reset semua section ke data default? Konten yang sudah ada akan dipertahankan.')">
                @csrf
                <button type="submit" class="student-btn student-btn-outline text-sm">🔄 Reset Default</button>
            </form>
            <a href="{{ url('/') }}" target="_blank" class="student-btn student-btn-primary text-sm">👁️ Preview</a>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-[#EDE6DC] border-2 border-[#D4C4B0] text-[#6B8A6B] rounded-2xl px-5 py-3 font-semibold text-sm">{{ session('success') }}</div>
    @endif

    @if($sections->isEmpty())
    <div class="student-card text-center py-10">
        <p class="text-4xl mb-3">📭</p>
        <p class="font-extrabold text-slate-700 mb-1">Belum ada section welcome</p>
        <p class="text-sm text-slate-500 mb-4">Klik <strong>Reset Default</strong> di atas untuk mengisi 8 section awal (hero, fitur, harga, dll.).</p>
        <form method="POST" action="{{ route('admin.welcome.seed') }}">
            @csrf
            <button type="submit" class="student-btn student-btn-primary">🚀 Inisialisasi Sections Sekarang</button>
        </form>
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($sections as $section)
        <div class="student-card {{ $section->is_active ? '' : 'opacity-50' }}">
            <div class="flex items-start justify-between mb-3">
                <div class="flex items-center gap-2">
                    <span class="text-xl">
                        @switch($section->section_key)
                            @case('hero') 🦸 @break
                            @case('features') ✨ @break
                            @case('pricing') 💎 @break
                            @case('screenshots') 📸 @break
                            @case('video') 🎬 @break
                            @case('testimonials') 💬 @break
                            @case('stats') 📊 @break
                            @default 📝
                        @endswitch
                    </span>
                    <h3 class="font-extrabold text-slate-800 capitalize">{{ str_replace('_', ' ', $section->section_key) }}</h3>
                </div>
                <form method="POST" action="{{ route('admin.welcome.toggle', $section) }}" class="shrink-0">
                    @csrf
                    <button type="submit" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors {{ $section->is_active ? 'bg-[#D4C4B0]' : 'bg-slate-300' }}">
                        <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform {{ $section->is_active ? 'translate-x-6' : 'translate-x-1' }}"></span>
                    </button>
                </form>
            </div>

            <p class="text-sm text-slate-600 font-semibold mb-1 truncate">{{ $section->title ?? '(no title)' }}</p>
            <p class="text-xs text-slate-400 mb-4 truncate">{{ $section->subtitle ?? '(no subtitle)' }}</p>

            <div class="flex gap-2">
                <a href="{{ route('admin.welcome.edit', $section) }}" class="flex-1 text-center px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-sm font-bold hover:bg-slate-200 transition-colors">
                    ✏️ Edit
                </a>
            </div>

            @php $content = $section->content; @endphp
            @if(!empty($content))
            <div class="mt-3 pt-3 border-t border-slate-100">
                <p class="text-[10px] text-slate-400 uppercase font-bold tracking-wider mb-1">Content Preview</p>
                @if($section->section_key === 'testimonials' && isset($content[0]))
                    <p class="text-xs text-slate-500">💬 {{ count($content) }} testimonials</p>
                @elseif($section->section_key === 'stats' && isset($content[0]))
                    <p class="text-xs text-slate-500">📊 {{ count($content) }} stat items</p>
                @elseif($section->section_key === 'video')
                    <p class="text-xs text-slate-500">🎬 YT: {{ $content['youtube_id'] ?? 'N/A' }}</p>
                @else
                    <p class="text-xs text-slate-400">{{ count($content) }} fields</p>
                @endif
            </div>
            @endif
        </div>
        @endforeach
    </div>

    <div class="student-card text-center py-8">
        <p class="text-slate-500 font-semibold text-sm">💡 Setiap perubahan langsung terlihat di <a href="{{ url('/') }}" target="_blank" class="text-coral-500 font-bold underline">halaman welcome</a>.</p>
    </div>
</div>
@endsection
