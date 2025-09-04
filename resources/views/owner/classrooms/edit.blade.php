@extends('layouts.app')

@section('title', 'Edit Kelas (Owner)')

@section('content')
@php
    /** @var \App\Models\Classroom $classroom */
    $classroom = $classroom ?? null;
    $teachers  = $teachers ?? collect();
    $members   = $members ?? collect();

    $waliId = old('homeroom_teacher_id', $classroom->homeroom_teacher_id ?? null);
@endphp

<div class="space-y-8">
    <x-hero.conic
        variant="cool"
        density="soft"
        position="top-left"
        layout="split"
        :title="'Edit Kelas: ' . ($classroom->name ?? '-')"
        subtitle="Ubah data kelas, wali kelas, dan kelola anggota."
        class="rounded-3xl"
    >
        <x-slot:actions>
            <a href="{{ route('owner.classrooms.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-full surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 text-sm font-semibold hover:bg-white/60 dark:hover:bg-slate-800/60 transition">
                Kembali ke Daftar
            </a>
        </x-slot:actions>
    </x-hero.conic>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- FORM --}}
        <x-section.conic variant="default" density="soft" position="top-right" class="lg:col-span-1">
            <form method="post" action="{{ route('owner.classrooms.update', $classroom) }}" class="space-y-6">
                @csrf @method('PUT')

                <div>
                    <label class="block text-sm font-medium mb-1">Nama Kelas <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" required
                           value="{{ old('name', $classroom->name) }}"
                           class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white/80 dark:bg-slate-800/70 focus:ring-brand-400 focus:border-brand-400">
                    @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div x-data="{ t: '{{ (string)$waliId }}' }">
                    <label class="block text-sm font-medium mb-1">Wali Kelas</label>
                    <select name="homeroom_teacher_id" x-model="t"
                            class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white/80 dark:bg-slate-800/70 focus:ring-brand-400 focus:border-brand-400">
                        <option value="">— Pilih Guru —</option>
                        @foreach ($teachers as $u)
                            <option value="{{ $u->id }}">{{ $u->name ?? ('User #'.$u->id) }}</option>
                        @endforeach
                    </select>
                    @error('homeroom_teacher_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror

                    {{-- Preview avatar wali terpilih --}}
                    <div class="mt-3 flex items-center gap-3" x-data="{ get url(){
                        const id = document.querySelector('select[name=homeroom_teacher_id]')?.value;
                        const meta = @json(
                            $teachers->map(fn($t)=>[
                                'id'=>$t->id,
                                'name'=>$t->name,
                                'avatar' => $t->avatar_path ? Storage::disk('public')->url($t->avatar_path) : null
                            ])
                        );
                        const found = meta.find(m => String(m.id) === String(id));
                        return found?.avatar || null;
                    }}">
                        <template x-if="url">
                            <img :src="url" alt="" class="h-10 w-10 rounded-full ring-2 ring-white object-cover"/>
                        </template>
                        <span class="text-xs text-slate-500 dark:text-slate-400" x-text="
                            (document.querySelector('select[name=homeroom_teacher_id]')?.selectedOptions[0]?.text || '—')
                        "></span>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-brand-500 text-white font-semibold hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('owner.classrooms.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 hover:bg-white/60 dark:hover:bg-slate-800/60">
                        Batal
                    </a>
                </div>
            </form>
        </x-section.conic>

        {{-- MEMBERS --}}
        <x-section.conic variant="warm" density="soft" position="bottom-left" class="lg:col-span-2">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-base md:text-lg font-semibold text-slate-800 dark:text-white">Anggota Kelas</h3>
            </div>

            {{-- Reuse partial teacher agar tidak duplikat --}}
            @includeIf('teacher.classrooms.manage-members', [
                'classroom' => $classroom,
                'members'   => $members,
                // form action owner:
                'addRoute'  => route('owner.classrooms.members.add', $classroom),
                'delRouteName' => 'owner.classrooms.members.remove',
            ])
        </x-section.conic>
    </div>
</div>
@endsection
