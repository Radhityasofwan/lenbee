<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Verifikasi Email — Lenbee LMS</title>
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=quicksand:500,600,700&display=swap" rel="stylesheet"/>
  <style>
    *,::before,::after{box-sizing:border-box;margin:0;padding:0}
    body{
      font-family:'Quicksand',system-ui,sans-serif;
      background:linear-gradient(135deg,#FFFBF5,#F5FDFC,#FFFBF5);
      color:#374151;min-height:100vh;display:grid;place-items:center;padding:24px;
      background-image:radial-gradient(circle,#f0e8e0 1px,transparent 1px);background-size:28px 28px;
    }
    .panel{
      background:#fff;border-radius:36px;
      max-width:560px;width:100%;
      box-shadow:0 8px 40px rgba(0,0,0,.05),0 2px 12px rgba(0,0,0,.03);
      border:2px solid #e8f4f2;overflow:hidden;
    }
    .panel-top{
      background:linear-gradient(135deg,#4ECDC4,#A8E6CF);
      padding:40px 32px 56px;text-align:center;color:#fff;position:relative;
    }
    .panel-top::after{
      content:'';position:absolute;bottom:-28px;left:50%;transform:translateX(-50%);
      width:56px;height:56px;background:#fff;border-radius:50%;
      box-shadow:0 4px 16px rgba(0,0,0,.06);
    }
    .mail-icon{
      display:inline-flex;align-items:center;justify-content:center;
      width:72px;height:72px;background:rgba(255,255,255,.2);border-radius:50%;
      margin-bottom:16px;backdrop-filter:blur(8px);
    }
    .mail-icon svg{width:36px;height:36px;color:#fff}
    .panel-top h1{font-size:1.5rem;font-weight:800;margin-bottom:6px;letter-spacing:-.3px}
    .panel-top p{font-size:.9rem;opacity:.9;font-weight:500}
    .panel-body{padding:48px 32px 32px}
    .email-pill{
      display:inline-flex;align-items:center;gap:8px;
      background:#f0fdfa;border:2px solid #ccfbf1;border-radius:50px;
      padding:10px 20px;font-weight:700;color:#0d7377;font-size:.9rem;
      margin-bottom:24px;word-break:break-all;
    }
    .email-pill svg{width:18px;height:18px;flex-shrink:0}

    .steps{text-align:left;margin-bottom:24px}
    .step{display:flex;gap:14px;padding:12px 0;align-items:flex-start}
    .step-num{
      width:32px;height:32px;border-radius:50%;
      background:#f0fdfa;color:#0d7377;font-weight:800;font-size:.85rem;
      display:grid;place-items:center;flex-shrink:0;border:2px solid #ccfbf1;
    }
    .step-text{font-size:.85rem;color:#64748b;font-weight:500;line-height:1.6}
    .step-text strong{color:#374151}

    .alert{background:#f0fdfa;color:#0d7377;border-radius:18px;padding:14px 18px;font-size:.82rem;font-weight:700;margin-bottom:20px;border:2px solid #ccfbf1;display:flex;align-items:center;gap:10px}
    .btn{
      display:inline-flex;align-items:center;justify-content:center;gap:8px;
      padding:14px 28px;border-radius:50px;font-weight:700;font-size:.9rem;
      transition:all .2s;cursor:pointer;border:none;font-family:inherit;width:100%;
    }
    .btn-primary{
      background:linear-gradient(135deg,#4ECDC4,#A8E6CF);color:#fff;
      box-shadow:0 4px 18px rgba(78,205,196,.25);
    }
    .btn-primary:hover{transform:translateY(-2px);box-shadow:0 6px 24px rgba(78,205,196,.35)}
    .btn-ghost{
      background:#fff;color:#64748b;border:2px solid #e2e8f0;margin-top:10px;
    }
    .btn-ghost:hover{background:#f8fafc;border-color:#cbd5e1}

    .trust-row{display:flex;gap:16px;justify-content:center;margin-top:20px}
    .trust-badge{display:flex;align-items:center;gap:6px;font-size:.72rem;color:#94a3b8;font-weight:600}
    .trust-badge svg{width:14px;height:14px}
  </style>
</head>
<body>
<div class="panel">

  <div class="panel-top">
    <div class="mail-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
        <rect x="2" y="4" width="20" height="16" rx="2"/>
        <path d="M22 4l-10 7L2 4"/>
      </svg>
    </div>
    <h1>Verifikasi Email</h1>
    <p>Satu langkah lagi untuk mengamankan akun Anda</p>
  </div>

  <div class="panel-body">

    @if (session('status') == 'verification-link-sent')
    <div class="alert">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><path d="M22 4L12 14.01l-3-3"/></svg>
      Link verifikasi baru telah dikirim! Cek inbox atau folder spam Anda.
    </div>
    @endif

    <div class="email-pill">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 4l-10 7L2 4"/></svg>
      {{ auth()->user()->email ?? 'email@anda.com' }}
    </div>

    <div class="steps">
      <div class="step">
        <div class="step-num">1</div>
        <div class="step-text">Buka <strong>inbox email</strong> Anda. Kami sudah mengirim link verifikasi.</div>
      </div>
      <div class="step">
        <div class="step-num">2</div>
        <div class="step-text">Klik tombol <strong>"Verify Email Address"</strong> di dalam email tersebut.</div>
      </div>
      <div class="step">
        <div class="step-num">3</div>
        <div class="step-text">Anda akan otomatis diarahkan ke <strong>dashboard</strong> Lenbee. Selesai! 🎉</div>
      </div>
    </div>

    <form method="POST" action="{{ route('verification.send') }}">
      @csrf
      <button type="submit" class="btn btn-primary">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><path d="M7 10l5 5 5-5"/><path d="M12 15V3"/></svg>
        Kirim Ulang Email Verifikasi
      </button>
    </form>

    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="btn btn-ghost">🚪 Logout & Kembali Nanti</button>
    </form>

    <div class="trust-row">
      <div class="trust-badge">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        Email Terenkripsi
      </div>
      <div class="trust-badge">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M9 12l2 2 4-4"/></svg>
        Verifikasi Aman
      </div>
    </div>

  </div>
</div>
</body>
</html>
