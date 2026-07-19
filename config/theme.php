<?php

return [

    // Palet warna inti (token nama → hex)
    'colors' => [
        'brand'     => '#00529C', // Kemendikbud Blue
        'primary'   => '#00529C', // Kemendikbud Blue
        'secondary' => '#007B3A', // Kemenag Green
        'info'      => '#1C7BC6', // blue info
        'success'   => '#007B3A', // green success
        'warning'   => '#f59e0b', // amber-500
        'danger'    => '#ef4444', // red-500
        'muted'     => '#94a3b8', // slate-400
    ],

    // Preset gradient (token nama → from/to)
    'gradients' => [
        'brand'    => ['from' => '#00529C', 'to' => '#007B3A'], // blue → green
        'primary'  => ['from' => '#1C7BC6', 'to' => '#00529C'], // soft blue → blue
        'info'     => ['from' => '#58A9E6', 'to' => '#1C7BC6'], // light → blue
        'success'  => ['from' => '#2BB673', 'to' => '#007B3A'], // light green → green
        'warning'  => ['from' => '#fbbf24', 'to' => '#f59e0b'], // amber soft → amber
        'danger'   => ['from' => '#fb7185', 'to' => '#ef4444'], // rose → red
        'sunset'   => ['from' => '#fb923c', 'to' => '#f43f5e'], // orange → rose
        'ocean'    => ['from' => '#1C7BC6', 'to' => '#00529C'], // blue → deep blue
        'mint'     => ['from' => '#1AAE6B', 'to' => '#007B3A'], // green → emerald
        'aurora'   => ['from' => '#00529C', 'to' => '#1AAE6B'], // blue → green
    ],

];
