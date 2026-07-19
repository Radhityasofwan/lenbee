{{-- Admin Dashboard — Lenbee Design System --}}
@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="space-y-8">

 {{-- KPI STATS — Bento Grid --}}
 <div class="bento-grid-sm" style="grid-template-columns:repeat(auto-fit,minmax(200px,1fr))">
  @php
  $kpis = [
   ['Tenant Aktif', number_format($stats['active_tenants'] ?? 0), 'bg-emerald-100 text-emerald-600', '#34D399'],
   ['Pengguna Aktif', number_format($stats['active_users'] ?? 0), 'bg-sky-100 text-sky-600', '#4ECDC4'],
   ['Pendapatan (Bulan)', 'Rp'.number_format($stats['monthly_revenue'] ?? 0,0,',','.'), 'bg-coral-100 text-coral-600', '#FF6B6B'],
   ['Total Pengguna', number_format($stats['total_users'] ?? 0), 'bg-violet-100 text-violet-600', '#A78BFA'],
  ];
  @endphp
  @foreach($kpis as $kpi)
  <div class="stat-card">
   <div class="stat-card-icon {{ $kpi[2] }}" style="background:{{ $kpi[3] }}18;color:{{ $kpi[3] }}">
    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
   </div>
   <div>
    <div class="stat-card-label">{{ $kpi[0] }}</div>
    <div class="stat-card-value text-lg">{{ $kpi[1] }}</div>
   </div>
  </div>
  @endforeach
 </div>

 {{-- MAIN GRID — Bento Layout --}}
 <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  {{-- Left: Charts --}}
  <div class="lg:col-span-2 space-y-6">
   {{-- Tenant Growth --}}
   <div class="bento-card">
    <div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
     <h3 class="text-lg font-bold text-slate-800">Pertumbuhan Tenant</h3>
     <div class="inline-flex rounded-2xl border-2 border-slate-100 overflow-hidden">
      @foreach(['daily'=>'Harian','monthly'=>'Bulanan','yearly'=>'Tahunan'] as $f => $label)
       <a href="{{ request()->fullUrlWithQuery(['filter' => $f]) }}"
        class="px-4 py-1.5 text-sm font-semibold transition-colors {{ $filter===$f ? 'bg-slate-800 text-white' : 'bg-white hover:bg-slate-50 text-slate-600' }}">
        {{ $label }}
       </a>
      @endforeach
     </div>
    </div>
    <div class="h-72"><canvas id="tenantChart"></canvas></div>
   </div>

   {{-- Role Distribution --}}
   <div class="bento-card">
    <h3 class="mb-4 text-lg font-bold text-slate-800">Distribusi Role Pengguna</h3>
    <div class="h-72"><canvas id="roleChart"></canvas></div>
   </div>
  </div>

  {{-- Right: Quick Nav + Recent Tenants --}}
  <div class="lg:col-span-1 space-y-6">
   {{-- Quick Navigation — dashed card --}}
   <div class="card-dashed">
    <h3 class="text-base font-bold text-slate-800 mb-3">⚡ Navigasi Cepat</h3>
    <div class="space-y-2">
     <a href="{{ route('admin.tenants.index') }}" class="flex items-center gap-2 px-4 py-3 rounded-2xl bg-slate-50 hover:bg-slate-100 text-sm font-semibold text-slate-700 transition-colors">
      <x-icon name="tenant" class="w-4 h-4" color="sky"/> Kelola Tenant
     </a>
     <a href="{{ route('admin.users.index') }}" class="flex items-center gap-2 px-4 py-3 rounded-2xl bg-slate-50 hover:bg-slate-100 text-sm font-semibold text-slate-700 transition-colors">
      <x-icon name="users" class="w-4 h-4" color="coral"/> Kelola Pengguna
     </a>
     <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-2 px-4 py-3 rounded-2xl bg-slate-50 hover:bg-slate-100 text-sm font-semibold text-slate-700 transition-colors">
      <x-icon name="report" class="w-4 h-4" color="violet"/> Pusat Laporan
     </a>
    </div>
   </div>

   {{-- Recent Tenants — soft card --}}
   <div class="card-soft p-0 overflow-hidden">
    <div class="p-5 border-b-2 border-slate-50"><h3 class="text-base font-bold text-slate-800">Tenant Baru</h3></div>
    @if ($recentTenants->count())
     <ul class="divide-y divide-slate-50">
      @foreach($recentTenants as $tenant)
       <li class="flex items-center justify-between px-5 py-3 text-sm hover:bg-slate-50/50 transition-colors">
        <div>
         <div class="font-semibold text-slate-800">{{ $tenant->name }}</div>
         <div class="text-xs text-slate-400">{{ $tenant->users_count }} pengguna</div>
        </div>
        <span class="badge-pill badge-sky">{{ $tenant->created_at->format('d M Y') }}</span>
       </li>
      @endforeach
     </ul>
    @else
     <p class="text-sm text-slate-400 px-5 pb-5">Belum ada data tenant baru.</p>
    @endif
   </div>
  </div>
 </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(function(){
 var tenantLabels = @json($tenantLabels ?? []);
 var tenantData = @json($tenantCounts ?? []);
 var roleLabels = @json($usersByRole?->keys() ?? []);
 var roleData  = @json($usersByRole?->values() ?? []);

 var colors = {brand:'#3b82f6',rose:'#f43f5e',amber:'#f59e0b',emerald:'#10b981',sky:'#0ea5e9',slate:'#64748b'};
 var rolePalette = [colors.brand,colors.rose,colors.amber,colors.emerald,colors.sky,colors.slate];

 var fmt = new Intl.NumberFormat('id-ID');
 var tenantChart, roleChart;

 function isDark(){
  return document.documentElement.classList.contains('dark');
 }

 function drawTenantChart(){
  var ctx=document.getElementById('tenantChart'); if(!ctx) return;
  if(tenantChart) tenantChart.destroy();
  var dark=isDark();
  var gridColor=dark?'rgba(255,255,255,.1)':'rgba(0,0,0,.06)';
  var textColor=dark?'#cbd5e1':'#475569';
  var g=ctx.getContext('2d').createLinearGradient(0,0,0,ctx.offsetHeight);
  g.addColorStop(0,dark?'rgba(59,130,246,.30)':'rgba(59,130,246,.15)');
  g.addColorStop(1,'rgba(59,130,246,0)');
  tenantChart=new Chart(ctx,{type:'line',
   data:{labels:tenantLabels,datasets:[{label:'Tenant Baru',data:tenantData,fill:true,tension:.4,
    backgroundColor:g,borderColor:colors.brand,pointBackgroundColor:colors.brand,
    pointHoverBackgroundColor:'#fff',pointHoverBorderColor:colors.brand,
    pointBorderWidth:0,pointHoverBorderWidth:2,pointRadius:0,pointHoverRadius:6}]},
   options:{responsive:true,maintainAspectRatio:false,
    plugins:{tooltip:{callbacks:{label:function(c){return c.dataset.label+': '+fmt.format(c.parsed.y)}}},legend:{display:false}},
    scales:{y:{beginAtZero:true,ticks:{color:textColor,callback:function(v){return Number.isInteger(v)?fmt.format(v):''}},grid:{color:gridColor,borderDash:[3,3]}},
      x:{ticks:{color:textColor},grid:{display:false}}}}
  });
 }
 function drawRoleChart(){
  var ctx=document.getElementById('roleChart'); if(!ctx) return;
  if(roleChart) roleChart.destroy();
  var dark=isDark();
  roleChart=new Chart(ctx,{type:'doughnut',
   data:{labels:roleLabels,datasets:[{data:roleData,backgroundColor:rolePalette,borderWidth:0}]},
   options:{responsive:true,maintainAspectRatio:false,cutout:'70%',
    plugins:{tooltip:{callbacks:{label:function(c){return c.label+': '+fmt.format(c.parsed)+' pengguna'}}},
       legend:{position:'bottom',labels:{color:dark?'#cbd5e1':'#475569',usePointStyle:true,boxWidth:8,padding:20}}}}});
 }
 function redraw(){drawTenantChart();drawRoleChart();}
 redraw();
 try{var mq=window.matchMedia('(prefers-color-scheme: dark)');if(mq.addEventListener)mq.addEventListener('change',function(){setTimeout(redraw,80)});}catch(e){}
})();
</script>
@endpush
