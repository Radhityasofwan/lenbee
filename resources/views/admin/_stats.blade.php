{{-- resources/views/admin/_stats.blade.php --}}
@php
 // Sentinel agar partial ini hanya render sekali per request.
 if (defined('__ADMIN_STATS_RENDERED')) { return; }
 define('__ADMIN_STATS_RENDERED', true);
@endphp

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">

 {{-- Total Tenant --}}
 <div class="bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] p-4">
  <div class="flex items-start justify-between">
   <div>
    <p class="text-sm text-slate-500">Total Tenant</p>
    <h3 class="mt-1 text-2xl font-bold text-slate-800">
     {{ number_format($stats['total_tenants'] ?? 0) }}
    </h3>
   </div>
   <div class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-brand-100 text-brand-600">
    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M3 21h18v-2H3v2Zm2-4h14V5H5v12Zm2-10h10v8H7V7Z"/></svg>
   </div>
  </div>
 </div>

 {{-- Tenant Aktif --}}
 <div class="bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] p-4">
  <div class="flex items-start justify-between">
   <div>
    <p class="text-sm text-slate-500">Tenant Aktif</p>
    <h3 class="mt-1 text-2xl font-bold text-slate-800">
     {{ number_format($stats['active_tenants'] ?? 0) }}
    </h3>
   </div>
   <div class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-emerald-100 text-emerald-600">
    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm-2 15-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9Z"/></svg>
   </div>
  </div>
 </div>

 {{-- Total Pengguna --}}
 <div class="bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] p-4">
  <div class="flex items-start justify-between">
   <div>
    <p class="text-sm text-slate-500">Total Pengguna</p>
    <h3 class="mt-1 text-2xl font-bold text-slate-800">
     {{ number_format($stats['total_users'] ?? 0) }}
    </h3>
   </div>
   <div class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-secondary-100 text-secondary-600">
    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M16 11c1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3 1.34 3 3 3ZM8 11c1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3 1.34 3 3 3Zm0 2c-2.67 0-8 1.34-8 4v2h10v-2c0-1.51.78-2.83 2-3.74-.95-.34-2.04-.56-3.2-.56Zm8 0c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4Z"/></svg>
   </div>
  </div>
 </div>
 
 {{-- Pengguna Aktif --}}
 <div class="bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] p-4">
  <div class="flex items-start justify-between">
   <div>
    <p class="text-sm text-slate-500">Pengguna Aktif</p>
    <h3 class="mt-1 text-2xl font-bold text-slate-800">
     {{ number_format($stats['active_users'] ?? 0) }}
    </h3>
   </div>
   <div class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-emerald-100 text-emerald-600">
    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="m16.2 7.79 1.42 1.42-8.8 8.8-5.6-5.61 1.41-1.41 4.18 4.18 7.39-7.38Z"/></svg>
   </div>
  </div>
 </div>

 {{-- Pendapatan Bulan Ini --}}
 <div class="bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] p-4">
  <div class="flex items-start justify-between">
   <div>
    <p class="text-sm text-slate-500">Pendapatan (Bulan)</p>
    <h3 class="mt-1 text-2xl font-bold text-slate-800">
     Rp{{ number_format($stats['monthly_revenue'] ?? 0, 0, ',', '.') }}
    </h3>
   </div>
   <div class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-accent-100 text-accent-600">
    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2Zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8Zm-1-10H8v2h4v2h-2v2h2v2h2v-2h2v-2h-4v-2h2v-2h-2V8Z"/></svg>
   </div>
  </div>
 </div>
 
 {{-- Total Pendapatan --}}
 <div class="bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] p-4">
  <div class="flex items-start justify-between">
   <div>
    <p class="text-sm text-slate-500">Pendapatan (Total)</p>
    <h3 class="mt-1 text-2xl font-bold text-slate-800">
     Rp{{ number_format($stats['total_revenue'] ?? 0, 0, ',', '.') }}
    </h3>
   </div>
   <div class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-accent-100 text-accent-600">
    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8ZM12 8a4 4 0 1 1 0 8 4 4 0 0 1 0-8Z"/></svg>
   </div>
  </div>
 </div>

</div>