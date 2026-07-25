<!DOCTYPE html>
<html lang="id">
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <meta name="csrf-token" content="{{ csrf_token() }}">
 <title>Masuk — Lenbee LMS</title>

 {{-- Poppins font --}}
 <link rel="preconnect" href="https://fonts.bunny.net">
 <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700,800&display=swap" rel="stylesheet"/>

 <style>
 /* ============================================================
  LENBEE LOGIN — Warm Wood Theme
  ============================================================ */
 *,::before,::after{box-sizing:border-box;margin:0;padding:0}
 body{
  font-family:'Poppins','Segoe UI',system-ui,-apple-system,BlinkMacSystemFont,sans-serif;
  color:#4A3728;background:#F5F0EA;min-height:100vh;display:grid;place-items:center;
  padding:20px;-webkit-font-smoothing:antialiased;
 }
 :root{
  --oak:#C4A882;--oak-bg:#F0EAE0;--oak-soft:#F8F3EC;
  --walnut:#A88B6A;--walnut-bg:#EDE6DC;
  --cherry:#C49A72;--cherry-bg:#F0EAE4;
  --maple:#D4B89A;--maple-bg:#F5EEE5;
  --teak:#B8A080;--teak-bg:#EDE4D8;
  --elm:#BEA58A;--elm-bg:#F0EAE4;
  --grad-oak-walnut:linear-gradient(135deg,var(--oak),var(--walnut));
  --grad-maple-cherry:linear-gradient(135deg,var(--maple),var(--cherry));
  --text:#4A3728;--text-muted:#8B7355;--radius:18px;--radius-lg:28px;
 }
 .sr-only{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}

 /* ---------- PANEL ---------- */
 .panel{width:100%;max-width:880px;display:grid;grid-template-columns:1fr;background:#FEFCFA;border-radius:var(--radius-lg);box-shadow:0 10px 50px rgba(139,115,85,.1);overflow:hidden}

 /* Left decorative */
 .panel-left{display:none;position:relative;overflow:hidden}
 .panel-left-bg{position:absolute;inset:0;background:var(--grad-oak-walnut);display:flex;flex-direction:column;justify-content:center;align-items:center;padding:40px;color:#fff;text-align:center}
 .panel-left-bg h2{font-size:2rem;font-weight:800;line-height:1.2;margin-bottom:12px}
 .panel-left-bg p{opacity:.9;font-size:1rem;line-height:1.6;max-width:260px}
 .panel-left-decor{position:absolute;border-radius:50%;background:rgba(255,255,255,.12)}
 .decor-1{width:220px;height:220px;top:-40px;right:-40px}
 .decor-2{width:160px;height:160px;bottom:-30px;left:-30px}
 .decor-3{width:100px;height:100px;top:50%;right:20px}

 /* Right form */
 .panel-right{padding:32px 24px;display:flex;flex-direction:column;justify-content:center}
 .panel-right-inner{max-width:380px;width:100%;margin:0 auto}

 .logo{display:inline-flex;align-items:center;gap:8px;text-decoration:none;font-weight:800;font-size:1.2rem;color:var(--text);margin-bottom:24px}
 .logo-icon{width:36px;height:36px;border-radius:12px;background:var(--grad-oak-walnut);display:grid;place-items:center;font-size:1.1rem;color:#fff}

 h1{font-size:1.6rem;font-weight:800;margin-bottom:4px;letter-spacing:-.5px}
 .subtitle{color:var(--text-muted);font-size:.9rem;margin-bottom:24px}

 /* ---------- FORM ---------- */
 .form-group{margin-bottom:16px}
 .form-label{display:block;font-size:.85rem;font-weight:700;margin-bottom:5px;color:var(--text)}
 .form-label-row{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:5px}
 .form-forgot{font-size:.8rem;color:var(--oak);text-decoration:none;font-weight:600}
 .form-forgot:hover{text-decoration:underline}
 .input-wrap{position:relative}
 .input-wrap input{width:100%;padding:12px 14px 12px 40px;border:1.5px solid #E8DFD0;border-radius:14px;font-size:.95rem;font-family:inherit;color:var(--text);background:#F8F3EC;transition:border-color .2s,box-shadow .2s;outline:none}
 .input-wrap input:focus{border-color:var(--oak);box-shadow:0 0 0 3px rgba(196,168,130,.15);background:#FEFCFA}
 .input-wrap input::placeholder{color:#C4B8A8}
 .input-icon{position:absolute;left:14px;top:50%;transform:translateY(-50%);font-size:1rem;color:#C4B8A8;pointer-events:none}

 .toggle-pw{position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:1.1rem;padding:4px 6px;color:var(--text-muted)}
 .toggle-pw:hover{color:var(--text)}

 .remember-row{display:flex;align-items:center;gap:8px;margin-bottom:20px;font-size:.85rem;color:var(--text-muted)}
 .remember-row input[type=checkbox]{width:16px;height:16px;accent-color:var(--oak)}

 .btn-submit{width:100%;padding:13px;border:none;border-radius:14px;background:var(--grad-oak-walnut);color:#fff;font-weight:700;font-size:1rem;cursor:pointer;transition:transform .2s,box-shadow .2s;font-family:inherit}
 .btn-submit:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(196,168,130,.35)}
 .btn-submit:active{transform:scale(.98)}

 .bottom-link{text-align:center;margin-top:20px;font-size:.88rem;color:var(--text-muted)}
 .bottom-link a{color:var(--oak);text-decoration:none;font-weight:700}
 .bottom-link a:hover{text-decoration:underline}

 /* ---------- ALERTS ---------- */
 .alert{padding:12px 16px;border-radius:14px;font-size:.85rem;margin-bottom:16px;line-height:1.5}
 .alert-success{background:#EDE6DC;color:#6B5B4A;border:1px solid #D4C4B0}
 .alert-error{background:#F5EEE5;color:#8B5A4A;border:1px solid #E0D0B8}
 .alert-error ul{list-style:none;padding:0;margin:4px 0 0}
 .alert-error li{margin-top:2px}

 /* ---------- DECORATIVE BG SHAPES ---------- */
 .bg-shapes{position:fixed;inset:0;overflow:hidden;pointer-events:none;z-index:-1}
 .bg-shape{position:absolute;border-radius:50%;opacity:.08}
 .bg-shape-1{width:280px;height:280px;background:var(--oak);top:-60px;left:-60px}
 .bg-shape-2{width:220px;height:220px;background:var(--maple);bottom:-50px;right:-50px}
 .bg-shape-3{width:160px;height:160px;background:var(--elm);top:50%;left:45%}

 /* ---------- RESPONSIVE ---------- */
 @media(min-width:640px){
  .panel{grid-template-columns:1fr 1fr}
  .panel-left{display:flex}
  .panel-right{padding:40px 32px}
 }
 @media(min-width:768px){
  .panel-right{padding:48px 40px}
  h1{font-size:1.8rem}
 }
 @media(prefers-reduced-motion:reduce){
  *{animation-duration:.01ms!important;transition-duration:.01ms!important}
 }
 </style>
</head>
<body>

{{-- Background decorations --}}
<div class="bg-shapes">
 <div class="bg-shape bg-shape-1"></div>
 <div class="bg-shape bg-shape-2"></div>
 <div class="bg-shape bg-shape-3"></div>
</div>

{{-- MAIN PANEL --}}
<div class="panel">

 {{-- LEFT: Decorative --}}
 <div class="panel-left">
 <div class="panel-left-bg">
  <div class="panel-left-decor decor-1"></div>
  <div class="panel-left-decor decor-2"></div>
  <div class="panel-left-decor decor-3"></div>
  <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom:16px;opacity:.9"><circle cx="12" cy="12" r="9"/><path d="M9 12l2 2 4-4"/></svg>
  <h2>Selamat Datang Kembali!</h2>
  <p>Masuk ke dasbor Anda untuk melanjutkan proses belajar dan mengajar yang menyenangkan.</p>
 </div>
 </div>

 {{-- RIGHT: Form --}}
 <div class="panel-right">
 <div class="panel-right-inner">
  <a href="/" class="logo">
  <span class="logo-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M9 12l2 2 4-4"/></svg></span>Lenbee
  </a>
  <h1>Masuk</h1>
  <p class="subtitle">Masukkan kredensial akun Anda.</p>

  {{-- Session Status --}}
  @if (session('status'))
  <div class="alert alert-success">{{ session('status') }}</div>
  @endif

  {{-- Validation Errors --}}
  @if ($errors->any())
  <div class="alert alert-error">
   <strong>Whoops!</strong> Ada masalah dengan input Anda.
   <ul>
   @foreach ($errors->all() as $error)
    <li>• {{ $error }}</li>
   @endforeach
   </ul>
  </div>
  @endif

  <form method="POST" action="{{ route('login') }}">
  @csrf

  {{-- Email --}}
  <div class="form-group">
   <label for="email" class="form-label">Email</label>
   <div class="input-wrap">
   <span class="input-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 4l-10 7L2 4"/></svg></span>
   <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
     autocomplete="username" placeholder="nama@email.com">
   </div>
  </div>

  {{-- Password --}}
  <div class="form-group">
   <div class="form-label-row">
   <label for="password" class="form-label">Password</label>
   @if (Route::has('password.request'))
    <a href="{{ route('password.request') }}" class="form-forgot">Lupa password?</a>
   @endif
   </div>
   <div class="input-wrap">
   <span class="input-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg></span>
   <input id="password" type="password" name="password" required autocomplete="current-password"
     placeholder="••••••••">
   <button type="button" class="toggle-pw" id="togglePwBtn" aria-label="Toggle password">
    <svg id="eyeShow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
    <svg id="eyeHide" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
   </button>
   </div>
  </div>

  {{-- Remember Me --}}
  <label class="remember-row">
   <input type="checkbox" name="remember">
   <span>Ingat saya di perangkat ini</span>
  </label>

  <button type="submit" class="btn-submit">Masuk ke Dasbor</button>
  </form>

  @if (Route::has('register'))
  <p class="bottom-link">
   Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang →</a>
  </p>
  @endif
 </div>
 </div>

</div>

<script>
document.getElementById('togglePwBtn').addEventListener('click',function(){
 var p=document.getElementById('password');
 var was=p.type==='password';
 p.type=was?'text':'password';
 document.getElementById('eyeShow').style.display=was?'none':'';
 document.getElementById('eyeHide').style.display=was?'':'none';
});
</script>
</body>
</html>