{{-- resources/views/admin/ai-settings/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Konfigurasi AI')

@section('content')
@php
 $models = config('gemini.models', []);
 $fallbackChain = $fallbackChain ?? [];
 $noTenant = $noTenant ?? false;
@endphp

<div class="space-y-6 max-w-3xl mx-auto">

 @if($noTenant)
 <div class="bg-rose-50 border-2 border-rose-200 rounded-2xl p-5 text-center">
  <div class="text-3xl mb-2">⚠️</div>
  <h3 class="text-lg font-bold text-rose-700">Tidak Ada Tenant</h3>
  <p class="text-sm text-rose-600 mt-1">
   Belum ada tenant/lembaga terdaftar di sistem. Silakan buat tenant terlebih dahulu.
  </p>
  <a href="{{ route('admin.tenants.create') }}"
   class="inline-flex items-center gap-2 mt-3 px-5 py-2.5 rounded-full text-sm font-bold text-white shadow-md"
   style="background:linear-gradient(135deg, #FF6B6B, #FF85A2)">
   ➕ Buat Tenant Baru
  </a>
 </div>
 @else

 {{-- Header --}}
 <x-section.conic variant="cool" density="soft" position="top-left" class="p-5 sm:p-6">
  <div class="flex items-start justify-between gap-4">
   <div>
    <h1 class="text-2xl font-semibold tracking-tight text-slate-900">
     🤖 Konfigurasi AI (Gemini)
    </h1>
    <p class="mt-1 text-sm text-slate-600">
     Kelola API key Gemini, model default, dan fitur AI. Tambahkan banyak key untuk unlimited quota.
    </p>
   </div>
   <a href="{{ route('admin.dashboard') }}"
    class="inline-flex items-center gap-2 rounded-full px-4 py-2.5 text-sm bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:bg-slate-100 transition-colors">
    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M10 19 3 12l7-7 1.41 1.41L6.83 11H21v2H6.83l4.58 4.59L10 19z"/></svg>
    Kembali
   </a>
  </div>
 </x-section.conic>

 {{-- Status --}}
 @if(count($apiKeys) > 0)
 <div class="bg-emerald-50 border-2 border-emerald-200 rounded-2xl p-4 flex items-center gap-3">
  <div class="w-8 h-8 rounded-full bg-emerald-400 grid place-items-center shrink-0">
   <svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M5 12l5 5L20 6"/></svg>
  </div>
  <div>
   <div class="text-sm font-bold text-emerald-800">{{ count($apiKeys) }} API Key Terkonfigurasi</div>
   <div class="text-xs text-emerald-600">Auto-failover aktif. Rate-limit → pindah model → pindah key.</div>
  </div>
 </div>
 @else
 <div class="bg-amber-50 border-2 border-amber-200 rounded-2xl p-4 flex items-center gap-3">
  <div class="w-8 h-8 rounded-full bg-amber-400 grid place-items-center shrink-0">
   <svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
  </div>
  <div>
   <div class="text-sm font-bold text-amber-800">Belum Ada API Key</div>
   <div class="text-xs text-amber-600">Tambahkan minimal 1 API key dari Google AI Studio.</div>
  </div>
 </div>
 @endif

 {{-- Form --}}
 <form
  action="{{ route('admin.ai-settings.update') }}"
  method="POST"
  class="bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] p-5 sm:p-6 space-y-5"
  novalidate>

  @csrf
  @method('PATCH')

  {{-- Multi API Keys --}}
  <div x-data="apiKeyManager" x-init="init($el)">
   <div class="flex items-center justify-between mb-2">
    <label class="block text-sm font-bold text-slate-700">
     🔑 API Keys <span class="text-xs font-normal text-slate-400">(tambah banyak untuk unlimited quota)</span>
    </label>
    <button type="button" @click="addKey()"
     class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-violet-100 text-violet-700 hover:bg-violet-200 transition-colors">
     <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
     Tambah Key
    </button>
   </div>

   <template x-for="(k, idx) in keys" :key="idx">
    <div class="flex items-start gap-2 mb-2 p-3 rounded-2xl border-2 border-slate-100 bg-slate-50/50">
     <div class="flex-1 space-y-2">
      <div class="flex gap-2">
       <input type="text"
        :name="'gemini_api_keys['+idx+'][label]'"
        x-model="k.label"
        placeholder="Label (contoh: Key Pribadi)"
        class="flex-1 rounded-xl border-2 border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 placeholder-slate-400 focus:border-violet-400 focus:ring-2 focus:ring-violet-100 transition">
       <button type="button" @click="removeKey(idx)"
        class="shrink-0 w-8 h-8 rounded-xl grid place-items-center text-rose-400 hover:bg-rose-50 hover:text-rose-600 transition-colors"
        x-show="keys.length > 1">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M3 6h18M9 6V4h6v2M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/></svg>
       </button>
      </div>
      <div class="relative">
       <input :type="k.show ? 'text' : 'password'"
        :name="'gemini_api_keys['+idx+'][key]'"
        x-model="k.key"
        :placeholder="k.masked ? '•••••••• (biarkan kosong jika tidak ingin mengubah)' : 'Tempel API key dari Google AI Studio...'"
        class="w-full rounded-xl border-2 border-slate-200 pl-3 pr-16 py-2 text-sm font-mono text-slate-700 placeholder-slate-400 focus:border-violet-400 focus:ring-2 focus:ring-violet-100 transition"
        autocomplete="off">
       <div class="absolute right-1 top-1/2 -translate-y-1/2 flex items-center gap-1">
        <button type="button" @click="k.show = !k.show"
         class="w-7 h-7 rounded-lg grid place-items-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors"
         :title="k.show ? 'Sembunyikan' : 'Tampilkan'">
         <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
          x-show="!k.show"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
         <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
          x-show="k.show"><path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
        </button>
        <button type="button" @click="testSingleKey(k.key, idx)"
         class="w-7 h-7 rounded-lg grid place-items-center text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 transition-colors"
         title="Test key ini">
         <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M5 12l5 5L20 6"/></svg>
        </button>
       </div>
      </div>
      <div x-show="k.testResult" x-text="k.testResult"
       class="text-xs font-semibold"
       :class="k.testOk ? 'text-emerald-600' : 'text-rose-500'"></div>
     </div>
    </div>
   </template>

   <div x-show="keys.length === 0" class="text-center text-xs text-slate-400 py-4 border-2 border-dashed border-slate-200 rounded-2xl">
    Belum ada API key. Klik <strong>"Tambah Key"</strong> di atas.
   </div>

   <p class="mt-2 text-xs text-slate-400">
    API key gratis: <a href="https://aistudio.google.com/apikey" target="_blank" class="text-violet-600 font-semibold hover:underline">Google AI Studio</a>.
    Key disimpan <strong>terenkripsi</strong> (AES-256-CBC). Auto-failover: rate-limit → ganti model → ganti key.
   </p>
  </div>

  {{-- Default Model --}}
  <div>
   <label for="gemini_default_model" class="block text-sm font-bold text-slate-700 mb-1.5">
    ⚡ Model Default
   </label>
   <select id="gemini_default_model" name="gemini_default_model"
    class="w-full rounded-2xl border-2 border-slate-200 px-4 py-3 text-sm text-slate-700 focus:border-violet-400 focus:ring-2 focus:ring-violet-100 transition">
    @foreach($modelOptions as $key => $desc)
     <option value="{{ $key }}" {{ $defaultModel === $key ? 'selected' : '' }}>{{ $desc }}</option>
    @endforeach
   </select>
   <p class="mt-1 text-xs text-slate-400">
    Model default digunakan untuk AI Assistant. Model grading & generator tetap pakai model spesifiknya.
   </p>
  </div>

  {{-- Enabled Features with Per-Feature Limits --}}
  <div>
   <label class="block text-sm font-bold text-slate-700 mb-2">
    ✅ Fitur AI & Limit Penggunaan
   </label>
   <p class="text-xs text-slate-400 mb-3">Centang = aktifkan. Isi limit per fitur (kosongkan = pakai default: teacher 50/hr 10/min, student 30/hr 5/min).</p>
   <div class="space-y-3">
    @php
     $featureList = [
      'essay_grading'   => ['📝', 'AI Penilaian Essay', 'Auto-grade essay & short answer'],
      'question_gen'    => ['❓', 'AI Generate Soal', 'Buat soal otomatis dari topik'],
      'teaching_assist' => ['💬', 'AI Asisten Mengajar', 'Chat companion untuk guru'],
      'feedback_mass'   => ['📢', 'AI Feedback Massal', 'Feedback personal ke semua siswa'],
      'tutor_chat'      => ['🎓', 'AI Tutor Siswa', 'Tanya jawab konteks materi'],
      'lesson_plan'     => ['📋', 'AI RPP Generator', 'Buat lesson plan otomatis'],
     ];
     // Get saved limits per feature
     $featureLimits = $settings['ai_feature_limits'] ?? ($tenant->settings['ai_feature_limits'] ?? []);
    @endphp
    @foreach($featureList as $fKey => [$emoji, $label, $desc])
    @php $fl = $featureLimits[$fKey] ?? []; @endphp
    <div class="p-4 rounded-2xl border-2 {{ in_array($fKey, $enabledFeatures) ? 'border-violet-200 bg-violet-50/30' : 'border-slate-100' }}">
     <div class="flex flex-wrap items-start justify-between gap-3">
      <label class="flex items-start gap-3 cursor-pointer">
       <input type="checkbox" name="ai_features_enabled[]" value="{{ $fKey }}"
        {{ in_array($fKey, $enabledFeatures) ? 'checked' : '' }}
        class="mt-0.5 rounded-lg border-slate-300 text-violet-600 focus:ring-violet-400 shrink-0">
       <div>
        <div class="text-sm font-bold text-slate-700">{{ $emoji }} {{ $label }}</div>
        <div class="text-xs text-slate-400 mt-0.5">{{ $desc }}</div>
       </div>
      </label>
      {{-- Limits --}}
      <div class="flex items-center gap-2 text-[10px]">
       <div class="text-center">
        <label class="block text-slate-400">Teacher/hr</label>
        <input type="number" name="ai_feature_limits[{{ $fKey }}][teacher_daily]" value="{{ $fl['teacher_daily'] ?? '' }}"
         min="1" max="9999" placeholder="50" style="width:45px"
         class="rounded-lg border border-slate-200 px-1.5 py-1 text-center text-xs font-bold focus:border-violet-300 outline-none">
       </div>
       <div class="text-center">
        <label class="block text-slate-400">Student/hr</label>
        <input type="number" name="ai_feature_limits[{{ $fKey }}][student_daily]" value="{{ $fl['student_daily'] ?? '' }}"
         min="1" max="9999" placeholder="30" style="width:45px"
         class="rounded-lg border border-slate-200 px-1.5 py-1 text-center text-xs font-bold focus:border-violet-300 outline-none">
       </div>
       <div class="text-center">
        <label class="block text-slate-400">/min</label>
        <input type="number" name="ai_feature_limits[{{ $fKey }}][per_minute]" value="{{ $fl['per_minute'] ?? '' }}"
         min="1" max="999" placeholder="10" style="width:40px"
         class="rounded-lg border border-slate-200 px-1.5 py-1 text-center text-xs font-bold focus:border-violet-300 outline-none">
       </div>
      </div>
     </div>
    </div>
    @endforeach
   </div>
  </div>

  {{-- Submit --}}
  <div class="flex items-center gap-3 pt-2">
   <button type="submit"
    class="inline-flex items-center gap-2 px-6 py-3 rounded-full text-sm font-bold text-white shadow-md hover:shadow-lg transition-all"
    style="background:linear-gradient(135deg, #A78BFA, #C3AED6)">
    💾 Simpan Konfigurasi
   </button>
  </div>
 </form>

 {{-- Fallback Chain Info --}}
 <div class="bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] p-5 sm:p-6">
  <h3 class="text-lg font-bold text-slate-800 mb-3">🔄 Auto-Failover Chain</h3>
  <p class="text-sm text-slate-500 mb-3">
   Saat model rate-limit, system otomatis pindah ke model berikutnya. Jika semua model di satu key habis,
   pindah ke API key berikutnya dan ulang dari model pertama.
  </p>
  <div class="flex flex-wrap items-center gap-2">
   @foreach($fallbackChain as $i => $model)
    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-mono font-bold {{ $i === 0 ? 'bg-violet-100 text-violet-700' : 'bg-slate-100 text-slate-600' }}">
     <span class="w-5 h-5 rounded-full grid place-items-center text-[10px] text-white {{ $i === 0 ? 'bg-violet-500' : 'bg-slate-400' }}">{{ $i + 1 }}</span>
     {{ $model }}
    </span>
    @if($i < count($fallbackChain) - 1)
     <svg class="w-4 h-4 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
    @endif
   @endforeach
  </div>
  <p class="mt-2 text-xs text-slate-400">
   7 model gratis × N API key = semakin banyak key, semakin sulit habis quota.
  </p>
 </div>

 {{-- API Status & Model Usage --}}
 <div class="bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] p-5 sm:p-6">
  <h3 class="text-lg font-bold text-slate-800 mb-4">📡 Status API & Penggunaan Model</h3>

  {{-- Active Session Indicator --}}
  @php $active = \App\Services\GeminiService::getActiveSession(); @endphp
  @if($active)
  <div class="mb-4 p-3 rounded-xl bg-gradient-to-r from-violet-50 to-purple-50 border-2 border-violet-200 flex items-center gap-4">
   <div class="flex items-center gap-2">
    <span class="relative flex h-3 w-3"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-violet-400 opacity-75"></span><span class="relative inline-flex rounded-full h-3 w-3 bg-violet-500"></span></span>
    <span class="text-xs font-bold text-violet-700">Live</span>
   </div>
   <div class="text-xs text-violet-700">
    <span class="font-bold">Model:</span> <code class="bg-white/50 px-1.5 py-0.5 rounded text-[11px]">{{ $active['model'] }}</code>
    <span class="mx-2">|</span>
    <span class="font-bold">Key:</span> <code class="bg-white/50 px-1.5 py-0.5 rounded text-[11px]">{{ $active['key_label'] }}</code>
    <span class="mx-2">|</span>
    <span class="font-bold">Use Case:</span> <code class="bg-white/50 px-1.5 py-0.5 rounded text-[11px]">{{ $active['use_case'] }}</code>
   </div>
   <span class="ml-auto text-[10px] text-violet-400">{{ $active['timestamp'] }}</span>
  </div>
  @endif

  {{-- API Keys Status --}}
  <div class="mb-5">
   <h4 class="text-sm font-bold text-slate-600 mb-2">🔑 API Keys Aktif</h4>
   @if(count($apiKeys) > 0)
   <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
    @foreach($apiKeys as $i => $k)
    <div class="flex items-center gap-2 p-2 rounded-xl bg-slate-50 text-xs">
     <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
     <span class="font-bold text-slate-700 truncate">{{ $k['label'] }}</span>
     <code class="text-slate-400 text-[10px] ml-auto">{{ $k['masked'] }}</code>
    </div>
    @endforeach
   </div>
   @else
   <p class="text-xs text-amber-600">⚠️ Belum ada API key. Tambahkan di form atas.</p>
   @endif
  </div>

  {{-- Model Usage Progress Bars --}}
  <div>
   <h4 class="text-sm font-bold text-slate-600 mb-2">⚡ Model & Penggunaan Hari Ini</h4>
   @php
    $modelUsage = \App\Services\GeminiService::getModelUsageStats();
    $modelConfigs = config('gemini.models', []);
    $activeModels = array_unique(array_column($modelConfigs, 'model'));
    $defaultModel = $defaultModel ?? 'teaching_assist';
    // Free tier quota per model (requests/day) — per Google AI Studio
    $freeQuota = [
     'gemini-2.5-pro' => 10, 'gemini-2.5-flash' => 1500,
     'gemini-3.5-flash' => 1500, 'gemini-3.1-flash-lite' => 1500,
     'deep-research-max-preview-04-2026' => 5, 'gemini-embedding-001' => 1500,
     'aqa' => 100, 'gemini-2.5-flash-lite' => 1500,
    ];
   @endphp

   <div class="space-y-2">
    @foreach($modelConfigs as $useCase => $cfg)
    @php
     $model = $cfg['model'] ?? 'unknown';
     $used = $modelUsage[$useCase] ?? 0;
     $quota = $freeQuota[$model] ?? 100;
     $pct = $quota > 0 ? min(100, round(($used / $quota) * 100)) : 0;
     $barColor = $pct > 80 ? 'bg-red-500' : ($pct > 50 ? 'bg-amber-500' : 'bg-emerald-500');
     $isDefault = $useCase === $defaultModel;
    @endphp
    <div class="flex items-center gap-3 text-xs">
     <div class="w-40 shrink-0 truncate">
      <span class="font-bold text-slate-700">{{ $cfg['desc'] }}</span>
      <div class="text-[10px] text-slate-400 font-mono">{{ $model }} {{ $cfg['thinking'] ? '🧠' : '' }} {{ $isDefault ? '⭐' : '' }}</div>
     </div>
     <div class="flex-1 h-2 rounded-full bg-slate-200 overflow-hidden">
      <div class="h-full rounded-full transition-all {{ $barColor }}" style="width:{{ $pct }}%"></div>
     </div>
     <span class="w-16 text-right font-bold {{ $pct > 80 ? 'text-red-500' : 'text-slate-500' }}">{{ $used }}/{{ $quota }}</span>
    </div>
    @endforeach
   </div>
   <p class="mt-2 text-[10px] text-slate-400">⭐ = model default. 🧠 = thinking mode. Quota: free tier Google AI Studio (perkiraan).</p>
  </div>
 </div>

 {{-- Model Reference --}}
 <div class="bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] p-5 sm:p-6">
  <h3 class="text-lg font-bold text-slate-800 mb-3">📊 Referensi Model</h3>
  <div class="overflow-x-auto">
   <table class="w-full text-sm">
    <thead>
     <tr class="text-left text-xs font-bold text-slate-400 uppercase tracking-wider">
      <th class="pb-2 pr-4">Use Case</th>
      <th class="pb-2 pr-4">Model</th>
      <th class="pb-2 pr-4">Thinking</th>
     </tr>
    </thead>
    <tbody class="divide-y divide-slate-100">
     @foreach($models as $key => $cfg)
     <tr>
      <td class="py-2 pr-4 font-semibold text-slate-700">{{ $cfg['desc'] }}</td>
      <td class="py-2 pr-4 font-mono text-xs text-slate-500">{{ $cfg['model'] }}</td>
      <td class="py-2 pr-4">
       @if($cfg['thinking'] ?? false)
        <span class="badge-pill badge-mint text-[10px]">✓ Thinking</span>
       @else
        <span class="text-slate-300">—</span>
       @endif
      </td>
     </tr>
     @endforeach
    </tbody>
   </table>
  </div>
 </div>

 @endif

</div>
@endsection

@push('scripts')
{{-- Pass data dari PHP ke JS — gunakan JSON_HEX_TAG + JSON_HEX_APOS biar aman di inline --}}
<script>
window._aiKeys = {!! json_encode($apiKeys, JSON_HEX_TAG | JSON_HEX_APOS | JSON_UNESCAPED_UNICODE) !!};
window._csrfToken = '{{ csrf_token() }}';
window._testUrl = '{{ route("admin.ai-settings.test") }}';

document.addEventListener('alpine:init', function() {
 Alpine.data('apiKeyManager', function() {
  return {
   keys: [],

   init(el) {
    // Load initial data dari window._aiKeys
    var raw = window._aiKeys || [];
    this.keys = raw.map(function(k) {
     return {
      label: k.label || '',
      key: k.key || '',
      masked: k.masked || '',
      show: false,
      testResult: '',
      testOk: false,
     };
    });
   },

   addKey() {
    this.keys.push({ label: '', key: '', masked: '', show: false, testResult: '', testOk: false });
   },

   removeKey(idx) {
    if (this.keys.length > 1) {
     this.keys.splice(idx, 1);
    }
   },

   async testSingleKey(keyValue, idx) {
    var self = this;
    var kv = (keyValue || '').trim();
    if (!kv) {
     alert('Isi API key terlebih dahulu.');
     return;
    }
    var fd = new FormData();
    fd.append('gemini_api_key', kv);
    fd.append('_token', window._csrfToken);

    try {
     var resp = await fetch(window._testUrl, {
      method: 'POST',
      headers: { 'Accept': 'application/json' },
      body: fd,
     });
     var data = await resp.json();

     if (self.keys[idx]) {
      if (data.success) {
       self.keys[idx].testResult = '✅ Valid — siap digunakan.';
       self.keys[idx].testOk = true;
      } else {
       self.keys[idx].testResult = '❌ Gagal: ' + (data.error || 'Unknown');
       self.keys[idx].testOk = false;
      }
     }
    } catch (e) {
     if (self.keys[idx]) {
      self.keys[idx].testResult = '❌ Error: ' + e.message;
      self.keys[idx].testOk = false;
     }
    }
   },
  };
 });
});
</script>
@endpush
