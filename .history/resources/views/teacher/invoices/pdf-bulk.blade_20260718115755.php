<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Invoice — {{ $teacher->name }}</title>
<style>
  @page {
    size: A4;
    margin: 18mm 16mm 22mm 16mm;
  }

  * { margin: 0; padding: 0; box-sizing: border-box; }

  body {
    font-family: 'Helvetica Neue', 'Segoe UI', 'Arial', sans-serif;
    font-size: 9.5pt;
    color: #1e293b;
    line-height: 1.6;
  }

  /* ---- COVER / HEADER ---- */
  .cover {
    margin-bottom: 28px;
    padding-bottom: 22px;
    border-bottom: 3px solid #6366f1;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
  }

  .brand h1 {
    font-size: 26pt;
    font-weight: 900;
    color: #1e1b4b;
    letter-spacing: -0.8px;
    line-height: 1;
  }
  .brand .tagline {
    font-size: 8pt;
    color: #64748b;
    margin-top: 3px;
    letter-spacing: 0.3px;
  }

  .meta {
    text-align: right;
  }
  .meta-row {
    margin-bottom: 6px;
  }
  .meta-row .lbl {
    display: block;
    font-size: 6.5pt;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    color: #94a3b8;
    font-weight: 700;
  }
  .meta-row .val {
    font-size: 9pt;
    color: #334155;
    font-weight: 600;
  }

  /* ---- SUMMARY HERO ---- */
  .hero {
    background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 100%);
    border-radius: 12px;
    padding: 18px 24px;
    margin-bottom: 28px;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  .hero-caption {
    font-size: 7.5pt;
    text-transform: uppercase;
    letter-spacing: 1.3px;
    color: #6366f1;
    font-weight: 800;
  }
  .hero-amount {
    font-size: 22pt;
    font-weight: 900;
    color: #1e1b4b;
    letter-spacing: -0.4px;
  }

  /* ---- TABLE ---- */
  .invoice-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 10px;
  }
  .invoice-table thead th {
    background: #f8fafc;
    padding: 11px 14px;
    text-align: left;
    font-size: 7pt;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #64748b;
    font-weight: 700;
    border-bottom: 2px solid #e2e8f0;
  }
  .invoice-table tbody td {
    padding: 12px 14px;
    border-bottom: 1px solid #f1f5f9;
    font-size: 9pt;
    color: #334155;
    vertical-align: top;
  }
  .invoice-table tbody tr:hover {
    background: #fafbff;
  }

  .inv-no {
    font-weight: 700;
    color: #4f46e5;
    font-size: 9pt;
  }
  .student-name {
    font-weight: 600;
    color: #1e293b;
  }

  .badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 7pt;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  .badge-lunas  { background: #d1fae5; color: #065f46; }
  .badge-belum  { background: #fef3c7; color: #92400e; }

  .amount {
    font-weight: 700;
    text-align: right;
    white-space: nowrap;
  }

  /* ---- SCHEDULE DETAIL ROWS ---- */
  .detail-row td {
    padding: 6px 14px 12px 30px !important;
    border-bottom: 1px dashed #e2e8f0 !important;
    background: #fafbff;
  }
  .detail-mini {
    width: 100%;
    border-collapse: collapse;
    font-size: 8pt;
    color: #64748b;
  }
  .detail-mini td {
    padding: 4px 8px;
    border: none !important;
    background: transparent !important;
    font-size: 7.5pt;
  }
  .detail-mini td:first-child { color: #475569; font-weight: 500; }
  .detail-mini td:last-child  { text-align: right; font-weight: 600; color: #334155; }

  .detail-label {
    font-size: 6.5pt;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: #94a3b8;
    font-weight: 700;
    padding-bottom: 4px;
  }

  /* ---- GRAND TOTAL ---- */
  .grand-total-row td {
    border-top: 2px solid #e2e8f0;
    padding: 14px 14px !important;
    background: #f8fafc;
    font-weight: 900;
    font-size: 11pt;
  }
  .grand-total-row .gt-label {
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 8pt;
    color: #475569;
  }
  .grand-total-row .gt-amount {
    text-align: right;
    font-size: 13pt;
    color: #1e1b4b;
    letter-spacing: -0.3px;
  }

  /* ---- FOOTER ---- */
  .footer {
    margin-top: 32px;
    padding-top: 16px;
    border-top: 1px solid #e2e8f0;
    text-align: center;
    font-size: 7pt;
    color: #94a3b8;
  }
  .footer strong {
    color: #64748b;
    font-weight: 700;
  }

  /* ---- PAGE BREAK ---- */
  .page-break { page-break-before: always; }

  /* ---- PRINT FRIENDLY ---- */
  @media print {
    body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
  }
</style>
</head>
<body>

{{-- ========== COVER ========== --}}
<div class="cover">
  <div class="brand">
    <h1>INVOICE</h1>
    <div class="tagline">{{ $teacher->name }} &middot; Lenbee LMS</div>
  </div>
  <div class="meta">
    <div class="meta-row">
      <span class="lbl">Periode</span>
      <span class="val">{{ \Carbon\Carbon::parse($from)->translatedFormat('d F Y') }} — {{ \Carbon\Carbon::parse($to)->translatedFormat('d F Y') }}</span>
    </div>
    <div class="meta-row">
      <span class="lbl">Tanggal Cetak</span>
      <span class="val">{{ now()->translatedFormat('d F Y, H:i') }} WIB</span>
    </div>
    <div class="meta-row">
      <span class="lbl">Jumlah Invoice</span>
      <span class="val">{{ $invoices->count() }} invoice</span>
    </div>
  </div>
</div>

{{-- ========== TOTAL SUMMARY ========== --}}
@php $grandTotal = $invoices->sum(fn($i) => $i->total_amount ?? $i->amount ?? 0); @endphp
<div class="hero">
  <span class="hero-caption">Total Keseluruhan</span>
  <span class="hero-amount">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
</div>

{{-- ========== INVOICE TABLE ========== --}}
<table class="invoice-table">
  <thead>
    <tr>
      <th width="22%">Nomor Invoice</th>
      <th width="18%">Siswa</th>
      <th width="34%">Keterangan</th>
      <th width="14%" style="text-align:right">Jumlah</th>
      <th width="12%">Status</th>
    </tr>
  </thead>
  <tbody>
    @foreach($invoices as $inv)
    <tr>
      <td><span class="inv-no">{{ $inv->invoice_number }}</span></td>
      <td><span class="student-name">{{ $inv->student->name ?? '—' }}</span></td>
      <td>{{ Str::limit($inv->description, 80) }}</td>
      <td class="amount">Rp {{ number_format($inv->total_amount ?? $inv->amount ?? 0, 0, ',', '.') }}</td>
      <td>
        <span class="badge {{ $inv->isPaid() ? 'badge-lunas' : 'badge-belum' }}">
          {{ $inv->isPaid() ? 'Lunas' : 'Belum Bayar' }}
        </span>
      </td>
    </tr>

    {{-- Rincian jadwal per invoice --}}
    @if($inv->schedules->isNotEmpty())
    <tr class="detail-row">
      <td colspan="5">
        <div class="detail-label">Rincian Sesi</div>
        <table class="detail-mini">
          @foreach($inv->schedules as $sch)
          <tr>
            <td width="38%">{{ $sch->title }}</td>
            <td width="22%">{{ $sch->start_time?->format('d/m/Y H:i') ?? '—' }}</td>
            <td width="12%">{{ $sch->duration }} jam</td>
            <td width="15%">Rp {{ number_format($sch->hourly_rate ?? 0, 0, ',', '.') }}/jam</td>
            <td width="13%">Rp {{ number_format($sch->total_fee, 0, ',', '.') }}</td>
          </tr>
          @endforeach
        </table>
      </td>
    </tr>
    @endif
    @endforeach

    {{-- Grand Total --}}
    <tr class="grand-total-row">
      <td colspan="3"><span class="gt-label">Total Keseluruhan</span></td>
      <td colspan="2"><div class="gt-amount">Rp {{ number_format($grandTotal, 0, ',', '.') }}</div></td>
    </tr>
  </tbody>
</table>

{{-- ========== FOOTER ========== --}}
<div class="footer">
  Dokumen ini dicetak otomatis oleh <strong>Lenbee LMS</strong> pada {{ now()->translatedFormat('d F Y, H:i') }} WIB
  &middot; Semua invoice dalam dokumen ini telah ditandai <strong>Lunas</strong> secara otomatis.
</div>

</body>
</html>
