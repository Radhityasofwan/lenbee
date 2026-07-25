@props(['status'])

@if ($status)
 <div {{ $attributes->merge(['class' => 'font-semibold text-sm text-[#6B8A6B]']) }}>
  {{ $status }}
 </div>
@endif
