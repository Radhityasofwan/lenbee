<!DOCTYPE html>
<html lang="id">
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <title>Mulai Langganan — Lenbee LMS</title>

 {{-- Quicksand font --}}
 <link rel="preconnect" href="https://fonts.bunny.net">
 <link href="https://fonts.bunny.net/css?family=quicksand:500,600,700&display=swap" rel="stylesheet"/>

 <style>
 /* ============================================================
  LENBEE REGISTER — Zero-dependency, inline, system fonts
  Tema Ceria Pendidikan Anak | Target: <1s load
  ============================================================ */
 *,::before,::after{box-sizing:border-box;margin:0;padding:0}
 html{scroll-behavior:smooth}
 body{
  font-family:'Quicksand','Segoe UI',system-ui,-apple-system,BlinkMacSystemFont,sans-serif;
  color:#374151;background:#FFFBF5;line-height:1.7;
  -webkit-font-smoothing:antialiased;
 }
 :root{
  --coral:#FF6B6B;--coral-light:#FFE0E0;--sky:#4ECDC4;--sky-light:#D4F8F4;
  --sun:#FFE66D;--sun-light:#FFF9D4;--mint:#A8E6CF;--mint-light:#E8F8F0;
  --lavender:#C3AED6;--pink:#FF85A2;--white:#fff;
  --text:#374151;--text-muted:#6B7280;
  --radius:16px;--radius-lg:24px;--radius-xl:32px;
  --shadow:0 4px 20px rgba(0,0,0,.06);
  --shadow-lg:0 10px 40px rgba(0,0,0,.08);
 }
 .container{max-width:1100px;margin:0 auto;padding:0 20px}
 .text-center{text-align:center}
 .sr-only{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}

 /* ---------- NAV ---------- */
 .nav{position:sticky;top:0;z-index:50;background:rgba(254,249,240,.92);backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);border-bottom:1px solid rgba(0,0,0,.05)}
 .nav-inner{display:flex;align-items:center;justify-content:space-between;height:56px}
 .nav-brand{display:flex;align-items:center;gap:8px;text-decoration:none;font-weight:800;font-size:1.15rem;color:var(--text)}
 .nav-brand-icon{width:34px;height:34px;border-radius:12px;background:linear-gradient(135deg,var(--coral),var(--pink));display:grid;place-items:center;font-size:1.1rem;color:#fff}
 .nav-links{display:flex;align-items:center;gap:16px}
 .nav-links a{text-decoration:none;font-size:.85rem;font-weight:600;color:var(--text-muted)}
 .nav-links a:hover{color:var(--coral)}

 /* ---------- PRICING ---------- */
 .pricing-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin:28px 0 40px}
 .price-card{background:var(--white);border-radius:var(--radius-xl);padding:24px 20px;box-shadow:var(--shadow);text-align:center;transition:transform .2s,box-shadow .2s;position:relative;cursor:pointer;border:2px solid transparent}
 .price-card:hover{transform:translateY(-4px);box-shadow:var(--shadow-lg)}
 .price-card.selected{border-color:var(--coral);box-shadow:0 0 25px rgba(255,107,107,.15)}
 .price-card.popular{border-color:var(--coral);box-shadow:0 0 25px rgba(255,107,107,.15);transform:scale(1.03)}
 .price-card.popular:hover{transform:scale(1.03) translateY(-4px)}
 .price-badge{position:absolute;top:-12px;left:50%;transform:translateX(-50%);padding:3px 16px;border-radius:50px;font-size:.68rem;font-weight:800;text-transform:uppercase;letter-spacing:.5px;background:linear-gradient(135deg,var(--coral),var(--pink));color:#fff;white-space:nowrap}
 .price-name{font-weight:800;font-size:1.1rem;margin-bottom:2px}
 .price-desc{font-size:.78rem;color:var(--text-muted);margin-bottom:14px}
 .price-amount{font-size:2rem;font-weight:900;margin-bottom:14px}
 .price-amount small{font-size:.75rem;font-weight:500;color:var(--text-muted)}
 .price-features{list-style:none;text-align:left;margin-bottom:16px}
 .price-features li{padding:4px 0;font-size:.82rem;color:var(--text-muted);display:flex;align-items:flex-start;gap:6px}
 .price-features li::before{content:'✓';color:var(--sky);font-weight:800;flex-shrink:0}

 /* ---------- FORM ---------- */
 .form-section{padding-bottom:48px}
 .form-panel{background:var(--white);border-radius:var(--radius-xl);padding:28px 24px;box-shadow:var(--shadow-lg);position:relative;overflow:hidden;max-width:700px;margin:0 auto}
 .form-panel::before{content:'';position:absolute;top:0;left:0;right:0;height:4px;background:linear-gradient(90deg,var(--coral),var(--pink),var(--sky),var(--mint))}
 .form-panel h2{font-size:1.3rem;font-weight:900;margin-bottom:4px}
 .form-panel .sub{font-size:.88rem;color:var(--text-muted);margin-bottom:20px}
 .form-row{display:grid;grid-template-columns:1fr;gap:14px;margin-bottom:14px}
 .form-group label{display:block;font-size:.82rem;font-weight:700;margin-bottom:4px;color:var(--text)}
 .form-group input,.form-group select,.form-group textarea{width:100%;padding:10px 14px;border:1.5px solid #e5e7eb;border-radius:12px;font-size:.9rem;font-family:inherit;color:var(--text);background:#f9fafb;outline:none;transition:border-color .2s,box-shadow .2s}
 .form-group input:focus,.form-group select:focus,.form-group textarea:focus{border-color:var(--coral);box-shadow:0 0 0 3px rgba(255,107,107,.1);background:var(--white)}
 .form-group textarea{resize:vertical;min-height:80px}
 .form-group .hint{font-size:.75rem;color:var(--text-muted);margin-top:3px}
 .highlight-box{display:grid;grid-template-columns:1fr;gap:12px;padding:16px;border-radius:var(--radius);background:#fef9f0;border:1px dashed #e5d5c0;margin-bottom:14px}
 .price-preview{background:linear-gradient(135deg,#f0fdf4,#fefce8);border:2px solid #d1fae5;border-radius:14px;padding:12px 16px;font-weight:800;text-align:center;font-size:1.2rem;color:#374151;transition:all .2s}
 .btn-submit{display:inline-flex;align-items:center;justify-content:center;gap:8px;width:100%;padding:14px;border:none;border-radius:14px;background:linear-gradient(135deg,var(--coral),var(--pink));color:#fff;font-weight:700;font-size:1rem;cursor:pointer;transition:transform .2s,box-shadow .2s;font-family:inherit}
 .btn-submit:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(255,107,107,.35)}
 .form-footer{text-align:center;margin-top:16px;font-size:.85rem;color:var(--text-muted)}
 .form-footer a{color:var(--coral);text-decoration:none;font-weight:700}
 .form-footer a:hover{text-decoration:underline}

 /* ---------- BG SHAPES ---------- */
 .bg-shapes{position:fixed;inset:0;overflow:hidden;pointer-events:none;z-index:-1}
 .bg-shape{position:absolute;border-radius:50%;opacity:.1}
 .bs-1{width:300px;height:300px;background:var(--coral);top:-80px;right:-60px}
 .bs-2{width:250px;height:250px;background:var(--sky);bottom:-70px;left:-60px}
 .bs-3{width:180px;height:180px;background:var(--sun);top:60%;left:50%}

 @keyframes pulse{0%,100%{opacity:1}50%{opacity:.4}}
 .reveal{opacity:0;transform:translateY(16px);transition:opacity .5s ease,transform .5s ease}
 .reveal.visible{opacity:1;transform:translateY(0)}

 @media(min-width:500px){
  .form-row{grid-template-columns:1fr 1fr}
  .highlight-box{grid-template-columns:1fr 1fr 1fr}
  .form-panel{padding:32px 28px}
 }
 @media(min-width:768px){
  .form-panel{padding:36px 32px}
 }
 @media(prefers-reduced-motion:reduce){
  *{animation-duration:.01ms!important;transition-duration:.01ms!important}
 }
 </style>
</head>
<body>

{{-- BG --}}
<div class="bg-shapes">
 <div class="bg-shape bs-1"></div>
 <div class="bg-shape bs-2"></div>
 <div class="bg-shape bs-3"></div>
</div>

{{-- NAV --}}
<nav class="nav">
 <div class="container nav-inner">
 <a href="/" class="nav-brand">
  <span class="nav-brand-icon">🐝</span>Lenbee
 </a>
 <div class="nav-links">
  <a href="/">← Beranda</a>
 </div>
 </div>
</nav>

{{-- PRICING — Clean, Trusted, Direct --}}
<section class="container text-center" style="padding-top:24px">
 <h2 style="font-size:1.6rem;font-weight:800;margin-bottom:4px;letter-spacing:-.3px">Pilih Paket Langganan</h2>
 <p style="color:var(--text-muted);margin-bottom:24px;font-size:.92rem;font-weight:500">Mulai dari <strong style="color:var(--coral)">Rp 35rb/bulan</strong>. Klik paket, isi form, dan tim kami siapkan LMS Anda.</p>

 @php
 $pricing = [
  'D'=>['name'=>'Paket D','desc'=>'Basic Individual','m1'=>35000,'m3'=>90000,'m6'=>162000,'m12'=>250000,'badge'=>'HEMAT','popular'=>false,'features'=>['1 Akun Teacher','Student Tak Terbatas','Materi & Tugas Dasar','Penilaian Otomatis']],
  'C'=>['name'=>'Paket C','desc'=>'Perorangan / Les Privat','m1'=>50000,'m3'=>135000,'m6'=>240000,'m12'=>350000,'badge'=>'FAVORIT','popular'=>true,'features'=>['Semua Paket D','Akun Parent (Ortu)','Sertifikat Otomatis','Gamifikasi Misi']],
  'B'=>['name'=>'Paket B','desc'=>'Lembaga / Kursus','m1'=>90000,'m3'=>243000,'m6'=>432000,'m12'=>699000,'badge'=>'POPULER','popular'=>false,'features'=>['Semua Paket C','Akun Owner/Admin','Multi Guru','Sistem Invoice']],
  'A'=>['name'=>'Paket A','desc'=>'Sekolah / Yayasan','m1'=>140000,'m3'=>378000,'m6'=>672000,'m12'=>1199999,'badge'=>'TERLENGKAP','popular'=>false,'features'=>['Semua Paket B','Multi-Tenant','Dashboard Super Admin','Laporan Lintas Cabang']],
 ];
 @endphp

 <div class="pricing-grid">
 @foreach($pricing as $key => $p)
 <div class="price-card reveal {{ $p['popular'] ? 'popular' : '' }}" id="pcard-{{ $key }}" onclick="selectPkg('{{ $key }}')">
  @if($p['popular'])<span class="price-badge">{{ $p['badge'] }}</span>@endif
  <div class="price-name">{{ $p['name'] }}</div>
  <div class="price-desc">{{ $p['desc'] }}</div>
  <div class="price-amount">Rp {{ number_format(round($p['m12']/12),0,',','.') }}<small>/bln</small></div>
  <ul class="price-features">@foreach($p['features'] as $f)<li>{{ $f }}</li>@endforeach</ul>
  <div style="font-size:.7rem;color:#cbd5e1;font-weight:700;margin-top:4px">👆 Klik untuk pilih</div>
 </div>
 @endforeach
 </div>
</section>

{{-- FORM --}}
<section class="form-section container" id="form-section">
 <div class="form-panel reveal">
 <h2>📋 Formulir Pendaftaran</h2>
 <p class="sub">Isi data Anda. Tim kami akan menghubungi via WhatsApp untuk konfirmasi dan aktivasi akun.</p>

 <form id="reg-form" onsubmit="return handleSubmit(event)">
  <div class="form-row">
  <div class="form-group">
   <label for="name">Nama Lengkap (Owner/PIC)</label>
   <input type="text" id="name" name="name" required placeholder="Nama Anda">
  </div>
  <div class="form-group">
   <label for="org">Nama Instansi / E-Course</label>
   <input type="text" id="org" name="org" required placeholder="Merek atau lembaga Anda">
  </div>
  </div>

  <div class="form-row">
  <div class="form-group">
   <label for="email">Email Aktif</label>
   <input type="email" id="email" name="email" required placeholder="email@contoh.com">
  </div>
  <div class="form-group">
   <label for="whatsapp">No. WhatsApp</label>
   <input type="tel" id="whatsapp" name="whatsapp" required placeholder="62812xxxx">
   <p class="hint">Awali dengan 62 (tanpa 0 atau +).</p>
  </div>
  </div>

  <div class="highlight-box">
  <div class="form-group">
   <label for="package">Pilih Paket</label>
   <select id="package" name="package" required onchange="updatePrice()">
   <option value="" disabled selected>-- Pilih --</option>
   <option value="D">Paket D (Basic)</option>
   <option value="C">Paket C (Privat)</option>
   <option value="B">Paket B (Lembaga)</option>
   <option value="A">Paket A (Sekolah)</option>
   </select>
  </div>
  <div class="form-group">
   <label for="duration">Durasi</label>
   <select id="duration" name="duration" required onchange="updatePrice()">
   <option value="" disabled selected>-- Pilih --</option>
   <option value="m1">1 Bulan</option>
   <option value="m3">3 Bulan (Lebih Hemat)</option>
   <option value="m6">6 Bulan</option>
   <option value="m12">12 Bulan (Paling Murah)</option>
   </select>
  </div>
  <div class="form-group">
   <label for="price_preview">Estimasi Tagihan</label>
   <div class="price-preview" id="price_preview">Pilih paket & durasi</div>
   <div id="price-breakdown" style="display:none;margin-top:8px;padding:10px 14px;background:#f8fafc;border-radius:12px;font-size:.8rem;color:#64748b;line-height:1.8;font-weight:500"></div>
  </div>
  </div>

  <div class="form-group" style="margin-bottom:16px">
  <label for="notes">Pesan Tambahan (Opsional)</label>
  <textarea id="notes" name="notes" placeholder="Punya request domain khusus atau bantuan migrasi data?"></textarea>
  </div>

  <button type="submit" class="btn-submit">
  <span>💬</span> Kirim via WhatsApp
  </button>
 </form>

 <p class="form-footer">
  Sudah punya LMS? <a href="{{ route('login') }}">Masuk di sini →</a>
 </p>
 </div>
</section>

{{-- JS: Pricing sync + WhatsApp submit --}}
<script>
 var PRICING=@json($pricing);
 var formatter=new Intl.NumberFormat('id-ID');

 function selectPkg(key){
   var pkgEl=document.getElementById('package');
   var durEl=document.getElementById('duration');
   pkgEl.value=key;
   durEl.value='m12'; // Always set to annual — matches the price shown on cards
   updatePrice();
   // Visual: highlight selected card, dim others
   document.querySelectorAll('.price-card').forEach(function(c){
     c.classList.remove('selected');
     c.style.opacity=c.id==='pcard-'+key?'1':'0.65';
   });
   document.getElementById('form-section').scrollIntoView({behavior:'smooth'});
 }

 function updatePrice(){
   var pkg=document.getElementById('package').value;
   var dur=document.getElementById('duration').value;
   var out=document.getElementById('price_preview');
   var bd=document.getElementById('price-breakdown');
   if(PRICING[pkg]&&PRICING[pkg][dur]){
     var total=PRICING[pkg][dur];
     var months={m1:1,m3:3,m6:6,m12:12}[dur];
     var perMonth=Math.round(total/months);
     var pkgName=PRICING[pkg].name+' ('+PRICING[pkg].desc+')';
     var durLabel={m1:'1 Bulan',m3:'3 Bulan',m6:'6 Bulan',m12:'12 Bulan (Tahunan)'}[dur];

     out.textContent='Rp '+formatter.format(total);
     out.style.color='#374151';

     // Build detailed breakdown
     var lines=[];
     lines.push('📦 <b>'+pkgName+'</b>');
     lines.push('⏳ Durasi: <b>'+durLabel+'</b>');
     if(months>1){
       lines.push('💵 Harga per bulan: <b>Rp '+formatter.format(perMonth)+'</b>');
     }
     lines.push('🧾 <b style="color:#374151">Total: Rp '+formatter.format(total)+'</b>');

     // Savings info for longer durations
     if(months>1&&PRICING[pkg]['m1']){
       var m1Total=PRICING[pkg]['m1']*months;
       var saved=m1Total-total;
       if(saved>0){
         var pct=Math.round((saved/m1Total)*100);
         lines.push('💰 <b style="color:#10b981">Hemat Rp '+formatter.format(saved)+' ('+pct+'%)</b>');
       }
     }

     bd.innerHTML=lines.join('<br>');
     bd.style.display='block';
   } else {
     out.textContent='Pilih paket & durasi';
     out.style.color='#94a3b8';
     bd.style.display='none';
   }
 }
 // Listen to manual select changes too
 document.addEventListener('DOMContentLoaded',function(){
   document.getElementById('package').addEventListener('change',updatePrice);
   document.getElementById('duration').addEventListener('change',updatePrice);
 });

 function handleSubmit(e){
   e.preventDefault();
   var name=document.getElementById('name').value.trim();
   var email=document.getElementById('email').value.trim();
   var wa=document.getElementById('whatsapp').value.trim();
   var org=document.getElementById('org').value.trim();
   var pkg=document.getElementById('package').value;
   var dur=document.getElementById('duration').value;
   var notes=document.getElementById('notes').value.trim();
   if(!PRICING[pkg]||!PRICING[pkg][dur]){alert('Mohon pilih paket dan durasi.');return false}
   var price=PRICING[pkg][dur];
   var durLabel={m1:'1 Bulan',m3:'3 Bulan',m6:'6 Bulan',m12:'12 Bulan (Tahunan)'}[dur];
   var lines=[
     '*Halo Tim Lenbee! 🚀*',
     'Saya tertarik berlangganan LMS Lenbee:',
     '',
     '👤 *Nama:* '+name,
     '🏢 *Instansi:* '+org,
     '📧 *Email:* '+email,
     '📱 *WA:* '+wa,
     '📦 *Paket:* Paket '+pkg,
     '⏳ *Durasi:* '+durLabel,
     '💵 *Estimasi:* Rp '+formatter.format(price),
     '',
     notes?'📝 *Catatan:* '+notes:'Mohon panduan setup & pembayaran. Terima kasih! 🙏'
   ];
   window.open('https://wa.me/62895383392364?text='+encodeURIComponent(lines.join('\n')),'_blank');
   return false;
 }

 // Prefill from URL params (from welcome page pricing links)
 (function(){
   var q=new URLSearchParams(window.location.search);
   var pkg=q.get('package'), dur=q.get('duration');
   if(pkg&&PRICING[pkg]){
     document.getElementById('package').value=pkg;
     if(dur&&PRICING[pkg][dur]) document.getElementById('duration').value=dur;
     else document.getElementById('duration').value='m12';
     updatePrice();
     // Highlight the card
     var card=document.getElementById('pcard-'+pkg);
     if(card){card.classList.add('selected');card.style.opacity='1'}
   }
 })();

 // Scroll reveal
 (function(){
   var els=document.querySelectorAll('.reveal');
   if('IntersectionObserver' in window){
     var o=new IntersectionObserver(function(e){e.forEach(function(e){if(e.isIntersecting){e.target.classList.add('visible');o.unobserve(e.target)}})},{threshold:.15});
     els.forEach(function(e){o.observe(e)})
   }else{for(var i=0;i<els.length;i++)els[i].classList.add('visible')}
 })();
</script>

</body>
</html>