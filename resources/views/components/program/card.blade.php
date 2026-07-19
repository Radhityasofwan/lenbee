@props([
 'id'  => null,
 'title'  => 'Program Tanpa Judul',
 'desc'  => null,
 'thumbnail' => null,
 'route'  => null,
 'meta'  => [],
 'is_locked' => false,
 'level' => null,
])

@php
 $href = !$is_locked ? ($route ?? ($id ? route('student.programs.show', $id) : null)) : null;
 $levelColors = ['basic' => ['bg'=>'#FFF5F5','icon'=>'⭐','label'=>'Pemula','dot'=>'#FF6B6B'],
                 'intermediate' => ['bg'=>'#F5FDFC','icon'=>'🌟','label'=>'Menengah','dot'=>'#4ECDC4'],
                 'advance' => ['bg'=>'#F5F0FF','icon'=>'💎','label'=>'Mahir','dot'=>'#A78BFA']];
 $lc = $levelColors[strtolower($level ?? '')] ?? null;
@endphp

<article class="group relative h-full overflow-hidden rounded-2xl p-4 sm:p-5 transition
 {{ $is_locked ? 'opacity-70 grayscale-[30%]' : 'bg-white border-2 border-[#f0ece6] shadow-sm hover:shadow-md hover:-translate-y-0.5' }}"
 style="{{ $is_locked ? 'background:#f9fafb;border:2px dashed #e5e7eb' : '' }}">

 {{-- Lock overlay --}}
 @if($is_locked)
 <div class="absolute top-3 right-3 z-10">
  <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500">
   🔒 Terkunci
  </span>
 </div>
 @endif

 {{-- Thumbnail --}}
 @if ($thumbnail)
  <div class="mb-4 overflow-hidden rounded-2xl aspect-[16/9] bg-slate-100">
   <img src="{{ $thumbnail }}" alt="" class="h-full w-full object-cover transition duration-300 {{ !$is_locked ? 'group-hover:scale-[1.02]' : '' }}">
  </div>
 @else
  <div class="mb-4 overflow-hidden rounded-2xl aspect-[16/9] grid place-items-center" style="background:{{ $lc ? $lc['bg'] : '#f0f4ff' }}">
   <span class="text-4xl">{{ $lc ? $lc['icon'] : '📚' }}</span>
  </div>
 @endif

 {{-- Level badge --}}
 @if($lc)
 <div class="mb-2">
  <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold" style="background:{{ $lc['bg'] }};color:{{ $lc['dot'] }}">
   {{ $lc['icon'] }} {{ $lc['label'] }}
  </span>
 </div>
 @endif

 <h3 class="font-semibold text-slate-800 line-clamp-2">
  @if ($href)
   <a href="{{ $href }}" class="outline-none focus-visible:ring-2 focus-visible:ring-brand-400 rounded">{{ $title }}</a>
  @else
   {{ $title }}
  @endif
 </h3>

 @if ($desc)
  <p class="mt-2 text-sm text-slate-600 line-clamp-3">{{ $desc }}</p>
 @endif

 {{-- Meta --}}
 @if (!empty($meta))
  <div class="mt-3 flex flex-wrap gap-2">
   @foreach ($meta as $label => $value)
    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs bg-white border-2 border-[#f0ece6]">
     <span class="text-slate-500">{{ ucfirst($label) }}:</span>
     <span class="ml-1 font-semibold text-slate-700">{{ $value }}</span>
    </span>
   @endforeach
  </div>
 @endif

 {{-- CTA --}}
 <div class="mt-4">
  @if($is_locked)
   <div class="inline-flex items-center justify-center w-full px-3 py-2 rounded-lg bg-slate-100 text-slate-400 text-sm font-semibold cursor-not-allowed">
    🔒 Selesaikan Level Sebelumnya
   </div>
  @elseif($href)
   <a href="{{ $href }}"
    class="inline-flex items-center justify-center w-full px-3 py-2 rounded-lg text-white text-sm font-semibold shadow-sm hover:brightness-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition"
    style="background:linear-gradient(135deg,#60A5FA,#818CF8)">
    Lihat Detail
   </a>
  @endif
 </div>
</article>
