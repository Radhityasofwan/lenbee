<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Invoice — {{ $teacher->name }}</title>
<style>
  /* ---- PENGATURAN KERTAS & FONT ---- */
  @page {
    size: A4;
    margin: 20mm 15mm 25mm 15mm;
    background-color: #ffffff;
  }

  * { margin: 0; padding: 0; box-sizing: border-box; }

  body {
    font-family: 'Inter', 'Segoe UI', 'Helvetica Neue', Arial, sans-serif;
    font-size: 10pt; /* Diperbesar sedikit agar lebih nyaman dibaca */
    color: #334155;
    line-height: 1.6;
    background-color: #ffffff;
  }

  /* ---- HEADER ---- */
  .header {
    display: table;
    width: 100%;
    margin-bottom: 35px;
    padding-bottom: 25px;
    border-bottom: 2px solid #e2e8f0;
  }
  .header-left {
    display: table-cell;
    vertical-align: top;
  }
  .header-right {
    display: table-cell;
    vertical-align: top;
    text-align: right;
  }

  .brand-title {
    font-size: 28pt;
    font-weight: 800;
    color: #4f46e5;
    letter-spacing: -0.5px;
    line-height: 1;
    margin-bottom: 6px;
  }
  .brand-tagline {
    font-size: 9pt;
    color: #64748b;
    letter-spacing: 0.3px;
    font-weight: 500;
  }

  .meta-table {
    display: inline-table;
    text-align: right;
    border-spacing: 0 8px; /* Memberi jarak baris pada info meta */
  }
  .meta-table td {
    padding-left: 20px;
  }
  .meta-lbl {
    font-size: 7.5pt;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #94a3b8;
    font-weight: 700;
  }
  .meta-val {
    font-size: 9.5pt;
    color: #1e293b;
    font-weight: 600;
  }

  /* ---- SUMMARY HERO ---- */
  .hero {
    background: #f8fafc;
    border-left: 5px solid #4f46e5;
    border-radius: 8px;
    padding: 20px 25px;
    margin-bottom: 35px;
    display: table;
    width: 100%;
  }
  .hero-left {
    display: table-cell;
    vertical-align: middle;
  }
  .hero-right {
    display: table-cell;
    vertical-align: middle;
    text-align: right;
  }
  .hero-caption {
    display: block;
    font-size: 8pt;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #64748b;
    font-weight: 700;
    margin-bottom: 4px;
  }
  .hero-amount {
    font-size: 24pt;
    font-weight: 800;
    color: #1e293b;
    letter-spacing: -0.5px;
  }

  /* ---- TABLE INVOICE UTAMA ---- */
  .invoice-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
  }
  .invoice-table thead th {
    background: #f1f5f9;
    padding: 14px 16px;
    text-align: left;
    font-size: 8pt;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #475569;
    font-weight: 700;
    border-bottom: 2px solid #cbd5e1;
  }
  .invoice-table tbody .main-row td {
    padding: 18px 16px;
    border-bottom: 1px solid #e2e8f0;
    font-size: 9.5pt;
    color: #334155;
    vertical-align: middle;
  }
  
  .inv-no {
    font-weight: 700;
    color: #4f46e5;
    font-size: 9.5pt;
  }
  .student-name {
    font-weight: 600;
    color: #0f172a;
    display: block;
    margin-bottom: 4px;
  }
  .desc-text {
    color: #64748b;
    font-size: 8.5pt;
    line-height: 1.5;
  }

  .badge {
    display: inline-block;
    padding: 5px 14px;
    border-radius: 20px;
    font-size: 7.5pt;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  .badge-lunas  { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
  .badge-belum  { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }

  .amount {
    font-weight: 700;
    text-align: right;
    white-space: nowrap;
    color: #1e293b;
  }

  /* ---- SCHEDULE DETAIL ROWS ---- */
  .detail-row td {
    padding: 0 !important;
    border-bottom: 2px solid #e2e8f0 !important;
  }
  .detail-wrapper {
    background: #fafafa;
    padding: 15px 16px 15px 40px;
    border-left: 3px solid #cbd5e1;
  }
  .detail-label {
    font-size: 7.5pt;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #64748b;
    font-weight: 700;
    margin-bottom: 10px;
  }
  .detail-mini {
    width: 100%;
    border-collapse: collapse;
  }
  .detail-mini td {
    padding: 6px 10px;
    font-size: 8.5pt;
    border-bottom: 1px dashed #e2e8f0;
  }
  .detail-mini tr:last-child td {
    border-bottom: none;
  }
  .detail-mini td.title-col { color: #334155; font-weight: 600; }
  .detail-mini td.time-col { color: #64748b; }
  .detail-mini td.dur-col { color: #64748b; }
  .detail-mini td.rate-col { color: #64748b; }
  .detail-mini td.total-col  { text-align: right; font-weight: 700; color: #1e293b; }

  /* ---- GRAND TOTAL ---- */
  .grand-total-row td {
    padding: 20px 16px !important;
    background: #ffffff;
  }
  .grand-total-row .gt-label {
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 9pt;
    color: #475569;
    font-weight: 700;
  }
  .grand-total-row .gt-amount {
    text-align: right;
    font-size: 14pt;
    color: #4f46e5;
    font-weight: 800;
    letter-spacing: -0.3px;
  }

  /* ---- FOOTER ---- */
  .footer {
    margin-top: 50px;
    padding-top: 20px;
    border-top: 1px solid #e2e8f0;
    text-align: center;
    font-size: 8pt;
    color: #94a3b8;
    line-height: 1.8;
  }
  .footer strong {
    color: #475569;
    font-weight: 700;
  }
  
  /* ---- PAGE BREAK ---- */
  .page-break { page-break-before: always; }
</style>
</head>
<body>

{{-- ========== COVER ========== --}}
<div class="header">
  <div class="header-left">
    <div class="brand-title">INVOICE</div>
    <div class="brand-tagline">{{ $teacher->name }} &middot; Lenbee LMS</div>
  </div>
  <div class="header-right">
    <table class="meta-table">
      <tr>
        <td class="meta-lbl">Periode</td>
        <td class="meta-val">{{ \Carbon\Carbon::parse($from)->translatedFormat('d M Y') }} — {{ \Carbon\Carbon::parse($to)->translatedFormat('d M Y') }}</td>
      </tr>
      <tr>
        <td class="meta-lbl">Tanggal Cetak</td>
        <td class="meta-val">{{ now()->translatedFormat('d M Y, H:i') }} WIB</td>
      </tr>
      <tr>
        <td class="meta-lbl">Jumlah Invoice</td>
        <td class="meta-val">{{ $invoices->count() }} invoice</td>
      </tr>
    </table>
  </div>
</div>

{{-- ========== TOTAL SUMMARY ========== --}}
@php $grandTotal = $invoices->sum(fn($i) => $i->total_amount ?? $i->amount ?? 0); @endphp
<div class="hero">
  <div class="hero-left">
    <span class="hero-caption">Total Keseluruhan</span>
  </div>
  <div class="hero-right">
    <span class="hero-amount">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
  </div>
</div>

{{-- ========== INVOICE TABLE ========== --}}
<table class="invoice-table">
  <thead>
    <tr>
      <th width="20%">No. Invoice</th>
      <th width="28%">Siswa & Keterangan</th>
      <th width="15%" style="text-align:center;">Status</th>
      <th width="20%" style="text-align:right">Jumlah</th>
    </tr>
  </thead>
  <tbody>
    @foreach($invoices as $inv)
    {{-- Baris utama invoice --}}
    <tr class="main-row" @if($inv->schedules->isNotEmpty()) style="border-bottom: none;" @endif>
      <td><span class="inv-no">{{ $inv->invoice_number }}</span></td>
      <td>
        <span class="student-name">{{ $inv->student->name ?? '—' }}</span>
        <div class="desc-text">{{ Str::limit($inv->description, 60) }}</div>
      </td>
      <td style="text-align:center;">
        <span class="badge {{ $inv->isPaid() ? 'badge-lunas' : 'badge-belum' }}">
          {{ $inv->isPaid() ? 'Lunas' : 'Belum Bayar' }}
        </span>
      </td>
      <td class="amount">Rp {{ number_format($inv->total_amount ?? $inv->amount ?? 0, 0, ',', '.') }}</td>
    </tr>

    {{-- Rincian jadwal per invoice (Jika Ada) --}}
    @if($inv->schedules->isNotEmpty())
    <tr class="detail-row">
      <td colspan="4">
        <div class="detail-wrapper">
          <div class="detail-label">Rincian Sesi</div>
          <table class="detail-mini">
            @foreach($inv->schedules as $sch)
            <tr>
              <td width="35%" class="title-col">{{ $sch->title }}</td>
              <td width="20%" class="time-col">{{ $sch->start_time?->format('d/m/Y H:i') ?? '—' }}</td>
              <td width="10%" class="dur-col">{{ $sch->duration }} jam</td>
              <td width="20%" class="rate-col">Rp {{ number_format($sch->hourly_rate ?? 0, 0, ',', '.') }}/jam</td>
              <td width="15%" class="total-col">Rp {{ number_format($sch->total_fee, 0, ',', '.') }}</td>
            </tr>
            @endforeach
          </table>
        </div>
      </td>
    </tr>
    @endif
    @endforeach

    {{-- Grand Total --}}
    <tr class="grand-total-row">
      <td colspan="2"><span class="gt-label">Total Keseluruhan</span></td>
      <td colspan="2"><div class="gt-amount">Rp {{ number_format($grandTotal, 0, ',', '.') }}</div></td>
    </tr>
  </tbody>
</table>

{{-- ========== FOOTER ========== --}}
<div class="footer">
  Dokumen ini dicetak otomatis oleh <strong>Lenbee LMS</strong> pada {{ now()->translatedFormat('d F Y, H:i') }} WIB<br>
  Semua invoice dalam dokumen ini telah direkapitulasi secara otomatis oleh sistem.
</div>

</body>
</html>