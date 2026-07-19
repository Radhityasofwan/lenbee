<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Akses Ditolak — Lenbee</title>
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=quicksand:500,600,700&display=swap" rel="stylesheet"/>
  <style>
    *,::before,::after{box-sizing:border-box;margin:0;padding:0}
    body{font-family:'Quicksand',system-ui,sans-serif;background:#FFFBF5;color:#374151;min-height:100vh;display:grid;place-items:center;padding:24px;background-image:radial-gradient(circle,#f0e8e0 1px,transparent 1px);background-size:24px 24px}
    .card{background:#fff;border-radius:32px;padding:40px 32px;max-width:560px;width:100%;text-align:center;border:2px solid #FFE0E0;box-shadow:0 10px 40px rgba(255,107,107,.08)}
    .icon{font-size:4rem;margin-bottom:16px}
    h1{font-size:1.8rem;font-weight:800;color:#c0392b;margin-bottom:8px}
    .code{display:inline-block;background:#FFE0E0;color:#c0392b;padding:4px 14px;border-radius:50px;font-size:.8rem;font-weight:800;margin-bottom:20px}
    .msg{font-size:.95rem;color:#6B7280;line-height:1.7;margin-bottom:24px;font-weight:500}
    .solution{background:#FFF5F5;border-radius:20px;padding:20px;text-align:left;margin-bottom:24px;border:2px dashed #FFB3B3}
    .solution h3{font-size:.9rem;font-weight:800;color:#c0392b;margin-bottom:10px}
    .solution ol{font-size:.85rem;color:#6B7280;padding-left:20px;line-height:2}
    .solution code{background:#FFE0E0;padding:2px 8px;border-radius:6px;font-size:.8rem;font-weight:600;color:#c0392b}
    .btn{display:inline-flex;align-items:center;gap:8px;padding:14px 28px;border-radius:50px;font-weight:700;text-decoration:none;font-size:.95rem;transition:all .2s}
    .btn-primary{background:linear-gradient(135deg,#FF6B6B,#FF85A2);color:#fff;box-shadow:0 4px 18px rgba(255,107,107,.25)}.btn-primary:hover{transform:translateY(-2px)}
    .btn-secondary{background:#fff;color:#374151;border:2px solid #f0ece6;margin-left:10px}.btn-secondary:hover{background:#f9fafb}
  </style>
</head>
<body>
<div class="card">
  <div class="icon">🚫</div>
  <h1>Akses Ditolak</h1>
  <span class="code">HTTP 403</span>

  <p class="msg">
    @if(str_contains($exception->getMessage() ?? '', 'tenant'))
      <strong>Akun Anda belum terhubung ke lembaga (tenant).</strong><br>
      Setiap pengguna harus tergabung dalam satu organisasi untuk dapat mengakses fitur Lenbee.
    @elseif(str_contains($exception->getMessage() ?? '', 'permission'))
      <strong>Role akun Anda tidak memiliki izin untuk halaman ini.</strong><br>
      Setiap role (Admin, Owner, Teacher, Student, Parent) memiliki akses yang berbeda-beda.
    @else
      <strong>Anda tidak memiliki akses ke halaman ini.</strong><br>
      {{ $exception->getMessage() }}
    @endif
  </p>

  <div class="solution">
    <h3>🛠️ Cara Mengatasi</h3>
    <ol>
      @if(str_contains($exception->getMessage() ?? '', 'tenant'))
      <li>Hubungi <strong>Admin/Owner</strong> lembaga Anda</li>
      <li>Minta agar akun Anda (<code>{{ auth()->user()->email ?? 'email@contoh.com' }}</code>) ditambahkan ke lembaga yang sesuai</li>
      <li>Admin dapat mengelola ini melalui menu <code>Kelola Pengguna</code></li>
      @elseif(str_contains($exception->getMessage() ?? '', 'permission'))
      <li>Pastikan Anda login dengan akun yang memiliki <strong>role sesuai</strong></li>
      <li>Gunakan akun <code>Admin</code> untuk manajemen sistem</li>
      <li>Gunakan akun <code>Teacher</code> untuk mengelola kelas & materi</li>
      <li>Gunakan akun <code>Student</code> untuk belajar & mengerjakan tugas</li>
      @else
      <li>Pastikan Anda sudah <strong>login</strong> dengan akun yang benar</li>
      <li>Periksa apakah akun Anda masih <strong>aktif</strong></li>
      <li>Hubungi <strong>Admin</strong> jika masalah berlanjut</li>
      @endif
      <li>Jika sudah diperbaiki, <strong>logout dan login kembali</strong> agar perubahan diterapkan</li>
    </ol>
  </div>

  <div>
    <a href="{{ url('/') }}" class="btn btn-primary">🏠 Kembali ke Beranda</a>
    @auth
    <form method="POST" action="{{ route('logout') }}" style="display:inline">
      @csrf
      <button type="submit" class="btn btn-secondary">🔄 Logout & Coba Lagi</button>
    </form>
    @else
    <a href="{{ route('login') }}" class="btn btn-secondary">🔑 Login Kembali</a>
    @endauth
  </div>
</div>
</body>
</html>
