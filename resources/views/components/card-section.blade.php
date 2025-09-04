@props(['title' => null, 'description' => null])

<div {{ $attributes->merge(['class' => 'space-y-1']) }}>
  @if($title)
    <div class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $title }}</div>
  @endif
  @if($description)
    <div class="text-sm text-gray-600 dark:text-gray-400">{{ $description }}</div>
  @endif
  <div>{{ $slot }}</div>
</div>
