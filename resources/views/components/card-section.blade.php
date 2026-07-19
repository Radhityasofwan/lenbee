@props(['title' => null, 'description' => null])

<div {{ $attributes->merge(['class' => 'space-y-1']) }}>
 @if($title)
 <div class="text-sm font-semibold text-slate-900">{{ $title }}</div>
 @endif
 @if($description)
 <div class="text-sm text-slate-600">{{ $description }}</div>
 @endif
 <div>{{ $slot }}</div>
</div>
