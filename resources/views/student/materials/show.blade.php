@extends('layouts.app')
@section('title', $material->title ?? 'Materi')

@section('content')
@php
 $comments = $comments ?? collect(); $materials = $materials ?? collect();
 $quizPassed = \Illuminate\Support\Facades\DB::table('material_question_answers')
    ->where('user_id', auth()->id())->where('material_id', $material->id)
    ->where('score', '>=', 90)->exists();
 $isCompleted = \Illuminate\Support\Facades\DB::table('material_reads')
    ->where('user_id', auth()->id())->where('material_id', $material->id)
    ->whereNotNull('completed_at')->exists() || $quizPassed;
 $qCount = \App\Models\MaterialQuestion::where('material_id', $material->id)->count();
 $hasQuestions = $qCount > 0;
@endphp

<div class="max-w-4xl mx-auto space-y-6">

 {{-- Header --}}
 <div class="flex items-center justify-between">
  <a href="{{ route('student.materials.index') }}" class="text-sm font-bold text-slate-500 hover:text-slate-700 transition-colors">← Kembali ke Materi</a>
  @if($isCompleted)
  <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-[#EDE6DC] text-[#6B8A6B] animate-pulse">
   <span class="w-2 h-2 rounded-full bg-[#D4C4B0]"></span> Selesai ✅
  </span>
  @endif
 </div>

 {{-- Content Card --}}
 <div class="bg-white rounded-2xl sm:rounded-3xl border-2 border-[#f0ece6] shadow-sm p-5 sm:p-8">
  <h1 class="text-xl sm:text-2xl font-extrabold text-slate-800">{{ $material->title }}</h1>
  <div class="flex flex-wrap items-center gap-3 mt-2 text-sm text-slate-500">
   <span>📚 {{ $material->program->title ?? 'Umum' }}</span>
   <span>👤 {{ $material->creator->name ?? 'N/A' }}</span>
   @if($material->created_at)<span>📅 {{ $material->created_at->format('d M Y') }}</span>@endif
   @if($material->level)<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#EDE6DC] text-[#6B5B4A]">{{ ucfirst($material->level) }}</span>@endif
   @if($hasQuestions)<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#F0EAE4] text-[#C4A882]">🎯 {{ $qCount }} soal kuis</span>@endif
  </div>

  {{-- Embed --}}
  @php
   $embedHtml = null; $content = $material->content ?? '';
   if(preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([a-zA-Z0-9_-]{11})/', $content, $m))
    $embedHtml = '<iframe src="https://www.youtube.com/embed/'.$m[1].'" allowfullscreen class="w-full aspect-video rounded-xl"></iframe>';
   elseif(preg_match('/instagram\.com\/p\/([a-zA-Z0-9_-]+)/', $content, $m))
    $embedHtml = '<iframe src="https://www.instagram.com/p/'.$m[1].'/embed" allowfullscreen class="w-full aspect-square max-h-[500px] rounded-xl"></iframe>';
  @endphp
  @if($embedHtml)<div class="mt-5 rounded-xl overflow-hidden border-2 border-[#f0ece6]">{!! $embedHtml !!}</div>@endif

  {{-- File --}}
  @if(!empty($material->file_path))
  <div class="mt-5 p-4 rounded-xl bg-[#EDE6DC] border border-[#D4C4B0] flex items-center gap-3">
   <span class="text-2xl shrink-0">📎</span>
   <div class="flex-1 min-w-0"><p class="text-sm font-bold text-[#6B5B4A] truncate">File Lampiran</p><p class="text-xs text-[#6B5B4A] truncate">{{ basename($material->file_path) }}</p></div>
   <a href="{{ Storage::disk('public')->url($material->file_path) }}" target="_blank" class="px-4 py-2 rounded-xl bg-[#88A8B8] text-white text-xs font-bold hover:bg-[#6B8A6B] transition-colors shrink-0">Unduh</a>
  </div>
  @endif

  {{-- Body --}}
  <div class="mt-6 prose prose-sm max-w-none text-slate-700">
   @if(filled($content) && !$embedHtml) {!! nl2br(e($content)) !!}
   @elseif(!filled($content) && empty($material->file_path)) <p class="text-slate-400 italic">Belum ada konten.</p> @endif
  </div>

  {{-- Quiz CTA --}}
  @if($hasQuestions)
  <div class="mt-6 rounded-2xl border-2 p-5 sm:p-6 text-center {{ $quizPassed ? 'border-[#D4C4B0] bg-[#EDE6DC]/40' : 'border-[#D4C4B0] bg-gradient-to-br from-[#F5EEE5] to-[#F5EEE5]' }}">
   @if($quizPassed)
    <div class="text-4xl mb-3">🏆</div>
    <p class="font-extrabold text-[#6B8A6B] text-lg">Kuis — LULUS!</p>
    <p class="text-xs text-[#6B8A6B] mt-1">Skor ≥ 90% tercapai. Materi selesai! 🎉</p>
   @else
    <div class="text-3xl sm:text-4xl mb-3">🎮</div>
    <p class="font-extrabold text-[#6B5B4A] text-base sm:text-lg">Uji Pemahamanmu!</p>
    <p class="text-sm text-[#B8A080] mt-1 font-semibold">{{ $qCount }} soal pilihan ganda • Target skor 90%</p>
    <button onclick="openQuiz({{ $material->id }})"
     class="mt-4 px-8 py-3.5 rounded-2xl text-white font-extrabold shadow-lg hover:shadow-xl hover:scale-105 active:scale-95 transition-all text-base"
     style="background:var(--grad-oak-walnut)">
     🎯 Mulai Kuis!
    </button>
   @endif
  </div>
  @endif
 </div>

 {{-- Discussion --}}
 <div class="bg-white rounded-2xl sm:rounded-3xl border-2 border-[#f0ece6] shadow-sm p-5 sm:p-6">
  <h3 class="font-extrabold text-slate-800 mb-4">💬 Diskusi ({{ $comments->count() }})</h3>
  <form method="post" action="{{ route('student.materials.comment', ['materialId' => $material->id]) }}" class="space-y-3 mb-6">
   @csrf
   <textarea name="content" rows="2" required class="w-full rounded-xl border-2 border-[#f0ece6] px-4 py-3 text-sm font-semibold outline-none focus:border-[#C4A882] resize-y" placeholder="Tulis komentar...">{{ old('content') }}</textarea>
   @error('content')<p class="text-xs text-[#C49A72]">{{ $message }}</p>@enderror
   <button class="px-5 py-2.5 rounded-2xl text-white text-sm font-bold shadow-md hover:shadow-lg transition-all" style="background:var(--grad-maple-cherry)">Kirim</button>
  </form>
    <div class="space-y-4">
   @forelse($comments as $c)
   @include('partials.comment-thread', ['comment' => $c, 'material' => $material, 'depth' => 0, 'replyRoute' => route('student.materials.comment', ['materialId' => $material->id])])
   @empty <p class="text-sm text-slate-400 text-center py-8">💬 Belum ada diskusi. Jadi yang pertama berkomentar!</p>
   @endforelse
  </div>

 {{-- Side Materials --}}
 @if($materials->count() > 0)
 <div class="bg-white rounded-2xl sm:rounded-3xl border-2 border-[#f0ece6] shadow-sm p-5">
  <h3 class="font-extrabold text-slate-800 mb-3">📖 Materi Lainnya</h3>
  <div class="divide-y divide-slate-100">
   @foreach($materials->take(8) as $item)
   <a href="{{ route('student.materials.show', $item->id) }}" class="flex items-center gap-3 py-2.5 hover:bg-[#EDE6DC]/50 transition-colors rounded-lg px-2 {{ $item->id == $material->id ? 'bg-[#EDE6DC]' : '' }}">
    <span class="text-sm shrink-0">📄</span>
    <span class="text-sm font-semibold text-slate-700 truncate flex-1 {{ $item->id == $material->id ? 'text-[#6B5B4A]' : '' }}">{{ $item->title }}</span>
    @if($item->id == $material->id)<span class="text-[10px] text-[#88A8B8] font-bold">Aktif</span>@endif
   </a>
   @endforeach
  </div>
 </div>
 @endif
</div>

{{-- ==================== QUIZ MODAL — precise fullscreen, optimized ==================== --}}
@push('modals')
<div id="quizModal" style="display:none;position:fixed;top:0;left:0;right:0;bottom:0;width:100%;height:100%;z-index:99999;background:rgba(15,15,30,.95)" onclick="if(event.target===this)closeQuiz()">
 <div class="absolute inset-0 flex items-center justify-center p-3" style="overflow-y:auto;-webkit-overflow-scrolling:touch">
  <div id="quizContent" class="bg-white rounded-2xl shadow-2xl w-full max-w-lg mx-auto my-auto relative" style="animation:qmIn .25s ease-out"></div>
 </div>
</div>

<style>
@keyframes qmIn{from{opacity:0;transform:scale(.95) translateY(16px)}to{opacity:1;transform:scale(1) translateY(0)}}
@keyframes bounceIn{0%{transform:scale(0)}50%{transform:scale(1.15)}100%{transform:scale(1)}}
@keyframes slideUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
@keyframes confettiDrop{0%{transform:translateY(-10px) rotate(0);opacity:1}100%{transform:translateY(100vh) rotate(720deg);opacity:0}}
.quiz-opt{transition:all .12s ease;cursor:pointer;-webkit-tap-highlight-color:transparent;touch-action:manipulation}
.quiz-opt:active{transform:scale(.98)}
.quiz-opt.selected{border-color:var(--oak)!important;background:#F8F3EC!important;box-shadow:0 0 0 3px rgba(196,168,130,.2)}
.score-ring{filter:drop-shadow(0 6px 20px rgba(0,0,0,.15))}
</style>

<script>
(function(){
var Q=[],qi=0,answers={},total=0,matId={{ $material->id }},loading=false;

// Wrapper global — dipanggil dari inline onclick
window.navQuiz = function(dir){ qi += dir; renderQ(); };
window.submitQuiz = function(){ submit(); };

window.openQuiz=async function(id){
 if(loading)return;loading=true;
 matId=id;Q=[];qi=0;answers={};total=0;
 var m=document.getElementById('quizModal'),c=document.getElementById('quizContent');
 m.style.display='block';document.body.style.overflow='hidden';
 c.innerHTML='<div class="p-10 text-center"><div class="inline-block w-10 h-10 rounded-full border-3 border-[#D4C4B0] border-t-violet-500 animate-spin"></div><p class="mt-3 text-slate-400 font-bold text-sm">Memuat...</p></div>';
 try{
  var r=await fetch('/student/materials/'+id+'/quiz'),d=await r.json();
  if(!d.questions||!d.questions.length){c.innerHTML='<div class="p-10 text-center"><p class="text-4xl mb-2">📝</p><p class="text-slate-400 font-bold">Belum ada soal</p><button onclick="closeQuiz()" class="mt-4 px-5 py-2.5 rounded-2xl bg-slate-100 text-sm font-bold hover:bg-slate-200 transition-colors">Tutup</button></div>';loading=false;return;}
  Q=d.questions;total=Q.length;renderQ();
 }catch(e){c.innerHTML='<div class="p-10 text-center text-[#C49A72] font-bold">Gagal memuat</div>';}
 loading=false;
};

function renderQ(){
 var q=Q[qi],pct=Math.round(((qi+1)/total)*100);
 var h='<div style="background:var(--grad-oak-walnut)" class="px-5 py-4 text-white">';
 h+='<div class="flex items-center justify-between"><button onclick="closeQuiz()" class="text-white/60 hover:text-white text-xl leading-none transition-colors w-8 h-8 flex items-center justify-center">&times;</button><span class="text-[11px] font-bold opacity-80">'+(qi+1)+'/'+total+'</span></div>';
 h+='<div class="mt-2.5 h-1.5 rounded-full bg-white/20"><div class="h-full rounded-full bg-white transition-all duration-400 ease-out" style="width:'+pct+'%"></div></div>';
 h+='</div><div class="p-5">';
 // Dot nav
 h+='<div class="flex gap-1.5 mb-4 flex-wrap">';
 for(var i=0;i<total;i++){
  var dotCls=i===qi?'bg-[#C4A882] text-white':'bg-slate-100 text-slate-400';
  if(answers[Q[i].id])dotCls='bg-[#D4C4B0] text-[#7A6548]';
  h+='<div class="w-6 h-6 rounded-full grid place-items-center text-[10px] font-bold transition-all '+dotCls+'">'+(i+1)+'</div>';
 }
 h+='</div>';
 h+='<h3 class="font-extrabold text-slate-800 text-sm sm:text-base mb-4 leading-relaxed">'+q.question+'</h3>';
 h+='<div class="space-y-2">';
 q.options.forEach(function(opt,i){
  var key=opt.charAt(0),sel=answers[q.id]===key?' selected':'';
  h+='<div class="quiz-opt px-4 py-3 rounded-xl border-2 font-semibold text-sm text-slate-700'+sel+'" onclick="pick('+q.id+',\''+key+'\')" id="o-'+q.id+'-'+key+'">'+opt+'</div>';
 });
 h+='</div>';
 h+='<div class="flex justify-between mt-4 pt-3 border-t border-slate-100">';
 h+=qi>0?'<button onclick="navQuiz(-1)" class="px-4 py-2.5 rounded-2xl border-2 border-slate-200 font-bold text-sm text-slate-600 hover:bg-slate-50 transition-colors">← Kembali</button>':'<div></div>';
 h+=qi<total-1?'<button onclick="navQuiz(1)" class="px-5 py-2.5 rounded-2xl text-white font-bold text-sm shadow-md hover:shadow-lg transition-all" style="background:var(--grad-oak-walnut)">Lanjut →</button>':'<button onclick="submitQuiz()" class="px-6 py-2.5 rounded-2xl text-white font-bold text-sm shadow-lg hover:shadow-xl transition-all" style="background:var(--grad-maple-cherry)">✅ Kumpulkan!</button>';
 h+='</div></div>';
 document.getElementById('quizContent').innerHTML=h;
}

window.pick=function(qid,key){
 answers[qid]=key;
 var els=document.querySelectorAll('[id^="o-'+qid+'-"]');
 for(var i=0;i<els.length;i++)els[i].classList.remove('selected');
 var el=document.getElementById('o-'+qid+'-'+key);
 if(el)el.classList.add('selected');
};

async function submit(){
 var c=document.getElementById('quizContent');
 c.innerHTML='<div class="p-10 text-center"><div class="inline-block w-10 h-10 rounded-full border-3 border-[#D4C4B0] border-t-emerald-500 animate-spin"></div><p class="mt-3 text-slate-400 font-bold text-sm">Menghitung...</p></div>';
 try{
  var r=await fetch('/student/materials/'+matId+'/quiz',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content,'Accept':'application/json'},body:JSON.stringify({answers:answers})});
  var d=await r.json(),passed=d.passed,clr=passed?'#8BAA8B':'#C4A882',emoji=passed?'🏆':'📚';
  var h='<div class="text-center p-6 sm:p-8"><div class="inline-flex items-center justify-center w-24 h-24 rounded-full text-white mb-4 score-ring" style="background:'+clr+';animation:bounceIn .5s ease"><div><span class="text-3xl font-extrabold leading-none">'+d.score+'</span><span class="text-sm">%</span></div></div>';
  h+='<h2 class="text-xl font-extrabold" style="color:'+clr+';animation:slideUp .4s .1s ease both">'+emoji+' '+d.message+'</h2>';
  h+='<p class="mt-2 text-sm text-slate-500">'+d.correct+'/'+d.total+' benar</p>';
  if(!passed)h+='<p class="mt-1 text-xs text-[#B8A080] font-bold">Minimal 90% untuk lulus</p>';
  h+='<button onclick="closeQuiz();location.reload()" class="mt-5 px-6 py-3 rounded-2xl text-white font-bold shadow-lg hover:shadow-xl transition-all text-sm" style="background:var(--grad-oak-walnut)">Tutup</button>';
  if(passed){h+='<div class="mt-4 flex justify-center gap-1 flex-wrap" style="max-width:280px;margin-left:auto;margin-right:auto">';var em=['🎉','🎊','⭐','🌟','💎','🏆','✨','🎯','🔥'];for(var i=0;i<20;i++)h+='<span class="text-sm" style="animation:confettiDrop '+(1.5+Math.random()*2)+'s ease-in '+Math.random()*'.6s both">'+em[Math.floor(Math.random()*em.length)]+'</span>';h+='</div>';}
  h+='</div>';c.innerHTML=h;
 }catch(e){c.innerHTML='<div class="p-10 text-center text-[#C49A72] font-bold">Gagal</div>';}
}

window.closeQuiz=function(){
 document.getElementById('quizModal').style.display='none';
 document.body.style.overflow='';
};
})();
</script>
@endpush
@endsection

