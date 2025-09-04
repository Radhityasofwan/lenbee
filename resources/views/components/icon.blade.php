{{-- resources/views/components/icon.blade.php --}}
@props([
    'name'        => 'home',
    'class'       => 'w-5 h-5',
    'strokeWidth' => 1.6,
    'title'       => null,
])

@php
    /**
     * Minimal Heroicons-outline–style path set we actually use across the app.
     * If a name is missing, the component falls back to 'home'.
     *
     * You can add more easily: 'new-name' => ['PATH1','PATH2', ...]
     */
    $icons = [

        // ===== Generic / layout =====
        'home'        => ['M3 12l9-9 9 9M5 10v11h6v-7h2v7h6V10'],
        'users'       => ['M15 19v-1a4 4 0 00-4-4H8a4 4 0 00-4 4v1','M16 7a4 4 0 11-8 0 4 4 0 018 0','M20 8v6m3-3h-6'],
        'user'        => ['M12 14a7 7 0 100-14 7 7 0 000 14','M4 22a8 8 0 1116 0'],
        'squares-2x2' => ['M3 3h8v8H3zM13 3h8v8h-8zM3 13h8v8H3zM13 13h8v8h-8z'],
        'document-text' => ['M6 2.5h7L18.5 7v14A1.5 1.5 0 0117 22.5H6A1.5 1.5 0 014.5 21V4A1.5 1.5 0 016 2.5z','M13 2.5V7h4.5'],
        'calendar-days' => ['M7 2.5v2M17 2.5v2M3.5 8h17M5 21.5h14a1.5 1.5 0 001.5-1.5V8H3.5v12a1.5 1.5 0 001.5 1.5z'],

        // ===== Actions we use in Builder =====
        'clipboard-check' => ['M9 12l2 2 4-4','M9 4h6a2 2 0 012 2v12a2 2 0 01-2 2H9a2 2 0 01-2-2V6a2 2 0 012-2z','M9 4a2 2 0 002-2h2a2 2 0 002 2'],
        'arrow-down-tray' => ['M12 3v12','M7 10l5 5 5-5','M4 21h16'],
        'arrow-right-on-rectangle' => ['M15 12H4','M12 15l3-3-3-3','M20 5v14a2 2 0 01-2 2H8'],
        'key' => ['M15 7a4 4 0 11-8 0 4 4 0 018 0z','M15 7h6v4h-2v2h-2v2h-2'],
        'check' => ['M5 13l4 4L19 7'],
        'x'     => ['M6 18L18 6M6 6l12 12'],

        // ===== Menu/fileish (export variants use same glyph for consistency) =====
        'document'      => ['M6 2.5h7L18.5 7v14A1.5 1.5 0 0117 22.5H6A1.5 1.5 0 014.5 21V4A1.5 1.5 0 016 2.5z','M13 2.5V7h4.5'],
        'download'      => ['M12 3v12','M7 10l5 5 5-5','M4 21h16'],
        'upload'        => ['M12 21V9','M7 12l5-5 5 5','M4 21h16'],

        // ===== Extra used in sidebars / elsewhere =====
        'clipboard-check-badge' => ['M9 12l2 2 4-4','M7.5 3.5h9l1 2v12a2 2 0 01-2 2h-7a2 2 0 01-2-2v-12z'],
        'book-open'   => ['M12 6v12','M3 6h7v12H3zM14 6h7v12h-7z'],
        'cog-6-tooth' => ['M12 2l1.2 2.4 2.7.4.7 1.8-1.8 2 .3 2.6 2 1-.5 1.6-2.2.6L13.2 16 12 18l-1.2-2-2.2-.6-.5-1.6 2-1 .3-2.6-1.8-2 .7-1.8 2.7-.4L12 2z'],
    ];

    // simple aliases so any of these names show the same glyph without editing callers
    $aliases = [
        'file' => 'document',
        'file-text' => 'document-text',
        'file-spreadsheet' => 'document-text',
        'sparkles' => 'clipboard-check', // legacy usage
        'list-bullet' => 'squares-2x2',
    ];

    $key = $aliases[$name] ?? $name;
    $paths = $icons[$key] ?? $icons['home'];
    $paths = is_array($paths) ? $paths : [$paths];
@endphp

<svg xmlns="http://www.w3.org/2000/svg"
     fill="none"
     viewBox="0 0 24 24"
     stroke="currentColor"
     stroke-width="{{ $strokeWidth }}"
     class="{{ $class }}"
     aria-hidden="true">
    @if($title)<title>{{ $title }}</title>@endif
    @foreach($paths as $d)
        <path d="{{ $d }}" stroke-linecap="round" stroke-linejoin="round"/>
    @endforeach
</svg>
