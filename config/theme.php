<?php

return [

    // Palet warna inti (token nama → hex)
    'colors' => [
        'brand'     => '#38bdf8', // sky-400-ish
        'primary'   => '#3b82f6', // blue-500
        'secondary' => '#a78bfa', // violet-400
        'info'      => '#22d3ee', // cyan-400
        'success'   => '#10b981', // emerald-500
        'warning'   => '#f59e0b', // amber-500
        'danger'    => '#ef4444', // red-500
        'muted'     => '#94a3b8', // slate-400
    ],

    // Preset gradient (token nama → from/to)
    'gradients' => [
        'brand'    => ['from' => '#38bdf8', 'to' => '#a78bfa'], // sky → violet
        'primary'  => ['from' => '#60a5fa', 'to' => '#3b82f6'], // blue soft → blue
        'info'     => ['from' => '#22d3ee', 'to' => '#818cf8'], // cyan → indigo
        'success'  => ['from' => '#34d399', 'to' => '#10b981'], // emerald soft → emerald
        'warning'  => ['from' => '#fbbf24', 'to' => '#f59e0b'], // amber soft → amber
        'danger'   => ['from' => '#fb7185', 'to' => '#ef4444'], // rose → red
        'sunset'   => ['from' => '#fb923c', 'to' => '#f43f5e'], // orange → rose
        'ocean'    => ['from' => '#22d3ee', 'to' => '#06b6d4'], // cyan → teal
        'mint'     => ['from' => '#5eead4', 'to' => '#10b981'], // teal → emerald
        'aurora'   => ['from' => '#a78bfa', 'to' => '#34d399'], // violet → emerald
    ],

];
