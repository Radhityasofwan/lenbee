{{-- Recursive comment thread renderer — used by both teacher and student --}}
@props(['comment', 'material', 'depth' => 0, 'replyRoute' => ''])
@php $isT = $comment->isFromTeacher(); $av = $comment->user->avatar_url ?? null; $init = strtoupper(substr($comment->user->name ?? 'A', 0, 1)); @endphp
<div class="group">
 <div class="flex gap-3 p-3 rounded-xl {{ $isT ? 'bg-blue-50 border border-blue-100' : 'bg-slate-50' }} {{ $depth > 0 ? 'ml-6' : '' }}">
  <div class="w-8 h-8 rounded-full overflow-hidden shrink-0 ring-2 {{ $isT ? 'ring-blue-200' : 'ring-emerald-200' }}">
   @if($av)<img src="{{ $av }}" alt="" class="w-full h-full object-cover" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'"><span class="hidden w-full h-full items-center justify-center text-xs font-bold text-white" style="background:{{ $isT ? 'linear-gradient(135deg,#3B82F6,#60A5FA)' : 'linear-gradient(135deg,#34D399,#6EE7B7)' }}">{{ $init }}</span>
   @else<span class="w-full h-full flex items-center justify-center text-xs font-bold text-white" style="background:{{ $isT ? 'linear-gradient(135deg,#3B82F6,#60A5FA)' : 'linear-gradient(135deg,#34D399,#6EE7B7)' }}">{{ $init }}</span>
   @endif
  </div>
  <div class="flex-1 min-w-0">
   <div class="flex items-center gap-2 flex-wrap"><span class="text-sm font-bold text-slate-800">{{ $comment->user->name ?? 'Anonim' }}</span><span class="text-[10px] px-1.5 py-0.5 rounded-full font-bold {{ $isT ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700' }}">{{ $isT ? 'Guru' : 'Siswa' }}</span><span class="text-[10px] text-slate-400">{{ $comment->created_at?->diffForHumans() }}</span></div>
   <p class="text-sm text-slate-600 mt-0.5 whitespace-pre-wrap">{{ $comment->content }}</p>
   <button onclick="this.nextElementSibling.classList.toggle('hidden')" class="text-[11px] font-bold text-slate-400 hover:text-sky-600 mt-1 opacity-0 group-hover:opacity-100 transition-opacity">↩ Balas</button>
   <form method="post" action="{{ $replyRoute }}" class="hidden mt-2">
    @csrf<input type="hidden" name="parent_id" value="{{ $comment->id }}">
    <div class="flex gap-2"><input name="content" required class="flex-1 rounded-lg border border-slate-200 px-3 py-1.5 text-sm" placeholder="Tulis balasan..."><button class="px-3 py-1.5 rounded-lg bg-sky-500 text-white text-xs font-bold hover:bg-sky-600 transition">Balas</button></div>
   </form>
  </div>
 </div>
 @if($comment->replies && $comment->replies->count())
 <div class="space-y-2 mt-1">
  @foreach($comment->replies as $reply)
  @include('partials.comment-thread', ['comment' => $reply, 'material' => $material, 'depth' => $depth+1, 'replyRoute' => $replyRoute])
  @endforeach
 </div>
 @endif
</div>
