{{-- Student Background — Warm wood tones, elegant and minimal
     Desktop: 3 soft glows + 4 subtle icons. Mobile: hidden entirely. --}}
<div class="fixed inset-0 pointer-events-none z-0 overflow-hidden" aria-hidden="true">

  {{-- Desktop only: Soft ambient glows --}}
  <div class="hidden lg:block absolute -top-40 -right-32 w-[40vw] max-w-[520px] h-[40vw] max-h-[520px] rounded-full opacity-[.06]" style="background:radial-gradient(circle,#C4A882,transparent 70%);filter:blur(80px)"></div>
  <div class="hidden lg:block absolute top-[45%] -left-24 w-[36vw] max-w-[440px] h-[36vw] max-h-[440px] rounded-full opacity-[.05]" style="background:radial-gradient(circle,#D4B89A,transparent 70%);filter:blur(70px)"></div>
  <div class="hidden lg:block absolute -bottom-36 right-[15%] w-[38vw] max-w-[480px] h-[38vw] max-h-[480px] rounded-full opacity-[.05]" style="background:radial-gradient(circle,#BEA58A,transparent 70%);filter:blur(75px)"></div>

  {{-- Desktop only: 4 subtle education icons, large but very transparent --}}
  <svg width="0" height="0" style="position:absolute"><defs>
    <g id="eb-book"><path d="M4 6h16v12H4zM4 6h7v12" fill="none" stroke-linecap="round" stroke-linejoin="round"/></g>
    <g id="eb-star"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" fill="none" stroke-linecap="round" stroke-linejoin="round"/></g>
    <g id="eb-grad"><path d="M22 10l-10-5L2 10l10 5 6-3v4M6 12v5c0 2 2.67 3.33 6 4 3.33-.67 6-2 6-4v-5" fill="none" stroke-linecap="round" stroke-linejoin="round"/></g>
    <g id="eb-bulb"><path d="M9.66 17h4.68M12 2a7 7 0 00-5.5 11.11c.97 1.46 1.5 2.34 1.5 3.89v1h8v-1c0-1.55.53-2.43 1.5-3.89A7 7 0 0012 2z" fill="none" stroke-linecap="round" stroke-linejoin="round"/></g>
  </defs></svg>

  <svg class="hidden lg:block absolute top-[15%] right-[12%]" width="72" height="72" viewBox="0 0 24 24" fill="none" stroke="#C4A882" stroke-width=".8" opacity=".12"><use href="#eb-book"/></svg>
  <svg class="hidden lg:block absolute top-[55%] left-[8%]" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="#D4B89A" stroke-width=".8" opacity=".10"><use href="#eb-grad"/></svg>
  <svg class="hidden lg:block absolute top-[30%] left-[60%]" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#BEA58A" stroke-width=".8" opacity=".11"><use href="#eb-star"/></svg>
  <svg class="hidden lg:block absolute top-[70%] right-[18%]" width="68" height="68" viewBox="0 0 24 24" fill="none" stroke="#C49A72" stroke-width=".8" opacity=".10"><use href="#eb-bulb"/></svg>

  {{-- 3 subtle accent dots — desktop only, very light --}}
  <div class="hidden lg:block absolute top-[22%] left-[45%] w-3 h-3 rounded-full opacity-[.15]" style="background:#D4B89A"></div>
  <div class="hidden lg:block absolute bottom-[22%] right-[28%] w-2.5 h-2.5 rounded-full opacity-[.14]" style="background:#C4A882"></div>
  <div class="hidden lg:block absolute top-[48%] left-[32%] w-3 h-3 rounded-sm rotate-45 opacity-[.12]" style="background:#D4B89A"></div>

  {{-- Mobile: nothing — clean canvas for content --}}
</div>
