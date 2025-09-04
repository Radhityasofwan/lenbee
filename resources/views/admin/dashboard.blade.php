{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="space-y-8">

    {{-- ==================== KPI STATS ==================== --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        {{-- Tenant Aktif --}}
        <div class="surface-soft rounded-2xl p-4 shadow-sm ring-1 ring-slate-900/5 dark:ring-white/10">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Tenant Aktif</p>
                    <h3 class="mt-1 text-xl md:text-2xl font-semibold tracking-tight text-slate-800 dark:text-white">
                        {{ number_format($stats['active_tenants'] ?? 0) }}
                    </h3>
                </div>
                <div class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-emerald-100 text-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-300">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm-2 15-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9Z"/></svg>
                </div>
            </div>
        </div>

        {{-- Pengguna Aktif --}}
        <div class="surface-soft rounded-2xl p-4 shadow-sm ring-1 ring-slate-900/5 dark:ring-white/10">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Pengguna Aktif</p>
                    <h3 class="mt-1 text-xl md:text-2xl font-semibold tracking-tight text-slate-800 dark:text-white">
                        {{ number_format($stats['active_users'] ?? 0) }}
                    </h3>
                </div>
                <div class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-emerald-100 text-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-300">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="m16.2 7.79 1.42 1.42-8.8 8.8-5.6-5.61 1.41-1.41 4.18 4.18 7.39-7.38Z"/></svg>
                </div>
            </div>
        </div>

        {{-- Pendapatan Bulan --}}
        <div class="surface-soft rounded-2xl p-4 shadow-sm ring-1 ring-slate-900/5 dark:ring-white/10">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Pendapatan (Bulan)</p>
                    <h3 class="mt-1 text-xl md:text-2xl font-semibold tracking-tight text-slate-800 dark:text-white">
                        Rp{{ number_format($stats['monthly_revenue'] ?? 0, 0, ',', '.') }}
                    </h3>
                </div>
                <div class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-accent-100 text-accent-600 dark:bg-accent-500/20 dark:text-accent-300">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2Zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8Z"/></svg>
                </div>
            </div>
        </div>

        {{-- Total Pengguna --}}
        <div class="surface-soft rounded-2xl p-4 shadow-sm ring-1 ring-slate-900/5 dark:ring-white/10">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Total Pengguna</p>
                    <h3 class="mt-1 text-xl md:text-2xl font-semibold tracking-tight text-slate-800 dark:text-white">
                        {{ number_format($stats['total_users'] ?? 0) }}
                    </h3>
                </div>
                <div class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-secondary-100 text-secondary-600 dark:bg-secondary-500/20 dark:text-secondary-300">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M16 11c1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3 1.34 3 3 3Z"/></svg>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== GRID UTAMA ==================== --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Grafik kiri --}}
        <div class="lg:col-span-2 space-y-8">
            <x-section.conic variant="default" position="top-right" density="soft">
                <div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <h3 class="text-base md:text-lg font-semibold text-slate-800 dark:text-white">Pertumbuhan Tenant</h3>
                    <div class="inline-flex rounded-lg border border-slate-200 dark:border-slate-700 overflow-hidden">
                        @foreach(['daily'=>'Harian','monthly'=>'Bulanan','yearly'=>'Tahunan'] as $f => $label)
                            <a href="{{ request()->fullUrlWithQuery(['filter' => $f]) }}"
                               class="px-3 py-1 text-sm text-center transition-colors {{ $filter===$f ? 'bg-slate-800 dark:bg-slate-700 text-white' : 'bg-white dark:bg-slate-800/50 hover:bg-slate-50 dark:hover:bg-slate-700/70 text-slate-700 dark:text-slate-300' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>
                </div>
                <div class="h-72"><canvas id="tenantChart"></canvas></div>
            </x-section.conic>

            <x-section.conic variant="warm" position="bottom-left" density="soft">
                <h3 class="mb-4 text-base md:text-lg font-semibold text-slate-800 dark:text-white">Distribusi Role Pengguna</h3>
                <div class="h-72"><canvas id="roleChart"></canvas></div>
            </x-section.conic>
        </div>

        {{-- Kolom kanan --}}
        <div class="lg:col-span-1 space-y-8">
            {{-- Quick nav --}}
            <div class="space-y-3">
                <h3 class="text-base md:text-lg font-semibold text-slate-800 dark:text-slate-100">Navigasi Cepat</h3>
                <div class="space-y-2">
                    <a href="{{ route('admin.tenants.index') }}" class="quick-nav">Kelola Tenant</a>
                    <a href="{{ route('admin.users.index') }}" class="quick-nav">Kelola Pengguna</a>
                    <a href="{{ route('admin.reports.index') }}" class="quick-nav">Pusat Laporan</a>
                </div>
            </div>

            {{-- Tenant terbaru --}}
            <x-section.conic variant="cool" position="top-left" density="soft" class="p-0">
                <div class="p-6"><h3 class="text-base md:text-lg font-semibold">Tenant Baru</h3></div>
                @if ($recentTenants->count())
                    <ul class="divide-y divide-slate-200/80 dark:divide-slate-700/60">
                        @foreach($recentTenants as $tenant)
                            <li class="flex items-center justify-between px-6 py-2.5 text-sm hover:bg-slate-50/50 dark:hover:bg-slate-800/30">
                                <div>
                                    <div class="font-medium">{{ $tenant->name }}</div>
                                    <div class="text-xs text-slate-400">{{ $tenant->users_count }} pengguna</div>
                                </div>
                                <div class="text-xs text-slate-400">{{ $tenant->created_at->format('d M Y') }}</div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-sm text-slate-500 px-6 pb-6">Belum ada data tenant baru.</p>
                @endif
            </x-section.conic>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('alpine:init', () => {
    const tenantLabels = @json($tenantLabels ?? []);
    const tenantData   = @json($tenantCounts ?? []);
    const roleLabels   = @json($usersByRole?->keys() ?? []);
    const roleData     = @json($usersByRole?->values() ?? []);

    const chartColors = {
        brand:'#3b82f6',secondary:'#f43f5e',accent:'#f59e0b',
        success:'#10b981',info:'#0ea5e9',neutral:'#64748b'
    };
    const rolePalette = [chartColors.brand,chartColors.secondary,chartColors.accent,chartColors.success,chartColors.info,chartColors.neutral];

    const fmt = new Intl.NumberFormat('id-ID');
    let tenantChart, roleChart;

    function drawTenantChart(){
        const ctx=document.getElementById('tenantChart'); if(!ctx) return;
        if(tenantChart) tenantChart.destroy();
        const dark=Alpine.store('theme').isDark;
        const gridColor=dark?'rgba(255,255,255,.1)':'rgba(0,0,0,.06)';
        const textColor=dark?'#cbd5e1':'#475569';
        const g=ctx.getContext('2d').createLinearGradient(0,0,0,ctx.offsetHeight);
        g.addColorStop(0,dark?'rgba(59,130,246,.30)':'rgba(59,130,246,.15)');
        g.addColorStop(1,'rgba(59,130,246,0)');
        tenantChart=new Chart(ctx,{type:'line',
            data:{labels:tenantLabels,datasets:[{label:'Tenant Baru',data:tenantData,fill:true,tension:.4,
                backgroundColor:g,borderColor:chartColors.brand,pointBackgroundColor:chartColors.brand,
                pointHoverBackgroundColor:'#fff',pointHoverBorderColor:chartColors.brand,
                pointBorderWidth:0,pointHoverBorderWidth:2,pointRadius:0,pointHoverRadius:6}]},
            options:{responsive:true,maintainAspectRatio:false,
                plugins:{tooltip:{callbacks:{label:c=>`${c.dataset.label}: ${fmt.format(c.parsed.y)}`}},legend:{display:false}},
                scales:{y:{beginAtZero:true,ticks:{color:textColor,callback:v=>Number.isInteger(v)?fmt.format(v):''},grid:{color:gridColor,borderDash:[3,3]}},
                        x:{ticks:{color:textColor},grid:{display:false}}}}
        });
    }
    function drawRoleChart(){
        const ctx=document.getElementById('roleChart'); if(!ctx) return;
        if(roleChart) roleChart.destroy();
        const dark=Alpine.store('theme').isDark;
        roleChart=new Chart(ctx,{type:'doughnut',
            data:{labels:roleLabels,datasets:[{data:roleData,backgroundColor:rolePalette,borderWidth:0}]},
            options:{responsive:true,maintainAspectRatio:false,cutout:'70%',
                plugins:{tooltip:{callbacks:{label:c=>`${c.label}: ${fmt.format(c.parsed)} pengguna`}},
                         legend:{position:'bottom',labels:{color:dark?'#cbd5e1':'#475569',usePointStyle:true,boxWidth:8,padding:20}}}}});
    }
    function redraw(){drawTenantChart();drawRoleChart();}
    redraw();
    try{const mq=window.matchMedia?.('(prefers-color-scheme: dark)');mq&&mq.addEventListener&&mq.addEventListener('change',()=>setTimeout(redraw,80));}catch{}
    window.addEventListener('storage',e=>{if(e.key==='ayri-theme-mode')setTimeout(redraw,80);});
    window.addEventListener('theme-changed',()=>setTimeout(redraw,80));
});
</script>
@endpush
