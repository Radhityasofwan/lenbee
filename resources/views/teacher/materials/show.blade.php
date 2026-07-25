{{-- resources/views/teacher/materials/show.blade.php --}}
@php use Illuminate\Support\Facades\Storage; @endphp
@extends('layouts.app')
@section('title', $material->title)

@section('hero')
@php $ctx = request()->only(['classroom_id','student_id','program_id']); @endphp
<div class="card-gamify overflow-hidden" variant="cool" density="soft" position="top-left" layout="split"
 title="{{ $material->title }}" subtitle="Materi: {{ $material->program->title ?? '—' }}" class="rounded-3xl">
 @section('actions')
 <div class="flex flex-wrap gap-2">
  @if(Route::has('teacher.materials.edit'))
  <a href="{{ route('teacher.materials.edit', $material) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-[#C4A882] text-white font-semibold hover:bg-[#A88B6A] shadow-sm transition">✏️ Edit</a>
  @endif
  @if(Route::has('teacher.materials.index'))
  <a href="{{ route('teacher.materials.index', $ctx) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-white border-2 border-slate-200 text-slate-700 font-semibold hover:bg-slate-50 shadow-sm transition">← Kembali</a>
  @endif
 </div>
 @endsection
</div>
@endsection

@section('content')
<div class="space-y-6 max-w-4xl mx-auto">
 {{-- Content --}}
 <div class="bg-white rounded-2xl border-2 border-slate-100 shadow-sm p-5 sm:p-6">
  <p class="text-sm text-slate-600 mb-2">Program: <strong>{{ $material->program->title ?? '—' }}</strong> · Tipe: <strong>{{ $material->type ?? 'text' }}</strong> · Quiz: <strong>{{ $material->questions_count ?? $material->questions()->count() }}</strong></p>
  @if($material->description || $material->content) <div class="prose max-w-none text-sm text-slate-700 bg-slate-50 rounded-xl p-4 mb-4">{{ $material->description ?? $material->content }}</div> @endif
  @if($material->file_path) <a href="{{ Storage::disk('public')->url($material->file_path) }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#EDE6DC] text-[#6B5B4A] font-semibold hover:bg-[#EDE6DC] transition">📥 Download File</a> @endif
 </div>

 {{-- Comments — threaded --}}
 <div class="bg-white rounded-2xl border-2 border-slate-100 shadow-sm p-5 sm:p-6">
  <h3 class="font-extrabold text-slate-800 mb-4">💬 Komentar ({{ $comments->total() }})</h3>
     @forelse($comments as $c)
   @include('partials.comment-thread', ['comment' => $c, 'material' => $material, 'depth' => 0, 'replyRoute' => route('teacher.materials.reply', $material)])
   @empty <p class="text-sm text-slate-400 text-center py-8">Belum ada komentar.</p>
   @endforelse
   @if($comments->hasPages())<div class="mt-4">{{ $comments->links() }}</div>@endif
 </div>
</div>
<script>function toggleReply(id){ document.getElementById('reply-'+id).classList.toggle('hidden'); }</script>
@endsection
