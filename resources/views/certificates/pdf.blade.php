<!doctype html>
<html lang="id">
<head>
 <meta charset="utf-8">
 <title>Sertifikat — {{ $certificate->student->name ?? 'Siswa' }}</title>
 @php
  $student   = $certificate->student;
  $program   = $certificate->program;
  $teacher   = $program->user ?? null;
  $tenant    = $certificate->tenant;
  $studentName = $student->name ?? '—';
  $programName = $program->title ?? $program->name ?? 'Program';
  $teacherName = $teacher->name ?? $tenant->name ?? 'Pengajar';
  $schoolName  = $tenant->name ?? 'Lembaga Pendidikan';
  $issueDate   = $certificate->issued_date ? \Carbon\Carbon::parse($certificate->issued_date) : now();
  $dateStr     = $issueDate->translatedFormat('d F Y');
  $yearStr     = $issueDate->format('Y');
  $bgImage     = $backgroundImageDataUri ?? '';
  $qrImage     = $qrDataUri ?? null;
  $verifyUrl   = $verificationUrl ?? '';
  $sigPath     = $teacher->signature_path ?? null;
  $sigUrl      = $sigPath ? 'data:image/png;base64,'.base64_encode(\Illuminate\Support\Facades\Storage::disk('public')->get($sigPath)) : null;
 @endphp
 <style>
  @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Inter:wght@400;500;600&display=swap');
  @page { margin: 0; }
  html, body { margin: 0; padding: 0; width: 100%; height: 100%; font-family: 'Inter', 'DejaVu Sans', Arial, sans-serif; }

  .page {
   position: relative; width: 100%; height: 100%;
   background: {{ $bgImage ? "url('{$bgImage}') center/cover no-repeat" : 'linear-gradient(135deg, #f8fafc 0%, #e2e8f0 50%, #f1f5f9 100%)' }};
   display: flex; align-items: center; justify-content: center;
  }

  .card {
   position: relative; z-index: 2; width: 78%; max-width: 780px;
   background: rgba(255,255,255,.92); backdrop-filter: blur(4px);
   border-radius: 24px; padding: 50px 60px; text-align: center;
   box-shadow: 0 20px 60px rgba(0,0,0,.08), 0 0 0 2px rgba(212,175,55,.15);
   border: 3px solid #d4af37;
  }

  .header-org { font-size: 14px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 3px; margin-bottom: 6px; }
  .header-title { font-family: 'Playfair Display', 'DejaVu Sans', serif; font-size: 42px; font-weight: 900; color: #1e293b; margin: 8px 0 4px; }
  .header-sub   { font-size: 15px; color: #475569; font-weight: 500; margin-bottom: 28px; }

  .divider { width: 80px; height: 2px; background: #d4af37; margin: 0 auto 24px; }

  .student-name {
   font-family: 'Playfair Display', 'DejaVu Sans', serif;
   font-size: 52px; font-weight: 700; color: #0f172a;
   margin: 16px 0 8px; line-height: 1.2;
  }

  .desc-text { font-size: 16px; color: #475569; line-height: 1.7; max-width: 520px; margin: 16px auto; }
  .desc-text strong { color: #1e293b; }

  .signatures {
   display: flex; justify-content: center; gap: 60px; margin-top: 36px;
   align-items: flex-end;
  }
  .sig-block { text-align: center; }
  .sig-block .sig-line { width: 160px; height: 1px; background: #94a3b8; margin-bottom: 8px; }
  .sig-block .sig-img  { max-width: 160px; max-height: 70px; display: block; margin: 0 auto 4px; object-fit: contain; }
  .sig-name  { font-size: 14px; font-weight: 600; color: #1e293b; }
  .sig-title { font-size: 11px; color: #64748b; margin-top: 2px; }

  .footer-row { display: flex; justify-content: space-between; align-items: center; margin-top: 28px; }
  .footer-date { font-size: 11px; color: #94a3b8; }
  .footer-qr   { text-align: center; }
  .footer-qr img { width: 64px; height: 64px; display: block; margin: 0 auto 4px; }
  .footer-qr span { font-size: 9px; color: #94a3b8; }
 </style>
</head>
<body>
 <div class="page">
  <div class="card">
   <div class="header-org">{{ $schoolName }}</div>
   <h1 class="header-title">Certificate of Completion</h1>
   <p class="header-sub">Dengan bangga diberikan kepada</p>
   <div class="divider"></div>

   <div class="student-name">{{ $studentName }}</div>
   <p class="desc-text">
    Atas keberhasilan menyelesaikan program <strong>{{ $programName }}</strong><br>
    dengan hasil yang memuaskan pada tahun ajaran {{ $yearStr }}.
   </p>

   <div class="signatures">
    <div class="sig-block">
     @if($sigUrl)
      <img class="sig-img" src="{{ $sigUrl }}" alt="Tanda tangan">
     @else
      <div class="sig-line"></div>
     @endif
     <div class="sig-name">{{ $teacherName }}</div>
     <div class="sig-title">Guru Pengajar</div>
    </div>
    <div class="sig-block">
     <div class="sig-line"></div>
     <div class="sig-name">{{ $schoolName }}</div>
     <div class="sig-title">Kepala Sekolah</div>
    </div>
   </div>

   <div class="footer-row">
    <div class="footer-date">Diterbitkan: {{ $dateStr }}</div>
    @if($qrImage)
    <div class="footer-qr">
     <img src="{{ $qrImage }}" alt="QR Validasi">
     <span>Pindai untuk verifikasi</span>
    </div>
    @endif
    <div class="footer-date">{{ $certificate->certificate_code ?? '' }}</div>
   </div>
  </div>
 </div>
</body>
</html>
