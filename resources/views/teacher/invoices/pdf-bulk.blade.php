<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Invoice Pembayaran — {{ $teacher->name }}</title>
<style>
  @page { size: A4; margin: 14mm 12mm 16mm 12mm; }

  * { margin: 0; padding: 0; box-sizing: border-box; }

  body {
    font-family: 'DejaVu Sans', 'Segoe UI', 'Arial', sans-serif;
    font-size: 10pt;
    color: #374151;
    line-height: 1.35;
    background: #fff;
  }

  /* ===== HEADER ===== */
  .header {
    width: 100%;
    margin-bottom: 14px;
    padding-bottom: 12px;
    border-bottom: 2px solid #f59e0b;
  }

  .brand {
    font-size: 22pt;
    font-weight: 700;
    color: #f59e0b;
    margin-bottom: 5px;
  }

  .brand span { color: #374151; font-weight: 500; }

  .teacher-name {
    font-size: 11pt;
    color: #6b7280;
    margin-bottom: 10px;
  }

  /* ===== META TABLE ===== */
  .meta-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 6px;
  }

  .meta-table td {
    padding: 6px 14px 6px 0;
    vertical-align: top;
  }

  .meta-table td:first-child { padding-left: 0; }

  .meta-label {
    font-size: 7.5pt;
    color: #9ca3af;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 2px;
  }

  .meta-value {
    font-size: 9.5pt;
    color: #374151;
    font-weight: 600;
  }

  .inv-number {
    font-size: 11pt;
    color: #f59e0b;
    font-weight: 800;
  }

  /* ===== SUMMARY CARD ===== */
  .summary-card {
    width: 100%;
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
    border-radius: 6px;
    margin-bottom: 14px;
    border: 2px solid #fcd34d;
  }

  .summary-card td { padding: 12px 16px; }

  .summary-label {
    font-size: 8.5pt;
    color: #92400e;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.7px;
    margin-bottom: 3px;
  }

  .summary-value {
    font-size: 24pt;
    font-weight: 800;
    color: #92400e;
    line-height: 1;
  }

  .summary-sub {
    font-size: 8.5pt;
    color: #b45309;
    margin-top: 3px;
  }

  /* ===== INVOICE TABLE ===== */
  .invoice-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 12px;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    overflow: hidden;
  }

  .invoice-table thead { background: #fef3c7; }

  .invoice-table th {
    padding: 9px 12px;
    text-align: left;
    font-size: 8pt;
    text-transform: uppercase;
    color: #78350f;
    font-weight: 700;
    letter-spacing: 0.4px;
    border-bottom: 2px solid #fcd34d;
  }

  .invoice-table td {
    padding: 10px 12px;
    border-bottom: 1px solid #f3f4f6;
    font-size: 9.5pt;
    vertical-align: top;
  }

  .invoice-table tbody tr:nth-child(even) { background: #fafaf9; }
  .invoice-table tbody tr:last-child td { border-bottom: none; }

  .col-stu { width: 68%; }
  .col-amt { width: 32%; }

  .student-name {
    font-weight: 700;
    font-size: 10.5pt;
    color: #1f2937;
    margin-bottom: 2px;
  }

  .student-desc {
    font-size: 8.5pt;
    color: #6b7280;
    margin-bottom: 5px;
    line-height: 1.3;
  }

  /* Session details */
  .session-box {
    margin-top: 5px;
    padding: 7px 9px;
    background: #fffbeb;
    border-left: 2.5px solid #f59e0b;
    border-radius: 0 4px 4px 0;
  }

  .session-title {
    font-size: 7pt;
    color: #92400e;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    margin-bottom: 3px;
  }

  .session-table {
    width: 100%;
    border-collapse: collapse;
  }

  .session-table td {
    padding: 2px 4px;
    font-size: 7.5pt;
    border-bottom: 1px dashed #fde68a;
  }

  .session-table tr:last-child td { border-bottom: none; }

  .col-date { color: #374151; font-weight: 600; width: 20%; }
  .col-time { color: #6b7280; width: 19%; }
  .col-title { color: #374151; font-weight: 600; width: 34%; }
  .col-dur { color: #6b7280; width: 10%; }
  .col-fee { color: #b45309; font-weight: 700; text-align: right; width: 17%; }

  .amount {
    text-align: right;
    font-weight: 700;
    font-size: 10.5pt;
    color: #1f2937;
    white-space: nowrap;
  }

  /* ===== TOTAL ROW ===== */
  .total-row { background: #fef3c7 !important; }
  .total-row td {
    padding: 12px 12px !important;
    border-top: 2px solid #fcd34d !important;
  }

  .total-label {
    font-size: 8.5pt;
    color: #78350f;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .total-amount {
    text-align: right;
    font-size: 15pt;
    font-weight: 800;
    color: #92400e;
  }

  /* ===== FOOTER ===== */
  .footer {
    width: 100%;
    margin-top: 16px;
    padding-top: 12px;
    border-top: 2px solid #f59e0b;
    text-align: center;
    font-size: 8pt;
    color: #6b7280;
    line-height: 1.4;
  }

  .footer strong { color: #374151; font-weight: 700; }

  .footer-note {
    font-size: 7pt;
    color: #9ca3af;
    margin-top: 3px;
  }

  /* ===== RESPONSIVE ===== */
  @media screen {
    body {
      max-width: 210mm;
      margin: 0 auto;
      padding: 24px 20px;
      background: #fef3c7;
    }
  }

  @media print {
    body {
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
    }
  }
</style>
</head>
<body>

{{-- HEADER --}}
<table class="header" cellpadding="0" cellspacing="0">
  <tr>
    <td>
      <div class="brand">
        Lenbee <span>LMS</span>
      </div>
      <div class="teacher-name">{{ $teacher->name }}</div>

      <table class="meta-table" cellpadding="0" cellspacing="0">
        <tr>
          <td>
            <div class="meta-label">No. Invoice</div>
            <div class="meta-value inv-number">INV-{{ $teacher->id ?? 'TEACHER' }}-{{ \Carbon\Carbon::parse($from)->format('Ymd') }}-{{ $invoices->count() }}</div>
          </td>
          <td>
            <div class="meta-label">Periode Pembayaran</div>
            <div class="meta-value">{{ \Carbon\Carbon::parse($from)->format('d M Y') }} — {{ \Carbon\Carbon::parse($to)->format('d M Y') }}</div>
          </td>
          <td>
            <div class="meta-label">Tanggal Cetak</div>
            <div class="meta-value">{{ now()->format('d M Y · H:i') }} WIB</div>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>

{{-- SUMMARY CARD --}}
@php
  $grandTotal = $invoices->sum(fn($i) => $i->total_amount ?? $i->amount ?? 0);
  $totalSessions = $invoices->sum(fn($i) => $i->schedules->count() ?? 0);
  $totalDuration = $invoices->sum(fn($i) => $i->schedules->sum(fn($s) => $s->duration ?? 0));
@endphp
<table class="summary-card" cellpadding="0" cellspacing="0">
  <tr>
    <td>
      <div class="summary-label">Total Pembayaran Les Privat</div>
      <div class="summary-value">Rp {{ number_format($grandTotal, 0, ',', '.') }}</div>
      <div class="summary-sub">{{ $invoices->count() }} Siswa · {{ $totalSessions }} Sesi · {{ $totalDuration }} Jam Total</div>
    </td>
  </tr>
</table>

{{-- INVOICE TABLE --}}
<table class="invoice-table" cellpadding="0" cellspacing="0">
  <thead>
    <tr>
      <th class="col-stu">Siswa & Rincian Sesi Pembelajaran</th>
      <th class="col-amt" style="text-align: right;">Jumlah</th>
    </tr>
  </thead>
  <tbody>
    @foreach($invoices as $inv)
    <tr>
      <td valign="top">
        <div class="student-name">{{ $inv->student->name ?? 'Siswa' }}</div>
        @if($inv->description)
        <div class="student-desc">{{ $inv->description }}</div>
        @endif

        @if($inv->schedules->isNotEmpty())
        @php
          $invTotalDuration = $inv->schedules->sum(fn($s) => $s->duration ?? 0);
        @endphp
        <div class="session-box">
          <div class="session-title">{{ $inv->schedules->count() }} Sesi · {{ $invTotalDuration }} Jam</div>
          <table class="session-table" cellpadding="0" cellspacing="0">
            @foreach($inv->schedules as $sch)
            @php
              $startTime = $sch->start_time;
              $endTime = $startTime ? \Carbon\Carbon::parse($startTime)->addHours($sch->duration ?? 0) : null;
              $timeRange = $startTime && $endTime ? $startTime->format('H:i') . ' - ' . $endTime->format('H:i') : '—';
            @endphp
            <tr>
              <td class="col-date">{{ $sch->start_time?->format('d M Y') }}</td>
              <td class="col-time">{{ $timeRange }}</td>
              <td class="col-title">{{ $sch->title }}</td>
              <td class="col-dur">{{ $sch->duration }}j</td>
              <td class="col-fee">{{ number_format($sch->total_fee, 0, ',', '.') }}</td>
            </tr>
            @endforeach
          </table>
        </div>
        @endif
      </td>
      <td valign="top" class="amount">
        Rp {{ number_format($inv->total_amount ?? $inv->amount ?? 0, 0, ',', '.') }}
      </td>
    </tr>
    @endforeach

    {{-- TOTAL ROW --}}
    <tr class="total-row">
      <td>
        <span class="total-label">Total Keseluruhan</span>
      </td>
      <td class="total-amount">
        Rp {{ number_format($grandTotal, 0, ',', '.') }}
      </td>
    </tr>
  </tbody>
</table>

{{-- FOOTER --}}
<table class="footer" cellpadding="0" cellspacing="0">
  <tr>
    <td>
      <strong>Lenbee LMS</strong> — Platform Les Privat Terpercaya<br>
      Dicetak: {{ now()->format('d F Y, H:i') }} WIB<br>
      <div class="footer-note">Dokumen ini sebagai bukti pembayaran resmi yang sah</div>
    </td>
  </tr>
</table>

</body>
</html>