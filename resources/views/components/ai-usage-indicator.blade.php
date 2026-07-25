{{-- AI Usage Indicator — shows remaining daily quota + rate limit --}}
@props(['role' => 'teacher'])

@php
$userId = Auth::id();
$isStudent = $role === 'student';

// Baca limit dari tenant settings (sinkron dgn middleware ThrottleAiUsage)
$tenant = Auth::user()?->tenant;
$limits = $tenant?->settings['ai_feature_limits'] ?? [];
$feature = $attributes['feature'] ?? 'question_gen';
$featureCfg = $limits[$feature] ?? [];
$defaultDaily = $isStudent ? 30 : 50;
$maxPerDay = (int)($featureCfg[$isStudent ? 'student_daily' : 'teacher_daily'] ?? $defaultDaily);
$maxPerMin = (int)($featureCfg['per_minute'] ?? ($isStudent ? 5 : 10));

// Baca usage dari Cache (sinkron dgn middleware)
$todayUsed = (int) \Illuminate\Support\Facades\Cache::get('ai_usage:' . date('Y-m-d') . ':user:' . $userId, 0);
$remaining = max(0, $maxPerDay - $todayUsed);
$pct = $maxPerDay > 0 ? round(($todayUsed / $maxPerDay) * 100) : 0;
$usageColor = $pct > 80 ? 'bg-[#C49A72]' : ($pct > 50 ? 'bg-[#C49A72]' : 'bg-[#D4C4B0]');
@endphp

<div class="flex items-center gap-3 text-xs" title="AI Usage: {{ $todayUsed }}/{{ $maxPerDay }} hari ini, max {{ $maxPerMin }}/menit">
 {{-- Usage bar --}}
 <div class="flex items-center gap-1.5">
  <span class="text-slate-400 font-bold">AI</span>
  <div class="w-16 h-2 rounded-full bg-slate-200 overflow-hidden">
   <div class="h-full rounded-full transition-all duration-500 {{ $usageColor }}" style="width:{{ $pct }}%"></div>
  </div>
  <span class="font-bold {{ $pct > 80 ? 'text-[#C49A72]' : 'text-slate-500' }}">
   {{ $remaining }}
  </span>
 </div>
 {{-- Rate info --}}
 <span class="text-slate-300">|</span>
 <span class="text-slate-400">{{ $maxPerMin }}/min</span>
</div>
