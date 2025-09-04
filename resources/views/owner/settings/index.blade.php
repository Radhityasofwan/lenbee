@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-gray-900">Pengaturan Tenant</h1>
        <p class="text-sm text-gray-500">Atur identitas dan preferensi tenant Anda.</p>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-200 flex items-center justify-between">
            <h2 class="font-medium">Identitas & Branding</h2>
            @if(session('success'))
                <span class="text-xs text-green-600">{{ session('success') }}</span>
            @endif
        </div>

        <form method="POST" action="{{ route('owner.settings.update') }}" class="p-4" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            @php
                $settings = $tenant->settings ?? [];
                $logoPath = $settings['logo_path'] ?? null;
                $logoUrl  = $logoPath ? asset('storage/'.$logoPath) : null;
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Nama Organisasi</label>
                    <input type="text" name="name"
                           value="{{ old('name', $tenant->name ?? '') }}"
                           class="w-full rounded-lg border-gray-300 focus:border-gray-900 focus:ring-gray-900" />
                    @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Domain / Subdomain</label>
                    <input type="text" name="domain"
                           value="{{ old('domain', $tenant->domain ?? '') }}"
                           class="w-full rounded-lg border-gray-300 focus:border-gray-900 focus:ring-gray-900" />
                    @error('domain') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Status</label>
                    <select name="is_active"
                            class="w-full rounded-lg border-gray-300 focus:border-gray-900 focus:ring-gray-900">
                        @php $active = old('is_active', ($tenant->is_active ?? true) ? 1 : 0); @endphp
                        <option value="1" {{ (int)$active === 1 ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ (int)$active === 0 ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('is_active') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Warna Tema (hex)</label>
                    <input type="text" name="settings[theme_color]"
                           value="{{ old('settings.theme_color', $settings['theme_color'] ?? '#111827') }}"
                           class="w-full rounded-lg border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                           placeholder="#111827" />
                </div>

                {{-- Upload Logo --}}
                <div class="md:col-span-2">
                    <label class="block text-xs font-medium text-gray-600 mb-1">Logo (jpg, png, webp) - maks 2MB</label>

                    <div class="flex items-start gap-4">
                        <div class="shrink-0">
                            <div class="w-16 h-16 rounded-xl border border-gray-200 bg-white overflow-hidden flex items-center justify-center">
                                @if($logoUrl)
                                    <img src="{{ $logoUrl }}" alt="Logo" class="w-full h-full object-contain">
                                @else
                                    <span class="text-xs text-gray-400">No Logo</span>
                                @endif
                            </div>
                        </div>
                        <div class="grow">
                            <input type="file" name="logo" accept=".jpg,.jpeg,.png,.webp"
                                   class="block w-full text-sm text-gray-700 file:mr-3 file:px-4 file:py-2 file:rounded-lg file:border-0 file:bg-gray-900 file:text-white hover:file:bg-black">
                            <p class="text-xs text-gray-500 mt-1">Unggah logo baru untuk mengganti logo saat ini.</p>
                            @error('logo') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-2">
                <a href="{{ route('owner.dashboard') }}"
                   class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit"
                        class="px-4 py-2 rounded-lg bg-gray-900 text-white hover:bg-black">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="text-xs text-gray-500 mb-1">Tenant ID</div>
            <div class="text-lg font-semibold">{{ $tenant->id ?? '—' }}</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="text-xs text-gray-500 mb-1">Dibuat</div>
            <div class="text-lg font-semibold">
                {{ optional($tenant->created_at)->format('d/m/Y H:i') ?? '—' }}
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="text-xs text-gray-500 mb-1">Diperbarui</div>
            <div class="text-lg font-semibold">
                {{ optional($tenant->updated_at)->format('d/m/Y H:i') ?? '—' }}
            </div>
        </div>
    </div>
@endsection
