{{-- Student Guide — Panduan Lengkap dari Awal --}}
@extends('layouts.app')

@section('title', 'Panduan Student')

@section('content')
@php
$steps = [
  [
    'num' => '01',
    'icon' => '🏠',
    'title' => 'Beranda — Dashboard Utama',
    'desc' => 'Setelah login, kamu akan langsung masuk ke halaman Beranda. Di sini kamu bisa lihat:',
    'points' => [
      'Level dan progres kamu saat ini (Pemula → Menengah → Mahir)',
      'Misi aktif yang sedang berjalan',
      'Tugas yang belum dikerjakan',
      'Jadwal terdekat, materi terbaru, dan nilai terakhir',
      'Feedback dari guru (kalau ada)',
    ],
    'tip' => 'Cek Beranda setiap hari biar nggak ketinggalan info penting!',
    'color' => 'amber',
  ],
  [
    'num' => '02',
    'icon' => '🏫',
    'title' => 'Kelas Saya — Gabung & Pilih Kelas',
    'desc' => 'Kelas adalah tempat kamu belajar. Biasanya kamu sudah dimasukkan oleh admin/teacher. Di halaman Kelas Saya kamu bisa:',
    'points' => [
      'Lihat semua kelas yang kamu ikuti',
      'Cek wali kelas dan progres misi per kelas',
      'Klik "Lihat Kelas" untuk masuk ke detail kelas',
    ],
    'tip' => 'Pastikan kamu sudah terdaftar di kelas yang benar. Kalau belum ada, hubungi guru/admin.',
    'color' => 'sky',
  ],
  [
    'num' => '03',
    'icon' => '📚',
    'title' => 'Program — Pilih Program Belajar',
    'desc' => 'Program adalah kumpulan materi dan tugas dalam satu tema. Di sini kamu bisa:',
    'points' => [
      'Lihat semua program yang tersedia',
      'Filter berdasarkan kelas atau kata kunci',
      'Klik program untuk lihat detail dan mulai belajar',
    ],
    'tip' => 'Program biasanya punya level (Basic → Intermediate → Advance). Mulai dari yang sesuai level kamu.',
    'color' => 'blue',
  ],
  [
    'num' => '04',
    'icon' => '📖',
    'title' => 'Materi — Belajar Ilmu Baru',
    'desc' => 'Ini inti belajarnya! Materi berisi pelajaran yang bisa kamu pelajari:',
    'points' => [
      'Baca materi pelajaran sesuai program',
      'Filter berdasarkan kelas atau program',
      'Klik materi untuk baca detail dan ikut kuis (kalau ada)',
      'Diskusi lewat kolom komentar di setiap materi',
    ],
    'tip' => 'Baca materi dengan teliti, catat poin penting, dan jangan ragu bertanya di kolom komentar!',
    'color' => 'mint',
  ],
  [
    'num' => '05',
    'icon' => '📝',
    'title' => 'Tugas — Kerjakan & Kumpulkan',
    'desc' => 'Tugas adalah cara untuk menguji pemahaman kamu. Di halaman Tugas:',
    'points' => [
      'Lihat daftar tugas yang harus dikerjakan',
      'Lihat deadline — jangan sampai telat!',
      'Klik tugas untuk lihat detail dan mulai kerjakan',
      'Upload jawaban (file) kalau tugasnya berbentuk file',
      'Setelah dinilai, lihat hasilnya di halaman Nilai',
    ],
    'tip' => 'Kerjakan tugas jauh-jauh hari sebelum deadline biar nggak panik di menit terakhir!',
    'color' => 'coral',
  ],
  [
    'num' => '06',
    'icon' => '🎯',
    'title' => 'Misi — Tantangan & Syarat Naik Level',
    'desc' => 'Misi adalah tantangan yang harus kamu selesaikan untuk naik level:',
    'points' => [
      'Ada misi umum dan misi syarat kenaikan level',
      'Selesaikan semua syarat untuk naik ke level berikutnya',
      'Setiap misi punya hadiah — lihat detailnya',
      'Progres misi bisa dipantau dari halaman Misi',
    ],
    'tip' => 'Fokus selesaikan misi satu per satu. Kalau sudah naik level, artinya kamu semakin paham!',
    'color' => 'violet',
  ],
  [
    'num' => '07',
    'icon' => '📅',
    'title' => 'Jadwal — Atur Waktu Belajar',
    'desc' => 'Jadwal membantu kamu tahu kapan ada kegiatan belajar:',
    'points' => [
      'Lihat jadwal dalam format daftar atau kalender',
      'Cek jadwal pertemuan, deadline, atau event penting',
      'Pesan jadwal (booking) kalau tersedia',
    ],
    'tip' => 'Biasakan lihat jadwal di awal minggu biar siap sepanjang minggu.',
    'color' => 'peach',
  ],
  [
    'num' => '08',
    'icon' => '🏅',
    'title' => 'Nilai — Lihat Hasil Belajar',
    'desc' => 'Di halaman Nilai kamu bisa lihat semua hasil penilaian:',
    'points' => [
      'Lihat nilai setiap tugas yang sudah dinilai',
      'Filter berdasarkan kelas atau rentang tanggal',
      'Pantau perkembangan nilai dari waktu ke waktu',
    ],
    'tip' => 'Nilai bukan segalanya — yang penting kamu terus belajar dan berkembang!',
    'color' => 'emerald',
  ],
  [
    'num' => '09',
    'icon' => '📊',
    'title' => 'Progres — Pantau Perjalanan Belajar',
    'desc' => 'Halaman Progres menampilkan perkembangan belajar kamu secara keseluruhan:',
    'points' => [
      'Lihat statistik penyelesaian materi dan tugas',
      'Cek progress di setiap kelas',
      'Lihat grafik perkembangan belajar kamu',
    ],
    'tip' => 'Gunakan halaman ini untuk evaluasi diri — bagian mana yang perlu ditingkatkan.',
    'color' => 'blue',
  ],
  [
    'num' => '10',
    'icon' => '🚀',
    'title' => 'AI Tutor — Belajar Bareng AI',
    'desc' => 'AI Tutor adalah asisten belajar pintar yang siap bantu kamu 24 jam:',
    'points' => [
      'Tanya apa aja tentang materi pelajaran',
      'Minta penjelasan ulang kalau kurang paham',
      'Dapatkan contoh soal dan latihan tambahan',
      'Riwayat chat tersimpan — bisa dibuka lagi kapan aja',
    ],
    'tip' => 'Nggak perlu malu bertanya ke AI Tutor. Semakin sering bertanya, semakin paham kamu!',
    'color' => 'amber',
  ],
  [
    'num' => '11',
    'icon' => '🎓',
    'title' => 'Sertifikat — Bukti Prestasi',
    'desc' => 'Setelah menyelesaikan program atau naik level, kamu bisa dapat sertifikat:',
    'points' => [
      'Lihat semua sertifikat yang sudah diperoleh',
      'Download sertifikat dalam format PDF',
      'Sertifikat bisa diverifikasi keasliannya',
    ],
    'tip' => 'Simpan sertifikat sebagai bukti pencapaian belajar kamu!',
    'color' => 'sun',
  ],
  [
    'num' => '12',
    'icon' => '🧾',
    'title' => 'Invoice — Cek Tagihan & Pembayaran',
    'desc' => 'Untuk urusan administrasi dan pembayaran:',
    'points' => [
      'Lihat daftar invoice/tagihan',
      'Cek status pembayaran (lunas/belum)',
      'Lihat detail invoice untuk informasi lebih lanjut',
    ],
    'tip' => 'Pastikan selalu cek invoice dan bayar tepat waktu biar nggak mengganggu proses belajar.',
    'color' => 'slate',
  ],
];

$colorMap = [
  'amber'  => ['bg' => '#F5EEE5', 'text' => '#7A6548', 'border' => '#D4C4B0', 'iconbg' => '#EDE6DC'],
  'sky'    => ['bg' => '#EDE6DC', 'text' => '#6B5B4A', 'border' => '#D4C4B0', 'iconbg' => '#E8DFD0'],
  'blue'   => ['bg' => '#EDE6DC', 'text' => '#6B5B4A', 'border' => '#D4C4B0', 'iconbg' => '#E8DFD0'],
  'mint'   => ['bg' => '#EDE6DC', 'text' => '#5A4A3A', 'border' => '#D4C4B0', 'iconbg' => '#E8DFD0'],
  'coral'  => ['bg' => '#F5EEE5', 'text' => '#7A6548', 'border' => '#D4C4B0', 'iconbg' => '#EDE6DC'],
  'violet' => ['bg' => '#F0EAE4', 'text' => '#7A6548', 'border' => '#BEA58A', 'iconbg' => '#D4C4B0'],
  'peach'  => ['bg' => '#F5EEE5', 'text' => '#7A6548', 'border' => '#D4C4B0', 'iconbg' => '#EDE6DC'],
  'emerald'=> ['bg' => '#EDE6DC', 'text' => '#5A4A3A', 'border' => '#D4C4B0', 'iconbg' => '#E8DFD0'],
  'sun'    => ['bg' => '#FAF5EE', 'text' => '#6B5B4A', 'border' => '#D4C4B0', 'iconbg' => '#F0EAE0'],
  'slate'  => ['bg' => '#F5F0EA', 'text' => '#6B5B4A', 'border' => '#D4C4B0', 'iconbg' => '#EDE6DC'],
];
@endphp

<div class="space-y-8">

  {{-- ═══ HERO ═══ --}}
  <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-800 to-slate-900 p-6 sm:p-8 shadow-lg">
    <div class="absolute inset-0 opacity-[0.07]">
      <div class="absolute -top-12 -right-12 w-48 h-48 rounded-full bg-white"></div>
      <div class="absolute -bottom-8 -left-8 w-32 h-32 rounded-full bg-white"></div>
    </div>
    <div class="relative z-10">
      <div class="flex items-center gap-3 mb-3">
        <span class="text-3xl">🗺️</span>
        <span class="text-white/50 text-xs font-bold uppercase tracking-widest">Panduan Lengkap</span>
      </div>
      <h1 class="text-2xl sm:text-3xl font-extrabold text-white mb-3">
        Cara Belajar di Lenbee
      </h1>
      <p class="text-white/70 text-sm sm:text-base max-w-2xl leading-relaxed">
        Hai! 👋 Selamat datang di Lenbee. Panduan ini bakal ngenalin kamu ke semua fitur yang ada,
        langkah demi langkah — dari awal sampai mahir. Yuk, ikuti urutannya biar pengalaman
        belajar kamu maksimal!
      </p>
      <div class="flex flex-wrap gap-2 mt-5">
        <span class="px-3 py-1.5 rounded-full text-xs font-bold bg-white/10 text-white/70">
          🎯 12 Langkah
        </span>
        <span class="px-3 py-1.5 rounded-full text-xs font-bold bg-white/10 text-white/70">
          ⏱ ~5 menit baca
        </span>
        <span class="px-3 py-1.5 rounded-full text-xs font-bold bg-white/10 text-white/70">
          🧑‍🎓 Khusus Student
        </span>
      </div>
    </div>
  </div>

  {{-- ═══ QUICK NAV — Daftar Isi ═══ --}}
  <div class="bg-white rounded-2xl border-2 border-slate-100 shadow-sm p-5">
    <h2 class="font-extrabold text-slate-800 flex items-center gap-2 mb-4 text-sm">
      <span class="w-8 h-8 rounded-xl grid place-items-center text-white text-xs" style="background:var(--grad-oak-walnut)">📋</span>
      Daftar Isi
    </h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
      @foreach($steps as $s)
      <a href="#step{{ $s['num'] }}"
         class="flex items-center gap-2.5 p-2.5 rounded-xl hover:bg-slate-50 transition-colors group">
        <span class="text-base">{{ $s['icon'] }}</span>
        <span class="text-xs font-bold text-slate-600 group-hover:text-slate-900 transition-colors">
          {{ str($s['title'])->after('—')->trim() }}
        </span>
      </a>
      @endforeach
    </div>
  </div>

  {{-- ═══ TIPS AWAL ═══ --}}
  <div class="rounded-2xl border-2 border-[#D4C4B0] bg-gradient-to-r from-[#F5EEE5] to-[#F5EEE5] p-5">
    <div class="flex items-start gap-3">
      <span class="text-xl shrink-0 mt-0.5">💡</span>
      <div>
        <h3 class="font-extrabold text-slate-800 text-sm">Tips Sebelum Mulai</h3>
        <ul class="mt-2 space-y-1 text-sm text-slate-600 leading-relaxed">
          <li>✅ Pastikan profil kamu sudah lengkap (nama, foto, dll)</li>
          <li>✅ Hubungi guru/admin kalau ada yang kurang jelas</li>
          <li>✅ Jangan malu coba fitur satu per satu — semua udah dirancang buat kamu!</li>
        </ul>
      </div>
    </div>
  </div>

  {{-- ═══ STEP-BY-STEP ═══ --}}
  @foreach($steps as $s)
  @php $c = $colorMap[$s['color']] ?? $colorMap['slate']; @endphp
  <div id="step{{ $s['num'] }}" class="scroll-mt-24">
    <div class="rounded-2xl border-2 overflow-hidden transition-shadow hover:shadow-md"
         style="border-color:{{ $c['border'] }};background:{{ $c['bg'] }}">
      {{-- Header --}}
      <div class="flex items-center gap-3 p-4 sm:p-5" style="border-bottom:1px solid {{ $c['border'] }}40">
        <span class="flex items-center justify-center w-10 h-10 rounded-xl text-lg shrink-0" style="background:{{ $c['iconbg'] }}">
          {{ $s['icon'] }}
        </span>
        <div class="flex-1 min-w-0">
          <div class="flex items-center gap-2 mb-0.5">
            <span class="text-[10px] font-extrabold uppercase tracking-wider opacity-60" style="color:{{ $c['text'] }}">Langkah {{ $s['num'] }}</span>
          </div>
          <h3 class="font-extrabold text-slate-800 text-sm sm:text-base">{{ $s['title'] }}</h3>
        </div>
      </div>
      {{-- Body --}}
      <div class="p-4 sm:p-5 bg-white/80">
        <p class="text-sm text-slate-600 leading-relaxed mb-3">{{ $s['desc'] }}</p>
        <ul class="space-y-2">
          @foreach($s['points'] as $p)
          <li class="flex items-start gap-2.5 text-sm text-slate-700">
            <span class="text-xs mt-1 shrink-0" style="color:{{ $c['text'] }}">●</span>
            <span>{{ $p }}</span>
          </li>
          @endforeach
        </ul>
        @if($s['tip'])
        <div class="mt-4 flex items-start gap-2.5 p-3 rounded-xl"
             style="background:{{ $c['border'] }}20;border:1px solid {{ $c['border'] }}40">
          <span class="text-base shrink-0">💡</span>
          <p class="text-xs font-semibold leading-relaxed" style="color:{{ $c['text'] }}">{{ $s['tip'] }}</p>
        </div>
        @endif
      </div>
    </div>
  </div>
  @endforeach

  {{-- ═══ CLOSING ═══ --}}
  <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-800 to-slate-900 p-6 sm:p-8 shadow-lg text-center">
    <div class="absolute inset-0 opacity-[0.07]">
      <div class="absolute -top-12 -right-12 w-48 h-48 rounded-full bg-white"></div>
      <div class="absolute -bottom-8 -left-8 w-32 h-32 rounded-full bg-white"></div>
    </div>
    <div class="relative z-10">
      <span class="text-4xl block mb-3">🎉</span>
      <h2 class="text-xl sm:text-2xl font-extrabold text-white mb-2">
        Selamat Belajar!
      </h2>
      <p class="text-white/60 text-sm max-w-lg mx-auto leading-relaxed">
        Itu dia semua fitur yang tersedia buat kamu. Jangan lupa mampir ke Beranda setiap hari
        buat lihat update terbaru. Kalau ada kendala, tanya aja ke guru atau AI Tutor.
      </p>
      <div class="flex flex-wrap justify-center gap-3 mt-6">
        <a href="{{ route('student.dashboard') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white/10 text-white font-bold text-sm hover:bg-white/20 transition-all">
          🏠 Ke Beranda
        </a>
        <a href="{{ route('student.classrooms.index') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white text-slate-800 font-bold text-sm hover:bg-white/90 transition-all">
          🏫 Mulai Belajar
        </a>
      </div>
    </div>
  </div>

</div>
@endsection
