@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="space-y-6">
 {{-- ==================== HERO ==================== --}}
 <x-hero.dashboard
  title="Manajemen Pengguna"
  subtitle="Kelola semua akun pengguna, mulai dari aktivasi, perubahan peran, hingga penonaktifan akun."
 >
  <div class="grid grid-cols-2 gap-4 text-center">
   <div>
    <div class="text-xl sm:text-2xl font-bold text-slate-900">{{ number_format($totalUsers ?? 0) }}</div>
    <div class="text-xs text-slate-500">Total Pengguna</div>
   </div>
   <div>
    <div class="text-xl sm:text-2xl font-bold text-slate-900">{{ number_format($activeUsers ?? 0) }}</div>
    <div class="text-xs text-slate-500">Pengguna Aktif</div>
   </div>
  </div>

  <x-slot:actions>
   <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-500 text-white font-semibold hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition-colors">
    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M11 11V5h2v6h6v2h-6v6h-2v-6H5v-2h6Z"/></svg>
    <span>Tambah Pengguna</span>
   </a>
  </x-slot:actions>
 </x-hero.dashboard>

 {{-- ==================== DAFTAR PENGGUNA (TABEL) ==================== --}}
 <x-section.conic variant="cool" density="soft" position="bottom-right">
  {{-- Filter & Search --}}
  <div class="mb-4">
   <form method="GET" action="{{ route('admin.users.index') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-3 items-end">
    <div class="lg:col-span-4">
     <label class="block text-xs font-semibold text-slate-500 mb-1">Pencarian</label>
     <div class="relative">
      <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10.5 3.75a6.75 6.75 0 1 0 0 13.5 6.75 6.75 0 0 0 0-13.5ZM2.25 10.5a8.25 8.25 0 1 1 14.59 5.28l4.69 4.69a.75.75 0 1 1-1.06 1.06l-4.69-4.69A8.25 8.25 0 0 1 2.25 10.5Z" clip-rule="evenodd" /></svg>
      <input 
       type="text" 
       name="q" 
       value="{{ $q ?? '' }}" 
       placeholder="Nama atau email..."
       class="w-full rounded-full border-slate-200 bg-white/80 pl-9 pr-4 py-2 text-sm focus:ring-brand-500 focus:border-brand-500"
      >
     </div>
    </div>

    <div class="lg:col-span-3">
     <label class="block text-xs font-semibold text-slate-500 mb-1">Role</label>
     <select name="role" class="w-full rounded-full border-slate-200 bg-white/80 px-4 py-2 text-sm focus:ring-brand-500 focus:border-brand-500">
      <option value="">Semua Role</option>
      @foreach($roles as $r)
       <option value="{{ $r }}" @selected(($role ?? '') === $r)>{{ \App\Enums\Role::from($r)->getLabel() }}</option>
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
     <label class="block text-xs font-semibold text-slate-500 mb-1">Status</label>
     <select name="status" class="w-full rounded-full border-slate-200 bg-white/80 px-4 py-2 text-sm focus:ring-brand-500 focus:border-brand-500">
      <option value="">Semua Status</option>
      <option value="active" @selected(($status ?? '') === 'active')>Aktif</option>
      <option value="inactive" @selected(($status ?? '') === 'inactive')>Nonaktif</option>
     </select>
    </div>

    <div class="lg:col-span-12 flex flex-wrap items-center gap-2 pt-1">
     @if(!empty($sort))
      <input type="hidden" name="sort" value="{{ $sort }}">
      <input type="hidden" name="dir" value="{{ $dir ?? 'desc' }}">
     @endif
     <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-500 text-white text-sm font-semibold hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400">
      Terapkan Filter
     </button>
     <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold text-slate-600 bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:bg-slate-100 transition-colors">
      Hapus Filter
     </a>
     <div class="ml-auto text-xs text-slate-500">
      Menampilkan {{ $users->total() }} pengguna
     </div>
    </div>
  </div>

  @php
   $hasFilters = ($q ?? '') !== '' || ($role ?? '') !== '' || ($tenantId ?? '') !== '' || ($status ?? '') !== '';
   $currentSort = $sort ?? 'created_at';
   $currentDir = $dir ?? 'desc';
   $baseQuery = request()->query();
   $sortLink = function (string $col) use ($baseQuery, $currentSort, $currentDir) {
    $nextDir = ($currentSort === $col && $currentDir === 'asc') ? 'desc' : 'asc';
    return route('admin.users.index', array_merge($baseQuery, ['sort' => $col, 'dir' => $nextDir]));
   };
   $sortIndicator = function (string $col) use ($currentSort, $currentDir) {
    if ($currentSort !== $col) return '';
    return $currentDir === 'asc' ? '↑' : '↓';
   };
  @endphp

  {{-- Bulk Actions + Tabel Data --}}
  <div
   x-data="{
    selected: [],
    allIds: @json($users->pluck('id')),
    action: '',
    toggleAll(e){ this.selected = e.target.checked ? this.allIds.slice() : []; }
   }"
  >
   <form
    id="bulk-users-form"
    method="POST"
    action="{{ route('admin.users.bulk') }}"
    @submit="
     if(selected.length === 0){ $event.preventDefault(); return; }
     if(action === 'delete' && !confirm('Hapus semua pengguna terpilih? Tindakan ini permanen.')){ $event.preventDefault(); }
    "
   >
    @csrf

    <div x-show="selected.length" x-cloak class="mb-3 flex flex-wrap items-center gap-3 rounded-2xl border border-slate-200/70 bg-white/70 px-4 py-3">
     <div class="text-sm text-slate-600">
      <span class="font-semibold text-slate-800" x-text="selected.length"></span> pengguna terpilih
     </div>
     <div class="flex items-center gap-2">
      <label class="text-xs text-slate-500">Aksi Massal</label>
      <select name="action" x-model="action" required class="rounded-full border-slate-200 bg-white/90 px-4 py-2.5 text-sm focus:ring-brand-500 focus:border-brand-500">
       <option value="">Pilih aksi</option>
       <option value="activate">Aktifkan</option>
       <option value="deactivate">Nonaktifkan</option>
       <option value="delete">Hapus</option>
      </select>
     </div>
     <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-700">
      Jalankan
     </button>
     <button type="button" @click="selected=[]" class="ml-auto text-sm text-slate-500 hover:text-slate-700:text-slate-200">
      Batalkan pilihan
     </button>
    </div>
   </form>

    <div class="overflow-x-auto">
     <table class="table-clean w-full text-sm table-auto">
      <thead class="border-b border-slate-200/80">
       <tr>
        <th class="px-4 py-3 text-left font-semibold text-slate-500 w-10">
         <input
          type="checkbox"
          @change="toggleAll($event)"
          :checked="selected.length === allIds.length && allIds.length > 0"
          class="rounded border-slate-300 text-brand-600 focus:ring-brand-400"
          aria-label="Pilih semua"
         >
        </th>
        <th class="px-4 py-3 text-left font-semibold text-slate-500">Nama</th>
        <th class="px-4 py-3 text-left font-semibold text-slate-500">
         <a href="{{ $sortLink('role') }}" class="inline-flex items-center gap-1 hover:text-slate-700:text-slate-200">
          Peran <span class="text-xs">{{ $sortIndicator('role') }}</span>
         </a>
        </th>
        <th class="px-4 py-3 text-left font-semibold text-slate-500">
         <a href="{{ $sortLink('tenant') }}" class="inline-flex items-center gap-1 hover:text-slate-700:text-slate-200">
          Tenant <span class="text-xs">{{ $sortIndicator('tenant') }}</span>
         </a>
        </th>
        <th class="px-4 py-3 text-left font-semibold text-slate-500">
         <a href="{{ $sortLink('status') }}" class="inline-flex items-center gap-1 hover:text-slate-700:text-slate-200">
          Status <span class="text-xs">{{ $sortIndicator('status') }}</span>
         </a>
        </th>
        <th class="px-4 py-3 text-left font-semibold text-slate-500">Dibuat Pada</th>
        <th class="px-4 py-3 text-left font-semibold text-slate-500">Aksi</th>
       </tr>
      </thead>
      <tbody class="divide-y divide-slate-200/80">
       @forelse($users as $user)
       @php
        $avatarUrl = $user->avatar_url;
        $initials = collect(preg_split('/\s+/', trim($user->name)))->filter()->map(fn($p) => mb_substr($p,0,1))->take(2)->implode('');
        $roleValue = $user->role?->value ?? (string) $user->role;
        $roleClass = match ($roleValue) {
         'system_admin' => 'bg-slate-900 text-white',
         'admin'  => 'bg-sky-100 text-sky-700',
         'owner'  => 'bg-amber-100 text-amber-700',
         'teacher'  => 'bg-emerald-100 text-emerald-700',
         'student'  => 'bg-indigo-100 text-indigo-700',
         'parent'  => 'bg-rose-100 text-rose-700',
         default  => 'bg-slate-100 text-slate-600',
        };
       @endphp
       <tr class="hover:bg-slate-50/50:bg-slate-800/30" :class="selected.includes({{ $user->id }}) ? 'bg-slate-50/70' : ''">
        <td class="px-4 py-3">
         <input
          type="checkbox"
          name="ids[]"
          value="{{ $user->id }}"
          form="bulk-users-form"
          x-model="selected"
          class="rounded border-slate-300 text-brand-600 focus:ring-brand-400"
          aria-label="Pilih pengguna {{ $user->name }}"
         >
        </td>
        <td class="px-4 py-3">
         <div class="flex items-center gap-3">
          @if($avatarUrl)
           <img src="{{ $avatarUrl }}" alt="Avatar" class="h-8 w-8 rounded-full object-cover"/>
          @else
           <span class="h-8 w-8 rounded-full bg-slate-200 text-slate-600 text-xs flex items-center justify-center">{{ $initials }}</span>
          @endif
          <div>
           <div class="font-semibold text-slate-800">{{ $user->name }}</div>
           <div class="text-xs text-slate-500">{{ $user->email }}</div>
          </div>
         </div>
        </td>
        <td class="px-4 py-3">
         <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold {{ $roleClass }}">
          {{ $user->role?->getLabel() ?? '—' }}
         </span>
        </td>
        @php
         $tenantName = $user->tenant->name ?? '—';
         $tenantClass = $user->tenant_id
          ? 'bg-slate-100 text-slate-700'
          : 'bg-slate-900 text-white';
        @endphp
        <td class="px-4 py-3">
         <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold {{ $tenantClass }}">
          {{ $tenantName }}
         </span>
        </td>
        <td class="px-4 py-3">
         <div class="flex items-center gap-2">
          @if($user->is_active)
           <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-xs font-semibold bg-emerald-100 text-emerald-700">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Aktif
           </span>
          @else
           <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-xs font-semibold bg-rose-100 text-rose-700">
            <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span> Nonaktif
           </span>
          @endif
          @if($user->id === auth()->id())
           <span class="text-xs text-slate-400">Akun Anda</span>
          @else
           <form action="{{ route('admin.users.toggle-status', $user) }}" method="POST">
            @csrf
            @method('PATCH')
            <button type="submit" class="text-xs font-semibold text-slate-600 hover:underline">
             {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
            </button>
           </form>
          @endif
         </div>
        </td>
        <td class="px-4 py-3 text-slate-500">{{ optional($user->created_at)->isoFormat('DD MMM YYYY') }}</td>
        <td class="px-4 py-3 whitespace-nowrap">
         <div class="flex items-center gap-4">
          <a href="{{ route('admin.users.edit', $user) }}" class="font-semibold text-brand-600 hover:underline">Edit</a>
          @can('impersonate', $user)
           <form action="{{ route('admin.users.impersonate', $user) }}" method="POST">
            @csrf
            <button type="submit" class="font-semibold text-amber-600 hover:underline">
             Login Sebagai
            </button>
           </form>
          @endcan
          <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Anda yakin ingin menghapus pengguna ini secara permanen?');">
           @csrf
           @method('DELETE')
           <button type="submit" class="font-semibold text-rose-600 hover:underline">Hapus</button>
          </form>
         </div>
        </td>
       </tr>
       @empty
       <tr>
        <td colspan="7" class="py-10">
         <div class="text-center space-y-2">
          @if($hasFilters)
           <div class="text-sm font-semibold text-slate-700">Tidak ada pengguna sesuai filter.</div>
           <div class="text-xs text-slate-500">
            Coba reset filter atau ubah kata kunci pencarian.
           </div>
          @else
           <div class="text-sm font-semibold text-slate-700">Belum ada pengguna.</div>
           <div class="text-xs text-slate-500">
            Buat pengguna pertama untuk mulai mengelola akses.
           </div>
          @endif
          <div class="flex items-center justify-center gap-2 pt-2">
           @if($hasFilters)
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full text-xs font-semibold text-slate-600 bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] hover:bg-slate-100 transition-colors">
             Reset Filter
            </a>
           @endif
           <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full text-xs font-semibold bg-brand-500 text-white hover:bg-brand-600">
            Tambah Pengguna
           </a>
          </div>
         </div>
        </td>
       </tr>
       @endforelse
      </tbody>
     </table>
    </div>
   </form>
  </div>

  {{-- Paginasi --}}
  @if ($users->hasPages())
   <div class="mt-4 px-2">
    {{ $users->links() }}
   </div>
  @endif
 </x-section.conic>
</div>
@endsection
