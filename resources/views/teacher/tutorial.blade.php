{{-- resources/views/teacher/tutorial.blade.php --}}
@extends('layouts.app')

@section('title', 'Panduan Fitur')

@section('content')
@php
 $user = Auth::user();

 // Step-by-step tutorial — urutan logis dari setup sampai evaluasi
 $steps = [
  [
   'num'     => '01',
   'icon'    => 'dashboard',
   'dot'     => '#A78BFA',
   'title'   => 'Dashboard',
   'subtitle'=> 'Pahami dasbor guru Anda',
   'desc'    => 'Dashboard adalah pusat kendali Anda. Di sini Anda bisa melihat ringkasan semua aktivitas mengajar: jumlah program, tugas terbuka, kelas mendatang, dan pengumpulan terbaru dalam satu layar.',
   'actions' => [
    'Lihat statistik KPI mengajar (program, tugas, kelas, penilaian).',
    'Cek "Kelas Mendatang" untuk jadwal terdekat Anda.',
    'Pantau "Pengumpulan Terbaru" — tahu mana yang sudah/belum dinilai.',
   ],
   'route'   => 'teacher.dashboard',
   'btn'     => 'Buka Dashboard',
   'color'   => 'violet',
  ],
  [
   'num'     => '02',
   'icon'    => 'classroom',
   'dot'     => '#34D399',
   'title'   => 'Kelas',
   'subtitle'=> 'Buat dan atur kelas Anda',
   'desc'    => 'Kelas adalah wadah utama untuk mengelompokkan siswa. Sebagai wali kelas, Anda bisa membuat kelas, menambahkan anggota, dan mengaitkan program pembelajaran ke setiap kelas.',
   'actions' => [
    'Buat kelas baru — beri nama dan deskripsi yang jelas.',
    'Tambah siswa ke dalam kelas melalui menu "Kelola Anggota".',
    'Setiap kelas bisa memiliki banyak program dan banyak siswa.',
   ],
   'route'   => 'teacher.classrooms.index',
   'btn'     => 'Kelola Kelas',
   'color'   => 'emerald',
  ],
  [
   'num'     => '03',
   'icon'    => 'student',
   'dot'     => '#FBBF24',
   'title'   => 'Siswa',
   'subtitle'=> 'Kenali dan pantau siswa Anda',
   'desc'    => 'Halaman Siswa menampilkan daftar seluruh siswa dalam naungan Anda. Klik nama siswa untuk melihat detail lengkap: progres belajar, riwayat tugas, nilai, dan kehadiran.',
   'actions' => [
    'Lihat daftar semua siswa — gunakan filter kelas bila perlu.',
    'Klik nama siswa untuk melihat halaman detail individunya.',
    'Pantau siswa yang perlu perhatian khusus dari progres mereka.',
   ],
   'route'   => 'teacher.students.index',
   'btn'     => 'Lihat Daftar Siswa',
   'color'   => 'amber',
  ],
  [
   'num'     => '04',
   'icon'    => 'program',
   'dot'     => '#60A5FA',
   'title'   => 'Program',
   'subtitle'=> 'Rancang kurikulum pembelajaran',
   'desc'    => 'Program adalah unit kurikulum yang Anda ajar. Setiap program punya level (Basic / Intermediate / Advance), bisa dikaitkan dengan kelas, dan menjadi wadah untuk materi serta tugas.',
   'actions' => [
    'Buat program baru — isi judul, deskripsi, level, dan kelas.',
    'Setelah program jadi, tambahkan materi dan tugas ke dalamnya.',
    'Edit atau nonaktifkan program yang sudah tidak relevan.',
   ],
   'route'   => 'teacher.programs.index',
   'btn'     => 'Kelola Program',
   'color'   => 'blue',
  ],
  [
   'num'     => '05',
   'icon'    => 'material',
   'dot'     => '#4ECDC4',
   'title'   => 'Materi',
   'subtitle'=> 'Upload dan bagikan bahan ajar',
   'desc'    => 'Unggah materi pembelajaran dalam berbagai format: PDF, dokumen, video, tautan, dan lainnya. Kaitkan materi ke program yang relevan agar siswa bisa mengakses secara terstruktur.',
   'actions' => [
    'Upload materi — pilih file (PDF, DOC, PPT, gambar) atau tempel URL.',
    'Kaitkan materi ke program tertentu agar tersaji rapi bagi siswa.',
    'Atur visibilitas — tentukan kapan materi bisa diakses siswa.',
   ],
   'route'   => 'teacher.materials.index',
   'btn'     => 'Kelola Materi',
   'color'   => 'sky',
  ],
  [
   'num'     => '06',
   'icon'    => 'assignment',
   'dot'     => '#FF6B6B',
   'title'   => 'Tugas',
   'subtitle'=> 'Buat dan nilai tugas siswa',
   'desc'    => 'Fitur Tugas mendukung 6 tipe soal: pilihan ganda, benar/salah, isian singkat, esai, upload file, dan menjodohkan. Lengkap dengan bank soal drag-and-drop, auto-grade, serta import/export Excel, Word, PDF, dan Aiken.',
   'actions' => [
    'Buat tugas — isi judul, deskripsi, program, dan batas waktu.',
    'Susun soal di Assignment Builder (drag-and-drop, 6 tipe soal).',
    'Atur audiens — pilih siswa atau kelas penerima tugas.',
    'Nilai pengumpulan — gunakan Auto-Grade untuk soal objektif.',
    'Export/Import — unduh ke Excel/Word/PDF atau impor dari Excel/Aiken.',
   ],
   'route'   => 'teacher.assignments.index',
   'btn'     => 'Kelola Tugas',
   'color'   => 'coral',
  ],
  [
   'num'     => '07',
   'icon'    => 'schedule',
   'dot'     => '#FFB347',
   'title'   => 'Jadwal',
   'subtitle'=> 'Atur jadwal & catat kehadiran',
   'desc'    => 'Buat jadwal mengajar — tatap muka, daring, atau privat. Setiap jadwal bisa dikaitkan dengan program dan dilengkapi fitur absensi: hadir, terlambat, atau absen.',
   'actions' => [
    'Buat jadwal — isi judul, program, waktu mulai/selesai, dan lokasi.',
    'Gunakan "Kelola Absensi" untuk mencatat kehadiran siswa.',
    'Pantau statistik kehadiran per jadwal (hadir/terlambat/absen).',
   ],
   'route'   => 'teacher.schedules.index',
   'btn'     => 'Kelola Jadwal',
   'color'   => 'peach',
  ],
  [
   'num'     => '08',
   'icon'    => 'report',
   'dot'     => '#64748B',
   'title'   => 'Laporan',
   'subtitle'=> 'Evaluasi & export data',
   'desc'    => 'Halaman Laporan memberi ringkasan data mengajar Anda. Export nilai dan kehadiran dalam format CSV kapan saja — praktis untuk administrasi dan rapor.',
   'actions' => [
    'Lihat ringkasan statistik mengajar di halaman Laporan.',
    'Export CSV — unduh data nilai dan kehadiran dalam satu klik.',
    'Gunakan data untuk evaluasi pembelajaran dan pelaporan.',
   ],
   'route'   => 'teacher.reports.index',
   'btn'     => 'Lihat Laporan',
   'color'   => 'slate',
  ],
  [
   'num'     => '09',
   'icon'    => 'certificate',
   'dot'     => '#10B981',
   'title'   => 'Sertifikat',
   'subtitle'=> 'Terbitkan & kelola sertifikat',
   'desc'    => 'Buat dan terbitkan sertifikat untuk siswa yang telah menyelesaikan program atau mencapai target tertentu. Sertifikat bisa di-download, diregenerasi, dan divalidasi keasliannya secara online.',
   'actions' => [
    'Buat sertifikat baru — pilih template, program, dan siswa penerima.',
    'Pratinjau skor/nilai siswa sebelum menerbitkan sertifikat.',
    'Download sertifikat yang sudah jadi, atau regenerasi bila diperlukan.',
    'Bagikan link sertifikat ke siswa — bisa divalidasi kapan saja.',
   ],
   'route'   => 'certificates.index',
   'btn'     => 'Kelola Sertifikat',
   'color'   => 'emerald',
  ],
 ];

 // Helper: warna tombol per langkah
 $btnStyle = function($c) {
  $map = [
   'violet'  => ['bg' => '#A78BFA', 'hover' => '#8B5CF6'],
   'blue'    => ['bg' => '#60A5FA', 'hover' => '#3B82F6'],
   'sky'     => ['bg' => '#4ECDC4', 'hover' => '#0D9488'],
   'emerald' => ['bg' => '#10B981', 'hover' => '#059669'],
   'coral'   => ['bg' => '#FF6B6B', 'hover' => '#EF4444'],
   'peach'   => ['bg' => '#FFB347', 'hover' => '#F59E0B'],
   'amber'   => ['bg' => '#FBBF24', 'hover' => '#D97706'],
   'slate'   => ['bg' => '#64748B', 'hover' => '#475569'],
  ];
  return $map[$c] ?? $map['violet'];
 };
@endphp

<div class="space-y-0">

 {{-- ========== HERO ========== --}}
 <div class="bg-white rounded-3xl border-2 border-slate-100 shadow-sm p-6 sm:p-8 mb-8">
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
   <div>
    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-800">
     👋 Panduan Fitur Guru
    </h2>
    <p class="text-slate-500 mt-2 max-w-xl leading-relaxed">
     Ikuti <strong>9 langkah</strong> di bawah secara berurutan — dari <strong>mengenal dashboard</strong>
     sampai <strong>menerbitkan sertifikat</strong>. Klik tombol di setiap langkah
     untuk langsung menuju halaman fiturnya.
    </p>
   </div>
   <div class="flex items-center gap-4 shrink-0">
    <div class="text-center">
     <div class="text-3xl font-extrabold text-violet-600">9</div>
     <div class="text-xs font-semibold text-slate-400">Langkah</div>
    </div>
    <div class="w-px h-10 bg-slate-200"></div>
    <div class="text-center">
     <div class="text-3xl font-extrabold text-emerald-500">~6</div>
     <div class="text-xs font-semibold text-slate-400">Menit</div>
    </div>
   </div>
  </div>
 </div>

 {{-- ========== STEP CARDS ========== --}}
 @foreach($steps as $i => $s)
 @php $btn = $btnStyle($s['color']); @endphp
 <div class="relative flex gap-4 sm:gap-6 pb-8 sm:pb-10 {{ $i < count($steps)-1 ? '' : 'pb-0' }}">

  {{-- Vertical line + dot --}}
  <div class="hidden sm:flex flex-col items-center shrink-0" style="width:44px">
   <div class="w-11 h-11 rounded-full grid place-items-center text-white text-sm font-extrabold shadow-md shrink-0"
        style="background:{{ $s['dot'] }}">{{ $i + 1 }}</div>
   @if($i < count($steps) - 1)
   <div class="w-0.5 flex-1 mt-2 rounded-full" style="background:#e2e8f0"></div>
   @endif
  </div>

  {{-- Card --}}
  <div class="flex-1 min-w-0 bg-white rounded-2xl sm:rounded-3xl border-2 border-slate-100 shadow-sm hover:shadow-md transition-shadow overflow-hidden">
   {{-- Header strip --}}
   <div class="h-1.5" style="background:{{ $s['dot'] }}"></div>

   <div class="p-4 sm:p-6">
    {{-- Mobile step number --}}
    <div class="sm:hidden flex items-center gap-3 mb-3">
     <div class="w-9 h-9 rounded-full grid place-items-center text-white text-xs font-extrabold shadow-sm shrink-0"
          style="background:{{ $s['dot'] }}">{{ $i + 1 }}</div>
     <span class="text-xs font-bold uppercase tracking-wider text-slate-400">{{ $s['subtitle'] }}</span>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-start gap-4">
     {{-- Icon --}}
     <div class="hidden sm:flex w-12 h-12 rounded-2xl items-center justify-center shrink-0"
          style="background:{{ $s['dot'] }}15">
      <x-icon name="{{ $s['icon'] }}" class="w-6 h-6" style="color:{{ $s['dot'] }}"/>
     </div>

     {{-- Body --}}
     <div class="flex-1 min-w-0 space-y-3">
      <div>
       <div class="hidden sm:block text-xs font-bold uppercase tracking-wider mb-1" style="color:{{ $s['dot'] }}">{{ $s['subtitle'] }}</div>
       <h3 class="text-lg sm:text-xl font-extrabold text-slate-800">{{ $s['title'] }}</h3>
      </div>

      <p class="text-sm text-slate-600 leading-relaxed">{{ $s['desc'] }}</p>

      {{-- Action list --}}
      <ul class="space-y-1.5">
       @foreach($s['actions'] as $act)
       <li class="flex items-start gap-2.5 text-sm text-slate-700">
        <span class="shrink-0 mt-1 w-1.5 h-1.5 rounded-full" style="background:{{ $s['dot'] }}"></span>
        <span>{{ $act }}</span>
       </li>
       @endforeach
      </ul>

      {{-- CTA Button --}}
      <div class="pt-2">
       @if(Route::has($s['route']))
       <a href="{{ route($s['route']) }}"
          class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-sm font-bold text-white shadow-md hover:shadow-lg transition-all duration-200"
          style="background:{{ $btn['bg'] }}"
          onmouseover="this.style.background='{{ $btn['hover'] }}'"
          onmouseout="this.style.background='{{ $btn['bg'] }}'">
        {{ $s['btn'] }}
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
       </a>
       @endif
      </div>
     </div>
    </div>
   </div>
  </div>
 </div>
 @endforeach

 {{-- ========== FOOTER NOTE ========== --}}
 <div class="text-center pt-8 pb-4">
  <p class="text-sm text-slate-400">
   💡 Butuh bantuan lebih lanjut? Hubungi admin atau support teknis Lenbee kapan saja.
  </p>
 </div>

</div>
@endsection
