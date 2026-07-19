{{-- Lenbee Creative: Playful Empty State
     Usage: <x-design.empty-state icon="📚" title="Belum ada materi" action="Buat Materi" url="..." />
--}}
@props(['icon' => '📭', 'title' => 'Belum ada data', 'subtitle' => null, 'action' => null, 'url' => '#', 'variant' => 'soft'])

@php
$variants = [
    'soft'   => 'card-soft',
    'dashed' => 'card-dashed',
    'paper'  => 'card-paper',
];
$cardClass = $variants[$variant] ?? 'card-soft';
@endphp

<div class="{{ $cardClass }} text-center py-12">
    <div class="text-5xl mb-4">{{ $icon }}</div>
    <h3 class="text-lg font-extrabold text-slate-700 mb-2">{{ $title }}</h3>
    @if($subtitle)<p class="text-sm text-slate-400 font-semibold mb-5 max-w-xs mx-auto">{{ $subtitle }}</p>@endif
    @if($action)
    <a href="{{ $url }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full text-sm font-bold text-white shadow-md hover:shadow-lg transition-all" style="background:linear-gradient(135deg,#FF6B6B,#FF85A2)">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
        {{ $action }}
    </a>
    @endif
</div>
