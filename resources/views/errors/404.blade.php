<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Halaman Tidak Ditemukan — Lenbee</title>
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=quicksand:500,600,700&display=swap" rel="stylesheet"/>
  <style>
    *,::before,::after{box-sizing:border-box;margin:0;padding:0}
    body{font-family:'Quicksand',system-ui,sans-serif;background:#FFFBF5;color:#374151;min-height:100vh;display:grid;place-items:center;padding:24px;background-image:radial-gradient(circle,#f0e8e0 1px,transparent 1px);background-size:24px 24px}
    .card{background:#fff;border-radius:32px;padding:40px 32px;max-width:500px;width:100%;text-align:center;border:2px solid #D4F8F4;box-shadow:0 10px 40px rgba(78,205,196,.08)}
    .icon{font-size:4rem;margin-bottom:16px}
    h1{font-size:1.8rem;font-weight:800;color:#0d7377;margin-bottom:8px}
    .code{display:inline-block;background:#D4F8F4;color:#0d7377;padding:4px 14px;border-radius:50px;font-size:.8rem;font-weight:800;margin-bottom:20px}
    .msg{font-size:.95rem;color:#6B7280;line-height:1.7;margin-bottom:24px;font-weight:500}
    .btn{display:inline-flex;align-items:center;gap:8px;padding:14px 28px;border-radius:50px;font-weight:700;text-decoration:none;font-size:.95rem;background:linear-gradient(135deg,#4ECDC4,#A8E6CF);color:#fff;box-shadow:0 4px 18px rgba(78,205,196,.25);transition:all .2s}
    .btn:hover{transform:translateY(-2px)}
    .links{margin-top:20px;display:flex;flex-wrap:wrap;gap:10px;justify-content:center}
    .links a{font-size:.85rem;color:#6B7280;font-weight:600;text-decoration:none;padding:8px 18px;border-radius:50px;border:2px solid #f0ece6;transition:all .2s}
    .links a:hover{background:#f9fafb;border-color:#e0d8d0}
  </style>
</head>
<body>
<div class="card">
  <div class="icon">🔍</div>
  <h1>Halaman Tidak Ditemukan</h1>
  <span class="code">HTTP 404</span>
  <p class="msg">Halaman yang Anda cari tidak tersedia atau sudah dipindahkan. Mungkin URL yang dimasukkan salah, atau halaman tersebut sudah dihapus.</p>
  <a href="{{ url('/') }}" class="btn">🏠 Kembali ke Beranda</a>
  <div class="links">
    <a href="{{ route('login') }}">Masuk</a>
    <a href="{{ url('/') }}">Beranda</a>
  </div>
</div>
</body>
</html>
