{{-- Classroom Mission Templates — tabbed by level, visual, user-friendly --}}
@php
 $allTemplates = (array) ($allTemplates ?? config('missions.templates', []));
 $oldTemplateKeys = (array) ($oldTemplateKeys ?? []);

 // Group templates by level
 $byLevel = ['basic' => [], 'intermediate' => [], 'advance' => []];
 foreach ($allTemplates as $key => $tpl) {
     $lvl = strtolower($tpl['promotion_level'] ?? '');
     if ($lvl === 'basic' || str_starts_with($key, 'basic_')) $byLevel['basic'][$key] = $tpl;
     elseif ($lvl === 'intermediate' || str_starts_with($key, 'inter_')) $byLevel['intermediate'][$key] = $tpl;
     elseif ($lvl === 'advance' || str_starts_with($key, 'advance_')) $byLevel['advance'][$key] = $tpl;
     else $byLevel['basic'][$key] = $tpl;
 }

 $levelMeta = [
  'basic'        => ['emoji' => '⭐', 'label' => 'Basic', 'desc' => 'Pondasi belajar — ringan & memotivasi', 'color' => '#FF6B6B', 'bg' => '#FFF5F5'],
  'intermediate' => ['emoji' => '🌟', 'label' => 'Intermediate', 'desc' => 'Menantang — eksplorasi lebih dalam', 'color' => '#FBBF24', 'bg' => '#FFFEF5'],
  'advance'      => ['emoji' => '💎', 'label' => 'Advance', 'desc' => 'Penguasaan penuh — tantangan puncak', 'color' => '#A78BFA', 'bg' => '#F5F0FF'],
 ];
@endphp

<section class="space-y-4" x-data="{ activeTab: 'basic' }">
 <div>
  <h3 class="text-base font-extrabold text-slate-800">🎯 Misi & Tantangan Kelas</h3>
  <p class="text-sm text-slate-500 mt-1">Pilih misi per level. Sistem otomatis filter — tiap siswa hanya lihat misi sesuai level mereka.</p>
 </div>

 {{-- Tabs --}}
 <div class="flex rounded-2xl bg-slate-100 p-1 gap-1">
  @foreach($levelMeta as $lvl => $meta)
  <button type="button" @click="activeTab = '{{ $lvl }}'"
   class="flex-1 py-2.5 px-3 rounded-xl text-xs font-bold transition-all"
   :class="activeTab === '{{ $lvl }}' ? 'bg-white shadow-sm text-slate-800' : 'text-slate-500 hover:text-slate-700'">
   {{ $meta['emoji'] }} {{ $meta['label'] }}
   <span class="ml-1 text-[10px] opacity-60">({{ count($byLevel[$lvl]) }})</span>
  </button>
  @endforeach
 </div>

 {{-- Tab Content --}}
 @foreach($levelMeta as $lvl => $meta)
 <div x-show="activeTab === '{{ $lvl }}'" x-cloak>
  <div class="flex items-center gap-2 mb-3">
   <span class="w-2.5 h-2.5 rounded-full" style="background:{{ $meta['color'] }}"></span>
   <p class="text-xs text-slate-500">{{ $meta['desc'] }} — <strong>{{ count($byLevel[$lvl]) }} misi</strong> tersedia</p>
  </div>

  @if(empty($byLevel[$lvl]))
  <p class="text-xs text-slate-400 py-4 text-center">Belum ada template untuk level ini.</p>
  @else
  <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
   @foreach($byLevel[$lvl] as $tKey => $tpl)
   @php
    $tName = $tpl['name'] ?? \Illuminate\Support\Str::headline($tKey);
    $tDesc = $tpl['description'] ?? '';
    $checked = in_array($tKey, $oldTemplateKeys, true);
    $critCount = count($tpl['criteria'] ?? []);
    $rewardCount = count($tpl['rewards'] ?? []);

    $critSummary = [];
    foreach(($tpl['criteria'] ?? []) as $c) {
     $type = strtolower($c['type'] ?? ''); $cfg = $c['config'] ?? [];
     $critSummary[] = match($type) {
      'completion' => '✅ ' . (($cfg['min'] ?? 0) > 0 ? 'Selesaikan min. '.$cfg['min'].' ' . ($cfg['target'] ?? 'tugas') : 'Selesaikan ' . ($cfg['target'] ?? 'tugas')),
      'score' => '📊 Nilai min. ' . ($cfg['min_score'] ?? 70),
      'attendance' => '📅 Hadir min. ' . ($cfg['min_sessions'] ?? 5).'×',
      'sequence' => '🔗 Ikuti urutan',
      'time' => '⏱ Selesai dlm ' . ($cfg['days'] ?? '?') . ' hari',
      default => '📋 Syarat khusus'
     };
    }
    $rewardSummary = [];
    foreach(($tpl['rewards'] ?? []) as $r) {
     $type = strtolower($r['type'] ?? ''); $cfg = $r['config'] ?? [];
     $rewardSummary[] = match($type) {
      'points' => '⭐ +' . ($cfg['points'] ?? 100),
      'badge' => '🏅 Lencana',
      'certificate' => '📜 Sertifikat',
      'unlock_level' => '🔓 Naik level',
      default => '🎁 Hadiah'
     };
    }
   @endphp

   <div x-data="{ checked: {{ $checked ? 'true' : 'false' }}, showConfig: false }"
    class="relative rounded-2xl border-2 p-4 transition-all hover:shadow-md {{ $checked ? 'border-emerald-300 bg-emerald-50/40 shadow-sm' : 'border-[#f0ece6] bg-white' }}">

    <input type="checkbox" name="mission_templates[]" value="{{ $tKey }}" x-model="checked"
     class="absolute top-4 right-4 w-5 h-5 rounded-lg border-2 border-slate-300 text-emerald-500 focus:ring-emerald-400 cursor-pointer">

    <div class="pr-8">
     <h4 class="font-extrabold text-slate-800 text-sm leading-tight mb-1">{{ $tName }}</h4>
     @if($tDesc)<p class="text-[11px] text-slate-500 leading-tight mb-2">{{ $tDesc }}</p>@endif

     <div class="space-y-0.5 mb-2">
      @foreach($critSummary as $cs)<p class="text-[11px] text-slate-600">{{ $cs }}</p>@endforeach
     </div>

     <div class="flex flex-wrap gap-1">
      @foreach($rewardSummary as $rs)
      <span class="text-[10px] font-bold text-amber-600 bg-amber-50 px-1.5 py-0.5 rounded-full">{{ $rs }}</span>
      @endforeach
     </div>

     <div class="mt-2 flex items-center gap-3">
      <span x-show="checked" class="flex items-center gap-1 text-[10px] font-bold text-emerald-600">
       <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
      </span>
      <button type="button" @click="showConfig = !showConfig" x-show="checked"
       class="text-[10px] font-bold text-violet-600 hover:text-violet-800 underline">⚙️ Atur</button>
     </div>

     {{-- Config Panel --}}
     <div x-show="checked && showConfig" x-cloak class="mt-3 pt-3 border-t border-[#f0ece6] space-y-2">
      <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Pengaturan</p>
      <input type="text" name="mission_overrides[{{ $tKey }}][name]" placeholder="{{ $tName }}"
       class="w-full rounded-xl border-2 border-[#f0ece6] px-2.5 py-1.5 text-xs font-semibold outline-none focus:border-violet-300"
       title="Nama Misi">
      @foreach(($tpl['criteria'] ?? []) as $i => $c)
      @php $type = strtolower($c['type'] ?? ''); $cfg = $c['config'] ?? []; @endphp
      @if($type === 'completion' && isset($cfg['min']))
      <input type="number" min="1" name="mission_overrides[{{ $tKey }}][criteria][{{ $i }}][config][min]"
       value="{{ $cfg['min'] }}" placeholder="Minimal: {{ $cfg['min'] }}"
       class="w-20 rounded-xl border-2 border-[#f0ece6] px-2.5 py-1.5 text-xs font-semibold outline-none focus:border-violet-300"
       title="Jumlah minimal selesai">
      @elseif($type === 'score' && isset($cfg['min_score']))
      <input type="number" min="0" max="100" step="0.1" name="mission_overrides[{{ $tKey }}][criteria][{{ $i }}][config][min_score]"
       value="{{ $cfg['min_score'] }}" placeholder="Nilai: {{ $cfg['min_score'] }}"
       class="w-20 rounded-xl border-2 border-[#f0ece6] px-2.5 py-1.5 text-xs font-semibold outline-none focus:border-violet-300"
       title="Nilai minimal">
      @elseif($type === 'attendance' && isset($cfg['min_sessions']))
      <input type="number" min="1" name="mission_overrides[{{ $tKey }}][criteria][{{ $i }}][config][min_sessions]"
       value="{{ $cfg['min_sessions'] }}" placeholder="Hadir: {{ $cfg['min_sessions'] }}"
       class="w-20 rounded-xl border-2 border-[#f0ece6] px-2.5 py-1.5 text-xs font-semibold outline-none focus:border-violet-300"
       title="Minimal kehadiran">
      @endif
      @endforeach
      @foreach(($tpl['rewards'] ?? []) as $i => $r)
      @php $type = strtolower($r['type'] ?? ''); $cfg = $r['config'] ?? []; @endphp
      @if($type === 'points' && isset($cfg['points']))
      <input type="number" min="0" name="mission_overrides[{{ $tKey }}][rewards][{{ $i }}][config][points]"
       value="{{ $cfg['points'] }}" placeholder="Poin: {{ $cfg['points'] }}"
       class="w-20 rounded-xl border-2 border-[#f0ece6] px-2.5 py-1.5 text-xs font-semibold outline-none focus:border-violet-300"
       title="Jumlah poin">
      @endif
      @endforeach
     </div>
    </div>
   </div>
   @endforeach
  </div>
  @endif
 </div>
 @endforeach

 {{-- Info --}}
 <div class="rounded-2xl bg-blue-50 border border-blue-100 p-3 text-xs text-blue-700 space-y-2">
  <p class="font-bold">💡 Cara kerja:</p>
  <p>Centang misi → otomatis tampil ke siswa sesuai <strong>level mereka</strong>. Satu kelas bisa punya misi Basic, Intermediate, & Advance sekaligus — tiap siswa hanya lihat yang relevan.</p>
 </div>
</section>
