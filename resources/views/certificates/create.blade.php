@extends('layouts.app')

@section('title', 'Buat Sertifikat')

@section('content')
@php
 $programs = $programs ?? collect();
 $students = $students ?? collect();
 $assignments = $assignments ?? collect();
 $programId = $programId ?? (int) request('program_id', 0);
 $scoreSource = old('score_source', 'average_all');
@endphp

<div class="space-y-8">
 <x-hero.conic
  variant="cool"
  density="soft"
  position="top-left"
  layout="split"
  title="Buat Sertifikat"
  subtitle="Pilih siswa dan program. Sertifikat hanya dapat dibuat jika siswa memiliki nilai pada program tersebut."
  class="rounded-3xl"
 >
  <x-slot:actions>
   <a href="{{ route('certificates.index') }}"
    class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] hover:bg-slate-100 transition-colors transition">
    Kembali
   </a>
  </x-slot:actions>
 </x-hero.conic>

 <x-section.conic variant="default" density="soft" position="top-right">
  @if ($errors->any())
   <div class="mb-4 rounded-2xl bg-[#F5EEE5] text-[#C49A72] px-4 py-3 text-sm">
    <ul class="list-disc pl-4">
     @foreach ($errors->all() as $error)
      <li>{{ $error }}</li>
     @endforeach
    </ul>
   </div>
  @endif

  <form method="post" action="{{ route('certificates.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
   @csrf
   <div>
    <label for="program_id" class="block text-sm font-semibold text-slate-600 mb-1">Program</label>
    <select id="program_id" name="program_id"
      class="w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] px-3 py-2.5 text-sm text-slate-700">
     <option value="">Pilih program</option>
     @foreach ($programs as $program)
      <option value="{{ $program->id }}" @selected((string) old('program_id', (string) $programId) === (string) $program->id)>
       {{ $program->title }}
      </option>
     @endforeach
    </select>
   </div>
   <div>
    <label for="student_id" class="block text-sm font-semibold text-slate-600 mb-1">Siswa</label>
    <select id="student_id" name="student_id"
      class="w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] px-3 py-2.5 text-sm text-slate-700">
     <option value="">Pilih siswa</option>
     @foreach ($students as $student)
      <option value="{{ $student->id }}" @selected((string) old('student_id') === (string) $student->id)>
       {{ $student->name }}
      </option>
     @endforeach
    </select>
   </div>

   <div>
    <label for="score_source" class="block text-sm font-semibold text-slate-600 mb-1">Sumber Nilai</label>
    <select id="score_source" name="score_source"
      class="w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] px-3 py-2.5 text-sm text-slate-700">
     <option value="average_all" @selected($scoreSource === 'average_all')>Rata-rata semua tugas (graded)</option>
     <option value="assignment" @selected($scoreSource === 'assignment')>Pilih tugas tertentu</option>
     <option value="assignments" @selected($scoreSource === 'assignments')>Pilih beberapa tugas (rata-rata)</option>
    </select>
    <p class="mt-1 text-xs text-slate-500">Nilai sertifikat akan mengikuti pilihan ini.</p>
   </div>

   <div id="assignment_wrap" class="{{ $scoreSource === 'assignment' ? '' : 'hidden' }}">
    <label for="assignment_id" class="block text-sm font-semibold text-slate-600 mb-1">Tugas</label>
    <select id="assignment_id" name="assignment_id"
      class="w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] px-3 py-2.5 text-sm text-slate-700">
     <option value="">Pilih tugas</option>
     @foreach ($assignments as $assignment)
      <option value="{{ $assignment->id }}" @selected((string) old('assignment_id') === (string) $assignment->id)>
       {{ $assignment->title }}
      </option>
     @endforeach
    </select>
    <p class="mt-1 text-xs text-slate-500">Pilih salah satu tugas untuk dijadikan nilai sertifikat.</p>
   </div>

   <div id="assignments_wrap" class="{{ $scoreSource === 'assignments' ? '' : 'hidden' }}">
    <label for="assignment_ids" class="block text-sm font-semibold text-slate-600 mb-1">Tugas (Multiple)</label>
    <select id="assignment_ids" name="assignment_ids[]" multiple
      class="w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] px-3 py-2.5 text-sm text-slate-700 min-h-[140px]">
     @foreach ($assignments as $assignment)
      <option value="{{ $assignment->id }}" @selected(in_array((string) $assignment->id, (array) old('assignment_ids', []), true))>
       {{ $assignment->title }}
      </option>
     @endforeach
    </select>
    <p class="mt-1 text-xs text-slate-500">Pilih beberapa tugas untuk dihitung rata-ratanya.</p>
   </div>

   <div class="md:col-span-2 flex items-center gap-3">
    <button type="submit"
      class="px-5 py-2.5 rounded-2xl bg-brand-500 text-white font-semibold hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
     Buat Sertifikat
    </button>
    <a href="{{ route('certificates.index') }}"
     class="px-4 py-2.5 rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] text-sm font-semibold hover:bg-slate-100 transition-colors transition">
     Batal
    </a>
   </div>
  </form>
 </x-section.conic>

 <x-section.conic variant="default" density="soft" position="top-right">
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
   <div>
    <div class="text-sm font-semibold text-slate-800">Preview Nilai Sertifikat</div>
    <div id="preview_status" class="text-xs text-slate-500">Lengkapi pilihan lalu klik Preview.</div>
   </div>
   <div class="flex items-center gap-2">
    <div id="preview_score" class="px-3 py-2 rounded-2xl bg-slate-100 text-slate-700 text-sm font-semibold">—</div>
    <button type="button" id="preview_btn"
      class="px-4 py-2 rounded-2xl bg-brand-500 text-white text-sm font-semibold hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
     Preview
    </button>
   </div>
  </div>
 </x-section.conic>
</div>

@push('scripts')
<script>
 document.addEventListener('app:page-load', () => {
  const programSelect = document.getElementById('program_id');
  if (programSelect) {
   programSelect.addEventListener('change', () => {
    const url = new URL(window.location.href);
    const value = programSelect.value || '';
    if (value) {
     url.searchParams.set('program_id', value);
    } else {
     url.searchParams.delete('program_id');
    }
    if (window.softVisit) {
     window.softVisit(url.toString());
    } else {
     window.location.href = url.toString();
    }
   });
  }

  const scoreSource = document.getElementById('score_source');
  const assignmentWrap = document.getElementById('assignment_wrap');
  const assignmentsWrap = document.getElementById('assignments_wrap');
  const toggleAssignment = () => {
   if (!scoreSource) return;
   if (assignmentWrap) assignmentWrap.classList.toggle('hidden', scoreSource.value !== 'assignment');
   if (assignmentsWrap) assignmentsWrap.classList.toggle('hidden', scoreSource.value !== 'assignments');
  };
  if (scoreSource) {
   scoreSource.addEventListener('change', toggleAssignment);
   toggleAssignment();
  }

  const previewBtn = document.getElementById('preview_btn');
  const previewScore = document.getElementById('preview_score');
  const previewStatus = document.getElementById('preview_status');
  const studentSelect = document.getElementById('student_id');
  const assignmentSelect = document.getElementById('assignment_id');
  const assignmentsSelect = document.getElementById('assignment_ids');

  const getPayload = () => {
   const payload = {
    student_id: studentSelect?.value || '',
    program_id: programSelect?.value || '',
    score_source: scoreSource?.value || 'average_all',
   };
   if (payload.score_source === 'assignment') {
    payload.assignment_id = assignmentSelect?.value || '';
   }
   if (payload.score_source === 'assignments') {
    payload.assignment_ids = Array.from(assignmentsSelect?.selectedOptions || []).map(o => o.value);
   }
   return payload;
  };

  const canPreview = (payload) => {
   if (!payload.student_id || !payload.program_id) return false;
   if (payload.score_source === 'assignment' && !payload.assignment_id) return false;
   if (payload.score_source === 'assignments' && (!payload.assignment_ids || payload.assignment_ids.length === 0)) return false;
   return true;
  };

  const runPreview = async () => {
   const payload = getPayload();
   if (!canPreview(payload)) {
    previewStatus.textContent = 'Lengkapi pilihan terlebih dulu.';
    previewScore.textContent = '—';
    return;
   }

   previewStatus.textContent = 'Menghitung...';
   previewBtn.disabled = true;
   try {
    const res = await fetch("{{ route('certificates.preview-score') }}", {
     method: 'POST',
     headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': '{{ csrf_token() }}',
      'Accept': 'application/json'
     },
     body: JSON.stringify(payload),
    });
    if (!res.ok) {
     previewStatus.textContent = 'Gagal menghitung nilai.';
     previewScore.textContent = '—';
     return;
    }
    const data = await res.json();
    previewScore.textContent = data.formatted ?? data.score ?? '—';
    previewStatus.textContent = 'Nilai diambil dari pilihan saat ini.';
   } catch (e) {
    previewStatus.textContent = 'Gagal menghitung nilai.';
    previewScore.textContent = '—';
   } finally {
    previewBtn.disabled = false;
   }
  };

  if (previewBtn) {
   previewBtn.addEventListener('click', runPreview);
  }
 });
</script>
@endpush
@endsection
