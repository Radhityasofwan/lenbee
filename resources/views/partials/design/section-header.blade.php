{{-- Lenbee Design: Section Header
  Usage: <x-design.section-header title="..." subtitle="..." badge="..." />
--}}
@props(['title' => '', 'subtitle' => null, 'badge' => null, 'badgeColor' => 'coral'])

<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-5">
 <div>
  @if($badge)
  <span class="badge-pill badge-{{ $badgeColor }} mb-2">{{ $badge }}</span>
  @endif
  <h2 class="text-xl sm:text-2xl font-extrabold text-slate-800 tracking-tight">{{ $title }}</h2>
  @if($subtitle)
  <p class="text-sm text-slate-500 font-semibold mt-1">{{ $subtitle }}</p>
  @endif
 </div>
 @if(isset($actions))
 <div class="flex items-center gap-2 mt-2 sm:mt-0">{{ $actions }}</div>
 @endif
</div>
