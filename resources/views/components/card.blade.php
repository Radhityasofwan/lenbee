{{-- Lenbee Design System: Card Component
  Variants: soft (default), dashed, doodle, stitched, gamify, paper, sticky, pill, bento
  Usage: <x-card variant="dashed" title="..." icon="..."> content </x-card>
--}}
@props([
 'variant' => 'soft', // soft|dashed|doodle|stitched|gamify|paper|sticky|pill|bento
 'title'  => null,
 'subtitle' => null,
 'icon'  => null,
 'iconColor' => 'coral',
 'padding' => 'p-5 sm:p-6',
 'class'  => '',
 'clickable' => false,
 'href'  => null,
])

@php
$base = 'bg-white relative overflow-hidden transition-all duration-250';
$hover = 'hover:-translate-y-1 hover:shadow-lg';

$variants = [
 'soft' => 'rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] ' . $hover . ' hover:border-[#e0d8d0]',
 'dashed' => 'rounded-3xl border-[2.5px] border-dashed border-[#e0d8d0] shadow-[0_3px_16px_rgba(0,0,0,.02)] ' . $hover,
 'doodle' => 'border-2 border-[#e8d8f0] shadow-[0_3px_16px_rgba(0,0,0,.02)] ' . $hover . ' hover:rotate-[-0.3deg]',
 'stitched'=> 'rounded-3xl border-[3px] border-dashed border-[#d8c8f0] shadow-[0_3px_16px_rgba(0,0,0,.02)] outline outline-2 outline-[#f0e8f8] outline-offset-[-8px] ' . $hover,
 'gamify' => 'rounded-3xl border-2 border-[#f8e8d0] shadow-[0_4px_24px_rgba(255,179,71,.1),0_2px_8px_rgba(0,0,0,.03)] ' . $hover,
 'paper' => 'rounded-2xl border-[1.5px] border-[#e8e0d8] shadow-[0_2px_8px_rgba(0,0,0,.02)]',
 'sticky' => 'rounded-sm border border-[#f0e0a0] shadow-[2px_3px_8px_rgba(0,0,0,.05)] bg-yellow-50 -rotate-[0.3deg] hover:rotate-0 ' . $hover,
 'pill' => 'rounded-[40px] border-2 border-[#f0ece6] shadow-[0_4px_20px_rgba(0,0,0,.04)] ' . $hover,
 'bento' => 'rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] ' . $hover . ' hover:border-[#e0d8d0]',
];

// Doodle uses irregular border-radius
$doodleStyle = $variant === 'doodle' ? 'border-radius:55%_45%_60%_40%_/_50%_55%_45%_50%' : '';
$doodleHover = $variant === 'doodle' ? 'hover:border-radius:40%_60%_45%_55%_/_55%_45%_60%_40%' : '';

// Bento top gradient bar on hover
$bentoBar = in_array($variant, ['bento','soft']) ?
 '<div class="absolute top-0 left-0 right-0 h-[3px] opacity-0 group-hover:opacity-100 transition-opacity duration-250" style="background:linear-gradient(90deg,#FF6B6B,#FFE66D,#4ECDC4,#C3AED6)"></div>' : '';

// Gamify inner glow
$gamifyGlow = $variant === 'gamify' ?
 '<div class="absolute inset-0 pointer-events-none" style="background:radial-gradient(circle at 30% 70%,rgba(255,230,109,.1),transparent 50%),radial-gradient(circle at 70% 30%,rgba(255,107,107,.05),transparent 50%)"></div>' : '';

$isLink = $clickable || $href;
$tag = $isLink ? 'a' : 'div';
@endphp

<{{ $tag }}
 @if($isLink && $href) href="{{ $href }}" @endif
 {{ $attributes->merge(['class' => "$base {$variants[$variant]} $padding group $class"]) }}
 @if($doodleStyle) style="{{ $doodleStyle }}" @endif
>
 {!! $bentoBar !!}
 {!! $gamifyGlow !!}

 @if($title || $icon)
 <div class="flex items-start justify-between mb-4 relative z-10">
  <div class="flex items-center gap-3 min-w-0">
   @if($icon)
   <div class="w-10 h-10 rounded-2xl grid place-items-center shrink-0" style="background:var(--{{ $iconColor }}-bg, #FFE0E0)">
    <x-icon name="{{ $icon }}" class="w-5 h-5" color="{{ $iconColor }}"/>
   </div>
   @endif
   <div class="min-w-0">
    @if($title)<h3 class="text-base font-extrabold text-slate-800 truncate">{{ $title }}</h3>@endif
    @if($subtitle)<p class="text-xs text-slate-400 font-semibold mt-0.5">{{ $subtitle }}</p>@endif
   </div>
  </div>
  @if(isset($actions))
  <div class="ml-3 shrink-0">{{ $actions }}</div>
  @endif
 </div>
 @endif

 <div class="relative z-10">
  {{ $slot }}
 </div>

 @if(isset($footer))
 <div class="mt-4 pt-4 border-t-2 border-slate-50 relative z-10">
  {{ $footer }}
 </div>
 @endif
</{{ $tag }}>
