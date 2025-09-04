@extends('layouts.app')

@section('title', 'Buat Kelas (Admin)')

@section('content')
@php
    $tenants  = $tenants ?? collect();
    $tenantId = (int) ($tenantId ?? 0);
    $students = $students ?? collect();
    $me = auth()->user();
@endphp

<div class="space-y-8">
    <x-hero.conic variant="cool" density="soft" position="top-left" layout="split"
        title="Buat Kelas Baru"
        subtitle="Isi nama kelas, pilih tenant, tambah siswa (opsional). Wali kelas: Anda sendiri."
        class="rounded-3xl">
        <x-slot:actions>
            <a href="{{ route('admin.classrooms.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10">
                Kembali ke Daftar
            </a>
        </x-slot:actions>
    </x-hero.conic>

    <x-section.conic variant="default" density="soft" position="top-right">
        {{-- Selector tenant via GET untuk memuat siswa tanpa AJAX --}}
        <form method="get" class="max-w-xl mb-6">
            <label class="block text-sm font-medium mb-1">Tenant</label>
            <select name="tenant_id" class="w-full rounded-xl border-slate-300"
                    onchange="this.form.submit()">
                <option value="">— Pilih Tenant —</option>
                @foreach($tenants as $t)
                    <option value="{{ $t->id }}" @selected((int)$tenantId === (int)$t->id)>{{ $t->name }}</option>
                @endforeach
            </select>
            <p class="mt-1 text-xs text-slate-500">Pilih tenant untuk menampilkan daftar siswa.</p>
        </form>

        <form method="post" action="{{ route('admin.classrooms.store') }}" class="space-y-6 max-w-2xl">
            @csrf

            <input type="hidden" name="tenant_id" value="{{ $tenantId ?: '' }}"/>

            <div>
                <label class="block text-sm font-medium mb-1">Nama Kelas <span class="text-rose-500">*</span></label>
                <input type="text" name="name" required value="{{ old('name') }}"
                       class="w-full rounded-xl border-slate-300 bg-white/80 dark:bg-slate-800/70 focus:ring-brand-400 focus:border-brand-400">
                @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-3">
                <img src="{{ $me->avatar_url }}" alt="" class="h-8 w-8 rounded-full object-cover ring-1 ring-white/70">
                <div>
                    <div class="text-xs text-slate-500">Wali Kelas</div>
                    <div class="text-sm font-semibold">Otomatis: {{ $me->name }}</div>
                </div>
            </div>

            {{-- Tambah siswa (opsional) --}}
            <div x-data="{
                    q:'', items:@js($students->map(fn($s)=>[
                        'id'=>(string)$s->id,'name'=>$s->name,'email'=>$s->email,'avatar'=>($s->avatar_path ? Storage::disk('public')->url($s->avatar_path) : null)
                    ])),
                    sel:new Set()
                }">
                <label class="block text-sm font-medium mb-2">Tambah Siswa (opsional)</label>

                @if(!$tenantId)
                    <p class="text-xs text-slate-500">Pilih tenant terlebih dahulu.</p>
                @elseif($students->isEmpty())
                    <p class="text-xs text-slate-500">Tidak ada siswa pada tenant ini.</p>
                @else
                    <input type="text" x-model="q" placeholder="Ketik untuk mencari nama/email…"
                           class="w-full mb-2 rounded-xl border-slate-300 focus:border-brand-400 focus:ring-brand-400">

                    <ul class="max-h-64 overflow-auto space-y-1">
                        <template x-for="s in (q ? items.filter(i => (i.name||'').toLowerCase().includes(q.toLowerCase()) || (i.email||'').toLowerCase().includes(q.toLowerCase())) : items)" :key="s.id">
                            <li class="flex items-center gap-3 px-2 py-1 rounded hover:bg-slate-50 dark:hover:bg-slate-700/60">
                                <input type="checkbox" :value="s.id" :id="'s'+s.id" name="members[]"
                                       class="rounded border-slate-300 text-brand-500 focus:ring-brand-400">
                                <label :for="'s'+s.id" class="flex items-center gap-3 cursor-pointer">
                                    <template x-if="s.avatar">
                                        <img :src="s.avatar" class="h-7 w-7 rounded-full object-cover ring-1 ring-white/70">
                                    </template>
                                    <div class="min-w-0">
                                        <div class="font-medium text-sm" x-text="s.name"></div>
                                        <div class="text-xs text-slate-500" x-text="s.email"></div>
                                    </div>
                                </label>
                            </li>
                        </template>
                    </ul>
                @endif
                @error('members.*') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-2">
                <button type="submit"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-brand-500 text-white font-semibold hover:bg-brand-600">
                    Simpan
                </button>
                <a href="{{ route('admin.classrooms.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10">
                    Batal
                </a>
            </div>
        </form>
    </x-section.conic>
</div>
@endsection
