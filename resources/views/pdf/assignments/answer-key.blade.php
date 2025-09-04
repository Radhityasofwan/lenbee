@php
    use Carbon\Carbon;
    $title     = $assignment->title ?? 'Tugas';
    $program   = optional($assignment->program)->title ?: null;
    $generated = Carbon::now()->timezone(config('app.timezone','Asia/Jakarta'))->format('d M Y, H:i');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>{{ $title }} — Kunci Jawaban</title>
<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700" rel="stylesheet"/>
<style>
    @page { margin: 25mm 20mm 18mm 20mm; }
    body { font-family:'Poppins','DejaVu Sans',sans-serif; font-size:12px; color:#0f172a; }
    .muted{ color:#475569; font-size:10px; }
    .q{ margin-bottom:10px; padding:8px 10px; border:1px solid #e2e8f0; border-radius:8px; background:#f8fafc; }
    .q .h{ font-weight:600; margin-bottom:4px; }
    .ok{ color:#0f766e; } .opt{ margin-left:16px; }
</style>
</head>
<body>
<h1 style="margin:0 0 6px 0; font-size:18px; font-weight:700;">{{ $title }} — Kunci Jawaban</h1>
@if($program)<div class="muted">Program: {{ $program }}</div>@endif
<div class="muted" style="margin-top:4px;">Dicetak: {{ $generated }}</div>
<hr style="margin:10px 0 14px; border:none; border-top:1px solid #e2e8f0;" />

@foreach($questions as $q)
<div class="q">
    <div class="h">{{ $q['number'] }}. {!! nl2br(e($q['prompt'])) !!} <span class="muted">(Poin: {{ $q['points'] }})</span></div>

    @if(in_array($q['type'], ['multiple_choice','true_false','matching']))
        @php $keys = collect($q['options'])->filter(fn($o)=>!empty($o['is_correct']))->values(); @endphp
        @if($keys->isNotEmpty())
            <div class="ok">Kunci:</div>
            <ul class="opt">
                @foreach($keys as $opt)
                    <li>{{ $opt['label'] ? "{$opt['label']}." : '' }} {{ $opt['text'] }}</li>
                @endforeach
            </ul>
        @else
            <div class="muted">Tidak ada kunci ditandai.</div>
        @endif
    @elseif($q['type'] === 'short_answer')
        @php $answers = $q['meta']['answers'] ?? []; @endphp
        <div class="ok">Jawaban yang diterima ({{ $q['meta']['mode'] ?? 'exact' }}):</div>
        @if(!empty($answers))
            <ul class="opt">
                @foreach($answers as $ans)<li>{{ $ans }}</li>@endforeach
            </ul>
        @else
            <div class="muted">—</div>
        @endif
    @else
        <div class="muted">Dinilai manual.</div>
    @endif
</div>
@endforeach
</body>
</html>
