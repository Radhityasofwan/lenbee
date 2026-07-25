@extends('layouts.app')

@section('title', 'Detail Sertifikat')

@section('content')
@php
 $c = $certificate;
 $date = $c->issue_date ?? $c->issued_date ?? $c->created_at ?? null;
 $score = $c->final_score ?? $c->score ?? null;
@endphp

<div class="space-y-8">
 <x-hero.conic
  variant="cool"
  density="soft"
  position="top-left"
  layout="split"
  title="Detail Sertifikat"
  :subtitle="optional($c->student)->name ? 'Untuk siswa: ' . optional($c->student)->name : 'Detail sertifikat'"
  class="rounded-3xl"
 >
  <x-slot:actions>
   <div class="flex flex-wrap gap-2">
    <a href="{{ route('certificates.index') }}"
     class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] hover:bg-slate-100 transition-colors transition">
     Kembali
    </a>
    @can('download', $c)
     <a href="{{ route('certificates.download', $c) }}"
      class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-500 text-white font-semibold hover:bg-brand-600 focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
      Unduh PDF
     </a>
    @endcan
   </div>
  </x-slot:actions>
 </x-hero.conic>

 <x-section.conic variant="default" density="soft" position="top-right">
  <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
   <div class="rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] p-4">
    <div class="text-xs text-slate-500 mb-1">Siswa</div>
    <div class="font-semibold text-slate-800">{{ optional($c->student)->name ?? '—' }}</div>
   </div>
   <div class="rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] p-4">
    <div class="text-xs text-slate-500 mb-1">Program</div>
    <div class="font-semibold text-slate-800">{{ optional($c->program)->title ?? '—' }}</div>
   </div>
   <div class="rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] p-4">
    <div class="text-xs text-slate-500 mb-1">Nomor Sertifikat</div>
    <div class="font-semibold text-slate-800">{{ $c->certificate_number ?? '—' }}</div>
   </div>
   <div class="rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] p-4">
    <div class="text-xs text-slate-500 mb-1">Kode Validasi</div>
    <div class="font-semibold text-slate-800">{{ $c->validation_code ?? '—' }}</div>
   </div>
   <div class="rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] p-4">
    <div class="text-xs text-slate-500 mb-1">Tanggal Terbit</div>
    <div class="font-semibold text-slate-800">{{ $date ? \Illuminate\Support\Carbon::parse($date)->format('d M Y') : '—' }}</div>
   </div>
   <div class="rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] p-4">
    <div class="text-xs text-slate-500 mb-1">Nilai Akhir</div>
    <div class="font-semibold text-slate-800">{{ is_null($score) ? '—' : number_format((float)$score, 2) }}</div>
   </div>
   <div class="rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] p-4">
    <div class="text-xs text-slate-500 mb-1">Status</div>
    <div class="font-semibold text-slate-800">{{ $c->status ?? '—' }}</div>
   </div>
   <div class="rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] p-4">
    <div class="text-xs text-slate-500 mb-1">Penerbit</div>
    <div class="font-semibold text-slate-800">{{ $c->tenant->name ?? '—' }}</div>
   </div>
  </div>

  <div class="mt-4 flex flex-wrap gap-2">
   @can('regenerate', $c)
    <form method="post" action="{{ route('certificates.regenerate', $c) }}">
     @csrf
     <button type="submit" class="px-4 py-2 rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] text-sm hover:bg-slate-100 transition-colors">Regenerate PDF</button>
    </form>
   @endcan
   @can('delete', $c)
    <form method="post" action="{{ route('certificates.destroy', $c) }}" onsubmit="return confirm('Hapus sertifikat ini?')">
     @csrf @method('DELETE')
     <button type="submit" class="px-4 py-2 rounded-2xl bg-[#C49A72] text-white text-sm hover:bg-[#B08050]">Hapus</button>
    </form>
   @endcan
  </div>
 </x-section.conic>
</div>
@endsection
