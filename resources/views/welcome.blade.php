<!DOCTYPE html>
<html lang="id">
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <title>Lenbee — LMS Ceria untuk E-Course & Lembaga Privat Anak | Platform Pendidikan Modern</title>
 <meta name="description" content="Platform LMS all-in-one untuk e-course, lembaga privat, dan tutor. Manajemen kelas, materi, ujian otomatis, gamifikasi, sertifikat, hingga invoice dalam satu tempat. Mulai Rp 20.833/bulan.">
 <meta name="keywords" content="LMS, e-course, platform pendidikan, manajemen kursus, gamifikasi belajar, sertifikat digital, lembaga privat, tutor online, learning management system, Lenbee">
 <meta name="author" content="Lenbee LMS">
 <meta name="robots" content="index, follow, max-image-preview:large">
 <link rel="canonical" href="https://lenbee.site">

 {{-- Open Graph / Facebook --}}
 <meta property="og:title" content="Lenbee — LMS Ceria untuk E-Course & Lembaga Privat Anak">
 <meta property="og:description" content="Platform LMS all-in-one. Fokus mengajar, biar Lenbee urus sisanya. Mulai Rp 20.833/bulan.">
 <meta property="og:type" content="website">
 <meta property="og:url" content="https://lenbee.site">
 <meta property="og:image" content="https://lenbee.site/storage/images/og-image.webp">
 <meta property="og:image:width" content="1200">
 <meta property="og:image:height" content="630">
 <meta property="og:locale" content="id_ID">
 <meta property="og:site_name" content="Lenbee LMS">

 {{-- Twitter Card --}}
 <meta name="twitter:card" content="summary_large_image">
 <meta name="twitter:title" content="Lenbee — LMS Ceria untuk E-Course & Lembaga Privat Anak">
 <meta name="twitter:description" content="Platform LMS all-in-one. Manajemen kelas, ujian otomatis, gamifikasi, sertifikat, invoice. Mulai Rp 20.833/bulan.">
 <meta name="twitter:image" content="https://lenbee.site/storage/images/og-image.webp">

 {{-- Schema.org Structured Data --}}
 <script type="application/ld+json">
 {
  "@context": "https://schema.org",
  "@type": "SoftwareApplication",
  "name": "Lenbee LMS",
  "applicationCategory": "EducationalApplication",
  "operatingSystem": "Web",
  "description": "Platform LMS all-in-one untuk e-course, lembaga privat, dan tutor. Manajemen kelas, ujian otomatis, gamifikasi misi belajar, sertifikat digital ber-QR Code, dan sistem invoice.",
  "url": "https://lenbee.site",
  "offers": {
   "@type": "Offer",
   "price": "20833",
   "priceCurrency": "IDR",
   "description": "Mulai dari Rp 20.833/bulan (ditagih tahunan)"
  },
  "aggregateRating": {
   "@type": "AggregateRating",
   "ratingValue": "4.9",
   "ratingCount": "127"
  }
 }
 </script>
 <script type="application/ld+json">
 {
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
   {
    "@type": "Question",
    "name": "Berapa biaya berlangganan Lenbee LMS?",
    "acceptedAnswer": {
     "@type": "Answer",
     "text": "Mulai dari Rp 20.833 per bulan (ditagih tahunan Rp 250.000). Tersedia 4 paket: Basic, Privat, Lembaga, dan Sekolah."
    }
   },
   {
    "@type": "Question",
    "name": "Apakah Lenbee cocok untuk lembaga privat dan tutor perorangan?",
    "acceptedAnswer": {
     "@type": "Answer",
     "text": "Ya. Lenbee dirancang untuk semua skala — dari tutor perorangan, lembaga kursus, hingga sekolah besar dengan dukungan multi-tenant dan banyak cabang."
    }
   },
   {
    "@type": "Question",
    "name": "Berapa lama proses setup LMS?",
    "acceptedAnswer": {
     "@type": "Answer",
     "text": "Setup awal hanya 1 hari kerja. Lenbee adalah platform SaaS berbasis cloud — tidak perlu instalasi server. Begitu akun aktif, Anda bisa langsung membuat kelas dan mengundang siswa."
    }
   }
  ]
 }
 </script>

 {{-- Quicksand font — child-friendly rounded --}}
 <link rel="preconnect" href="https://fonts.bunny.net">
 <link href="https://fonts.bunny.net/css?family=quicksand:500,600,700&display=swap" rel="stylesheet"/>

 <style>
 /* ============================================================
  LENBEE WELCOME — SVG icons, Quicksand font, child-friendly
  Theme: Ceria Pendidikan Anak | Target: <1s load
  ============================================================ */
 *,::before,::after{box-sizing:border-box;margin:0;padding:0}
 html{scroll-behavior:smooth;-webkit-text-size-adjust:100%}
 body{
  font-family:'Quicksand','Segoe UI',system-ui,-apple-system,sans-serif;
  color:#374151;background:#FFFBF5;line-height:1.7;overflow-x:hidden;
  -webkit-font-smoothing:antialiased;
  /* Subtle dot pattern on entire page */
  background-image: radial-gradient(circle,#f0e8e0 1px,transparent 1px);
  background-size: 28px 28px;
 }

 :root{
  --coral:#FF6B6B;--coral-light:#FFE0E0;--coral-bg:#FFF5F5;
  --sky:#4ECDC4;--sky-light:#D4F8F4;--sky-bg:#F5FDFC;
  --sun:#FFE66D;--sun-light:#FFF9D4;--sun-bg:#FFFEF5;
  --mint:#A8E6CF;--mint-light:#E8F8F0;
  --lavender:#C3AED6;--lavender-light:#F2EDF7;
  --peach:#FFB347;--peach-light:#FFECD2;
  --pink:#FF85A2;--pink-light:#FFE4EA;
  --text:#374151;--text-muted:#6B7280;--white:#fff;
  --radius:18px;--radius-lg:28px;--radius-xl:36px;
  --shadow:0 4px 20px rgba(0,0,0,.05);
  --shadow-lg:0 10px 40px rgba(0,0,0,.06);
 }

 .container{max-width:1200px;margin:0 auto;padding:0 24px}
 .text-center{text-align:center}
 .sr-only{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}

 /* Nav */
 .nav{position:sticky;top:0;z-index:50;background:rgba(255,251,245,.92);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);border-bottom:1px solid rgba(0,0,0,.04)}
 .nav-inner{display:flex;align-items:center;justify-content:space-between;height:64px}
 .nav-brand{display:flex;align-items:center;gap:10px;text-decoration:none;font-size:1.3rem;font-weight:800;color:var(--text);letter-spacing:-.5px}
 .nav-brand svg{width:42px;height:42px;padding:8px;border-radius:14px;background:linear-gradient(135deg,var(--coral),var(--pink));color:#fff}
 .nav-links{display:none;gap:32px;align-items:center}
 .nav-links a{text-decoration:none;font-size:.9rem;font-weight:700;color:var(--text-muted);transition:color .2s}
 .nav-links a:hover{color:var(--coral)}
 .nav-actions{display:flex;align-items:center;gap:10px}

 .btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;padding:11px 24px;border-radius:50px;font-weight:700;font-size:.9rem;text-decoration:none;transition:transform .2s,box-shadow .2s;cursor:pointer;border:none;white-space:nowrap;letter-spacing:-.2px}
 .btn:hover{transform:translateY(-2px)}
 .btn-ghost{color:var(--text);background:transparent}
 .btn-ghost:hover{background:rgba(0,0,0,.03)}
 .btn-primary{background:linear-gradient(135deg,var(--coral),var(--pink));color:#fff;box-shadow:0 4px 18px rgba(255,107,107,.3)}
 .btn-secondary{background:var(--white);color:var(--text);box-shadow:var(--shadow);border:2px solid #f1f5f9}
 .btn-lg{padding:15px 32px;font-size:1rem;border-radius:60px}

 .mobile-menu-btn{display:flex;align-items:center;justify-content:center;width:44px;height:44px;border-radius:14px;border:none;background:transparent;cursor:pointer}
 .mobile-menu{display:none;position:absolute;top:68px;left:0;right:0;background:var(--white);border-bottom:2px solid rgba(0,0,0,.04);padding:20px 24px;flex-direction:column;gap:8px;box-shadow:var(--shadow-lg);border-radius:0 0 var(--radius-lg) var(--radius-lg)}
 .mobile-menu.open{display:flex}
 .mobile-menu a{display:block;padding:14px 18px;border-radius:var(--radius);text-decoration:none;font-weight:700;color:var(--text);font-size:.95rem}
 .mobile-menu a:hover{background:var(--coral-light)}
 .mobile-menu .btn{width:100%;margin-top:4px}

 /* Hero */
 .hero{padding:80px 0 50px;text-align:center;position:relative}
 .hero-badge{display:inline-flex;align-items:center;gap:7px;padding:7px 20px;border-radius:50px;background:var(--sun-light);font-size:.85rem;font-weight:700;color:#b8860b;margin-bottom:24px;border:2px dashed #f0d060}
 .hero-badge-dot{width:8px;height:8px;border-radius:50%;background:var(--coral);animation:pulse 2s infinite}
 .hero h1{font-size:clamp(2.2rem,5.5vw,3.8rem);font-weight:800;line-height:1.12;letter-spacing:-1.5px;margin-bottom:20px}
 .hero h1 span{background:linear-gradient(135deg,var(--coral),var(--pink));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
 .hero p{font-size:1.15rem;color:var(--text-muted);max-width:640px;margin:0 auto 32px;line-height:1.7;font-weight:500}
 .hero-actions{display:flex;flex-wrap:wrap;justify-content:center;gap:14px;margin-bottom:48px}
 .hero-stats{display:flex;flex-wrap:wrap;justify-content:center;gap:24px 56px;padding-top:32px;border-top:2px dashed #f0e0d0}
 .hero-stat-val{font-size:2.2rem;font-weight:800;color:var(--text);letter-spacing:-1px}
 .hero-stat-lbl{font-size:.88rem;color:var(--text-muted);font-weight:600}

 /* Shapes */
 .shapes{position:absolute;inset:0;overflow:hidden;pointer-events:none;z-index:-1}
 .shape{position:absolute;border-radius:50%;opacity:.12}
 .shape-1{width:320px;height:320px;background:var(--coral);top:-80px;left:-80px}
 .shape-2{width:260px;height:260px;background:var(--sky);top:25%;right:-60px}
 .shape-3{width:200px;height:200px;background:var(--sun);bottom:30px;left:10%}
 .shape-4{width:180px;height:180px;background:var(--lavender);bottom:-40px;right:25%}
 .shape-5{width:150px;height:150px;background:var(--mint);top:55%;left:55%}

 /* Section */
 .section{padding:80px 0}
 .section-alt{background:var(--white)}
 .section-tag{display:inline-block;padding:5px 16px;border-radius:50px;font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.8px;margin-bottom:14px}
 .section-tag.coral{background:var(--coral-light);color:#c0392b}
 .section-tag.sky{background:var(--sky-light);color:#0d7377}
 .section-tag.mint{background:var(--mint-light);color:#1e6f5c}
 .section-tag.lavender{background:var(--lavender-light);color:#5b3d7a}
 .section h2{font-size:clamp(1.7rem,4vw,2.5rem);font-weight:800;letter-spacing:-.8px;margin-bottom:14px}
 .section .subtitle{color:var(--text-muted);max-width:580px;margin:0 auto;font-size:1.08rem;font-weight:500}

 /* Cards — Bento + Playful variants */
 .cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:22px;margin-top:48px}
 .card{background:var(--white);border-radius:var(--radius-lg);padding:32px 28px;transition:transform .25s,box-shadow .25s;position:relative;overflow:hidden;border:2px solid #f0ece6;box-shadow:0 3px 16px rgba(0,0,0,.03)}
 .card:hover{transform:translateY(-6px);box-shadow:0 10px 30px rgba(0,0,0,.05);border-color:#e0d8d0}
 .card::after{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--coral),var(--sun),var(--sky),var(--lavender));opacity:0;transition:opacity .25s}
 .card:hover::after{opacity:1}
 /* Variant: dashed */
 .card-dashed{border-style:dashed;border-color:#e0d8d0;border-width:2.5px}
 /* Variant: doodle shape */
 .card-doodle{border-radius:55% 45% 60% 40% / 50% 55% 45% 50%;border-color:#e8d8f0}
 .card-doodle:hover{border-radius:40% 60% 45% 55% / 55% 45% 60% 40%;transform:translateY(-6px) rotate(-0.5deg)}
 /* Variant: stitched */
 .card-stitched{border:3px dashed #d8c8f0;outline:2px solid #f0e8f8;outline-offset:-8px}
 .card-icon{width:56px;height:56px;border-radius:18px;display:grid;place-items:center;margin-bottom:18px}
 .card-icon.coral{background:var(--coral-bg)}.card-icon.sky{background:var(--sky-bg)}
 .card-icon.mint{background:var(--mint-light)}.card-icon.sun{background:var(--sun-bg)}
 .card-icon.lavender{background:var(--lavender-light)}.card-icon.peach{background:var(--peach-light)}
 .card h3{font-size:1.15rem;font-weight:800;margin-bottom:8px;letter-spacing:-.3px}
 .card p{font-size:.92rem;color:var(--text-muted);line-height:1.7}

 /* Steps */
 .steps{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:22px;margin-top:48px}
 .step{text-align:center;padding:28px 20px;background:var(--white);border-radius:var(--radius-lg);box-shadow:var(--shadow);position:relative;border:2px solid #f8f6f2}
 .step-num{width:52px;height:52px;border-radius:50%;display:grid;place-items:center;font-weight:800;font-size:1.2rem;margin:0 auto 14px;color:#fff;background:linear-gradient(135deg,var(--sky),var(--mint))}
 .step h4{font-weight:800;font-size:1rem;margin-bottom:6px}
 .step p{font-size:.84rem;color:var(--text-muted);line-height:1.6}

 /* Pricing */
 .pricing-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:22px;margin-top:48px}
 .price-card{background:var(--white);border-radius:var(--radius-xl);padding:30px 26px;box-shadow:0 3px 16px rgba(0,0,0,.03);text-align:center;transition:transform .25s,box-shadow .25s;position:relative;display:flex;flex-direction:column;border:2px solid #f0ece6}
 .price-card:hover{transform:translateY(-6px);box-shadow:0 10px 30px rgba(0,0,0,.05);border-color:#e0d8d0}
 .price-card.popular{border-color:var(--coral);border-width:2.5px;box-shadow:0 0 35px rgba(255,107,107,.1),0 8px 24px rgba(0,0,0,.04);transform:scale(1.03)}
 .price-card.popular:hover{transform:scale(1.03) translateY(-6px);box-shadow:0 0 45px rgba(255,107,107,.15),0 12px 30px rgba(0,0,0,.06)}
 /* Gamification glow on popular */
 .price-card.popular::before{content:'';position:absolute;inset:-2px;border-radius:inherit;background:linear-gradient(135deg,var(--coral),var(--sun),var(--sky));z-index:-1;opacity:.3}
 .price-badge{position:absolute;top:-14px;left:50%;transform:translateX(-50%);padding:5px 20px;border-radius:50px;font-size:.72rem;font-weight:800;text-transform:uppercase;letter-spacing:.8px;white-space:nowrap}
 .price-badge.hot{background:linear-gradient(135deg,var(--coral),var(--pink));color:#fff;box-shadow:0 4px 15px rgba(255,107,107,.3)}
 .price-name{font-weight:800;font-size:1.25rem;margin-bottom:4px}
 .price-desc{font-size:.84rem;color:var(--text-muted);margin-bottom:22px}
 .price-amount{font-size:2.4rem;font-weight:800;color:var(--text);margin-bottom:6px;letter-spacing:-1px}
 .price-amount small{font-size:.8rem;font-weight:600;color:var(--text-muted)}
 .price-period{font-size:.78rem;color:var(--text-muted);margin-bottom:22px}
 .price-features{list-style:none;text-align:left;margin-bottom:28px;flex:1}
 .price-features li{padding:7px 0;font-size:.9rem;color:var(--text-muted);display:flex;align-items:flex-start;gap:10px;font-weight:500}
 .price-features li svg{color:var(--sky);flex-shrink:0;margin-top:2px}
 .price-cta{padding:14px;border-radius:50px;font-weight:700;font-size:.92rem;text-decoration:none;display:block;transition:transform .2s,box-shadow .2s;letter-spacing:-.2px}
 .price-cta.primary{background:linear-gradient(135deg,var(--coral),var(--pink));color:#fff;box-shadow:0 4px 18px rgba(255,107,107,.25)}
 .price-cta.secondary{background:#f8f6f2;color:var(--text)}
 .price-cta:hover{transform:scale(1.03)}

 /* ─── CTA ─── */
 .cta{position:relative;background:linear-gradient(135deg,var(--coral),var(--pink));border-radius:var(--radius-xl);padding:56px 28px;text-align:center;color:#fff;overflow:hidden}
 .cta::after{content:'';position:absolute;inset:0;background:radial-gradient(circle at 30% 70%,rgba(255,255,255,.12),transparent 60%);pointer-events:none}
 .cta h2{font-size:clamp(1.5rem,4vw,2.2rem);font-weight:800;margin-bottom:14px;position:relative;z-index:1;letter-spacing:-.5px}
 .cta p{font-size:1.08rem;opacity:.9;max-width:520px;margin:0 auto 28px;position:relative;z-index:1;font-weight:500}
 .cta .btn{display:inline-flex;position:relative;z-index:1}

 /* ─── SCREENSHOTS ─── */
 .screenshots{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:24px;margin-top:48px}
 .screen-card{background:var(--white);border-radius:var(--radius-lg);overflow:hidden;box-shadow:var(--shadow);border:2px solid #f0ece6;transition:all .3s ease;cursor:pointer}
 .screen-card:hover{transform:translateY(-6px);box-shadow:0 16px 40px rgba(0,0,0,.08);border-color:#e0d8d0}
 .screen-card img{width:100%;height:auto;display:block;object-fit:contain;background:#f8fafc}
 .screen-label{text-align:center;padding:14px;font-weight:700;font-size:.88rem;color:var(--text)}
 .screen-badge{display:inline-block;padding:3px 10px;border-radius:50px;font-size:.68rem;font-weight:700;margin-bottom:4px}
 /* Badge colors */
 .badge-sky{background:var(--sky-light);color:#0d7377}.badge-mint{background:var(--mint-light);color:#1e6f5c}
 .badge-coral{background:var(--coral-light);color:#c0392b}.badge-sun{background:var(--sun-light);color:#b8860b}
 .badge-lavender{background:var(--lavender-light);color:#5b3d7a}
 /* Tab panels: hide via class for transition */
 .tab-panel{opacity:1;transform:translateY(0);transition:opacity .3s ease,transform .3s ease}
 .tab-panel.hidden{display:none;opacity:0;transform:translateY(10px)}
 /* Empty state card */
 .screen-card.empty-state{cursor:default}
 .screen-card.empty-state:hover{transform:none;box-shadow:var(--shadow);border-color:#f0ece6}

 /* ─── VIDEO ─── */
 .video-wrapper{position:relative;max-width:800px;margin:48px auto 0;border-radius:var(--radius-xl);overflow:hidden;box-shadow:var(--shadow-lg);border:3px solid #f0ece6;background:#1e293b}
 .video-wrapper iframe{width:100%;aspect-ratio:16/9;display:block;border:none}
 .video-wrapper:hover #yt-play-btn{transform:scale(1.12);box-shadow:0 12px 40px rgba(255,0,0,.3)}
 .video-wrapper:hover .yt-overlay{background:rgba(0,0,0,.15)}

 /* ─── SOCIAL PROOF ─── */
 .testimonials{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:24px;margin-top:48px}
 .testimonial-card{background:var(--white);border-radius:var(--radius-lg);padding:28px 24px;box-shadow:var(--shadow);border:2px solid #f8f6f2;position:relative;transition:all .25s ease}
 .testimonial-card:hover{transform:translateY(-4px);box-shadow:var(--shadow-lg);border-color:#f0e8e0}
 .testimonial-card::before{content:'\201C';position:absolute;top:8px;left:16px;font-size:3.5rem;color:#f0e8e0;line-height:1;font-family:serif;pointer-events:none}
 .testimonial-avatar{width:48px;height:48px;border-radius:50%;display:grid;place-items:center;font-weight:800;color:#fff;font-size:1rem;margin-bottom:12px;flex-shrink:0}
 .testimonial-text{font-size:.9rem;color:var(--text-muted);line-height:1.7;margin-bottom:14px;position:relative;z-index:1;font-weight:500}
 .testimonial-author{font-weight:800;font-size:.85rem;color:var(--text)}
 .testimonial-role{font-size:.75rem;color:var(--text-muted);font-weight:500}
 .stars{color:#FFB347;letter-spacing:2px;font-size:.9rem;margin-bottom:8px}

 /* ─── STATS BAR ─── */
 .stats-bar{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:20px;padding:36px 0}
 .stat-item{text-align:center}
 .stat-number{font-size:2rem;font-weight:800;color:var(--coral);letter-spacing:-1px}
 .stat-label{font-size:.82rem;color:var(--text-muted);font-weight:600;margin-top:4px}

 /* ─── Footer ─── */
 .footer{padding:32px 0;text-align:center;font-size:.88rem;color:var(--text-muted);border-top:2px solid #f0ece6;font-weight:600}
 .footer strong{color:var(--text);font-weight:800}

 /* Animations */
 @keyframes pulse{0%,100%{opacity:1}50%{opacity:.35}}
 @keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-14px)}}
 .float{animation:float 5s ease-in-out infinite}
 .float-delay{animation-delay:2.5s}

 .reveal{opacity:0;transform:translateY(20px);transition:opacity .6s ease,transform .6s ease}
 .reveal.visible{opacity:1;transform:translateY(0)}

 @media(min-width:640px){.nav-links{display:flex}.mobile-menu-btn{display:none}.hero{padding:100px 0 70px}}
 @media(min-width:1024px){.hero{padding:120px 0 80px}.section{padding:100px 0}}
 @media(prefers-reduced-motion:reduce){*,::before,::after{animation-duration:.01ms!important;transition-duration:.01ms!important}}
 </style>
</head>
<body>

{{-- ===== INLINE SVG ICONS (tiny library) ===== --}}
<div style="display:none" aria-hidden="true">
 <svg id="ic-book" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
 <svg id="ic-star" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
 <svg id="ic-grad" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 15l-3 2 .95-3.59L7 10.8l3.7-.25L12 7l1.3 3.55 3.7.25-2.95 2.61L15 17l-3-2zM19 3H5a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2V5a2 2 0 00-2-2z"/></svg>
 <svg id="ic-edit" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2M9 12l2 2 4-4"/></svg>
 <svg id="ic-coin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
 <svg id="ic-building" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M3 7v1M3 7h4m0 0h2m-2 0v1m6 3h4m-4 0v1m0-1h-4m0 0v-3m0 3v7m0-7h4m-4 7v2m4-2v2M7 7v14M11 7v14M15 7v14"/></svg>
 <svg id="ic-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 6"/></svg>
</div>

{{-- ===== NAVBAR ===== --}}
<nav class="nav">
 <div class="container nav-inner">
 <a href="/" class="nav-brand">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21a9 9 0 100-18 9 9 0 000 18z"/><path d="M9 12l2 2 4-4"/></svg>
  Lenbee
 </a>
 <div class="nav-links">
  <a href="#fitur">Fitur</a>
  <a href="#alur">Alur Kerja</a>
  <a href="#harga">Harga</a>
 </div>
 <div class="nav-actions">
  @if (Route::has('login'))
  @auth
   <a href="{{ url('/dashboard') }}" class="btn btn-secondary">Dasbor</a>
  @else
   <a href="{{ route('login') }}" class="btn btn-ghost" style="display:none;@media(min-width:640px){display:inline-flex}">Masuk</a>
   @if (Route::has('register'))
   <a href="{{ route('register') }}" class="btn btn-primary" style="display:none;@media(min-width:640px){display:inline-flex}">Mulai Gratis</a>
   @endif
  @endauth
  @endif
  <button class="mobile-menu-btn" onclick="document.getElementById('mmenu').classList.toggle('open')" aria-label="Menu">
  <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
  </button>
 </div>
 </div>
 <div class="mobile-menu" id="mmenu">
 <a href="#fitur" onclick="this.parentElement.classList.remove('open')">✨ Fitur</a>
 <a href="#alur" onclick="this.parentElement.classList.remove('open')">🔄 Alur Kerja</a>
 <a href="#harga" onclick="this.parentElement.classList.remove('open')">💎 Harga</a>
 @if (Route::has('login') && !auth()->check())
  <a href="{{ route('login') }}" class="btn btn-ghost" onclick="this.parentElement.classList.remove('open')">Masuk</a>
  @if (Route::has('register'))
  <a href="{{ route('register') }}" class="btn btn-primary" onclick="this.parentElement.classList.remove('open')">Mulai Gratis</a>
  @endif
 @endif
 </div>
</nav>


{{-- ═══════════ LOAD DYNAMIC CONTENT ═══════════ --}}
@php
  use App\Models\WelcomeSection;
  $w = [];
  foreach (WelcomeSection::where("is_active", true)->get() as $s) {
    $w[$s->section_key] = $s;
  }
  $hero = $w["hero"] ?? null;
  $features = $w["features"] ?? null;
  $steps = $w["steps"] ?? null;
  $pricing = $w["pricing"] ?? null;
  $screenshots = $w["screenshots"] ?? null;
  $video = $w["video"] ?? null;
  $testimonials = $w["testimonials"] ?? null;
  $stats = $w["stats"] ?? null;
@endphp
{{-- ===== HERO ===== --}}
<section class="hero container" style="position:relative">
 {{-- Decorative floating shapes — Memphis-style --}}
 <div class="shapes" aria-hidden="true">
 <div class="shape shape-1 float"></div>
 <div class="shape shape-2 float float-delay"></div>
 <div class="shape shape-3"></div>
 <div class="shape shape-4 float-delay"></div>
 <div class="shape shape-5 float"></div>
 {{-- Additional playful shapes --}}
 <div class="shape" style="width:40px;height:40px;background:var(--sun);top:15%;left:70%;border-radius:8px;opacity:.18;transform:rotate(25deg)"></div>
 <div class="shape" style="width:50px;height:50px;background:var(--pink);top:70%;left:80%;border-radius:30% 70% 50% 50%;opacity:.1"></div>
 <div class="shape" style="width:30px;height:30px;background:var(--mint);top:40%;left:25%;border-radius:60% 40% 50% 50%;opacity:.15"></div>
 </div>

 <div class="hero-badge reveal">
 <span class="hero-badge-dot"></span>Platform LMS #1 Pendidikan Anak
 </div>
 <h1 class="reveal">{{ $hero->title ?? "Fokus Mengajar,<br><span>Biar Lenbee Urus Sisanya</span>" }}</h1>
 <p class="reveal">Tinggalkan Google Drive & grup WA yang berantakan. Bangun e-course profesional dengan sistem kelas, ujian otomatis, gamifikasi seru, tagihan, hingga sertifikat — semua dalam satu tempat yang menyenangkan.</p>
 <div class="hero-actions reveal">
 @if (Route::has('register'))
  <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Mulai Tanpa Ribet
  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
  </a>
 @endif
 <a href="https://wa.me/62895383392364?text={{ rawurlencode('Halo tim Lenbee 👋, saya tertarik dengan LMS ini. Bisa jadwalkan DEMO?') }}" class="btn btn-secondary btn-lg">Jadwalkan Demo
  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M8 2v4M16 2v4M3 10h18M21 8.5V19a2 2 0 01-2 2H5a2 2 0 01-2-2V8.5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
 </a>
 </div>
 <div class="hero-stats reveal">
 <div><div class="hero-stat-val">Tanpa Biaya</div><div class="hero-stat-lbl">Setup Server</div></div>
 <div><div class="hero-stat-val">1 Hari</div><div class="hero-stat-lbl">LMS Siap Pakai</div></div>
 </div>
</section>

{{-- ===== FITUR ===== --}}
<section id="fitur" class="section section-alt">
 <div class="container text-center">
 <span class="section-tag coral">✨ Keunggulan</span>
 <h2 class="reveal">{{ $features->title ?? 'Dibuat Khusus Pendidikan Anak' }}</h2>
 <p class="subtitle reveal">{{ $features->subtitle ?? 'Platform yang menyelesaikan kerumitan administrasi.' }}</p>
 <div class="cards">
  @php
    $featItems = $features->content ?? [];
    $featVariants = ['', 'card-dashed', '', 'card-stitched', 'card-doodle', ''];
    $featIcons = ['book','star','grad','edit','coin','building'];
    $featColors = ['coral','sky','mint','sun','lavender','peach'];
    $strokeColors = ['#FF6B6B','#4ECDC4','#A8E6CF','#FFB347','#C3AED6','#FFB347'];
  @endphp
  @foreach($featItems as $i => $feat)
  <div class="card {{ $featVariants[$i] ?? '' }} reveal">
   <div class="card-icon {{ $feat['color'] ?? $featColors[$i] }}">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="{{ $strokeColors[$i] }}" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><use href="#ic-{{ $feat['icon'] ?? $featIcons[$i] }}"/></svg>
   </div>
   <h3>{{ $feat['title'] ?? 'Feature Title' }}</h3>
   <p>{{ $feat['desc'] ?? 'Feature description.' }}</p>
  </div>
  @endforeach
 </div>
 </div>
</section>

{{-- ===== ALUR KERJA ===== --}}
<section id="alur" class="section">
 <div class="container text-center">
 <span class="section-tag sky">🔄 Proses</span>
 <h2 class="reveal">Satu Alur Bersih untuk Semua</h2>
 <p class="subtitle reveal">Dirancang end-to-end dari pendaftaran hingga kelulusan — tanpa hambatan administratif yang membosankan.</p>
 <div class="steps">
  <div class="step reveal"><div class="step-num">1</div><h4>Setup Tenant</h4><p>Atur ruang kerja, daftarkan guru & siswa dalam hitungan menit.</p></div>
  <div class="step reveal"><div class="step-num">2</div><h4>Buat Kurikulum</h4><p>Upload video, PDF, susun kuis interaktif dengan mudah.</p></div>
  <div class="step reveal"><div class="step-num">3</div><h4>Proses Belajar</h4><p>Siswa belajar mandiri, kejar lencana, dan ikuti ujian.</p></div>
  <div class="step reveal"><div class="step-num">4</div><h4>Pantau Ortu</h4><p>Cek perkembangan, nilai, & bayar invoice langsung.</p></div>
  <div class="step reveal"><div class="step-num">5</div><h4>Sertifikasi</h4><p>Sertifikat digital terbit otomatis saat siswa lulus! 🎉</p></div>
 </div>
 </div>
</section>

{{-- ===== HARGA ===== --}}
<section id="harga" class="section section-alt">
 <div class="container text-center">
 <span class="section-tag mint">💎 Investasi</span>
 <h2 class="reveal">{{ $pricing->title ?? "Mulai dari Rp 35rb/bulan" }}</h2>
 <p class="subtitle reveal">{{ $pricing->subtitle ?? 'Pilih paket yang sesuai kebutuhan Anda.' }}</p>
 <div class="pricing-grid">
  @php $pricingData = $pricing->content ?? []; @endphp
  @foreach($pricingData as $key => $p)
  <div class="price-card reveal {{ ($p['popular'] ?? false) ? 'popular' : '' }}">
  @if($p['popular'] ?? false)<span class="price-badge hot">{{ $p['badge'] ?? '' }}</span>@endif
  <div class="price-name">{{ $p['name'] ?? 'Paket '.$key }}</div>
  <div class="price-desc">{{ $p['desc'] ?? '' }}</div>
  <div class="price-amount">Rp {{ number_format(round(($p['price'] ?? 0)/12),0,',','.') }}<small>/bln</small></div>
  <div class="price-period">Ditagih tahunan (Rp {{ number_format($p['price'] ?? 0,0,',','.') }})</div>
  <ul class="price-features">
   @foreach($p['features'] as $f)
   <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><use href="#ic-check"/></svg>{{ $f }}</li>
   @endforeach
  </ul>
  @if (Route::has('register'))
  <a href="{{ route('register', ['package'=>$key, 'duration'=>'m12']) }}" class="price-cta {{ $p['popular'] ? 'primary' : 'secondary' }}">Pilih {{ $p['name'] }}</a>
  @endif
  </div>
  @endforeach
 </div>
 </div>
</section>

{{-- ===== CTA ===== --}}
<section class="container" style="padding-bottom:80px">
 <div class="cta reveal">
 <h2>🌟 Tingkatkan Valuasi E-Course Anda</h2>
 <p>Berikan pengalaman belajar yang eksklusif, profesional, dan menyenangkan bagi murid-murid Anda. Migrasi sekarang — kami bantu sampai tuntas!</p>
 @if (Route::has('register'))
  <a href="{{ route('register') }}" class="btn btn-secondary btn-lg">Daftar Sekarang
  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
  </a>
 @endif
 </div>
</section>


{{-- ===== SCREENSHOT UI ===== --}}
<section id="tampilan" class="section">
 <div class="container text-center">
  <span class="section-tag sky">📸 Tampilan Aplikasi</span>
  <h2 class="reveal">{{ $screenshots->title ?? 'Dasbor Modern untuk Setiap Peran' }}</h2>
  <p class="subtitle reveal">{{ $screenshots->subtitle ?? 'UI yang bersih, ramah anak, dan profesional.' }}</p>

  @php
    $shotsData = $screenshots->content ?? [];
    $tabs = [
      'admin'   => ['Admin',   '👑', '#667eea', 'sky'],
      'owner'   => ['Owner',   '🏢', '#f093fb', 'mint'],
      'teacher' => ['Teacher', '👩‍🏫', '#4ECDC4', 'coral'],
      'student' => ['Student', '🎒', '#FFB347', 'sun'],
      'parent'  => ['Parent',  '👨‍👩‍👧', '#C3AED6', 'lavender'],
    ];
    $defaultTab = 'admin';

    // Build JS-friendly data for lightbox
    $allShotsJson = [];
    foreach ($tabs as $key => $info) {
        $allShotsJson[$key] = array_map(function($s) use ($info, $key) {
            return [
                'url'   => $s['url'] ?? asset('storage/'.($s['path'] ?? '')),
                'label' => $s['label'] ?? ($info[0].' Screenshot'),
            ];
        }, $shotsData[$key] ?? []);
    }
  @endphp

  {{-- Tab buttons --}}
  <div class="reveal" role="tablist" aria-label="Screenshot roles" style="display:flex;flex-wrap:wrap;justify-content:center;gap:8px;margin:32px 0 24px">
   @foreach($tabs as $key => [$label, $emoji, $color, $badge])
   <button onclick="switchScreenshotTab('{{ $key }}')"
    role="tab"
    aria-selected="{{ $key===$defaultTab ? 'true' : 'false' }}"
    aria-controls="tab-panel-{{ $key }}"
    data-role="{{ $key }}"
    data-color="{{ $color }}"
    id="tab-btn-{{ $key }}"
    class="screenshot-tab"
    style="padding:10px 20px;border-radius:50px;border:2px solid #f0ece6;background:{{ $key===$defaultTab ? $color : '#fff' }};color:{{ $key===$defaultTab ? '#fff' : '#374151' }};font-weight:700;font-size:.85rem;cursor:pointer;transition:all .25s ease;font-family:inherit">
    {{ $emoji }} {{ $label }}
   </button>
   @endforeach
  </div>

  {{-- Tab panels --}}
  @foreach($tabs as $key => [$label, $emoji, $color, $badge])
  @php $shots = $shotsData[$key] ?? []; @endphp
  <div id="tab-panel-{{ $key }}" role="tabpanel" aria-label="{{ $label }} screenshots" class="screenshots tab-panel {{ $key===$defaultTab ? '' : 'hidden' }}" data-role="{{ $key }}">
   @if(!empty($shots))
    @foreach($shots as $idx => $shot)
    <div class="screen-card reveal" onclick="openLightbox('{{ $key }}', {{ $idx }})" role="button" tabindex="0" aria-label="Preview {{ $shot['label'] ?? $label.' screenshot' }}">
     <img src="{{ $shot['url'] ?? asset('storage/'.$shot['path']) }}" alt="{{ $shot['label'] ?? $label.' Screenshot' }}" loading="lazy">
     <div class="screen-label"><span class="screen-badge badge-{{ $badge }}">{{ $label }}</span> {{ $shot['label'] ?? '' }}</div>
    </div>
    @endforeach
   @else
    <div class="screen-card empty-state reveal" style="grid-column:1/-1">
     <div style="background:linear-gradient(135deg,{{ $color }},{{ $color }}88);padding:48px 20px;text-align:center;display:grid;place-items:center;border-radius:24px">
      <p style="font-weight:700;font-size:1rem;color:#fff">📸 Belum ada screenshot {{ $label }}</p>
      <p style="font-size:.8rem;opacity:.7;color:#fff;margin-top:4px">Upload di Admin Panel → Welcome Editor</p>
     </div>
    </div>
   @endif
  </div>
  @endforeach
 </div>
</section>

{{-- ===== LIGHTBOX ===== --}}
<div id="lightbox" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(10,10,15,.94);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px)" onclick="closeLightbox(event)">
  {{-- Close --}}
  <button onclick="closeLightbox()" aria-label="Tutup" style="position:absolute;top:16px;right:16px;width:44px;height:44px;border-radius:50%;border:2px solid rgba(255,255,255,.2);background:rgba(255,255,255,.08);color:#fff;font-size:1.3rem;cursor:pointer;z-index:10;display:grid;place-items:center;transition:all .2s;font-family:inherit">✕</button>
  {{-- Prev --}}
  <button id="lightbox-prev" onclick="event.stopPropagation();lightboxNav(-1)" aria-label="Sebelumnya" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);width:48px;height:48px;border-radius:50%;border:none;background:rgba(255,255,255,.1);color:#fff;font-size:1.6rem;cursor:pointer;z-index:10;display:grid;place-items:center;transition:all .2s;font-family:inherit;line-height:1">‹</button>
  {{-- Next --}}
  <button id="lightbox-next" onclick="event.stopPropagation();lightboxNav(1)" aria-label="Berikutnya" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);width:48px;height:48px;border-radius:50%;border:none;background:rgba(255,255,255,.1);color:#fff;font-size:1.6rem;cursor:pointer;z-index:10;display:grid;place-items:center;transition:all .2s;font-family:inherit;line-height:1">›</button>
  {{-- Label --}}
  <div id="lightbox-label" style="position:absolute;top:20px;left:50%;transform:translateX(-50%);color:#fff;font-weight:700;font-size:.9rem;text-shadow:0 1px 6px rgba(0,0,0,.6);pointer-events:none;z-index:5"></div>
  {{-- Image --}}
  <div style="display:flex;align-items:center;justify-content:center;width:100%;height:100%;padding:72px 56px">
   <img id="lightbox-img" src="" alt="" style="max-width:100%;max-height:100%;object-fit:contain;border-radius:16px;box-shadow:0 20px 60px rgba(0,0,0,.5);transition:opacity .25s ease" />
  </div>
  {{-- Counter --}}
  <div id="lightbox-counter" style="position:absolute;bottom:56px;left:50%;transform:translateX(-50%);color:rgba(255,255,255,.65);font-weight:700;font-size:.82rem"></div>
  {{-- Dots --}}
  <div id="lightbox-dots" style="position:absolute;bottom:24px;left:50%;transform:translateX(-50%);display:flex;gap:8px;flex-wrap:wrap;justify-content:center;max-width:90%"></div>
</div>

<script>
// ═══════════════════════════════════════════
// SCREENSHOT TABS + LIGHTBOX — vanilla JS
// ═══════════════════════════════════════════
(function() {
  // Data injected from PHP
  var screenshotData = {!! json_encode($allShotsJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!};
  var currentRole   = '{{ $defaultTab }}';
  var currentIndex  = 0;

  var tabColors = {
    @foreach($tabs as $key => [$l, $e, $color, $b])
    '{{ $key }}': '{{ $color }}',
    @endforeach
  };

  // ── DOM refs ──
  var lb       = document.getElementById('lightbox');
  var lbImg    = document.getElementById('lightbox-img');
  var lbCount  = document.getElementById('lightbox-counter');
  var lbDots   = document.getElementById('lightbox-dots');
  var lbLabel  = document.getElementById('lightbox-label');
  var lbPrev   = document.getElementById('lightbox-prev');
  var lbNext   = document.getElementById('lightbox-next');
  var touchStartX = 0, touchEndX = 0;

  // ── TAB SWITCHING ──
  window.switchScreenshotTab = function(role) {
    if (currentRole === role && !document.getElementById('tab-panel-'+role).classList.contains('hidden')) return;
    currentRole = role;

    // Hide all panels
    var panels = document.querySelectorAll('.tab-panel');
    panels.forEach(function(p) {
      p.classList.add('hidden');
    });

    // Show target panel
    var panel = document.getElementById('tab-panel-'+role);
    if (!panel) return;
    panel.classList.remove('hidden');
    // Force reflow then animate in
    panel.offsetHeight;
    panel.style.display = '';
    panel.style.opacity = '1';
    panel.style.transform = 'translateY(0)';

    // Update tab buttons
    var btns = document.querySelectorAll('.screenshot-tab');
    btns.forEach(function(b) {
      var r = b.getAttribute('data-role');
      var c = tabColors[r] || '#667eea';
      var active = (r === role);
      b.style.background    = active ? c : '#fff';
      b.style.color         = active ? '#fff' : '#374151';
      b.style.borderColor   = active ? c : '#f0ece6';
      b.setAttribute('aria-selected', active ? 'true' : 'false');
    });

    // Re-trigger reveals for newly visible cards
    setTimeout(function() {
      panel.querySelectorAll('.reveal:not(.visible)').forEach(function(el) {
        var r = el.getBoundingClientRect();
        if (r.top < window.innerHeight && r.bottom > 0) el.classList.add('visible');
      });
    }, 350);
  };

  // ── LIGHTBOX ──
  window.openLightbox = function(role, index) {
    currentRole  = role;
    currentIndex = index;
    renderSlide();
    lb.style.display = 'block';
    document.body.style.overflow = 'hidden';
  };

  window.closeLightbox = function(e) {
    // Only close on overlay click (not children) or direct call
    if (e && e.target !== lb) return;
    lb.style.display = 'none';
    document.body.style.overflow = '';
  };

  window.lightboxNav = function(dir) {
    var shots = screenshotData[currentRole] || [];
    if (shots.length === 0) return;
    currentIndex = (currentIndex + dir + shots.length) % shots.length;
    renderSlide();
  };

  function renderSlide() {
    var shots = screenshotData[currentRole] || [];
    if (shots.length === 0) { closeLightbox(); return; }

    var s = shots[currentIndex];
    lbImg.style.opacity = '0';
    setTimeout(function() {
      lbImg.src = s.url;
      lbImg.alt = s.label;
      lbLabel.textContent = s.label;
      lbCount.textContent = (currentIndex + 1) + ' / ' + shots.length;
      lbImg.style.opacity = '1';
    }, 120);

    // Dots
    var html = '';
    for (var i = 0; i < shots.length; i++) {
      html += '<button onclick="event.stopPropagation();window._jumpSlide(\''+currentRole+'\','+i+')" style="width:10px;height:10px;border-radius:50%;border:none;background:'+(i===currentIndex?'#fff':'rgba(255,255,255,.3)')+';cursor:pointer;transition:background .2s;padding:0" aria-label="Slide '+(i+1)+'"></button>';
    }
    lbDots.innerHTML = html;

    // Nav buttons
    lbPrev.style.display  = shots.length > 1 ? '' : 'none';
    lbNext.style.display  = shots.length > 1 ? '' : 'none';
  }

  window._jumpSlide = function(role, idx) {
    currentRole = role;
    currentIndex = idx;
    renderSlide();
  };

  // ── KEYBOARD ──
  document.addEventListener('keydown', function(e) {
    if (lb.style.display !== 'block') return;
    switch(e.key) {
      case 'Escape':    closeLightbox(); break;
      case 'ArrowLeft': lightboxNav(-1); e.preventDefault(); break;
      case 'ArrowRight':lightboxNav(1);  e.preventDefault(); break;
    }
  });

  // ── TOUCH SWIPE ──
  lb.addEventListener('touchstart', function(e) { touchStartX = e.changedTouches[0].screenX; }, {passive:true});
  lb.addEventListener('touchend',  function(e) {
    touchEndX = e.changedTouches[0].screenX;
    var diff = touchStartX - touchEndX;
    if (Math.abs(diff) > 50) lightboxNav(diff > 0 ? 1 : -1);
  }, {passive:true});

  // ── HOVER EFFECT for nav buttons ──
  [lbPrev, lbNext].forEach(function(btn) {
    btn.addEventListener('mouseenter', function() { this.style.background = 'rgba(255,255,255,.25)'; });
    btn.addEventListener('mouseleave', function() { this.style.background = 'rgba(255,255,255,.1)'; });
  });
})();
</script>
<section id="tutorial" class="section section-alt">
 <div class="container text-center">
  <span class="section-tag coral">🎬 Video Tutorial</span>
  <h2 class="reveal">{{ $video->title ?? "Lihat Lenbee dalam 3 Menit" }}</h2>
  <p class="subtitle reveal">{{ $video->subtitle ?? "Video singkat cara menggunakan Lenbee." }}</p>
  @php
    // Extract clean YouTube ID — handles both raw IDs and full URLs
    $rawYt = $video->content['youtube_id'] ?? '';
    $ytId = \App\Http\Controllers\Admin\WelcomeEditorController::extractYoutubeIdStatic($rawYt);
    $hasVideo = !empty($ytId) && $ytId !== 'PLACEHOLDER_ID';
  @endphp
  @if($hasVideo)
  <div class="video-wrapper reveal">
   <div id="yt-player-wrapper" style="position:relative;aspect-ratio:16/9;cursor:pointer;overflow:hidden;border-radius:24px;background:#1e293b" onclick="this.innerHTML='<iframe src=\'https://www.youtube.com/embed/{{ $ytId }}?autoplay=1&rel=0\' allow=\'autoplay;encrypted-media;fullscreen\' allowfullscreen style=\'width:100%;height:100%;border:none\'></iframe>'">

    {{-- YouTube thumbnail cover --}}
    <img src="https://img.youtube.com/vi/{{ $ytId }}/maxresdefault.jpg"
         onerror="this.onerror=null;this.src='https://img.youtube.com/vi/{{ $ytId }}/hqdefault.jpg'"
         alt="Video thumbnail"
         style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover"
         loading="lazy">

    {{-- Dark overlay for play button visibility --}}
    <div class="yt-overlay" style="position:absolute;inset:0;background:rgba(0,0,0,.25);transition:background .3s"></div>

    {{-- Play button centered --}}
    <div style="position:absolute;inset:0;display:grid;place-items:center;pointer-events:none">
     <div style="width:80px;height:80px;border-radius:50%;background:rgba(255,255,255,.92);display:grid;place-items:center;box-shadow:0 8px 32px rgba(0,0,0,.35);transition:transform .25s,box-shadow .25s" id="yt-play-btn">
      <svg width="30" height="30" viewBox="0 0 24 24" fill="#FF0000" style="margin-left:4px"><path d="M8 5v14l11-7z"/></svg>
     </div>
    </div>

    {{-- Label bawah --}}
    <div style="position:absolute;bottom:16px;left:50%;transform:translateX(-50%);color:#fff;font-weight:700;font-size:.9rem;text-shadow:0 2px 8px rgba(0,0,0,.5);pointer-events:none;display:flex;align-items:center;gap:8px">
     <svg width="20" height="20" viewBox="0 0 24 24" fill="#FF0000"><path d="M8 5v14l11-7z"/></svg>
     Tonton Video Tutorial
    </div>
   </div>
  </div>
  @endif
 </div>
</section>

{{-- ===== SOCIAL PROOF ===== --}}
<section id="testimoni" class="section">
 <div class="container text-center">
  <span class="section-tag lavender">💬 Testimoni</span>
  <h2 class="reveal">{{ $testimonials->title ?? "Dipercaya Ratusan Pengajar >Dipercaya Ratusan Pengajar & Lembaga< Lembaga" }}</h2>
  <p class="subtitle reveal">{{ $testimonials->subtitle ?? "Kata mereka yang sudah merasakan kemudahan Lenbee." }}</p>
  <div class="stats-bar reveal">
   <div class="stat-item"><div class="stat-number">50+</div><div class="stat-label">Lembaga Aktif</div></div>
   <div class="stat-item"><div class="stat-number">500+</div><div class="stat-label">Siswa Belajar</div></div>
   <div class="stat-item"><div class="stat-number">1.200+</div><div class="stat-label">Tugas Dikerjakan</div></div>
   <div class="stat-item"><div class="stat-number">4.9 ★</div><div class="stat-label">Rating Pengguna</div></div>
  </div>
  <div class="testimonials">
   <div class="testimonial-card reveal">
    <div class="stars">★★★★★</div>
    <p class="testimonial-text">"Sebelum pakai Lenbee, saya pusing mengelola 3 grup WA dan Google Drive yang berantakan. Sekarang semua materi, tugas, dan nilai siswa ada di satu tempat. Orang tua murid juga senang bisa pantau progres anak."</p>
    <div style="display:flex;align-items:center;gap:10px">
     <div class="testimonial-avatar" style="background:linear-gradient(135deg,#FF6B6B,#FF85A2)">BA</div>
     <div><div class="testimonial-author">Bu Anita</div><div class="testimonial-role">Pemilik Bimbel Cendekia, Jakarta</div></div>
    </div>
   </div>
   <div class="testimonial-card reveal">
    <div class="stars">★★★★★</div>
    <p class="testimonial-text">"Fitur gamifikasi-nya keren! Siswa saya jadi semangat karena ada misi dan lencana. Dulu susah disuruh belajar, sekarang mereka yang nanya misi selanjutnya apa. Nilai rata-rata naik 20%!"</p>
    <div style="display:flex;align-items:center;gap:10px">
     <div class="testimonial-avatar" style="background:linear-gradient(135deg,#4ECDC4,#A8E6CF)">PR</div>
     <div><div class="testimonial-author">Pak Ridwan</div><div class="testimonial-role">Guru Matematika, Surabaya</div></div>
    </div>
   </div>
   <div class="testimonial-card reveal">
    <div class="stars">★★★★★</div>
    <p class="testimonial-text">"Sertifikat otomatis dengan QR Code bikin lembaga kami terlihat profesional. Orang tua bisa scan dan verifikasi keasliannya. Satu fitur yang bikin kami unggul dari kompetitor."</p>
    <div style="display:flex;align-items:center;gap:10px">
     <div class="testimonial-avatar" style="background:linear-gradient(135deg,#C3AED6,#A78BFA)">DS</div>
     <div><div class="testimonial-author">Dian Suryani</div><div class="testimonial-role">Founder EnglishCamp, Bandung</div></div>
    </div>
   </div>
  </div>
 </div>
</section>
{{-- ===== FOOTER ===== --}}
<footer class="footer">
 <div class="container"><strong>Lenbee</strong> © {{ date('Y') }} • Dibangun dengan ❤️ untuk pendidikan modern</div>
</footer>

{{-- Scroll reveal — tiny vanilla JS --}}
<script>(function(){var r=document.querySelectorAll('.reveal');if('IntersectionObserver' in window){var o=new IntersectionObserver(function(e){e.forEach(function(e){if(e.isIntersecting){e.target.classList.add('visible');o.unobserve(e.target)}})},{threshold:.12,rootMargin:'0px 0px -20px 0px'});r.forEach(function(e){o.observe(e)})}else{for(var i=0;i<r.length;i++)r[i].classList.add('visible')}})();</script>
</body>
</html>