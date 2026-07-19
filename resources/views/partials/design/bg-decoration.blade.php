{{-- Lenbee Design: Reusable Background Decoration
  Variants: dots, grid, confetti, organic, geometric, minimal
  Usage: <x-design.bg-decoration variant="confetti" />
--}}
@props(['variant' => 'confetti'])

@if($variant === 'dots')
<div class="fixed inset-0 pointer-events-none z-0" style="background-image:radial-gradient(circle,#f0e8e0 1px,transparent 1px);background-size:24px 24px" aria-hidden="true"></div>
@elseif($variant === 'grid')
<div class="fixed inset-0 pointer-events-none z-0" style="background-image:linear-gradient(rgba(0,0,0,.025) 1px,transparent 1px),linear-gradient(90deg,rgba(0,0,0,.025) 1px,transparent 1px);background-size:32px 32px" aria-hidden="true"></div>
@elseif($variant === 'confetti')
<div class="fixed inset-0 pointer-events-none z-0 overflow-hidden" aria-hidden="true">
 <div class="absolute top-[5%] left-[3%] w-12 h-12 rounded-full opacity-[.06]" style="background:#FF6B6B"></div>
 <div class="absolute top-[12%] right-[8%] w-20 h-20 rounded-[30%_70%_50%_50%] opacity-[.05]" style="background:#4ECDC4"></div>
 <div class="absolute bottom-[15%] left-[6%] w-16 h-16 rounded-[60%_40%_55%_45%] opacity-[.06]" style="background:#FFE66D"></div>
 <div class="absolute bottom-[8%] right-[5%] w-14 h-14 rounded-full opacity-[.05]" style="background:#C3AED6"></div>
 <div class="absolute top-[40%] left-[2%] w-8 h-8 rounded-[40%_60%_50%_50%] opacity-[.04]" style="background:#A8E6CF"></div>
 <div class="absolute top-[55%] right-[4%] w-10 h-10 rounded-full opacity-[.04]" style="background:#FFB347"></div>
 <div class="absolute top-[25%] left-[85%] w-6 h-14 rounded-full opacity-[.03] rotate-[25deg]" style="background:#FF85A2"></div>
</div>
@elseif($variant === 'organic')
<div class="fixed inset-0 pointer-events-none z-0 overflow-hidden" aria-hidden="true">
 <div class="absolute -top-20 -left-20 w-[40vw] max-w-[400px] h-[40vw] max-h-[400px] rounded-full opacity-[.06]" style="background:#FF6B6B"></div>
 <div class="absolute top-[30%] -right-10 w-[35vw] max-w-[350px] h-[35vw] max-h-[350px] rounded-full opacity-[.05]" style="background:#4ECDC4"></div>
 <div class="absolute -bottom-20 left-[20%] w-[45vw] max-w-[450px] h-[45vw] max-h-[450px] rounded-full opacity-[.04]" style="background:#FFE66D"></div>
 <div class="absolute top-[0%] right-[30%] w-24 h-24 rounded-[60%_40%_50%_50%] opacity-[.05]" style="background:#C3AED6"></div>
 <div class="absolute bottom-[10%] right-[10%] w-20 h-20 rounded-[40%_60%_45%_55%] opacity-[.04]" style="background:#A8E6CF"></div>
</div>
@elseif($variant === 'geometric')
<div class="fixed inset-0 pointer-events-none z-0 overflow-hidden" aria-hidden="true">
 <div class="absolute top-[8%] left-[10%] w-14 h-14 border-2 border-[#FF6B6B] rounded-lg rotate-12 opacity-[.06]"></div>
 <div class="absolute top-[20%] right-[12%] w-16 h-16 border-2 border-[#4ECDC4] rounded-full opacity-[.05]"></div>
 <div class="absolute bottom-[18%] left-[8%] w-12 h-12 border-2 border-[#FFE66D] rotate-45 opacity-[.06]"></div>
 <div class="absolute bottom-[25%] right-[15%] w-20 h-20 border-2 border-[#C3AED6] rounded-2xl -rotate-12 opacity-[.05]"></div>
 <div class="absolute top-[50%] left-[5%] w-8 h-8 bg-[#FFB347] rounded rotate-[30deg] opacity-[.04]"></div>
 <div class="absolute top-[35%] right-[5%] w-10 h-10 bg-[#FF85A2] rounded-full opacity-[.04]"></div>
</div>
@elseif($variant === 'minimal')
<div class="fixed inset-0 pointer-events-none z-0" style="background:linear-gradient(180deg,rgba(255,107,107,.015),transparent 20%),linear-gradient(180deg,transparent 80%,rgba(78,205,196,.015))" aria-hidden="true"></div>
@endif
