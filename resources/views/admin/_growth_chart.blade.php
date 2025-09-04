{{-- ==================== KPI GRID SAT-SET ==================== --}}
<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">

    {{-- Total Tenant --}}
    <div class="surface-soft rounded-2xl p-4 shadow-sm ring-1 ring-slate-900/5 dark:ring-white/10">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm text-slate-500 dark:text-slate-400">Total Tenant</p>
                <h3 class="mt-1 text-xl md:text-2xl font-semibold tracking-tight text-slate-800 dark:text-white">
                    {{ number_format($stats['total_tenants'] ?? 0) }}
                </h3>
            </div>
            <div class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-brand-100 text-brand-600 dark:bg-brand-500/20 dark:text-brand-300">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M3 21h18v-2H3v2Zm2-4h14V5H5v12Zm2-10h10v8H7V7Z"/></svg>
            </div>
        </div>
    </div>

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
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M16 11c1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3 1.34 3 3 3ZM8 11c1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3 1.34 3 3 3Zm0 2c-2.67 0-8 1.34-8 4v2h10v-2c0-1.51.78-2.83 2-3.74-.95-.34-2.04-.56-3.2-.56Zm8 0c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4Z"/></svg>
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
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2Zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8Zm-1-10H8v2h4v2h-2v2h2v2h2v-2h2v-2h-4v-2h2v-2h-2V8Z"/></svg>
            </div>
        </div>
    </div>

    {{-- Total Pendapatan --}}
    <div class="surface-soft rounded-2xl p-4 shadow-sm ring-1 ring-slate-900/5 dark:ring-white/10">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm text-slate-500 dark:text-slate-400">Pendapatan (Total)</p>
                <h3 class="mt-1 text-xl md:text-2xl font-semibold tracking-tight text-slate-800 dark:text-white">
                    Rp{{ number_format($stats['total_revenue'] ?? 0, 0, ',', '.') }}
                </h3>
            </div>
            <div class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-accent-100 text-accent-600 dark:bg-accent-500/20 dark:text-accent-300">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8ZM12 8a4 4 0 1 1 0 8 4 4 0 0 1 0-8Z"/></svg>
            </div>
        </div>
    </div>

</div>

{{-- ==================== GRAFIK TENANT ==================== --}}
<x-section.conic variant="default" position="top-right" density="soft">
    <div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h3 class="text-base md:text-lg font-semibold text-slate-800 dark:text-white">
            Grafik Pertumbuhan Tenant
        </h3>
        <div class="inline-flex w-full sm:w-auto overflow-hidden rounded-lg border border-slate-200 dark:border-slate-700">
            <a href="{{ request()->fullUrlWithQuery(['filter' => 'daily']) }}"
               class="flex-1 sm:flex-none text-center px-3 py-1 text-sm transition-colors 
                      {{ $filter==='daily' ? 'bg-slate-800 dark:bg-slate-700 text-white' 
                                           : 'bg-white dark:bg-slate-800/50 hover:bg-slate-50 dark:hover:bg-slate-700/70 text-slate-700 dark:text-slate-300' }}">
                Harian
            </a>
            <a href="{{ request()->fullUrlWithQuery(['filter' => 'monthly']) }}"
               class="flex-1 sm:flex-none text-center px-3 py-1 text-sm transition-colors 
                      {{ $filter==='monthly' ? 'bg-slate-800 dark:bg-slate-700 text-white' 
                                             : 'bg-white dark:bg-slate-800/50 hover:bg-slate-50 dark:hover:bg-slate-700/70 text-slate-700 dark:text-slate-300' }}">
                Bulanan
            </a>
            <a href="{{ request()->fullUrlWithQuery(['filter' => 'yearly']) }}"
               class="flex-1 sm:flex-none text-center px-3 py-1 text-sm transition-colors 
                      {{ $filter==='yearly' ? 'bg-slate-800 dark:bg-slate-700 text-white' 
                                            : 'bg-white dark:bg-slate-800/50 hover:bg-slate-50 dark:hover:bg-slate-700/70 text-slate-700 dark:text-slate-300' }}">
                Tahunan
            </a>
        </div>
    </div>
    <div class="h-72">
        <canvas id="tenantChart" aria-label="Grafik pertumbuhan tenant" role="img"></canvas>
    </div>
</x-section.conic>
