{{-- resources/views/pdf/assignments/paper.blade.php --}}
@php
    use Carbon\Carbon;
    $title     = $assignment->title ?? 'Tugas';
    $program   = optional($assignment->program)->title ?: null;
    $generated = Carbon::now()->timezone(config('app.timezone','Asia/Jakarta'))->format('d M Y, H:i');
    $opts      = $opts ?? ['with_header'=>true,'with_footer'=>true,'paper'=>'A4','margin_mm'=>20];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $title }} — Naskah Soal</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    {{-- Dompdf will use remote fonts if isRemoteEnabled=true. Fallback to DejaVu Sans for safety. --}}
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700" rel="stylesheet"/>
    <style>
        @page { margin: 25mm 20mm 18mm 20mm; } /* top right bottom left */
        * { box-sizing: border-box; }
        body {
            font-family: 'Poppins', 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #0f172a; /* slate-900 */
        }
        .muted { color: #475569; font-size: 10px; } /* slate-600 */
        .brand { color: #0ea5e9; } /* sky-500 */

        @if(!empty($opts['with_header']))
        .header {
            position: fixed;
            top: -18mm; left: 0; right: 0;
            height: 18mm;
            padding: 6px 0;
            border-bottom: 1px solid #e2e8f0; /* slate-200 */
        }
        .header .t {
            font-size: 14px; font-weight: 700;
        }
        .header .s {
            font-size: 10px; color: #475569;
        }
        @endif

        @if(!empty($opts['with_footer']))
        .footer {
            position: fixed;
            bottom: -14mm; left: 0; right: 0;
            height: 14mm;
            border-top: 1px solid #e2e8f0;
            font-size: 10px; color: #475569;
        }
        .footer .p:before { content: counter(page); }
        .footer .pc:before { content: counter(pages); }
        @endif

        .section-title {
            font-size: 13px; font-weight: 600;
            margin: 0 0 8px 0;
            color: #0ea5e9;
        }

        .meta {
            font-size: 10px; color: #475569;
            margin-bottom: 10px;
        }

        .question {
            page-break-inside: avoid;
            margin-bottom: 12px;
            padding: 8px 10px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #f8fafc; /* slate-50 */
        }
        .q-head {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
        }
        .q-num { margin-right: 6px; }
        .q-points {
            float: right;
            font-size: 10px;
            color: #0369a1; /* sky-700 */
        }
        .q-text { white-space: pre-wrap; }

        .options { margin: 6px 0 0 0; padding: 0; list-style: none; }
        .opt {
            margin: 4px 0;
            padding-left: 0;
        }
        .opt-label {
            display: inline-block; width: 18px; font-weight: 600;
        }
        .opt-check {
            display: inline-block; width: 12px; margin-right: 4px;
        }
        .lines { margin-top: 8px; }
        .line { height: 18px; border-bottom: 1px dotted #cbd5e1; margin-bottom: 6px; }

        .badge {
            display: inline-block;
            padding: 1px 6px;
            border-radius: 999px;
            font-size: 9px;
            border: 1px solid #bae6fd; /* sky-100 */
            color: #0369a1; /* sky-700 */
            background: #f0f9ff; /* sky-50 */
        }
        .clearfix::after { content: ""; display: table; clear: both; }
    </style>
</head>
<body>

@if(!empty($opts['with_header']))
<div class="header">
    <div class="t">{{ $title }} <span class="brand">— Naskah Soal</span></div>
    <div class="s">
        @if($program) Program: {{ $program }} • @endif
        Dicetak: {{ $generated }}
    </div>
</div>
@endif

@if(!empty($opts['with_footer']))
<div class="footer">
    <div style="display:flex; justify-content:space-between;">
        <div>© {{ date('Y') }} {{ config('app.name','LMS') }}</div>
        <div>Hal. <span class="p"></span> / <span class="pc"></span></div>
    </div>
</div>
@endif

{{-- Title block (first page) --}}
<h1 style="margin:0 0 6px 0; font-size: 18px; font-weight: 700;">
    {{ $title }}
</h1>
@if($program)
    <div class="meta">Program: {{ $program }}</div>
@endif
@if(!empty($assignment->description))
    <div class="meta" style="margin-top:4px;">{!! strip_tags($assignment->description) !!}</div>
@endif

<div class="meta" style="margin-top:8px;">
    <span class="badge">A4</span>
    <span class="badge">Tanpa kunci jawaban</span>
</div>

{{-- Questions --}}
@foreach($questions as $q)
    <div class="question">
        <div class="q-head clearfix">
            <span class="q-num">{{ $q['number'] }}.</span>
            <span class="q-text">{!! nl2br(e($q['prompt'])) !!}</span>
            <span class="q-points">Poin: {{ $q['points'] }}</span>
        </div>

        @if(in_array($q['type'], ['multiple_choice','true_false','matching']))
            <ul class="options">
                @foreach($q['options'] as $opt)
                    <li class="opt">
                        <span class="opt-check">☐</span>
                        <span class="opt-label">{{ $opt['label'] ?? '' }}.</span>
                        <span class="opt-text">{!! nl2br(e($opt['text'])) !!}</span>
                    </li>
                @endforeach
            </ul>
        @elseif($q['type'] === 'short_answer')
            <div class="lines">
                <div class="line"></div>
                <div class="line"></div>
            </div>
        @elseif($q['type'] === 'essay' || $q['type'] === 'file_upload')
            <div class="lines">
                @for($i=0;$i<6;$i++)
                    <div class="line"></div>
                @endfor
            </div>
        @endif
    </div>
@endforeach

</body>
</html>
