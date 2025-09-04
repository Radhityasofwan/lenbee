{{-- resources/views/components/hero/dashboard.blade.php --}}
@props([
    'title'    => 'Judul Dashboard',
    'subtitle' => 'Ringkasan singkat atau pesan selamat datang untuk pengguna.',
])

<section {{ $attributes->class([
    "relative overflow-hidden rounded-3xl p-6 sm:p-8",
    "surface-soft ring-1 ring-slate-900/5 shadow-sm"
]) }}>
    <div class="grid gap-6 md:grid-cols-2 items-center">
        {{-- Bagian Teks --}}
        <div>
            <h1 class="text-2xl sm:text-3xl font-semibold text-slate-800 dark:text-white">
                {{ $title }}
            </h1>

            <p class="mt-2 text-slate-600 dark:text-slate-300">
                {{ $subtitle }}
            </p>

            @isset($actions)
                <div class="mt-4 flex flex-wrap gap-2">
                    {{ $actions }}
                </div>
            @endisset
        </div>

        {{-- Bagian Kanan (Slot untuk Statistik) --}}
        <div class="md:justify-self-end w-full max-w-md">
            @if ($slot->isNotEmpty())
                <div class="glass rounded-2xl p-4 sm:p-5 shadow-lg bg-white/60 dark:bg-slate-900/50">
                    {{ $slot }}
                </div>
            @endif
        </div>
    </div>
</section>