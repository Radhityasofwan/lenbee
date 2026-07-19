{{-- resources/views/admin/tenants/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Manajemen Tenant')

@section('content')
<div class="space-y-6">

 {{-- Header + aksi cepat --}}
 <x-section.conic variant="cool" density="soft" position="top-left" class="p-5 sm:p-6">
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
   <div>
    <h1 class="text-2xl font-semibold tracking-tight text-slate-900">
     Daftar Tenant
    </h1>
    <p class="mt-1 text-sm text-slate-600">
     Kelola organisasi/sekolah yang menggunakan platform LENBEE.
    </p>
   </div>
   @if (Route::has('admin.tenants.create'))
   <a href="{{ route('admin.tenants.create') }}"
    class="inline-flex items-center gap-2 rounded-full bg-brand-500 text-white px-4 py-2 text-sm font-semibold hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400">
    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M11 11V5h2v6h6v2h-6v6h-2v-6H5v-2h6Z"/></svg>
    Tambah Tenant
   </a>
   @endif
  </div>
 </x-section.conic>

 {{-- Flash success --}}
 @if(session('success'))
  <div class="rounded-2xl border border-emerald-300/70 bg-emerald-50/80 px-4 py-2 text-sm text-emerald-700">
   {{ session('success') }}
  </div>
 @endif

 {{-- Toolbar filter --}}
 <form method="GET" class="flex flex-col sm:flex-row gap-3">
  <div class="flex-1">
   <label for="q" class="sr-only">Cari</label>
   <input id="q" name="q" value="{{ request('q','') }}" placeholder="Cari tenant, domain, database…"
     class="block w-full rounded-2xl bg-white/70 border border-slate-200/70 px-3 py-2 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-transparent">
  </div>
  <div>
   <label for="status" class="sr-only">Status</label>
   <select id="status" name="status"
     class="block w-full rounded-2xl bg-white/70 border border-slate-200/70 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-400">
    <option value="">Semua status</option>
    <option value="active" @selected(request('status')==='active')>Aktif</option>
    <option value="inactive" @selected(request('status')==='inactive')>Nonaktif</option>
   </select>
  </div>
  <div class="sm:self-stretch">
   <button type="submit"
     class="w-full h-full rounded-2xl px-4 py-2 text-sm font-semibold bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:bg-slate-100 transition-colors focus:outline-none focus:ring-2 focus:ring-brand-400">
    Terapkan
   </button>
  </div>
 </form>

 {{-- List: Desktop table --}}
 <div class="hidden sm:block glass bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-2xl p-0 overflow-hidden">
  <table class="table-clean w-full text-sm">
   <thead class="bg-white/60 text-slate-600">
    <tr>
     <th class="px-4 py-3 text-left">#</th>
     <th class="px-4 py-3 text-left">Nama</th>
     <th class="px-4 py-3 text-left">Domain</th>
     <th class="px-4 py-3 text-left">Database</th>
     <th class="px-4 py-3 text-left">Status</th>
     <th class="px-4 py-3 text-left">Dibuat</th>
     <th class="px-4 py-3 text-left">Aksi</th>
    </tr>
   </thead>
   <tbody class="divide-y divide-slate-200/70 bg-white/40">
    @forelse($tenants as $tenant)
    <tr class="hover:bg-slate-100 transition-colors:bg-slate-800/40 transition-colors">
     <td class="px-4 py-3">{{ ($tenants->currentPage()-1)*$tenants->perPage() + $loop->iteration }}</td>
     <td class="px-4 py-3 font-semibold text-slate-800">{{ $tenant->name }}</td>
     <td class="px-4 py-3 text-slate-600">{{ $tenant->domain }}</td>
     <td class="px-4 py-3 text-slate-600">{{ $tenant->database_name }}</td>
     <td class="px-4 py-3">
      @if($tenant->is_active)
       <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 text-emerald-700 px-2 py-0.5">
        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Aktif
       </span>
      @else
       <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-100 text-rose-700 px-2 py-0.5">
        <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span> Nonaktif
       </span>
      @endif
     </td>
     <td class="px-4 py-3 whitespace-nowrap">{{ $tenant->created_at->format('d M Y') }}</td>
     <td class="px-4 py-3">
      <div class="flex items-center gap-2">
       @if (Route::has('admin.tenants.edit'))
       <a href="{{ route('admin.tenants.edit', $tenant) }}"
        class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-semibold bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:bg-slate-100 transition-colors focus:outline-none focus:ring-2 focus:ring-brand-400">
        Edit
       </a>
       @endif
       @if (Route::has('admin.tenants.toggle-status'))
       <form action="{{ route('admin.tenants.toggle-status', $tenant) }}" method="POST"
         x-data @submit.prevent="if(confirm('Yakin mengubah status tenant?')) $el.submit()">
        @csrf
        @method('PATCH')
        <button type="submit"
         class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-semibold {{ $tenant->is_active ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700' }} hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-brand-400">
         {{ $tenant->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
        </button>
       </form>
       @endif
      </div>
     </td>
    </tr>
    @empty
    @php
     $hasFilters = request('q') || request('status');
    @endphp
    <tr>
     <td colspan="7" class="px-4 py-10">
      <x-section.conic variant="cool" density="soft" position="center" class="p-8 text-center">
       @if($hasFilters)
        <p class="text-sm text-slate-600">Tidak ada tenant sesuai filter.</p>
        <div class="mt-4">
         <a href="{{ route('admin.tenants.index') }}"
          class="inline-flex items-center gap-2 rounded-full bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] px-4 py-2 text-sm font-semibold hover:bg-slate-100 transition-colors">
          Reset Filter
         </a>
        </div>
       @else
        <p class="text-sm text-slate-600">Belum ada data tenant.</p>
        @if (Route::has('admin.tenants.create'))
        <div class="mt-4">
         <a href="{{ route('admin.tenants.create') }}"
          class="inline-flex items-center gap-2 rounded-full bg-brand-500 text-white px-4 py-2 text-sm font-semibold hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400">
          + Tambah Tenant
         </a>
        </div>
        @endif
       @endif
      </x-section.conic>
     </td>
    </tr>
    @endforelse
   </tbody>
  </table>
 </div>

 {{-- List: Mobile cards --}}
 <div class="sm:hidden space-y-3">
  @forelse($tenants as $tenant)
  <div class="glass bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] rounded-2xl p-4">
   <div class="flex items-start justify-between gap-3">
    <div>
     <div class="font-semibold text-slate-800">{{ $tenant->name }}</div>
     <div class="text-xs text-slate-500 mt-0.5">{{ $tenant->domain }} • {{ $tenant->database_name }}</div>
     <div class="mt-2">
      @if($tenant->is_active)
       <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 text-emerald-700 px-2 py-0.5 text-xs">
        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Aktif
       </span>
      @else
       <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-100 text-rose-700 px-2 py-0.5 text-xs">
        <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span> Nonaktif
       </span>
      @endif
     </div>
    </div>
    <div class="text-xs text-slate-500 whitespace-nowrap">
     {{ $tenant->created_at->format('d M Y') }}
    </div>
   </div>
   <div class="mt-3 flex items-center gap-2">
    @if (Route::has('admin.tenants.edit'))
    <a href="{{ route('admin.tenants.edit', $tenant) }}"
     class="inline-flex items-center gap-1 rounded-lg px-4 py-2.5 text-xs font-semibold bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:bg-slate-100 transition-colors">
     Edit
    </a>
    @endif
    @if (Route::has('admin.tenants.toggle-status'))
    <form action="{{ route('admin.tenants.toggle-status', $tenant) }}" method="POST"
      x-data @submit.prevent="if(confirm('Yakin mengubah status tenant?')) $el.submit()">
     @csrf
     <button type="submit"
      class="inline-flex items-center gap-1 rounded-lg px-4 py-2.5 text-xs font-semibold {{ $tenant->is_active ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700' }}">
      {{ $tenant->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
     </button>
    </form>
    @endif
   </div>
  </div>
  @empty
  @php
   $hasFilters = request('q') || request('status');
  @endphp
  <x-section.conic variant="cool" density="soft" position="center" class="p-8 text-center">
   @if($hasFilters)
    <p class="text-sm text-slate-600">Tidak ada tenant sesuai filter.</p>
    <div class="mt-4">
     <a href="{{ route('admin.tenants.index') }}"
      class="inline-flex items-center gap-2 rounded-full bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] px-4 py-2 text-sm font-semibold hover:bg-slate-100 transition-colors">
      Reset Filter
     </a>
    </div>
   @else
    <p class="text-sm text-slate-600">Belum ada data tenant.</p>
    @if (Route::has('admin.tenants.create'))
    <div class="mt-4">
     <a href="{{ route('admin.tenants.create') }}"
      class="inline-flex items-center gap-2 rounded-full bg-brand-500 text-white px-4 py-2 text-sm font-semibold hover:bg-brand-600">
      + Tambah Tenant
     </a>
    </div>
    @endif
   @endif
  </x-section.conic>
  @endforelse
 </div>

 {{-- Pagination --}}
 <div>
  {{ $tenants->withQueryString()->links() }}
 </div>
</div>
@endsection
