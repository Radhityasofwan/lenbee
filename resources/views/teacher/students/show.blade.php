{{-- resources/views/teacher/students/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Detail Siswa: ' . ($student->name ?? '—'))

@section('content')
@php
 $name = $student->name ?? '—';
 $email = $student->email ?? '—';
 $whatsapp = $student->whatsapp ?? null;
 $joinedAt = optional($student->created_at)->format('d M Y') ?? '—';

 $ctx = request()->only(['classroom_id','student_id','program_id']);
@endphp

<div class="space-y-8">

 {{-- ==================== HERO ==================== --}}
 <div class="card-gamify overflow-hidden"
  variant="cool" density="soft" position="top-left" layout="split"
  :title="'Detail Siswa'" :subtitle="'Informasi lengkap untuk: ' . $name"
  class="rounded-3xl">

  <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2 sm:gap-3 text-center">
   <div class="p-2 sm:p-0">
    <div class="text-lg sm:text-2xl font-bold text-slate-900">{{ number_format($programs->count()) }}</div>
    <div class="text-[11px] sm:text-xs text-slate-500">Program</div>
   </div>
   <div class="p-2 sm:p-0">
    <div class="text-lg sm:text-2xl font-bold text-slate-900">{{ number_format($totalMaterials) }}</div>
    <div class="text-[11px] sm:text-xs text-slate-500">Materi</div>
   </div>
   <div class="p-2 sm:p-0">
    <div class="text-lg sm:text-2xl font-bold text-slate-900">{{ $submittedCount }}/{{ $totalAssignments }}</div>
    <div class="text-[11px] sm:text-xs text-slate-500">Tugas Terkirim</div>
   </div>
   <div class="p-2 sm:p-0">
    <div class="text-lg sm:text-2xl font-bold text-slate-900">{{ $attendedCount }}/{{ $totalSchedules }}</div>
    <div class="text-[11px] sm:text-xs text-slate-500">Hadir</div>
   </div>
  </div>

  @section('actions')
   <div class="flex flex-wrap gap-2">
    @if(Route::has('teacher.students.index'))
    <a href="{{ route('teacher.students.index', $ctx) }}"
     class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] hover:bg-slate-100 transition-colors transition text-sm">
     ← Kembali ke Daftar
    </a>
    @endif
    @if(Route::has('teacher.students.edit'))
    <a href="{{ route('teacher.students.edit', $student) }}"
     class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-500 text-white font-semibold hover:bg-brand-600 transition text-sm">
     ✏️ Edit Siswa
    </a>
    @endif
   </div>
  @endsection
 </div>

 {{-- ==================== 2-KOLOM LAYOUT ==================== --}}
 <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

  {{-- Kolom Kiri: Info Dasar --}}
  <div class="lg:col-span-1 space-y-6">
   <div class="card-soft rounded-3xl" variant="default" density="soft">
    <h3 class="text-base font-semibold text-slate-800 mb-4">📋 Info Dasar</h3>
    <div class="space-y-3 text-sm">
     <div>
      <label class="block text-xs font-semibold text-slate-500">Nama</label>
      <p class="text-slate-800 font-semibold">{{ $name }}</p>
     </div>
     <div>
      <label class="block text-xs font-semibold text-slate-500">Email</label>
      <p class="text-slate-800">{{ $email }}</p>
     </div>
     @if($whatsapp)
     <div>
      <label class="block text-xs font-semibold text-slate-500">WhatsApp</label>
      <p class="text-slate-800">{{ $whatsapp }}</p>
     </div>
     @endif
     <div>
      <label class="block text-xs font-semibold text-slate-500">Bergabung</label>
      <p class="text-slate-800">{{ $joinedAt }}</p>
     </div>
    </div>
   </div>

   {{-- Ringkasan Cepat --}}
   <div class="card-soft rounded-3xl" variant="cool" density="soft">
    <h3 class="text-base font-semibold text-slate-800 mb-3">📊 Ringkasan</h3>
    <div class="space-y-2 text-sm">
     <div class="flex justify-between">
      <span class="text-slate-500">Nilai Rata-rata</span>
      <span class="font-bold text-slate-800">
       @php
        $avgGrade = $submissions->whereNotNull('grade')->avg('grade');
       @endphp
       {{ $avgGrade ? number_format($avgGrade, 1) : '—' }}
      </span>
     </div>
     <div class="flex justify-between">
      <span class="text-slate-500">Tugas Dinilai</span>
      <span class="font-bold text-slate-800">{{ $gradedCount }}/{{ $totalAssignments }}</span>
     </div>
     <div class="flex justify-between">
      <span class="text-slate-500">Kehadiran</span>
      <span class="font-bold text-slate-800">{{ $totalSchedules > 0 ? round($attendedCount/$totalSchedules*100) : 0 }}%</span>
     </div>
    </div>
   </div>
  </div>

  {{-- Kolom Kanan: Detail Akademik --}}
  <div class="lg:col-span-2 space-y-6">

   {{-- ===== PROGRAM ===== --}}
   <div class="card-soft rounded-3xl" variant="default" density="soft">
    <h3 class="text-base font-semibold text-slate-800 mb-4">📚 Program ({{ $programs->count() }})</h3>
    @forelse($programs as $program)
    <div class="flex items-center justify-between py-2 border-b border-slate-100 last:border-0">
     <div>
      <p class="text-sm font-semibold text-slate-800">{{ $program->title }}</p>
      <p class="text-xs text-slate-400">Kelas: {{ $program->classroom->name ?? '—' }} · Level: {{ ucfirst($program->level ?? '—') }}</p>
     </div>
     <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $program->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
      {{ $program->is_active ? 'Aktif' : 'Nonaktif' }}
     </span>
    </div>
    @empty
    <p class="text-sm text-slate-400 py-4 text-center">Belum terdaftar di program manapun.</p>
    @endforelse
   </div>

   {{-- ===== MATERI ===== --}}
   <div class="card-soft rounded-3xl" variant="default" density="soft">
    <h3 class="text-base font-semibold text-slate-800 mb-4">📝 Materi ({{ $totalMaterials }})</h3>
    @forelse($materials->take(15) as $material)
    <div class="flex items-center justify-between py-2 border-b border-slate-100 last:border-0">
     <div class="min-w-0 flex-1">
      <p class="text-sm font-semibold text-slate-800 truncate">{{ $material->title }}</p>
      <p class="text-xs text-slate-400">Program: {{ $material->program->title ?? '—' }} {{ $material->file_path ? '📎' : '' }}</p>
     </div>
     @if(Route::has('teacher.materials.show'))
     <a href="{{ route('teacher.materials.show', $material->id) }}" class="shrink-0 text-xs font-semibold text-brand-600 hover:text-brand-700 px-3 py-1.5 rounded-lg hover:bg-brand-50 transition-colors">Lihat</a>
     @endif
    </div>
    @empty
    <p class="text-sm text-slate-400 py-4 text-center">Belum ada materi.</p>
    @endforelse
    @if($materials->count() > 15)
    <p class="text-xs text-slate-400 mt-2 text-center">Menampilkan 15 dari {{ $totalMaterials }} materi.</p>
    @endif
   </div>

   {{-- ===== TUGAS ===== --}}
   <div class="card-soft rounded-3xl" variant="cool" density="soft">
    <h3 class="text-base font-semibold text-slate-800 mb-4">📋 Tugas ({{ $totalAssignments }})</h3>
    @forelse($assignments as $assignment)
    @php
     $sub = $submissions[$assignment->id] ?? null;
     $isSubmitted = $sub && $sub->submitted_at;
     $isGraded = $sub && $sub->status === 'graded';
     $grade = $sub->grade ?? null;
     $qCount = $assignment->questions->count();
    @endphp
    <div class="flex items-center justify-between py-2.5 border-b border-slate-100 last:border-0 gap-3">
     <div class="min-w-0 flex-1">
      <p class="text-sm font-semibold text-slate-800 truncate">{{ $assignment->title }}</p>
      <p class="text-xs text-slate-400">
       Program: {{ $assignment->program->title ?? '—' }}
       @if($qCount > 0) · {{ $qCount }} soal @endif
      </p>
     </div>
     <div class="shrink-0 flex items-center gap-2">
      {{-- Status --}}
      @if($isGraded)
      <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $grade >= 60 ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
       {{ number_format((float)$grade, 1) }}
      </span>
      @elseif($isSubmitted)
      <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">Terkirim</span>
      @else
      <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-500">Belum</span>
      @endif

      @if(Route::has('teacher.assignments.show_submission') && $sub)
      <a href="{{ route('teacher.assignments.show_submission', ['assignment' => $assignment->id, 'student' => $student->id]) }}"
       class="text-xs font-semibold text-brand-600 hover:text-brand-700 px-2 py-1 rounded-lg hover:bg-brand-50 transition-colors">Detail</a>
      @endif
     </div>
    </div>
    @empty
    <p class="text-sm text-slate-400 py-4 text-center">Belum ada tugas.</p>
    @endforelse
   </div>

   {{-- ===== JADWAL ===== --}}
   <div class="card-soft rounded-3xl" variant="default" density="soft">
    <h3 class="text-base font-semibold text-slate-800 mb-4">📅 Jadwal ({{ $totalSchedules }})</h3>
    @forelse($schedules->take(10) as $schedule)
    @php
     $att = $attendances[$schedule->id] ?? null;
     $attStatus = $att->status ?? null;
     $attBadge = match($attStatus) {
      'present' => 'bg-emerald-100 text-emerald-700',
      'late' => 'bg-amber-100 text-amber-700',
      'absent' => 'bg-rose-100 text-rose-700',
      'excused' => 'bg-blue-100 text-blue-700',
      default => 'bg-slate-100 text-slate-500',
     };
     $attLabel = match($attStatus) {
      'present' => 'Hadir',
      'late' => 'Terlambat',
      'absent' => 'Absen',
      'excused' => 'Izin',
      default => '—',
     };
    @endphp
    <div class="flex items-center justify-between py-2.5 border-b border-slate-100 last:border-0 gap-3">
     <div class="min-w-0 flex-1">
      <p class="text-sm font-semibold text-slate-800 truncate">{{ $schedule->title ?? 'Jadwal #'.$schedule->id }}</p>
      <p class="text-xs text-slate-400">
       {{ $schedule->program->title ?? '—' }}
       · {{ \Carbon\Carbon::parse($schedule->scheduled_at)->format('d M Y, H:i') }}
       · Guru: {{ $schedule->teacher->name ?? '—' }}
      </p>
     </div>
     <span class="shrink-0 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $attBadge }}">{{ $attLabel }}</span>
    </div>
    @empty
    <p class="text-sm text-slate-400 py-4 text-center">Belum ada jadwal.</p>
    @endforelse
    @if($schedules->count() > 10)
    <p class="text-xs text-slate-400 mt-2 text-center">Menampilkan 10 dari {{ $totalSchedules }} jadwal.</p>
    @endif
   </div>

  </div>
 </div>
</div>
@endsection
