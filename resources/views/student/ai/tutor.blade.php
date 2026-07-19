{{-- resources/views/student/ai/tutor.blade.php --}}
@extends('layouts.app')

@section('title', 'AI Tutor')

@push('head')
<style>
.typing-cursor::after{content:'▊';animation:blink 1s step-end infinite;color:#FBBF24}
@keyframes blink{50%{opacity:0}}
.tutor-content strong{color:#92400e;font-weight:700}
.tutor-content em{color:#0d7377}
.tutor-content ul,.tutor-content ol{margin:.3rem 0;padding-left:1.2rem}
.tutor-content li{margin-bottom:.1rem}
.tutor-content p{margin:.2rem 0}
.tutor-content code{background:#fef3c7;padding:1px 6px;border-radius:6px;font-size:.85em;color:#92400e}
.history-item:hover .del-btn{opacity:1}
.del-btn{opacity:0;transition:opacity .15s}
</style>
@endpush

@section('content')
@php
 $user = Auth::user();
 $programs = $programs ?? collect();
 $program = $program ?? null;
 $materials = $materials ?? collect();
 $history = $history ?? collect();
@endphp

<div class="flex h-[calc(100vh-8rem)] gap-4">

 {{-- Sidebar: Riwayat --}}
 <div class="hidden lg:flex flex-col w-64 shrink-0 bg-white rounded-3xl border-2 border-slate-100 shadow-sm overflow-hidden">
  <div class="p-4 border-b border-slate-100 flex items-center justify-between">
   <h3 class="text-sm font-bold text-slate-700 flex items-center gap-2">
    <span class="w-6 h-6 rounded-xl grid place-items-center bg-amber-100"><x-icon name="dashboard" class="w-3.5 h-3.5" color="amber"/></span>
    Riwayat Chat
   </h3>
  </div>
  <div id="historyList" class="flex-1 overflow-y-auto p-3 space-y-1">
   @forelse($history as $h)
   <div class="history-item relative flex items-center gap-2 px-3 py-2 rounded-xl text-xs cursor-pointer hover:bg-slate-50 group" data-id="{{ $h->uuid }}">
    <div class="flex-1 min-w-0" onclick="loadConversation('{{ $h->uuid }}')">
     <div class="text-slate-600 font-semibold truncate">{{ $h->title ?: 'Chat baru' }}</div>
     <div class="text-[10px] text-slate-400 mt-0.5">{{ $h->updated_at?->diffForHumans() }}</div>
    </div>
    <button class="del-btn shrink-0 w-5 h-5 rounded-lg grid place-items-center text-rose-400 hover:bg-rose-50"
     onclick="event.stopPropagation();deleteConv('{{ $h->uuid }}')" title="Hapus">
     <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M3 6h18M9 6V4h6v2M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/></svg>
    </button>
   </div>
   @empty
   <div class="text-center text-xs text-slate-400 py-8">Belum ada riwayat.</div>
   @endforelse
  </div>
  <div class="p-3 border-t border-slate-100">
   <button onclick="newChat()"
    class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-full text-xs font-bold text-white shadow-md"
    style="background:linear-gradient(135deg,#FBBF24,#F59E0B)">+ Chat Baru</button>
  </div>
 </div>

 {{-- Main Chat --}}
 <div class="flex-1 flex flex-col min-w-0 bg-white rounded-3xl border-2 border-slate-100 shadow-sm overflow-hidden">
  <div class="p-4 border-b border-slate-100 flex items-center justify-between gap-3">
   <div class="flex items-center gap-3">
    <div class="w-9 h-9 rounded-2xl grid place-items-center text-white text-sm shadow-md" style="background:linear-gradient(135deg,#FBBF24,#F59E0B)">🎓</div>
    <div>
     <h3 class="text-sm font-bold text-slate-800">AI Tutor</h3>
     <p id="modelBadge" class="text-[11px] text-slate-400">Powered by Gemini</p>
    </div>
    <x-ai-usage-indicator role="student" />
   </div>
   <div class="flex items-center gap-2">
    <select id="ctxProgram" class="text-xs rounded-xl border-2 border-slate-200 px-3 py-1.5 text-slate-600 focus:border-amber-400 focus:ring-0" onchange="onProgramChange()">
     <option value="">📚 Semua Program</option>
     @foreach($programs as $p)<option value="{{ $p->id }}" {{ $program && $program->id===$p->id?'selected':'' }}>{{ $p->title }}</option>@endforeach
    </select>
    <select id="ctxMaterial" class="text-xs rounded-xl border-2 border-slate-200 px-3 py-1.5 text-slate-600 focus:border-amber-400 focus:ring-0" onchange="onMaterialChange()">
     <option value="">📖 Semua Materi</option>
     @foreach($materials as $m)<option value="{{ $m->id }}">{{ $m->title }}</option>@endforeach
    </select>
   </div>
  </div>

  <div id="chatMessages" class="flex-1 overflow-y-auto p-4 sm:p-6 space-y-3" style="scroll-behavior:smooth">
   <div class="flex gap-3">
    <div class="w-8 h-8 rounded-2xl grid place-items-center text-white text-xs shrink-0" style="background:linear-gradient(135deg,#FBBF24,#F59E0B)">🎓</div>
    <div class="bg-amber-50 rounded-2xl rounded-tl-sm px-4 py-3 max-w-[80%] text-sm text-slate-700">
     <p>Halo <strong>{{ $user->name }}</strong>! 👋 Pilih <strong>Program</strong> dulu, lalu <strong>Materi</strong> (opsional). Aku siap bantu jelaskan apapun! 😊</p>
    </div>
   </div>
  </div>

  <div class="p-4 border-t border-slate-100">
   <form onsubmit="sendMsg(event)" class="flex items-end gap-3">
    <input id="msgInput" type="text" placeholder="Tanya tentang materi..." class="flex-1 rounded-2xl border-2 border-slate-200 px-4 py-3 text-sm text-slate-700 placeholder-slate-400 focus:border-amber-400 focus:ring-2 focus:ring-amber-100 transition">
    <button type="submit" id="sendBtn" class="shrink-0 inline-flex items-center gap-2 px-5 py-3 rounded-full text-sm font-bold text-white shadow-md hover:shadow-lg transition-all disabled:opacity-50" style="background:linear-gradient(135deg,#FBBF24,#F59E0B)">
     <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg> Tanya
    </button>
   </form>
  </div>
 </div>

</div>
@endsection

@push('scripts')
<script>
function md2html(t){if(!t)return'';var o=t.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');o=o.replace(/```(\w*)\n?([\s\S]*?)```/g,'<pre class="bg-slate-100 rounded-xl p-2 my-1 text-xs overflow-x-auto"><code>$2</code></pre>');o=o.replace(/`([^`]+)`/g,'<code>$1</code>');o=o.replace(/\*\*(.+?)\*\*/g,'<strong>$1</strong>');o=o.replace(/\*(.+?)\*/g,'<em>$1</em>');o=o.replace(/^[-*] (.+)$/gm,'<li>$1</li>');o=o.replace(/((?:<li>.*?<\/li>\n?)+)/g,'<ul>$1</ul>');o=o.replace(/\n\n/g,'<br><br>');return o}

var convId=null,matId='',progId='{{ $program->id ?? "" }}',typing=false;

function newChat(){convId=null;document.getElementById('chatMessages').innerHTML='<div class="flex gap-3"><div class="w-8 h-8 rounded-2xl grid place-items-center text-white text-xs shrink-0" style="background:linear-gradient(135deg,#FBBF24,#F59E0B)">🎓</div><div class="bg-amber-50 rounded-2xl rounded-tl-sm px-4 py-3 max-w-[80%] text-sm text-slate-700"><p>Halo! Chat baru dimulai. Tanya apa saja! 😊</p></div></div>';document.getElementById('msgInput').focus()}
function onc(e){progId=e.target.value;var s=document.getElementById('ctxMaterial');s.innerHTML='<option value="">📖 Loading...</option>';if(!progId){s.innerHTML='<option value="">📖 Semua Materi</option>';return};fetch('{{ route("student.ai.materials") }}?program_id='+progId,{headers:{'Accept':'application/json'}}).then(r=>r.json()).then(d=>{s.innerHTML='<option value="">📖 Semua Materi</option>';d.materials.forEach(m=>s.innerHTML+='<option value="'+m.id+'">'+m.title+'</option>')})}
function onmc(){matId=document.getElementById('ctxMaterial').value}

async function refHist(){
 try{var r=await fetch('{{ route("student.ai.history") }}',{headers:{'Accept':'application/json'}});var d=await r.json();
  if(d.success){var h=document.getElementById('historyList');h.innerHTML=d.data.map(function(x){return'<div class="history-item relative flex items-center gap-2 px-3 py-2 rounded-xl text-xs cursor-pointer hover:bg-slate-50 group" data-id="'+x.uuid+'"><div class="flex-1 min-w-0" onclick="loadConv(\''+x.uuid+'\')"><div class="text-slate-600 font-semibold truncate">'+(x.title||'Chat baru')+'</div><div class="text-[10px] text-slate-400 mt-0.5">'+(x.updated_at?timeAgo(x.updated_at):'')+'</div></div><button class="del-btn shrink-0 w-5 h-5 rounded-lg grid place-items-center text-rose-400 hover:bg-rose-50" onclick="event.stopPropagation();deleteConv(\''+x.uuid+'\')" title="Hapus"><svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M3 6h18M9 6V4h6v2M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/></svg></button></div>'}).join('')||'<div class="text-center text-xs text-slate-400 py-8">Belum ada riwayat.</div>'}
 }catch(e){}
}
async function loadConv(uuid){
 try{var r=await fetch('{{ route("student.ai.history.show", "") }}/'+uuid,{headers:{'Accept':'application/json'}});var d=await r.json();
  if(d.success&&d.data){convId=uuid;var c=document.getElementById('chatMessages');c.innerHTML='';d.data.messages.forEach(function(m){addBub(c,m.role==='model'?'ai':'user',m.text)})}
 }catch(e){}
}
async function deleteConv(uuid){
 if(!confirm('Hapus chat ini?'))return;
 try{await fetch('/student/ai-history/'+uuid,{method:'DELETE',headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'}});if(convId===uuid)newChat();refHist()}catch(e){}
}
function timeAgo(d){var diff=Math.floor((Date.now()-new Date(d).getTime())/1000);if(diff<60)return'baru saja';if(diff<3600)return Math.floor(diff/60)+' mnt lalu';if(diff<86400)return Math.floor(diff/3600)+' jam lalu';return Math.floor(diff/86400)+' hari lalu'}

async function sendMsg(e){
 e.preventDefault();if(typing)return;var inp=document.getElementById('msgInput'),msg=inp.value.trim();if(!msg)return;
 var b=document.getElementById('sendBtn');b.disabled=true;inp.disabled=true;
 var c=document.getElementById('chatMessages');addBub(c,'user',msg);inp.value='';
 var l=addLoad(c);
 try{
  var fd=new FormData();fd.append('message',msg);if(matId)fd.append('material_id',matId);if(progId)fd.append('program_id',progId);if(convId)fd.append('conversation_id',convId);fd.append('_token','{{ csrf_token() }}');
  var r=await fetch('{{ route("student.ai.chat") }}',{method:'POST',headers:{'Accept':'application/json'},body:fd});var d=await r.json();l.remove();
  if(d.success&&d.text){addBub(c,'ai',d.text);convId=d.conversation_id;if(d.model)document.getElementById('modelBadge').textContent='Model: '+d.model;refHist()}else{addErr(c,d.error||'Gagal')}
 }catch(e){l.remove();addErr(c,e.message)}finally{b.disabled=false;inp.disabled=false;inp.focus()}
}
function addBub(c,role,txt){var el=document.createElement('div');el.className='flex gap-3'+(role==='user'?' flex-row-reverse':'');var av=role==='ai'?'<div class="w-8 h-8 rounded-2xl grid place-items-center text-white text-xs shrink-0" style="background:linear-gradient(135deg,#FBBF24,#F59E0B)">🎓</div>':'<div class="w-8 h-8 rounded-2xl grid place-items-center text-white text-xs font-bold shrink-0" style="background:#60A5FA">S</div>';var cls=role==='ai'?'bg-amber-50 rounded-2xl rounded-tl-sm px-4 py-3 max-w-[80%] tutor-content text-sm text-slate-700':'bg-blue-50 rounded-2xl rounded-tr-sm px-4 py-3 max-w-[80%] text-sm text-slate-700';el.innerHTML=av+'<div class="'+cls+'">'+md2html(txt)+'</div>';c.appendChild(el);c.scrollTop=c.scrollHeight}
function addLoad(c){var el=document.createElement('div');el.className='flex gap-3';el.innerHTML='<div class="w-8 h-8 rounded-2xl grid place-items-center text-white text-xs shrink-0" style="background:linear-gradient(135deg,#FBBF24,#F59E0B)">🎓</div><div class="bg-amber-50 rounded-2xl rounded-tl-sm px-4 py-3 flex gap-1.5"><span class="w-2 h-2 rounded-full bg-amber-300 animate-pulse"></span><span class="w-2 h-2 rounded-full bg-amber-300 animate-pulse" style="animation-delay:.15s"></span><span class="w-2 h-2 rounded-full bg-amber-300 animate-pulse" style="animation-delay:.3s"></span></div>';c.appendChild(el);c.scrollTop=c.scrollHeight;return el}
function addErr(c,msg){var el=document.createElement('div');el.className='flex gap-3';el.innerHTML='<div class="w-8 h-8 rounded-2xl grid place-items-center text-white text-xs shrink-0" style="background:linear-gradient(135deg,#FBBF24,#F59E0B)">🎓</div><div class="bg-rose-50 rounded-2xl rounded-tl-sm px-4 py-3 max-w-[80%] text-sm text-rose-700">❌ '+msg+'</div>';c.appendChild(el)}
refHist();
</script>
@endpush
