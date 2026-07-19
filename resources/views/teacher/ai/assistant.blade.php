{{-- resources/views/teacher/ai/assistant.blade.php --}}
@extends('layouts.app')

@section('title', 'AI Assistant')

@push('head')
<style>
/* Typing cursor */
.typing-cursor::after {
 content: '▊';
 animation: blink 1s step-end infinite;
 color: #A78BFA;
}
@keyframes blink { 50% { opacity: 0; } }

/* Markdown output */
.ai-content strong { color: #4c1d95; font-weight: 700; }
.ai-content em { color: #0d7377; }
.ai-content u { text-decoration-color: #A78BFA; text-underline-offset: 2px; }
.ai-content ul, .ai-content ol { margin: .4rem 0; padding-left: 1.2rem; }
.ai-content li { margin-bottom: .15rem; }
.ai-content code { background: #f1f0fb; padding: 1px 6px; border-radius: 6px; font-size: .85em; color: #6d28d9; }
.ai-content p { margin: .3rem 0; }
.ai-content h3 { font-size: 1.05em; font-weight: 700; margin: .6rem 0 .2rem; color: #374151; }

/* Delete button hover */
.history-item:hover .del-btn { opacity: 1; }
.del-btn { opacity: 0; transition: opacity .15s; }
</style>
@endpush

@section('content')
@php
 $user = Auth::user();
 $programs = $programs ?? collect();
 $history = $history ?? collect();
 $activeConv = $activeConv ?? null;
@endphp

<div class="flex h-[calc(100vh-8rem)] gap-4">

 {{-- Sidebar: Riwayat --}}
 <div class="hidden lg:flex flex-col w-64 shrink-0 bg-white rounded-3xl border-2 border-slate-100 shadow-sm overflow-hidden">
  <div class="p-4 border-b border-slate-100 flex items-center justify-between">
   <h3 class="text-sm font-bold text-slate-700 flex items-center gap-2">
    <span class="w-6 h-6 rounded-xl grid place-items-center bg-violet-100"><x-icon name="dashboard" class="w-3.5 h-3.5" color="violet"/></span>
    Riwayat
   </h3>
   <span id="historyCount" class="text-[11px] text-slate-400">{{ $history->count() ?? 0 }}</span>
  </div>
  <div id="historyList" class="flex-1 overflow-y-auto p-3 space-y-1">
   @forelse($history as $h)
   <div class="history-item relative flex items-center gap-2 px-3 py-2 rounded-xl text-sm cursor-pointer hover:bg-slate-50 transition-colors group"
        data-id="{{ $h->uuid }}" onclick="loadConversation('{{ $h->uuid }}')">
    <div class="flex-1 min-w-0">
     <div class="text-slate-700 font-semibold truncate text-xs">{{ $h->title ?: 'Chat baru' }}</div>
     <div class="text-[11px] text-slate-400 mt-0.5">{{ $h->updated_at?->diffForHumans() }}</div>
    </div>
    <button class="del-btn shrink-0 w-6 h-6 rounded-lg grid place-items-center text-rose-400 hover:bg-rose-50 hover:text-rose-600 transition-colors"
     onclick="event.stopPropagation(); deleteConversation('{{ $h->uuid }}')" title="Hapus">
     <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M3 6h18M9 6V4h6v2M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/></svg>
    </button>
   </div>
   @empty
   <div class="text-center text-xs text-slate-400 py-8">Belum ada riwayat.</div>
   @endforelse
  </div>
  <div class="p-3 border-t border-slate-100">
   <button onclick="newChat()"
    class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-full text-sm font-bold text-white shadow-md hover:shadow-lg transition-all"
    style="background:linear-gradient(135deg, #A78BFA, #C3AED6)">
    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
    Chat Baru
   </button>
  </div>
 </div>

 {{-- Main Chat --}}
 <div class="flex-1 flex flex-col min-w-0 bg-white rounded-3xl border-2 border-slate-100 shadow-sm overflow-hidden">

  {{-- Header --}}
  <div class="p-4 border-b border-slate-100 flex items-center justify-between gap-3">
   <div class="flex items-center gap-3">
    <div class="w-9 h-9 rounded-2xl grid place-items-center text-white text-sm shadow-md"
         style="background:linear-gradient(135deg, #A78BFA, #C3AED6)">🤖</div>
    <div>
     <h3 class="text-sm font-bold text-slate-800">AI Asisten Mengajar</h3>
     <p id="modelBadge" class="text-[11px] text-slate-400">Powered by Gemini</p>
    </div>
    <x-ai-usage-indicator role="teacher" />
   </div>
   <div class="flex items-center gap-2">
    <select id="contextProgram" class="text-xs rounded-xl border-2 border-slate-200 px-3 py-1.5 text-slate-600 focus:border-violet-300 focus:ring-0"
     onchange="onProgramChange()">
     <option value="">Tanpa konteks</option>
     @foreach($programs as $p)
     <option value="{{ $p->id }}">{{ $p->title }}</option>
     @endforeach
    </select>
    <select id="contextMaterial" class="text-xs rounded-xl border-2 border-slate-200 px-3 py-1.5 text-slate-600 focus:border-violet-300 focus:ring-0"
     onchange="onMaterialChange()">
     <option value="">Semua Materi</option>
    </select>
    <button onclick="newChat()" class="lg:hidden text-xs font-bold text-violet-600 hover:text-violet-800 px-2 py-1">Baru</button>
   </div>
  </div>

  {{-- Messages --}}
  <div id="chatMessages" class="flex-1 overflow-y-auto p-4 sm:p-6 space-y-4" style="scroll-behavior:smooth">
   <div class="flex gap-3">
    <div class="w-8 h-8 rounded-2xl grid place-items-center text-white text-xs shrink-0"
         style="background:linear-gradient(135deg, #A78BFA, #C3AED6)">🤖</div>
    <div class="bg-slate-50 rounded-2xl rounded-tl-sm px-4 py-3 max-w-[80%]">
     <p class="text-sm text-slate-700">Halo, <strong>{{ $user->name }}</strong>! 👋</p>
     <p class="text-xs text-slate-500 mt-1">Saya siap membantu:</p>
     <ul class="mt-1.5 space-y-0.5 text-xs text-slate-600">
      <li>• Buat soal & kunci jawaban</li>
      <li>• Susun RPP / lesson plan</li>
      <li>• Tulis feedback & rubrik</li>
      <li>• Ide aktivitas kelas</li>
      <li>• Tanya fitur Lenbee</li>
     </ul>
     <p class="text-[11px] text-slate-400 mt-2">Ketik apa yang Anda butuhkan, atau klik quick action di bawah. ⚡</p>
     <div class="flex flex-wrap gap-1.5 mt-2">
      <button onclick="quickPrompt('Buatkan RPP 2x45 menit tentang [topik]. Sertakan: tujuan, materi, kegiatan pembuka-inti-penutup, dan penilaian.')" class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700 hover:bg-amber-200 transition-colors">📋 RPP</button>
      <button onclick="quickPrompt('Buatkan 5 soal pilihan ganda + kunci jawaban tentang [topik].')" class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-violet-100 text-violet-700 hover:bg-violet-200 transition-colors">❓ Soal</button>
      <button onclick="quickPrompt('Buatkan feedback personal untuk siswa yang nilainya [skor], katakan [konteks].')" class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-sky-100 text-sky-700 hover:bg-sky-200 transition-colors">💬 Feedback</button>
      <button onclick="quickPrompt('Berikan 5 ide ice breaking untuk kelas [mata pelajaran].')" class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 hover:bg-emerald-200 transition-colors">🎯 Ice Breaking</button>
     </div>
    </div>
   </div>
  </div>

  {{-- Input --}}
  <div class="p-4 border-t border-slate-100">
   <form id="chatForm" onsubmit="sendMessage(event)" class="flex items-end gap-3">
    <textarea id="chatInput" rows="1"
     placeholder="Ketik pesan... (Shift+Enter untuk baris baru)"
     class="flex-1 resize-none rounded-2xl border-2 border-slate-200 px-4 py-3 text-sm text-slate-700 placeholder-slate-400 focus:border-violet-400 focus:ring-2 focus:ring-violet-100 transition"
     onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();sendMessage(event)}"
     oninput="this.style.height='';this.style.height=Math.min(this.scrollHeight,150)+'px'"></textarea>
    <button type="submit" id="sendBtn"
     class="shrink-0 inline-flex items-center gap-2 px-5 py-3 rounded-full text-sm font-bold text-white shadow-md hover:shadow-lg transition-all disabled:opacity-50"
     style="background:linear-gradient(135deg, #A78BFA, #C3AED6)">
     <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg>
     Kirim
    </button>
   </form>
  </div>
 </div>

</div>
@endsection

@push('scripts')
{{-- Simple markdown → HTML parser --}}
<script>
function md2html(text) {
 if (!text) return '';
 var out = text;

 // Escape HTML entities dulu (kecuali yang kita generate)
 out = out.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');

 // Code blocks ```...```
 out = out.replace(/```(\w*)\n?([\s\S]*?)```/g, '<pre class="bg-slate-100 rounded-xl p-3 my-2 text-xs overflow-x-auto"><code>$2</code></pre>');
 // Inline code `...`
 out = out.replace(/`([^`]+)`/g, '<code>$1</code>');

 // Bold **...__ atau __...__
 out = out.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
 out = out.replace(/__(.+?)__/g, '<strong>$1</strong>');
 // Italic *...* atau _..._
 out = out.replace(/\*(.+?)\*/g, '<em>$1</em>');
 out = out.replace(/\b_(.+?)_\b/g, '<em>$1</em>');
 // Underline (custom)
 out = out.replace(/~(.+?)~/g, '<u>$1</u>');

 // Headers ### ...
 out = out.replace(/^### (.+)$/gm, '<h3>$1</h3>');
 out = out.replace(/^## (.+)$/gm, '<h3>$1</h3>');

 // Numbered list
 out = out.replace(/^(\d+)\. (.+)$/gm, '<li value="$1">$2</li>');
 // Bullet list
 out = out.replace(/^[-*] (.+)$/gm, '<li>$1</li>');
 // Wrap consecutive <li> in <ol>/<ul>
 out = out.replace(/((?:<li[^>]*>.*?<\/li>\n?)+)/g, function(m) {
  if (m.indexOf('value=') !== -1) return '<ol>' + m + '</ol>';
  return '<ul>' + m + '</ul>';
 });

 // Line breaks → <br> untuk yang bukan dalam block
 out = out.replace(/\n\n/g, '</p><p>');
 out = out.replace(/\n/g, '<br>');
 out = '<p>' + out + '</p>';
 // Bersihkan <p> kosong
 out = out.replace(/<p>\s*<\/p>/g, '');

 return out;
}
</script>

<script>
var conversationId = null;
var isTyping = false;
var typeQueue = [];
var typeTimer = null;

// Load conversation dari history
@if($activeConv)
(function() {
 conversationId = '{{ $activeConv->uuid }}';
 var msgs = @json($activeConv->messages ?? []);
 var container = document.getElementById('chatMessages');
 container.innerHTML = '';
 // Welcome
 addWelcome();
 msgs.forEach(function(m) {
  var role = m.role === 'model' ? 'ai' : 'user';
  appendBubble(container, role, m.text);
 });
})();
@endif

function addWelcome() {
 var d = document.createElement('div');
 d.className = 'flex gap-3';
 d.innerHTML = `
  <div class="w-8 h-8 rounded-2xl grid place-items-center text-white text-xs shrink-0" style="background:linear-gradient(135deg, #A78BFA, #C3AED6)">🤖</div>
  <div class="bg-slate-50 rounded-2xl rounded-tl-sm px-4 py-3 max-w-[80%]">
   <p class="text-sm text-slate-700">Halo, <strong>{{ $user->name }}</strong>! 👋 Siap membantu.</p>
  </div>`;
 document.getElementById('chatMessages').appendChild(d);
}

function quickPrompt(text) {
 document.getElementById('chatInput').value = text;
 document.getElementById('chatInput').focus();
 document.getElementById('chatInput').style.height = '';
 document.getElementById('chatInput').style.height = Math.min(document.getElementById('chatInput').scrollHeight, 150) + 'px';
}

function newChat() {
 conversationId = null;
 var container = document.getElementById('chatMessages');
 container.innerHTML = '';
 addWelcome();
 document.getElementById('chatInput').value = '';
 document.getElementById('chatInput').focus();
 document.getElementById('modelBadge').textContent = 'Powered by Gemini';
}

var teacherProgId='',teacherMatId='';
function onProgramChange(){
 teacherProgId=document.getElementById('contextProgram').value;
 var s=document.getElementById('contextMaterial');
 if(!teacherProgId){s.innerHTML='<option value="">Semua Materi</option>';return}
 s.innerHTML='<option value="">Loading...</option>';
 fetch('{{ route("teacher.ai.materials") }}?program_id='+teacherProgId,{headers:{'Accept':'application/json'}}).then(r=>r.json()).then(d=>{s.innerHTML='<option value="">Semua Materi</option>';d.materials.forEach(function(m){s.innerHTML+='<option value="'+m.id+'">'+m.title+'</option>'})});
}
function onMaterialChange(){teacherMatId=document.getElementById('contextMaterial').value}
function onContextChange(){
 var pn=document.getElementById('contextProgram').selectedOptions[0]?.text||'';
 var mn=document.getElementById('contextMaterial').selectedOptions[0]?.text||'';
 var label=pn?pn:(mn?'':''); if(mn&&mn!=='Semua Materi')label+=' › '+mn;
 document.getElementById('modelBadge').textContent=label?'Konteks: '+label:'Powered by Gemini';
}
onProgramChange();

async function sendMessage(e) {
 e.preventDefault();
 if (isTyping) return;
 var input = document.getElementById('chatInput');
 var msg = input.value.trim();
 if (!msg) return;

 var sendBtn = document.getElementById('sendBtn');
 sendBtn.disabled = true;
 input.disabled = true;

 appendBubble(document.getElementById('chatMessages'), 'user', msg);
 input.value = '';
 input.style.height = '';

 // Loading bubble
 var loadEl = addLoading();

 // Build FormData
 var fd = new FormData();
 fd.append('message', msg);
 if (conversationId) fd.append('conversation_id', conversationId);
 var progId = document.getElementById('contextProgram')?.value;
 var matId = document.getElementById('contextMaterial')?.value;
 if (progId) fd.append('program_id', progId);
 if (matId && matId !== '') fd.append('material_id', matId);
 fd.append('_token', '{{ csrf_token() }}');

 try {
  var resp = await fetch('{{ route("teacher.ai.chat") }}', {
   method: 'POST',
   headers: { 'Accept': 'application/json' },
   body: fd,
  });
  var data = await resp.json();

  loadEl.remove();

  if (data.success && data.text) {
   conversationId = data.conversation_id;
   document.getElementById('modelBadge').textContent = data.model ? 'Model: ' + data.model : 'Powered by Gemini';
   await typeText(data.text);
   refreshHistory();
  } else {
   appendBubble(document.getElementById('chatMessages'), 'ai', '❌ ' + (data.error || 'Gagal. Pastikan admin sudah mengkonfigurasi API key di AI Settings.'));
  }
 } catch (err) {
  loadEl.remove();
  appendBubble(document.getElementById('chatMessages'), 'ai', '❌ Gagal terhubung: ' + err.message);
 } finally {
  sendBtn.disabled = false;
  input.disabled = false;
  input.focus();
 }
}

// ==================== TYPING ANIMATION ====================
async function typeText(fullText) {
 isTyping = true;
 var container = document.getElementById('chatMessages');
 var el = document.createElement('div');
 el.className = 'flex gap-3';

 var avatar = '<div class="w-8 h-8 rounded-2xl grid place-items-center text-white text-xs shrink-0" style="background:linear-gradient(135deg, #A78BFA, #C3AED6)">🤖</div>';

 // Gunakan innerHTML container untuk markdown, tapi kita bangun bertahap
 var bubble = document.createElement('div');
 bubble.className = 'bg-slate-50 rounded-2xl rounded-tl-sm px-4 py-3 max-w-[80%] ai-content text-sm text-slate-700 typing-cursor';
 el.innerHTML = avatar;
 el.appendChild(bubble);
 container.appendChild(el);
 container.scrollTop = container.scrollHeight;

 // Split into chunks — type word by word
 var words = fullText.split(/(\s+)/);
 var i = 0;
 var accumulated = '';

 await new Promise(function(resolve) {
  function next() {
   if (i >= words.length) {
    bubble.classList.remove('typing-cursor');
    bubble.innerHTML = md2html(fullText);
    container.scrollTop = container.scrollHeight;
    isTyping = false;
    resolve();
    return;
   }
   accumulated += words[i];
   i++;
   bubble.innerHTML = md2html(accumulated) + '<span class="typing-cursor"></span>';
   container.scrollTop = container.scrollHeight;
   // Faster for short words, slower for punctuation
   var delay = words[i-1] && words[i-1].match(/[.,!?;:]/) ? 100 : (words[i-1] && words[i-1].length > 6 ? 40 : 25);
   typeTimer = setTimeout(next, delay);
  }
  next();
 });
}

function appendBubble(container, role, text) {
 var el = document.createElement('div');
 el.className = 'flex gap-3' + (role === 'user' ? ' flex-row-reverse' : '');
 var avatar = role === 'ai'
  ? '<div class="w-8 h-8 rounded-2xl grid place-items-center text-white text-xs shrink-0" style="background:linear-gradient(135deg, #A78BFA, #C3AED6)">🤖</div>'
  : '<div class="w-8 h-8 rounded-2xl grid place-items-center text-white text-xs font-bold shrink-0" style="background:linear-gradient(135deg, #60A5FA, #93C5FD)">S</div>';
 var cls = role === 'ai' ? 'bg-slate-50 rounded-2xl rounded-tl-sm px-4 py-3 max-w-[80%] ai-content text-sm text-slate-700' : 'bg-violet-50 rounded-2xl rounded-tr-sm px-4 py-3 max-w-[80%] text-sm text-slate-700';
 el.innerHTML = avatar + '<div class="'+cls+'">' + md2html(text) + '</div>';
 container.appendChild(el);
 container.scrollTop = container.scrollHeight;
}

function addLoading() {
 var el = document.createElement('div');
 el.className = 'flex gap-3';
 el.innerHTML = `
  <div class="w-8 h-8 rounded-2xl grid place-items-center text-white text-xs shrink-0" style="background:linear-gradient(135deg, #A78BFA, #C3AED6)">🤖</div>
  <div class="bg-slate-50 rounded-2xl rounded-tl-sm px-4 py-3 flex gap-1.5 items-center" style="height:40px">
   <span class="w-2 h-2 rounded-full bg-slate-300 animate-pulse"></span>
   <span class="w-2 h-2 rounded-full bg-slate-300 animate-pulse" style="animation-delay:0.15s"></span>
   <span class="w-2 h-2 rounded-full bg-slate-300 animate-pulse" style="animation-delay:0.3s"></span>
  </div>`;
 document.getElementById('chatMessages').appendChild(el);
 document.getElementById('chatMessages').scrollTop = document.getElementById('chatMessages').scrollHeight;
 return el;
}

// ==================== HISTORY MANAGEMENT ====================
async function refreshHistory() {
 try {
  var resp = await fetch('{{ route("teacher.ai.history") }}', { headers: {'Accept':'application/json'} });
  var data = await resp.json();
  if (data.success && data.data) {
   var list = document.getElementById('historyList');
   document.getElementById('historyCount').textContent = data.data.length;
   if (data.data.length === 0) {
    list.innerHTML = '<div class="text-center text-xs text-slate-400 py-8">Belum ada riwayat.</div>';
    return;
   }
   list.innerHTML = data.data.map(function(h) {
    return `
    <div class="history-item relative flex items-center gap-2 px-3 py-2 rounded-xl text-sm cursor-pointer hover:bg-slate-50 transition-colors group"
         data-id="${h.uuid}" onclick="loadConversation('${h.uuid}')">
     <div class="flex-1 min-w-0">
      <div class="text-slate-700 font-semibold truncate text-xs">${h.title || 'Chat baru'}</div>
      <div class="text-[11px] text-slate-400 mt-0.5">${h.updated_at ? timeAgo(h.updated_at) : ''}</div>
     </div>
     <button class="del-btn shrink-0 w-6 h-6 rounded-lg grid place-items-center text-rose-400 hover:bg-rose-50 hover:text-rose-600 transition-colors"
      onclick="event.stopPropagation(); deleteConversation('${h.uuid}')" title="Hapus">
      <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M3 6h18M9 6V4h6v2M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/></svg>
     </button>
    </div>`;
   }).join('');
  }
 } catch(e) { /* silent */ }
}

async function loadConversation(uuid) {
 try {
  var resp = await fetch('/teacher/ai/history/' + uuid, { headers: {'Accept':'application/json'} });
  var data = await resp.json();
  if (!data.success || !data.data) return;

  conversationId = uuid;
  var container = document.getElementById('chatMessages');
  container.innerHTML = '';
  addWelcome();
  var msgs = data.data.messages || [];
  msgs.forEach(function(m) {
   appendBubble(container, m.role === 'model' ? 'ai' : 'user', m.text);
  });

  // Restore context program if saved
  if (data.data.context && data.data.context.startsWith('program:')) {
   var pid = data.data.context.split(':')[1];
   document.getElementById('contextProgram').value = pid;
   onContextChange();
  }
 } catch(e) {
  alert('Gagal memuat riwayat: ' + e.message);
 }
}

async function deleteConversation(uuid) {
 if (!confirm('Hapus riwayat chat ini?')) return;

 try {
  var resp = await fetch('/teacher/ai/history/' + uuid, {
   method: 'DELETE',
   headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
  });
  var data = await resp.json();
  if (data.success) {
   if (conversationId === uuid) newChat();
   refreshHistory();
  }
 } catch(e) {
  alert('Gagal menghapus: ' + e.message);
 }
}

function timeAgo(dateStr) {
 var d = new Date(dateStr);
 var now = new Date();
 var diff = Math.floor((now - d) / 1000);
 if (diff < 60) return 'baru saja';
 if (diff < 3600) return Math.floor(diff/60) + ' menit lalu';
 if (diff < 86400) return Math.floor(diff/3600) + ' jam lalu';
 return Math.floor(diff/86400) + ' hari lalu';
}

// Auto-load last conversation
@if(!$activeConv && $history->isNotEmpty())
setTimeout(function() {
 loadConversation('{{ $history->first()->uuid }}');
}, 300);
@endif
</script>
@endpush
