<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Sertifikat - {{ optional($certificate->student)->name }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Caveat+Brush&family=Lavishly+Yours&display=swap');

        @page { margin: 0; }
        html, body {
            margin: 0; padding: 0; width: 100%; height: 100%;
            font-family: "Caveat Brush", "DejaVu Sans", Arial, sans-serif;
            color: #333; overflow: hidden;
        }

        .certificate-container {
            position: relative; width: 100%; height: 100%;
            background-image: url("{{ $backgroundImageDataUri }}");
            background-size: cover; background-repeat: no-repeat; background-position: center;
        }

        /* Nama Siswa */
        .student-name {
            position: absolute; top: 48%; left: 50%; transform: translate(-50%, -50%);
            font-family: "Caveat Brush", "DejaVu Sans", Arial, sans-serif;
            font-size: 58px; font-weight: 400; color: #d82d2a;
            width: 70%; text-align: center; line-height: 1.2; text-transform: uppercase;
        }

        /* Deskripsi */
        .description {
            position: absolute; top: 61%; left: 50%; transform: translate(-50%, -50%);
            font-family: "Caveat Brush", "DejaVu Sans", Arial, sans-serif;
            font-size: 20px; color: #555; width: 65%; text-align: center; line-height: 1.5;
        }

        /* Signature Area: terpusat, tanpa garis tambahan (pakai garis dari background) */
        .signature-area {
            position: absolute; left: 50%; bottom: 10.5%; transform: translateX(-50%);
            width: 40%; text-align: center; z-index: 2;
            font-family: 'Montserrat', Arial, sans-serif;
        }
        .signature-area .qr {
            width: 120px; height: 120px; display: block; margin: 0 auto 12px; /* QR di atas garis background */
        }
        .signature-area .sig-name {
            margin-top: 8px; font-size: 16px; font-weight: 700; color: #222; text-transform: uppercase;
        }
        .signature-area .sig-title {
            font-size: 12px; color: #555; margin-top: 2px;
        }
    </style>
</head>
<body>
    <div class="certificate-container">
        {{-- NAMA SISWA --}}
        <div class="student-name">
            {{ optional($certificate->student)->name }}
        </div>

        {{-- DESKRIPSI DINAMIS --}}
        <div class="description">
            for her outstanding academic performance for the School year
            {{ optional($certificate->issued_date)->format('Y') ?? 'XXXX' }}-{{ optional(optional($certificate->issued_date)->copy())->addYear()->format('Y') ?? 'XXXX' }}
            at {{ $certificate->tenant->name ?? 'Borcelle Academy' }}.
        </div>

        {{-- SIGNATURE BLOCK (QR di atas garis background, teks terpusat) --}}
        <div class="signature-area">
            @if(!empty($qrDataUri))
                <img class="qr" src="{{ $qrDataUri }}" alt="QR Validasi">
            @endif
            <div style="font-size:10px; color:#64748b; margin-top:4px; max-width:160px;">{{ $verificationUrl }}</div>
            
            <div class="sig-name">
                {{ optional(optional($certificate->program)->user)->name ?? 'TEACHER 3' }}
            </div>
            <div class="sig-title">
                {{ $certificate->tenant->name ?? 'Nama Lembaga' }}
            </div>
        </div>
    </div>
</body>
</html>
