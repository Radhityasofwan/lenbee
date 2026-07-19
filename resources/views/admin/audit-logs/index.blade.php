{{-- resources/views/admin/audit-logs/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Audit Log Global')

@section('content')
<div class="space-y-6">
 <x-hero.dashboard
  title="Audit Log Global"
  subtitle="Pantau aktivitas lintas tenant untuk troubleshooting dan keamanan."
 >
  <div class="text-center">
   <div class="text-xl sm:text-2xl font-bold text-slate-900">{{ number_format($totalLogs ?? 0) }}</div>
   <div class="text-xs text-slate-500">Total Aktivitas</div>
  </div>
 </x-hero.dashboard>

 <x-section.conic variant="cool" density="soft" position="bottom-right">
  @php
   $hasFilters = ($q ?? '') !== '' || ($action ?? '') !== '' || ($tenantId ?? '') !== '' || ($userId ?? '') !== '';
  @endphp

  <div class="mb-4">
   <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-3 items-end">
    <div class="lg:col-span-4">
     <label class="block text-xs font-semibold text-slate-500 mb-1">Pencarian</label>
     <input
      type="text"
      name="q"
      value="{{ $q ?? '' }}"
      placeholder="Aksi, user, tenant, IP..."
      class="w-full rounded-full border-slate-200 bg-white/80 px-4 py-2 text-sm focus:ring-brand-500 focus:border-brand-500"
     >
    </div>

    <div class="lg:col-span-3">
     <label class="block text-xs font-semibold text-slate-500 mb-1">Aksi</label>
     <select name="action" class="w-full rounded-full border-slate-200 bg-white/80 px-4 py-2 text-sm focus:ring-brand-500 focus:border-brand-500">
      <option value="">Semua Aksi</option>
      @foreach($actions as $a)
       <option value="{{ $a }}" @selected(($action ?? '') === $a)>{{ $a }}</option>
      @endforeach
     </select>
    </div>

    <div class="lg:col-span-3">
     <label class="block text-xs font-semibold text-slate-500 mb-1">Tenant</label>
     <select name="tenant_id" class="w-full rounded-full border-slate-200 bg-white/80 px-4 py-2 text-sm focus:ring-brand-500 focus:border-brand-500">
      <option value="">Semua Tenant</option>
      @foreach($tenants as $t)
       <option value="{{ $t->id }}" @selected((string)($tenantId ?? '') === (string)$t->id)>{{ $t->name }}</option>
      @endforeach
     </select>
    </div>

    <div class="lg:col-span-2">
     <label class="block text-xs font-semibold text-slate-500 mb-1">User</label>
     <select name="user_id" class="w-full rounded-full border-slate-200 bg-white/80 px-4 py-2 text-sm focus:ring-brand-500 focus:border-brand-500">
      <option value="">Semua User</option>
      @foreach($users as $u)
       <option value="{{ $u->id }}" @selected((string)($userId ?? '') === (string)$u->id)>{{ $u->name }} ({{ $u->email }})</option>
      @endforeach
     </select>
    </div>

    <div class="lg:col-span-12 flex flex-wrap items-center gap-2 pt-1">
     <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-500 text-white text-sm font-semibold hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400">
      Terapkan Filter
     </button>
     <a href="{{ route('admin.audit-logs.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold text-slate-600 bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:bg-slate-100 transition-colors">
      Hapus Filter
     </a>
     <div class="ml-auto text-xs text-slate-500">
      Menampilkan {{ $logs->total() }} aktivitas
     </div>
    </div>
   </form>
  </div>

  <div class="overflow-x-auto">
   <table class="table-clean w-full text-sm table-auto">
    <thead class="border-b border-slate-200/80">
     <tr>
      <th class="px-4 py-3 text-left font-semibold text-slate-500">Waktu</th>
      <th class="px-4 py-3 text-left font-semibold text-slate-500">Aksi</th>
      <th class="px-4 py-3 text-left font-semibold text-slate-500">User</th>
      <th class="px-4 py-3 text-left font-semibold text-slate-500">Tenant</th>
      <th class="px-4 py-3 text-left font-semibold text-slate-500">IP</th>
      <th class="px-4 py-3 text-left font-semibold text-slate-500">Detail</th>
     </tr>
    </thead>
    <tbody class="divide-y divide-slate-200/80" x-data="{ open: null }">
     @forelse($logs as $log)
      @php
       $colorClass = match ($log->color) {
        'green' => 'bg-emerald-100 text-emerald-700',
        'blue' => 'bg-sky-100 text-sky-700',
        'amber' => 'bg-amber-100 text-amber-700',
        'indigo'=> 'bg-indigo-100 text-indigo-700',
        'orange'=> 'bg-orange-100 text-orange-700',
        'purple'=> 'bg-violet-100 text-violet-700',
        default => 'bg-slate-100 text-slate-600',
       };

       $labelMap = [
        'certificate_id' => 'ID Sertifikat',
        'student_id' => 'ID Siswa',
        'student_name' => 'Nama Siswa',
        'program_id' => 'ID Program',
        'program_title' => 'Nama Program',
        'final_score' => 'Nilai Akhir',
        'invoice_id' => 'ID Invoice',
        'amount' => 'Nominal',
        'target_user_id' => 'ID Target',
        'target_user_email' => 'Email Target',
        'target_role' => 'Role Target',
        'target_tenant_name' => 'Tenant Target',
        'impersonator_name' => 'Admin',
        'impersonator_tenant_name' => 'Tenant Admin',
       ];

       $detailPairs = [];
       if (is_array($log->details)) {
        foreach ($log->details as $k => $v) {
         $label = $labelMap[$k] ?? \Illuminate\Support\Str::of($k)->replace('_', ' ')->title();
         if (is_array($v)) {
          $v = collect($v)->map(function ($x) {
           if (is_scalar($x)) return $x;
           return '[data]';
          })->implode(', ');
         } elseif (is_bool($v)) {
          $v = $v ? 'Ya' : 'Tidak';
         }
         if ($v === null || $v === '') continue;
         $detailPairs[] = ['label' => $label, 'value' => (string) $v];
        }
       }
       $detailSummary = !empty($detailPairs)
        ? collect($detailPairs)->map(fn($p) => "{$p['label']}: {$p['value']}")->implode(' • ')
        : null;
      @endphp
      <tr class="hover:bg-slate-50/50:bg-slate-800/30">
       <td class="px-4 py-3 text-slate-500">{{ optional($log->created_at)->isoFormat('DD MMM YYYY HH:mm') }}</td>
       <td class="px-4 py-3">
        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold {{ $colorClass }}">
         {{ $log->action_display_name }}
        </span>
       </td>
       <td class="px-4 py-3">
        <div class="text-slate-700">{{ $log->user_name }}</div>
        @if($log->user?->email)
         <div class="text-xs text-slate-500">{{ $log->user->email }}</div>
        @endif
       </td>
       <td class="px-4 py-3">
        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold bg-slate-100 text-slate-700">
         {{ $log->tenant_name }}
        </span>
       </td>
       <td class="px-4 py-3 text-slate-600">{{ $log->ip_address ?? '—' }}</td>
       <td class="px-4 py-3 text-slate-500">
        <div class="flex items-center gap-2">
         @if($detailSummary)
          <span class="text-xs text-slate-600">
           {{ \Illuminate\Support\Str::limit($detailSummary, 90) }}
          </span>
         @else
          <span class="text-xs text-slate-400">Tidak ada detail</span>
         @endif
         <button type="button"
           class="text-xs font-semibold text-brand-600 hover:underline"
           @click="open = open === {{ $log->id }} ? null : {{ $log->id }}">
          {{ __('Lihat') }}
         </button>
        </div>
       </td>
      </tr>
      <tr x-show="open === {{ $log->id }}" x-cloak>
       <td colspan="6" class="px-4 py-4 bg-slate-50/70">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 text-xs text-slate-600">
         <div>
          <div class="font-semibold text-slate-700">Meta</div>
          <div class="mt-1 space-y-1">
           <div><span class="text-slate-400">Action:</span> {{ $log->action }}</div>
           <div><span class="text-slate-400">User:</span> {{ $log->user_name }}</div>
           <div><span class="text-slate-400">Tenant:</span> {{ $log->tenant_name }}</div>
          </div>
         </div>
         <div>
          <div class="font-semibold text-slate-700">Device</div>
          <div class="mt-1 space-y-1">
           <div><span class="text-slate-400">Browser:</span> {{ $log->browser }}</div>
           <div><span class="text-slate-400">Platform:</span> {{ $log->platform }}</div>
           <div><span class="text-slate-400">IP:</span> {{ $log->ip_address ?? '—' }}</div>
          </div>
         </div>
         <div class="lg:col-span-1">
          <div class="font-semibold text-slate-700">Rincian</div>
          <div class="mt-1">
           @if(!empty($detailPairs))
            <ul class="text-xs space-y-1">
             @foreach($detailPairs as $pair)
              <li class="flex gap-2">
               <span class="text-slate-400">{{ $pair['label'] }}:</span>
               <span class="text-slate-700">{{ $pair['value'] }}</span>
              </li>
             @endforeach
            </ul>
           @else
            <div class="text-slate-400">Tidak ada detail tambahan.</div>
           @endif
          </div>
         </div>
        </div>
       </td>
      </tr>
     @empty
      <tr>
       <td colspan="6" class="py-10">
        <div class="text-center space-y-2">
         @if($hasFilters)
          <div class="text-sm font-semibold text-slate-700">Tidak ada aktivitas sesuai filter.</div>
          <div class="text-xs text-slate-500">Coba reset filter atau ubah pencarian.</div>
         @else
          <div class="text-sm font-semibold text-slate-700">Belum ada aktivitas tercatat.</div>
          <div class="text-xs text-slate-500">Aktivitas akan muncul setelah user berinteraksi.</div>
         @endif
         <div class="flex items-center justify-center gap-2 pt-2">
          @if($hasFilters)
           <a href="{{ route('admin.audit-logs.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full text-xs font-semibold text-slate-600 bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:bg-slate-100 transition-colors">
            Reset Filter
           </a>
          @endif
         </div>
        </div>
       </td>
      </tr>
     @endforelse
    </tbody>
   </table>
  </div>

  @if ($logs->hasPages())
   <div class="mt-4 px-2">
    {{ $logs->links() }}
   </div>
  @endif
 </x-section.conic>
</div>
@endsection
