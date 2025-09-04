@php
  $initials = collect(explode(' ', (string)($displayName ?? 'U')))
      ->map(fn($p) => mb_substr($p, 0, 1))
      ->take(2)->implode('');
@endphp

<a href="{{ route('profile.edit') }}"
   class="inline-flex items-center gap-2 group"
   title="Lihat Profil">
  @if(!empty($avatarUrl))
    <img src="{{ $avatarUrl }}"
         alt="Avatar"
         class="h-8 w-8 rounded-full ring-1 ring-gray-200 object-cover" />
  @else
    <span class="h-8 w-8 rounded-full bg-gray-200 text-gray-600 text-xs flex items-center justify-center ring-1 ring-gray-200">
      {{ $initials }}
    </span>
  @endif
</a>
