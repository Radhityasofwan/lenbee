{{-- LENBEE MODERN ICONS — Lucide-style, warm wood palette --}}
@props([
 'name'  => 'home',
 'class'  => 'w-6 h-6',
 'strokeWidth' => 1.8,
 'title'  => null,
 'color'  => null, // 'oak','walnut','cherry','maple','teak','elm','sky','mint','blue','emerald','violet','slate' (legacy: coral,sun,lavender,peach,pink,amber,orange)
])

@php
 // Color palette matching welcome page theme
 $palette = [
  'coral' => '#C4A882',
  'sky'  => '#8BAA8B',
  'mint'  => '#A8C4A8',
  'sun'  => '#D4B89A',
  'lavender' => '#BEA58A',
  'peach' => '#D4B89A',
  'pink'  => '#C4A882',
  'blue'  => '#88A8B8',
  'emerald' => '#8BAA8B',
  'violet' => '#B09EB0',
  'amber' => '#C4A882',
  'orange' => '#C49A72',
  'slate' => '#8B7355',
 ];
 $fillColor = $palette[$color] ?? 'currentColor';

 $icons = [
  // Navigation
  'dashboard' => ['M3 3h7v7H3V3z','M14 3h7v7h-7V3z','M14 14h7v7h-7v-7z','M3 14h7v7H3v-7z'],
  'tenant'  => ['M3 21h18','M3 7v1','M3 7h4m0 0h2m-2 0v1m6 3h4m-4 0v1m0-1h-4m0 0v-3m0 3v7m0-7h4m-4 7v2m4-2v2M7 7v14M11 7v14M15 7v14'],
  'users'  => ['M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2','M17 11a4 4 0 100-8 4 4 0 000 8','M22 21v-2a4 4 0 00-3-3.87'],
  'classroom' => ['M4 19.5A2.5 2.5 0 016.5 17H20','M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z','M8 7h6M8 11h8M8 15h5'],
  'report'  => ['M18 20V10','M12 20V4','M6 20v-6'],
  'audit'  => ['M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2','M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2','M9 14l2 2 4-4'],
  'teacher'  => ['M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2','M9 11a4 4 0 100-8 4 4 0 000 8','M23 21v-2a4 4 0 00-3-3.87','M16 3.13a4 4 0 010 7.75'],
  'student'  => ['M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z','M12 3L1 9l11 6 9-4.91V17h2V9L12 3z'],
  'parent'  => ['M17 20v-1a4 4 0 00-4-4H5a4 4 0 00-4 4v1','M9 12a4 4 0 100-8 4 4 0 000 8','M23 20v-1a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75'],
  'program'  => ['M4 19.5A2.5 2.5 0 016.5 17H20','M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z','M12 6v12M8 6v1'],
  'certificate' => ['M12 15l-3 2 .95-3.59L7 10.8l3.7-.25L12 7l1.3 3.55 3.7.25-2.95 2.61L15 17l-3-2z','M19 3H5a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2V5a2 2 0 00-2-2z'],
  'invoice'  => ['M4 19.5A2.5 2.5 0 016.5 17H20','M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z','M8 7h3','M8 11h6','M8 15h7'],
  'material' => ['M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z','M14 2v6h6','M16 13H8','M16 17H8','M10 9H8'],
  'assignment' => ['M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2','M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2','M9 12l2 2 4-4'],
  'schedule' => ['M8 2v4','M16 2v4','M3 10h18','M21 8.5V19a2 2 0 01-2 2H5a2 2 0 01-2-2V8.5a2 2 0 012-2h14a2 2 0 012 2z','M12 12v4l2 2'],
  'progress' => ['M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z'],
  'score'  => ['M22 12h-4l-3 9L9 3l-3 9H2'],
  'profile'  => ['M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2','M12 11a4 4 0 100-8 4 4 0 000 8'],
  'logout'  => ['M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4','M16 17l5-5-5-5','M21 12H9'],
  'search'  => ['M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'],
  'plus'  => ['M12 5v14M5 12h14'],

  // UI
  'chevron-down' => ['M6 9l6 6 6-6'],
  'chevron-right' => ['M9 6l6 6-6 6'],
  'chevron-left' => ['M15 6l-6 6 6 6'],
  'x'    => ['M18 6L6 18M6 6l12 12'],
  'check'   => ['M5 12l5 5L20 6'],
  'sun'   => ['M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41','M12 16a4 4 0 100-8 4 4 0 000 8z'],
  'moon'   => ['M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z'],
  'ellipsis'  => ['M12 13a1 1 0 100-2 1 1 0 000 2zM19 13a1 1 0 100-2 1 1 0 000 2zM5 13a1 1 0 100-2 1 1 0 000 2z'],

  // Welcome page icons
  'centralized' => ['M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10'],
  'gamification' => ['M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
  'certificate' => ['M12 15l-3 2 .95-3.59L7 10.8l3.7-.25L12 7l1.3 3.55 3.7.25-2.95 2.61L15 17l-3-2z','M19 3H5a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2V5a2 2 0 00-2-2z'],
  'assignment' => ['M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2','M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2','M9 12l2 2 4-4'],
  'billing'  => ['M12 2v20M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6'],
  'rocket'  => ['M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 00-2.91-.09z','M12 15l-3-3a22 22 0 012.98-8.19c1.4-2.5 3.34-3.8 5.28-3.8 1.93 0 3.88 1.3 5.28 3.8A22 22 0 0125.5 12l-3 3M12 15l-3 3 3 3 3-3-3-3z'],

  // Extra icons for sidebar
  'finance'  => ['M12 2v20M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6'],  // dollar sign
  'settings' => ['M12 15a3 3 0 100-6 3 3 0 000 6z','M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z'],  // gear
  'mission'  => ['M12 15l-3 2 .95-3.59L7 10.8l3.7-.25L12 7l1.3 3.55 3.7.25-2.95 2.61L15 17l-3-2z','M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z'],  // shield-star
  'edit'     => ['M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7','M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z'],  // pencil
 ];

 $paths = $icons[$name] ?? $icons['dashboard'];
@endphp

<svg xmlns="http://www.w3.org/2000/svg"
  fill="none"
  viewBox="0 0 24 24"
  stroke="{{ $color ? $fillColor : 'currentColor' }}"
  stroke-width="{{ $strokeWidth }}"
  stroke-linecap="round"
  stroke-linejoin="round"
  class="{{ $class }}"
  aria-hidden="true"
  @if($color) style="color:{{ $fillColor }}" @endif
>
 @if($title)<title>{{ $title }}</title>@endif
 @foreach($paths as $d)
  <path d="{{ $d }}"/>
 @endforeach
</svg>
