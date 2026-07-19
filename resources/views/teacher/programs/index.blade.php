{{-- resources/views/teacher/programs/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Kelola Program')

@section('content')
@php
 $q = trim($q ?? request('q', ''));
 $programs = $programs ?? collect();

 // Metrik
 $total = method_exists($programs, 'total') ? $programs->total()
   : (method_exists($programs, 'count') ? $programs->count() : (is_iterable($programs) ? count($programs) : 0));
 $pageCount = method_exists($programs, 'count') ? $programs->count()
   : (is_iterable($programs) ? count($programs) : 0);
 $hasFilter = ($q !== '');

 // Hitung aktif di halaman tampilan
 $activeOnPage = 0;
 foreach ($programs as $p) { if (!empty($p->is_active)) $activeOnPage++; }

 // KONTEKS FILTER GLOBAL (dibawa ke tombol Create)
 $ctx = request()->only(['classroom_id','student_id','program_id']);

 // Mapper level => label & badge class
 $levelLabel = function ($level) {
 return match((string) $level) {
  'basic' => 'Basic',
  'intermediate' => 'Intermediate',
  'advance' => 'Advance',
  default => '—',
 };
 };
 $levelBadge = function ($level) {
 return match((string) $level) {
  'basic' => 'bg-sky-100 text-sky-700500/20300',
  'intermediate' => 'bg-amber-100 text-amber-700500/20 ',
  'advance' => 'bg-violet-100 text-violet-700500/20300',
  default => 'bg-slate-100 text-slate-700 ',
 };
 };
@endphp

<div class="space-y-6 sm:space-y-8">

 {{-- ==================== HEADER ACTIONS ==================== --}}
 <div class="flex flex-wrap items-center justify-between gap-3">
  <h1 class="text-2xl font-extrabold text-slate-800">📚 Kelola Program</h1>
  @if (Route::has('teacher.programs.create'))
  <a href="{{ route('teacher.programs.create', $ctx) }}"
   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl text-white font-bold shadow-md hover:shadow-lg transition-all text-sm"
   style="background:linear-gradient(135deg,#60A5FA,#3B82F6)">
   <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M11 11V5h2v6h6v2h-6v6h-2v-6H5v-2h6Z"/></svg>
   Program Baru
  </a>
  @endif
 </div>

 @include('teacher.partials._context-filter', [
  'showSearch' => true,
  'searchPlaceholder' => 'Cari program...',
  'showClassroom' => true,
  'classrooms' => $classrooms ?? collect(),
  'filters' => request()->only(['q','classroom_id']),
 ])

 {{-- ==================== HERO COLORFUL ==================== --}}
 <div class="card-gamify overflow-hidden"
 variant="cool"
 density="soft"
 position="top-left"
 layout="split"
 title="Kelola Program"
 :subtitle="$hasFilter ? ('Hasil dengan filter — kata kunci: “' . $q . '”.') : 'Buat, edit, atau hapus program pembelajaran yang Anda ajar.'"
 class="rounded-3xl"
 >
 {{-- KPI ringkas: 2 kolom di mobile, 4 di desktop --}}
 <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 sm:gap-3 text-center">
  <div class="p-2 sm:p-0">
  <div class="text-lg sm:text-2xl font-bold text-slate-900 ">{{ number_format($total) }}</div>
  <div class="text-[11px] sm:text-xs text-slate-500 ">Total</div>
  </div>
  <div class="p-2 sm:p-0">
  <div class="text-lg sm:text-2xl font-bold text-slate-900 ">{{ number_format($pageCount) }}</div>
  <div class="text-[11px] sm:text-xs text-slate-500 ">Ditampilkan</div>
  </div>
  <div class="p-2 sm:p-0">
  <div class="text-lg sm:text-2xl font-bold text-slate-900 ">{{ number_format($activeOnPage) }}</div>
  <div class="text-[11px] sm:text-xs text-slate-500 ">Aktif (hal.)</div>
  </div>
  <div class="p-2 sm:p-0">
  <div class="text-lg sm:text-2xl font-bold text-slate-900 ">{{ $hasFilter ? 'Aktif' : '—' }}</div>
  <div class="text-[11px] sm:text-xs text-slate-500 ">Filter</div>
  </div>
 </div>

 @section('actions')
  <div class="flex flex-wrap gap-2">
  @if ($hasFilter && Route::has('teacher.programs.index'))
   <a href="{{ route('teacher.programs.index') }}"
   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] hover:bg-slate-100 transition-colors transition text-sm"
   aria-label="Hapus filter pencarian program">
   Hapus Filter
   </a>
  @endif
  </div>
 @endsection
 </div>

 {{-- ==================== KONTEN ==================== --}}
 <div class="card-soft" variant="default" density="soft" position="top-right" class="rounded-3xl">

 {{-- ====== LIST MOBILE (kartu) ====== --}}
 <ul class="sm:hidden space-y-2">
  @forelse ($programs as $p)
  @php
   $isActive = !empty($p->is_active);
   $badgeCls = $isActive
   ? 'bg-emerald-100 text-emerald-700500/20 '
   : 'bg-slate-100 text-slate-700 ';
   $badgeTxt = $isActive ? 'Aktif' : 'Tidak Aktif';

   $kelas = $p->classroom->name ?? '—';
   $lvl = $levelLabel($p->level ?? '');
   $lvlCls= $levelBadge($p->level ?? '');
  @endphp
  <li class="rounded-2xl p-3 bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 hover:bg-slate-100 transition-colors transition">
   <div class="flex items-start justify-between gap-3">
   <div class="min-w-0">
    <div class="text-sm font-semibold text-slate-800 truncate">{{ $p->title }}</div>
    <div class="mt-1 flex flex-wrap items-center gap-1.5">
    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $badgeCls }}">{{ $badgeTxt }}</span>
    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700 ">
     Kelas: {{ $kelas }}
    </span>
    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $lvlCls }}">
     Level: {{ $lvl }}
    </span>
    </div>
   </div>
   <div class="shrink-0 flex items-center gap-1.5">
    @if (Route::has('teacher.programs.edit'))
    <a href="{{ route('teacher.programs.edit', $p->id) }}"
     class="px-4 py-2.5 rounded-lg bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] text-xs font-semibold hover:bg-slate-100 transition-colors focus-ring">
     Edit
    </a>
    @endif
    @if (Route::has('teacher.programs.destroy'))
    <form method="post" action="{{ route('teacher.programs.destroy', $p->id) }}"
     onsubmit="return confirm('Anda yakin ingin menghapus program ini?')">
     @csrf
     @method('DELETE')
     <button type="submit"
      class="px-4 py-2.5 rounded-lg bg-rose-500/90 text-white text-xs font-semibold hover:bg-rose-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-rose-400">
     Hapus
     </button>
    </form>
    @endif
   </div>
   </div>
  </li>
  @empty
  <li class="rounded-2xl p-6 text-center text-slate-500 bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 ">
   Tidak ada data program ditemukan.
  </li>
  @endforelse
 </ul>

 {{-- ====== TABEL DESKTOP (sm+) ====== --}}
 <div class="hidden sm:block overflow-x-auto rounded-2xl ring-1 ring-slate-900/10 ">
  <table class="table-clean bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] overflow-hidden w-full text-sm">
  <thead class="bg-slate-50/80 ">
   <tr class="text-left">
   <th scope="col" class="p-3 sm:p-3.5 font-semibold text-slate-700 ">Nama Program</th>
   <th scope="col" class="p-3 sm:p-3.5 font-semibold text-slate-700 ">Kelas</th>
   <th scope="col" class="p-3 sm:p-3.5 font-semibold text-slate-700 ">Level</th>
   <th scope="col" class="p-3 sm:p-3.5 font-semibold text-slate-700 ">Status</th>
   <th scope="col" class="p-3 sm:p-3.5 font-semibold text-slate-700 w-40">Aksi</th>
   </tr>
  </thead>
  <tbody class="divide-y divide-slate-200/70 ">
   @forelse ($programs as $p)
   @php
    $isActive = !empty($p->is_active);
    $badgeCls = $isActive
    ? 'bg-emerald-100 text-emerald-700500/20 '
    : 'bg-slate-100 text-slate-700 ';
    $badgeTxt = $isActive ? 'Aktif' : 'Tidak Aktif';

    $kelas = $p->classroom->name ?? '—';
    $lvl = $levelLabel($p->level ?? '');
    $lvlCls= $levelBadge($p->level ?? '');
   @endphp
   <tr class="bg-white/70 hover:bg-slate-100 transition-colors transition">
    <td class="p-3 sm:p-3.5 text-slate-800 ">{{ $p->title }}</td>
    <td class="p-3 sm:p-3.5 text-slate-700 ">{{ $kelas }}</td>
    <td class="p-3 sm:p-3.5">
    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $lvlCls }}">{{ $lvl }}</span>
    </td>
    <td class="p-3 sm:p-3.5">
    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $badgeCls }}">{{ $badgeTxt }}</span>
    </td>
    <td class="p-3 sm:p-3.5">
    <div class="flex items-center gap-2">
     @if (Route::has('teacher.programs.edit'))
     <a href="{{ route('teacher.programs.edit', $p->id) }}"
      class="inline-flex items-center px-4 py-2.5 rounded-lg bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] text-xs font-semibold hover:bg-slate-100 transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
      Edit
     </a>
     @endif
     @if (Route::has('teacher.programs.destroy'))
     <form method="post" action="{{ route('teacher.programs.destroy', $p->id) }}"
      class="inline-flex"
      onsubmit="return confirm('Anda yakin ingin menghapus program ini?')">
      @csrf
      @method('DELETE')
      <button
      type="submit"
      class="inline-flex items-center px-4 py-2.5 rounded-lg bg-rose-500/90 text-white text-xs font-semibold hover:bg-rose-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-rose-400 transition">
      Hapus
      </button>
     </form>
     @endif
    </div>
    </td>
   </tr>
   @empty
   <tr>
    <td colspan="5" class="p-6 text-center text-slate-500 ">
    Tidak ada data program ditemukan.
    </td>
   </tr>
   @endforelse
  </tbody>
  </table>
 </div>

 {{-- Paginasi --}}
 @if (method_exists($programs, 'hasPages') && $programs->hasPages())
  <div class="mt-5 sm:mt-6">
  {{ $programs->withQueryString()->links() }}
  </div>
 @endif
 </div>
</div>
@endsection
