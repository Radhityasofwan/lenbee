<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Offline — LMS Lenbee</title>
<style>
  *{box-sizing:border-box;margin:0;padding:0}
  body{min-height:100vh;display:flex;align-items:center;justify-content:center;
       background:#F7F2EC;font-family:'Segoe UI',system-ui,sans-serif;
       background-image:repeating-linear-gradient(0deg,transparent,transparent 24px,rgba(196,168,130,.03) 24px,rgba(196,168,130,.03) 25px)}
  .card{text-align:center;padding:2.5rem 2rem;max-width:360px;width:90%;
        background:#fff;border-radius:2rem;
        box-shadow:0 4px 32px rgba(139,115,85,.12)}
  .icon{width:72px;height:72px;background:linear-gradient(135deg,#D4A870,#A88B6A);
        border-radius:1.5rem;margin:0 auto 1.5rem;display:flex;align-items:center;justify-content:center}
  .icon svg{width:36px;height:36px;color:#fff;stroke:#fff;fill:none}
  h1{font-size:1.4rem;font-weight:800;color:#4A3728;margin-bottom:.5rem}
  p{font-size:.9rem;color:#8B7355;line-height:1.6;margin-bottom:1.5rem}
  button{padding:.75rem 2rem;border-radius:1rem;border:none;cursor:pointer;font-weight:700;
         font-size:.9rem;background:linear-gradient(135deg,#D4A870,#A88B6A);color:#fff;
         box-shadow:0 2px 10px rgba(196,168,130,.4);transition:transform .15s,box-shadow .15s}
  button:hover{transform:translateY(-1px);box-shadow:0 4px 16px rgba(196,168,130,.5)}
  button:active{transform:translateY(0)}
</style>
</head>
<body>
<div class="card">
  <div class="icon">
    <svg viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
      <path d="M1 6s4-2 11-2 11 2 11 2"/><path d="M1 12s4-2 11-2 11 2 11 2"/>
      <line x1="1" y1="18" x2="23" y2="6"/>
    </svg>
  </div>
  <h1>Tidak Ada Koneksi</h1>
  <p>Kamu sedang offline. Periksa koneksi internet lalu coba lagi.</p>
  <button onclick="location.reload()">Coba Lagi</button>
</div>
</body>
</html>
