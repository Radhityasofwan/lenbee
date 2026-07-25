<!DOCTYPE html>
<html lang="id">
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <title>Mulai Langganan — Lenbee LMS</title>

 <link rel="preconnect" href="https://fonts.bunny.net">
 <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700,800&display=swap" rel="stylesheet"/>

 <style>
 /* ============================================================
  LENBEE REGISTER — Redesigned Pricelist
  ============================================================ */
 *,::before,::after{box-sizing:border-box;margin:0;padding:0}
 html{scroll-behavior:smooth}
 body{
  font-family:'Poppins','Segoe UI',system-ui,sans-serif;
  color:#4A3728;background:#F5F0EA;line-height:1.6;
  -webkit-font-smoothing:antialiased;
  background-image:radial-gradient(circle,#e8ddd0 1px,transparent 1px);
  background-size:32px 32px;
 }
 :root{
  --oak:#C4A882;--walnut:#A88B6A;
  --grad-oak:linear-gradient(135deg,#C4A882,#A88B6A);
  --text:#4A3728;--muted:#8B7355;
  --white:#FEFCFA;
  --shadow:0 4px 24px rgba(74,55,40,.07);
  --shadow-lg:0 12px 48px rgba(74,55,40,.1);
  --radius:20px;--radius-lg:28px;
 }

 /* ─── NAV ─── */
 .nav{position:sticky;top:0;z-index:50;background:rgba(248,243,236,.94);backdrop-filter:blur(10px);border-bottom:1px solid rgba(0,0,0,.05)}
 .nav-inner{display:flex;align-items:center;justify-content:space-between;height:58px;max-width:1160px;margin:0 auto;padding:0 20px}
 .nav-brand{display:flex;align-items:center;gap:10px;text-decoration:none;font-weight:800;font-size:1.15rem;color:var(--text)}
 .nav-icon{width:36px;height:36px;border-radius:12px;background:var(--grad-oak);display:grid;place-items:center;font-size:1.1rem;color:#fff;flex-shrink:0}
 .nav-links a{text-decoration:none;font-size:.85rem;font-weight:600;color:var(--muted);transition:color .2s}
 .nav-links a:hover{color:var(--oak)}

 /* ─── LAYOUT WRAPPER ─── */
 .wrap{max-width:1160px;margin:0 auto;padding:0 16px}
 @media(min-width:640px){.wrap{padding:0 24px}}

 /* ─── SECTION HEADER ─── */
 .sec-head{text-align:center;padding:40px 0 0}
 .sec-head h1{font-size:clamp(1.5rem,4vw,2rem);font-weight:800;letter-spacing:-.5px;margin-bottom:8px;color:var(--text)}
 .sec-head h1 span{background:linear-gradient(135deg,#C4A882,#A88B6A);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
 .sec-head p{color:var(--muted);font-size:.95rem;font-weight:500;max-width:500px;margin:0 auto 28px}

 /* ─── DURATION SWITCHER ─── */
 .dur-wrap{display:flex;justify-content:center;margin-bottom:36px}
 .dur-tabs{display:inline-flex;background:#EDE6DC;border-radius:50px;padding:5px;gap:4px;flex-wrap:wrap;justify-content:center}
 .dur-tab{padding:8px 14px;border-radius:50px;border:none;font-family:inherit;font-size:.78rem;font-weight:700;cursor:pointer;transition:all .22s ease;color:var(--muted);background:transparent;line-height:1.3;text-align:center;white-space:nowrap}
 .dur-tab .save-hint{display:block;font-size:.65rem;font-weight:600;opacity:.75;margin-top:1px}
 .dur-tab.active{background:var(--white);color:var(--text);box-shadow:0 2px 10px rgba(74,55,40,.12)}
 .dur-tab.active .save-hint{color:#16A34A;opacity:1}
 @media(max-width:480px){.dur-tab{padding:7px 10px;font-size:.72rem}.dur-tab .save-hint{display:none}}

 /* ─── PRICING GRID ─── */
 .pricing-grid{
  display:grid;
  grid-template-columns:1fr;
  gap:16px;
  margin-bottom:20px;
 }
 @media(min-width:580px){.pricing-grid{grid-template-columns:1fr 1fr;gap:18px}}
 @media(min-width:1024px){.pricing-grid{grid-template-columns:repeat(4,1fr);gap:20px;align-items:start}}

 /* ─── PRICE CARD ─── */
 .pc{
  --clr:#F97316;--clr-bg:#FFF7ED;--clr-lite:#FED7AA;--clr-mid:#FB923C;
  background:var(--white);
  border-radius:var(--radius-lg);
  border:2px solid #EDE6DC;
  box-shadow:var(--shadow);
  transition:transform .22s ease, box-shadow .22s ease, border-color .22s ease;
  cursor:pointer;
  position:relative;
  overflow:hidden;
  display:flex;flex-direction:column;
 }
 .pc:hover{transform:translateY(-5px);box-shadow:var(--shadow-lg);border-color:var(--clr-lite)}
 .pc.selected{border-color:var(--clr);box-shadow:0 0 0 4px color-mix(in srgb,var(--clr) 12%,transparent),var(--shadow-lg)}
 .pc.pc--popular{
  border-color:var(--clr);
  border-width:2.5px;
  box-shadow:0 0 0 3px color-mix(in srgb,var(--clr) 15%,transparent),var(--shadow-lg);
 }
 @media(min-width:1024px){.pc.pc--popular{transform:scale(1.025)}.pc.pc--popular:hover{transform:scale(1.025) translateY(-5px)}}

 /* Popular ribbon */
 .pc-ribbon{
  position:absolute;top:0;right:0;
  background:var(--clr);color:#fff;
  font-size:.62rem;font-weight:800;letter-spacing:.6px;text-transform:uppercase;
  padding:5px 14px 5px 18px;
  border-bottom-left-radius:14px;
  line-height:1.2;text-align:center;
 }

 /* Card header */
 .pc-head{
  background:var(--clr-bg);
  padding:20px 20px 16px;
  border-bottom:1.5px solid var(--clr-lite);
  display:flex;align-items:center;gap:14px;
 }
 .pc-emoji{
  width:48px;height:48px;flex-shrink:0;
  background:var(--white);border-radius:14px;
  display:grid;place-items:center;
  font-size:1.5rem;
  box-shadow:0 2px 8px rgba(0,0,0,.06);
 }
 .pc-tag{font-size:.68rem;font-weight:800;text-transform:uppercase;letter-spacing:.7px;color:var(--clr);margin-bottom:1px}
 .pc-name{font-size:1.1rem;font-weight:800;color:var(--text);letter-spacing:-.2px}
 .pc-desc{font-size:.75rem;color:var(--muted);font-weight:500;margin-top:1px}

 /* Target user strip */
 .pc-target{
  padding:9px 20px;
  background:var(--clr-bg);
  font-size:.75rem;font-weight:600;color:var(--muted);
  border-bottom:1.5px dashed var(--clr-lite);
  display:flex;align-items:center;gap:6px;
 }
 .pc-target-dot{width:6px;height:6px;border-radius:50%;background:var(--clr);flex-shrink:0}

 /* Pricing block */
 .pc-price-block{padding:20px 20px 14px;flex:1}

 /* Strikethrough original price */
 .pc-orig{
  font-size:.82rem;font-weight:600;
  color:#B0A090;text-decoration:line-through;
  min-height:1.4em;margin-bottom:4px;
  display:flex;align-items:center;gap:6px;
 }
 .pc-orig-label{font-size:.68rem;font-weight:500;text-decoration:none;color:#B0A090;font-style:italic}

 /* Main price */
 .pc-main{display:flex;align-items:flex-end;gap:4px;margin-bottom:4px;line-height:1}
 .pc-amount{font-size:clamp(1.6rem,4vw,2rem);font-weight:900;color:var(--text);letter-spacing:-1px}
 .pc-unit{font-size:.8rem;font-weight:600;color:var(--muted);padding-bottom:4px}

 /* Period note */
 .pc-period{font-size:.73rem;color:var(--muted);font-weight:500;margin-bottom:12px}
 .pc-period strong{color:var(--text);font-weight:700}

 /* Savings pill */
 .pc-savings{
  display:inline-flex;align-items:center;gap:6px;
  background:var(--clr-bg);
  border:1.5px solid var(--clr-lite);
  border-radius:50px;
  padding:5px 12px;
  font-size:.73rem;font-weight:800;color:var(--clr);
  margin-bottom:16px;
  transition:all .2s;
 }
 .pc-savings-pct{
  background:var(--clr);color:#fff;
  border-radius:50px;padding:1px 8px;
  font-size:.65rem;font-weight:800;
 }
 .pc-no-savings{
  display:inline-flex;align-items:center;gap:5px;
  font-size:.72rem;color:var(--muted);font-weight:500;margin-bottom:16px;
 }

 /* Feature list */
 .pc-feats{list-style:none;margin-bottom:18px;display:flex;flex-direction:column;gap:7px}
 .pc-feats li{
  display:flex;align-items:flex-start;gap:9px;
  font-size:.82rem;color:#5A4535;font-weight:500;line-height:1.45;
 }
 .pc-check{
  width:18px;height:18px;flex-shrink:0;margin-top:1px;
  border-radius:50%;background:var(--clr);
  display:grid;place-items:center;
 }
 .pc-check svg{width:10px;height:10px;stroke:#fff;stroke-width:2.5;fill:none}

 /* CTA button */
 .pc-cta{
  display:block;width:100%;
  padding:12px 16px;
  border:none;border-radius:14px;
  background:var(--clr);color:#fff;
  font-family:inherit;font-size:.88rem;font-weight:700;
  cursor:pointer;transition:all .2s ease;
  letter-spacing:-.1px;
  margin-top:auto;
 }
 .pc-cta:hover{opacity:.9;transform:translateY(-1px);box-shadow:0 4px 16px rgba(0,0,0,.15)}
 .pc-cta:active{transform:translateY(0)}

 /* ─── TRUST BAR ─── */
 .trust-bar{
  display:flex;flex-wrap:wrap;justify-content:center;gap:8px 24px;
  padding:20px 0 36px;
  border-top:1.5px dashed #E0D5C8;
  margin-top:8px;
 }
 .trust-item{display:flex;align-items:center;gap:7px;font-size:.78rem;font-weight:600;color:var(--muted)}
 .trust-item-icon{font-size:1rem}

 /* ─── FORM SECTION ─── */
 .form-section{padding:0 0 56px}
 .form-panel{
  background:var(--white);border-radius:var(--radius-lg);
  padding:28px 20px;box-shadow:var(--shadow-lg);
  position:relative;overflow:hidden;
  max-width:700px;margin:0 auto;
 }
 .form-panel::before{content:'';position:absolute;top:0;left:0;right:0;height:4px;background:var(--grad-oak)}
 .form-panel h2{font-size:1.25rem;font-weight:800;margin-bottom:4px;color:var(--text)}
 .form-panel .sub{font-size:.85rem;color:var(--muted);margin-bottom:22px;font-weight:500}
 .form-row{display:grid;grid-template-columns:1fr;gap:14px;margin-bottom:14px}
 .fg label{display:block;font-size:.8rem;font-weight:700;margin-bottom:5px;color:var(--text)}
 .fg input,.fg select,.fg textarea{
  width:100%;padding:11px 14px;
  border:1.5px solid #E8DFD0;border-radius:13px;
  font-size:.9rem;font-family:inherit;color:var(--text);
  background:#F8F3EC;outline:none;
  transition:border-color .2s,box-shadow .2s;
 }
 .fg input:focus,.fg select:focus,.fg textarea:focus{
  border-color:var(--oak);box-shadow:0 0 0 3px rgba(196,168,130,.12);background:var(--white);
 }
 .fg textarea{resize:vertical;min-height:80px}
 .fg .hint{font-size:.73rem;color:var(--muted);margin-top:3px}
 .pkg-dur-box{
  display:grid;grid-template-columns:1fr;gap:12px;
  padding:16px;border-radius:16px;
  background:#F5F0EA;border:1.5px dashed #D4C4B0;margin-bottom:14px;
 }

 /* Estimasi preview */
 .price-preview{
  background:#F0EAE0;border:2px solid #D4C4B0;border-radius:13px;
  padding:12px 14px;font-weight:800;text-align:center;
  font-size:1.15rem;color:var(--text);transition:all .2s;
  min-height:50px;display:grid;place-items:center;
 }

 /* Breakdown card */
 .pbd{border-radius:16px;overflow:hidden;border:2px solid #BBF7D0;background:#FAFFFE;box-shadow:0 2px 12px rgba(22,163,74,.07);margin-bottom:16px}
 .pbd-head{background:linear-gradient(135deg,#4A3728,#6B5548);color:#fff;padding:11px 16px;font-size:.78rem;font-weight:700;display:flex;justify-content:space-between;align-items:center;gap:8px}
 .pbd-head span{opacity:.75;font-weight:500}
 .pbd-rows{padding:12px 16px 10px;display:flex;flex-direction:column;gap:0}
 .pbd-row{display:flex;justify-content:space-between;align-items:center;padding:6px 0;font-size:.82rem;color:#6B5B4A;font-weight:500;border-bottom:1px dashed #EDE6DC}
 .pbd-row:last-child{border-bottom:none;font-weight:800;font-size:.88rem;color:var(--text);padding-top:8px}
 .pbd-strike{text-decoration:line-through;color:#B0A090}
 .pbd-save{
  background:linear-gradient(135deg,#DCFCE7,#F0FFF4);
  border-top:2px solid #BBF7D0;padding:12px 16px;
  display:flex;align-items:center;gap:10px;
 }
 .pbd-save-icon{font-size:1.5rem;flex-shrink:0}
 .pbd-save-lbl{font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#16A34A;opacity:.8}
 .pbd-save-amt{font-size:1.15rem;font-weight:900;color:#16A34A;letter-spacing:-.5px;line-height:1.2}
 .pbd-save-pill{background:#16A34A;color:#fff;border-radius:50px;padding:4px 14px;font-size:.7rem;font-weight:800;text-transform:uppercase;letter-spacing:.4px;white-space:nowrap;flex-shrink:0;margin-left:auto}
 .pbd-nodiscount{padding:10px 16px;background:#FFF8F0;border-top:1px solid #F0E0CC;font-size:.78rem;color:#8B7355;font-weight:500;text-align:center}

 /* Submit */
 .btn-submit{
  display:flex;align-items:center;justify-content:center;gap:8px;
  width:100%;padding:14px 20px;border:none;border-radius:14px;
  background:var(--grad-oak);color:#fff;
  font-family:inherit;font-size:.95rem;font-weight:700;
  cursor:pointer;transition:transform .2s,box-shadow .2s;
 }
 .btn-submit:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(196,168,130,.35)}
 .form-footer{text-align:center;margin-top:16px;font-size:.84rem;color:var(--muted)}
 .form-footer a{color:var(--oak);text-decoration:none;font-weight:700}

 /* ─── BG DECO ─── */
 .bg-deco{position:fixed;inset:0;overflow:hidden;pointer-events:none;z-index:-1}
 .bg-blob{position:absolute;border-radius:50%;opacity:.06}
 .bb1{width:360px;height:360px;background:#C4A882;top:-100px;right:-80px}
 .bb2{width:280px;height:280px;background:#D4B89A;bottom:-80px;left:-70px}

 /* ─── REVEAL ANIMATION ─── */
 .reveal{opacity:0;transform:translateY(18px);transition:opacity .5s ease,transform .5s ease}
 .reveal.visible{opacity:1;transform:translateY(0)}

 @media(min-width:500px){
  .form-row{grid-template-columns:1fr 1fr}
  .pkg-dur-box{grid-template-columns:1fr 1fr}
  .form-panel{padding:32px 28px}
 }
 @media(min-width:768px){.form-panel{padding:36px 32px}}
 </style>
</head>
<body>

<div class="bg-deco"><div class="bg-blob bb1"></div><div class="bg-blob bb2"></div></div>

{{-- NAV --}}
<nav class="nav">
 <div class="nav-inner">
  <a href="/" class="nav-brand">
   <span class="nav-icon">🐝</span>Lenbee
  </a>
  <div class="nav-links"><a href="/">← Beranda</a></div>
 </div>
</nav>

{{-- DATA --}}
@php
$pricing = [
 'D' => [
  'name'    => 'Paket D',
  'tag'     => 'Basic',
  'desc'    => 'Perorangan & Individual',
  'target'  => 'Guru privat & tutor mandiri',
  'emoji'   => '📚',
  'clr'     => '#F97316',
  'clr_bg'  => '#FFF7ED',
  'clr_lite'=> '#FED7AA',
  'popular' => false,
  'badge'   => null,
  'm1' => 35000, 'm3' => 90000, 'm6' => 162000, 'm12' => 250000,
  'features'=> ['1 Akun Teacher','Student Tak Terbatas','Materi & Tugas Dasar','Penilaian Otomatis'],
 ],
 'C' => [
  'name'    => 'Paket C',
  'tag'     => 'Privat',
  'desc'    => 'Les Privat & Tutor Aktif',
  'target'  => 'Tutor dengan banyak murid',
  'emoji'   => '⭐',
  'clr'     => '#7C3AED',
  'clr_bg'  => '#F5F3FF',
  'clr_lite'=> '#DDD6FE',
  'popular' => true,
  'badge'   => 'Paling Populer',
  'm1' => 50000, 'm3' => 135000, 'm6' => 240000, 'm12' => 350000,
  'features'=> ['Semua Paket D','Akun Parent (Ortu)','Sertifikat Otomatis','Gamifikasi Misi'],
 ],
 'B' => [
  'name'    => 'Paket B',
  'tag'     => 'Lembaga',
  'desc'    => 'Kursus & Bimbel',
  'target'  => 'Lembaga kursus & bimbel',
  'emoji'   => '🏫',
  'clr'     => '#1D4ED8',
  'clr_bg'  => '#EFF6FF',
  'clr_lite'=> '#BFDBFE',
  'popular' => false,
  'badge'   => null,
  'm1' => 90000, 'm3' => 243000, 'm6' => 432000, 'm12' => 699000,
  'features'=> ['Semua Paket C','Akun Owner/Admin','Multi Guru','Sistem Invoice'],
 ],
 'A' => [
  'name'    => 'Paket A',
  'tag'     => 'Sekolah',
  'desc'    => 'Yayasan & Sekolah Formal',
  'target'  => 'Sekolah & yayasan besar',
  'emoji'   => '🏛️',
  'clr'     => '#059669',
  'clr_bg'  => '#ECFDF5',
  'clr_lite'=> '#A7F3D0',
  'popular' => false,
  'badge'   => null,
  'm1' => 140000, 'm3' => 378000, 'm6' => 672000, 'm12' => 1199999,
  'features'=> ['Semua Paket B','Multi-Tenant','Dashboard Super Admin','Laporan Lintas Cabang'],
 ],
];
@endphp

{{-- ===== PRICING SECTION ===== --}}
<section class="wrap">

 {{-- Header --}}
 <div class="sec-head">
  <h1>Pilih Paket <span>yang Tepat</span> untuk Anda</h1>
  <p>Semakin panjang langganan, semakin besar hemat yang Anda dapatkan. Klik paket untuk lanjut ke formulir.</p>
 </div>

 {{-- Duration Switcher --}}
 <div class="dur-wrap">
  <div class="dur-tabs" role="tablist" aria-label="Pilih Durasi">
   <button class="dur-tab" role="tab" data-dur="m1" onclick="switchDur('m1')">
    1 Bulan
    <span class="save-hint">Harga normal</span>
   </button>
   <button class="dur-tab" role="tab" data-dur="m3" onclick="switchDur('m3')">
    3 Bulan
    <span class="save-hint">Hemat s/d 14%</span>
   </button>
   <button class="dur-tab" role="tab" data-dur="m6" onclick="switchDur('m6')">
    6 Bulan
    <span class="save-hint">Hemat s/d 23%</span>
   </button>
   <button class="dur-tab active" role="tab" data-dur="m12" onclick="switchDur('m12')">
    12 Bulan 🔥
    <span class="save-hint">Hemat s/d 42%</span>
   </button>
  </div>
 </div>

 {{-- Cards --}}
 <div class="pricing-grid">
  @foreach($pricing as $key => $p)
  @php
   $perMo12  = round($p['m12'] / 12);
   $origPerMo= $p['m1'];
   $orig12   = $p['m1'] * 12;
   $saved12  = $orig12 - $p['m12'];
   $pct12    = round($saved12 / $orig12 * 100);
  @endphp
  <div class="pc {{ $p['popular'] ? 'pc--popular' : '' }} reveal"
       id="pcard-{{ $key }}"
       role="button" tabindex="0"
       aria-label="Pilih {{ $p['name'] }}"
       style="--clr:{{ $p['clr'] }};--clr-bg:{{ $p['clr_bg'] }};--clr-lite:{{ $p['clr_lite'] }}"
       onclick="selectPkg('{{ $key }}')"
       onkeydown="if(event.key==='Enter'||event.key===' ')selectPkg('{{ $key }}')">

   {{-- Popular ribbon --}}
   @if($p['popular'])
   <div class="pc-ribbon">⭐ {{ $p['badge'] }}</div>
   @endif

   {{-- Header --}}
   <div class="pc-head">
    <div class="pc-emoji">{{ $p['emoji'] }}</div>
    <div>
     <div class="pc-tag">{{ $p['tag'] }}</div>
     <div class="pc-name">{{ $p['name'] }}</div>
     <div class="pc-desc">{{ $p['desc'] }}</div>
    </div>
   </div>

   {{-- Target user --}}
   <div class="pc-target">
    <span class="pc-target-dot"></span>
    {{ $p['target'] }}
   </div>

   {{-- Pricing block --}}
   <div class="pc-price-block">

    {{-- Strikethrough --}}
    <div class="pc-orig" id="pc-orig-{{ $key }}">
     Rp {{ number_format($origPerMo, 0, ',', '.') }}/bln
     <span class="pc-orig-label">(harga normal)</span>
    </div>

    {{-- Main price --}}
    <div class="pc-main">
     <span class="pc-amount" id="pc-amount-{{ $key }}">
      Rp {{ number_format($perMo12, 0, ',', '.') }}
     </span>
     <span class="pc-unit">/bln</span>
    </div>

    {{-- Period note --}}
    <div class="pc-period" id="pc-period-{{ $key }}">
     Total tahunan <strong>Rp {{ number_format($p['m12'], 0, ',', '.') }}</strong>
    </div>

    {{-- Savings pill --}}
    <div id="pc-savings-wrap-{{ $key }}">
     <div class="pc-savings">
      🎉 Hemat Rp {{ number_format($saved12, 0, ',', '.') }}
      <span class="pc-savings-pct">{{ $pct12 }}% OFF</span>
     </div>
    </div>

    {{-- Features --}}
    <ul class="pc-feats">
     @foreach($p['features'] as $f)
     <li>
      <span class="pc-check">
       <svg viewBox="0 0 12 12"><polyline points="2,6 5,9 10,3"/></svg>
      </span>
      {{ $f }}
     </li>
     @endforeach
    </ul>

    {{-- CTA --}}
    <button class="pc-cta" type="button">
     Pilih {{ $p['name'] }} →
    </button>

   </div>{{-- /pc-price-block --}}
  </div>{{-- /pc --}}
  @endforeach
 </div>{{-- /pricing-grid --}}

 {{-- Trust signals --}}
 <div class="trust-bar">
  <div class="trust-item"><span class="trust-item-icon">⚡</span> Setup dalam 1 hari kerja</div>
  <div class="trust-item"><span class="trust-item-icon">💬</span> Support via WhatsApp</div>
  <div class="trust-item"><span class="trust-item-icon">🔓</span> Tanpa kontrak jangka panjang</div>
  <div class="trust-item"><span class="trust-item-icon">🛡️</span> Data siswa aman & terisolasi</div>
  <div class="trust-item"><span class="trust-item-icon">🎓</span> Migrasi data dibantu tim kami</div>
 </div>

</section>

{{-- ===== FORM ===== --}}
<section class="form-section wrap" id="form-section">
 <div class="form-panel reveal">
  <h2>📋 Formulir Pendaftaran</h2>
  <p class="sub">Isi data Anda — tim kami akan menghubungi via WhatsApp untuk konfirmasi &amp; aktivasi akun.</p>

  <form id="reg-form" onsubmit="return handleSubmit(event)">

   <div class="form-row">
    <div class="fg">
     <label for="name">Nama Lengkap (Owner/PIC)</label>
     <input type="text" id="name" name="name" required placeholder="Nama Anda">
    </div>
    <div class="fg">
     <label for="org">Nama Instansi / E-Course</label>
     <input type="text" id="org" name="org" required placeholder="Merek atau lembaga Anda">
    </div>
   </div>

   <div class="form-row">
    <div class="fg">
     <label for="email">Email Aktif</label>
     <input type="email" id="email" name="email" required placeholder="email@contoh.com">
    </div>
    <div class="fg">
     <label for="whatsapp">No. WhatsApp</label>
     <input type="tel" id="whatsapp" name="whatsapp" required placeholder="62812xxxx">
     <p class="hint">Awali dengan 62 (tanpa 0 atau +).</p>
    </div>
   </div>

   <div class="pkg-dur-box">
    <div class="fg">
     <label for="package">Paket</label>
     <select id="package" name="package" required onchange="updateFormPrice()">
      <option value="" disabled selected>-- Pilih --</option>
      <option value="D">Paket D — Basic</option>
      <option value="C">Paket C — Privat</option>
      <option value="B">Paket B — Lembaga</option>
      <option value="A">Paket A — Sekolah</option>
     </select>
    </div>
    <div class="fg">
     <label for="duration">Durasi</label>
     <select id="duration" name="duration" required onchange="updateFormPrice()">
      <option value="" disabled selected>-- Pilih --</option>
      <option value="m1">1 Bulan</option>
      <option value="m3">3 Bulan</option>
      <option value="m6">6 Bulan</option>
      <option value="m12">12 Bulan (Tahunan)</option>
     </select>
    </div>
   </div>

   {{-- Estimasi + Breakdown --}}
   <div style="margin-bottom:16px">
    <label class="fg" style="display:block;font-size:.8rem;font-weight:700;margin-bottom:6px;color:var(--text)">Estimasi Tagihan</label>
    <div class="price-preview" id="price_preview">Pilih paket &amp; durasi</div>
    <div id="pbd-wrap" style="margin-top:10px;display:none"></div>
   </div>

   <div class="fg" style="margin-bottom:18px">
    <label for="notes">Pesan Tambahan (Opsional)</label>
    <textarea id="notes" name="notes" placeholder="Punya request domain khusus atau bantuan migrasi data?"></textarea>
   </div>

   <button type="submit" class="btn-submit">
    <span>💬</span> Kirim via WhatsApp
   </button>
  </form>

  <p class="form-footer">
   Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini →</a>
  </p>
 </div>
</section>

<script>
var PRICING = @json($pricing);
var fmt     = new Intl.NumberFormat('id-ID');
var curDur  = 'm12';

var DUR_MONTHS = { m1:1, m3:3, m6:6, m12:12 };
var DUR_LABEL  = { m1:'1 Bulan', m3:'3 Bulan', m6:'6 Bulan', m12:'12 Bulan (Tahunan)' };
var DUR_SHORT  = { m1:'1 bln', m3:'3 bln', m6:'6 bln', m12:'per tahun' };

/* ── Duration switcher ── */
function switchDur(dur) {
  curDur = dur;
  document.querySelectorAll('.dur-tab').forEach(function(b) {
    b.classList.toggle('active', b.dataset.dur === dur);
    b.setAttribute('aria-selected', b.dataset.dur === dur ? 'true' : 'false');
  });
  refreshAllCards();
  // Sync form select
  var durSel = document.getElementById('duration');
  if (durSel) { durSel.value = dur; updateFormPrice(); }
}

/* ── Refresh all card prices ── */
function refreshAllCards() {
  var months = DUR_MONTHS[curDur];
  Object.keys(PRICING).forEach(function(key) {
    var p      = PRICING[key];
    var total  = p[curDur];
    var perMo  = Math.round(total / months);
    var origTot = p['m1'] * months;
    var saved   = origTot - total;
    var pct     = saved > 0 ? Math.round(saved / origTot * 100) : 0;

    // Strikethrough — only show when there's a real discount
    var origEl = document.getElementById('pc-orig-' + key);
    if (origEl) {
      if (saved > 0) {
        origEl.style.visibility = 'visible';
        origEl.style.height = '';
      } else {
        origEl.style.visibility = 'hidden';
        origEl.style.height = '0';
      }
    }

    // Main price (per month)
    var amountEl = document.getElementById('pc-amount-' + key);
    if (amountEl) amountEl.textContent = 'Rp ' + fmt.format(perMo);

    // Period note
    var periodEl = document.getElementById('pc-period-' + key);
    if (periodEl) {
      var totalLabel = curDur === 'm1'
        ? 'Rp ' + fmt.format(total) + ' / bulan'
        : 'Total ' + (DUR_SHORT[curDur]) + ' <strong>Rp ' + fmt.format(total) + '</strong>';
      periodEl.innerHTML = totalLabel;
    }

    // Savings pill
    var swEl = document.getElementById('pc-savings-wrap-' + key);
    if (swEl) {
      if (saved > 0) {
        swEl.innerHTML =
          '<div class="pc-savings">'
          + '🎉 Hemat Rp ' + fmt.format(saved)
          + '<span class="pc-savings-pct">' + pct + '% OFF</span>'
          + '</div>';
      } else {
        swEl.innerHTML =
          '<div class="pc-no-savings">💡 Pilih durasi lebih panjang untuk diskon</div>';
      }
    }
  });
}

/* ── Card click: select package ── */
function selectPkg(key) {
  document.querySelectorAll('.pc').forEach(function(c) {
    c.classList.remove('selected');
    if (c.id !== 'pcard-' + key) c.style.opacity = '0.6';
    else { c.style.opacity = '1'; c.classList.add('selected'); }
  });
  document.getElementById('package').value = key;
  document.getElementById('duration').value = curDur;
  updateFormPrice();
  setTimeout(function() {
    document.getElementById('form-section').scrollIntoView({ behavior: 'smooth', block: 'start' });
  }, 60);
}

/* ── Form price breakdown ── */
function updateFormPrice() {
  var pkg  = document.getElementById('package').value;
  var dur  = document.getElementById('duration').value;
  var out  = document.getElementById('price_preview');
  var wrap = document.getElementById('pbd-wrap');

  if (!pkg || !dur || !PRICING[pkg] || !PRICING[pkg][dur]) {
    out.innerHTML = 'Pilih paket &amp; durasi';
    out.style.color = '#C4B8A8';
    wrap.style.display = 'none';
    return;
  }

  var p      = PRICING[pkg];
  var total  = p[dur];
  var months = DUR_MONTHS[dur];
  var perMo  = Math.round(total / months);
  var origTot= p['m1'] * months;
  var saved  = origTot - total;
  var pct    = origTot > 0 ? Math.round(saved / origTot * 100) : 0;

  out.innerHTML = '<span style="font-size:.72rem;font-weight:500;color:#8B7355;display:block;margin-bottom:2px">Total yang dibayar</span>'
    + 'Rp ' + fmt.format(total);
  out.style.color = '#4A3728';

  /* Breakdown */
  var h = '<div class="pbd">';

  h += '<div class="pbd-head">'
     + '<div>📦 ' + p.name + ' — ' + p.desc + '</div>'
     + '<span>' + DUR_LABEL[dur] + '</span>'
     + '</div>';

  h += '<div class="pbd-rows">';

  if (months > 1) {
    h += '<div class="pbd-row"><span>Harga normal /bulan</span><span class="pbd-strike">Rp ' + fmt.format(p['m1']) + '</span></div>';
    h += '<div class="pbd-row"><span>Harga hemat /bulan</span><span style="font-weight:700;color:#4A3728">Rp ' + fmt.format(perMo) + '</span></div>';
    h += '<div class="pbd-row"><span>Harga normal ' + months + ' bulan</span><span class="pbd-strike">Rp ' + fmt.format(origTot) + '</span></div>';
  } else {
    h += '<div class="pbd-row"><span>Harga per bulan</span><span style="font-weight:700;color:#4A3728">Rp ' + fmt.format(perMo) + '</span></div>';
  }

  h += '<div class="pbd-row"><span>Total Tagihan</span><span>Rp ' + fmt.format(total) + '</span></div>';
  h += '</div>';

  if (saved > 0) {
    h += '<div class="pbd-save">'
       + '<div class="pbd-save-icon">🎉</div>'
       + '<div><div class="pbd-save-lbl">Kamu hemat</div>'
       + '<div class="pbd-save-amt">Rp ' + fmt.format(saved) + '</div></div>'
       + '<div class="pbd-save-pill">Hemat ' + pct + '%</div>'
       + '</div>';
  } else {
    h += '<div class="pbd-nodiscount">💡 Pilih 3, 6, atau 12 bulan untuk mendapat diskon menarik.</div>';
  }

  h += '</div>';
  wrap.innerHTML = h;
  wrap.style.display = 'block';
}

/* ── WhatsApp submit ── */
function handleSubmit(e) {
  e.preventDefault();
  var name  = document.getElementById('name').value.trim();
  var email = document.getElementById('email').value.trim();
  var wa    = document.getElementById('whatsapp').value.trim();
  var org   = document.getElementById('org').value.trim();
  var pkg   = document.getElementById('package').value;
  var dur   = document.getElementById('duration').value;
  var notes = document.getElementById('notes').value.trim();

  if (!PRICING[pkg] || !PRICING[pkg][dur]) { alert('Mohon pilih paket dan durasi.'); return false; }

  var p       = PRICING[pkg];
  var total   = p[dur];
  var months  = DUR_MONTHS[dur];
  var origTot = p['m1'] * months;
  var saved   = origTot - total;
  var pct     = origTot > 0 ? Math.round(saved / origTot * 100) : 0;

  var lines = [
    '*Halo Tim Lenbee! 🚀*',
    'Saya tertarik berlangganan LMS Lenbee:',
    '',
    '👤 *Nama:* ' + name,
    '🏢 *Instansi:* ' + org,
    '📧 *Email:* ' + email,
    '📱 *WA:* ' + wa,
    '📦 *Paket:* ' + p.name + ' (' + p.desc + ')',
    '⏳ *Durasi:* ' + DUR_LABEL[dur],
    '💵 *Total:* Rp ' + fmt.format(total),
  ];
  if (saved > 0) lines.push('💰 *Hemat:* Rp ' + fmt.format(saved) + ' (' + pct + '% vs harga normal)');
  lines.push('');
  lines.push(notes ? '📝 *Catatan:* ' + notes : 'Mohon panduan setup & pembayaran. Terima kasih! 🙏');

  window.open('https://wa.me/62895383392364?text=' + encodeURIComponent(lines.join('\n')), '_blank');
  return false;
}

/* ── URL param pre-select ── */
(function() {
  var q   = new URLSearchParams(window.location.search);
  var pkg = q.get('package');
  var dur = q.get('duration');
  if (pkg && PRICING[pkg]) {
    var d = (dur && PRICING[pkg][dur]) ? dur : 'm12';
    switchDur(d);
    document.getElementById('package').value = pkg;
    document.getElementById('duration').value = d;
    updateFormPrice();
    var card = document.getElementById('pcard-' + pkg);
    if (card) { card.classList.add('selected'); card.style.opacity = '1'; }
  }
})();

/* ── Scroll reveal ── */
(function() {
  var els = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    var o = new IntersectionObserver(function(entries) {
      entries.forEach(function(en) {
        if (en.isIntersecting) { en.target.classList.add('visible'); o.unobserve(en.target); }
      });
    }, { threshold: .1 });
    els.forEach(function(el) { o.observe(el); });
  } else {
    els.forEach(function(el) { el.classList.add('visible'); });
  }
})();
</script>

</body>
</html>
