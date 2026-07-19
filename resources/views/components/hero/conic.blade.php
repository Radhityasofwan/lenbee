{{-- Lenbee Design: Hero banner (replaces conic legacy) --}}
@props([
 'title' => 'Judul Hero',
 'subtitle' => 'Subtitle',
 'variant' => 'default',
 'density' => 'normal',
 'position' => 'top-left',
 'size'  => 'xl',
 'surface' => false,
 'ring'  => false,
 'layout' => 'split',
])

@php
$layoutClasses = [
 'split' => 'grid gap-6 md:grid-cols-2 items-center',
 'center' => 'flex flex-col items-center text-center max-w-3xl mx-auto',
];
$layoutClass = $layoutClasses[$layout] ?? $layoutClasses['split'];
$titleText = is_string($title) ? $title : 'hero';
$titleId = 'hero-title-'.\Illuminate\Support\Str::slug($titleText);
@endphp

<div role="region" aria-labelledby="{{ $titleId }}"
  {{ $attributes->merge(['class' => 'card-gamify !p-0 overflow-hidden']) }}>
 <div class="relative p-6 sm:p-8" style="background:linear-gradient(135deg,#F5FDFC,#FFFEF5,#FFF5F5)">
  <div class="{{ $layoutClass }}">
   <div>
    <h1 id="{{ $titleId }}" class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-slate-800">
     {{ $title }}
    </h1>
    <p class="mt-2 text-sm sm:text-base text-slate-500 font-semibold max-w-prose">
     {{ $subtitle }}
    </p>
    @isset($actions)
     <div class="mt-4 flex flex-wrap gap-2 @if($layout === 'center') justify-center @endif">
      {{ $actions }}
     </div>
    @endisset
   </div>
   @if(trim($slot) !== '')
   <div>
    {{ $slot }}
   </div>
   @endif
  </div>
 </div>
</div>
