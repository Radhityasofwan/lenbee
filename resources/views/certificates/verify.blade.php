{{-- resources/views/certificates/verify.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Verifikasi Sertifikat</title>
    <meta name="robots" content="noindex, nofollow" />

    {{-- Tailwind --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Ikon --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
          integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
          crossorigin="anonymous" referrerpolicy="no-referrer" />

    {{-- Tipografi Headline --}}
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Inter:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body { font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif; }
        .headline { font-family: "Merriweather", Georgia, Cambria, "Times New Roman", serif; }
        #signature { scroll-margin-top: 96px; }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">

    <main class="w-full max-w-3xl bg-white border border-slate-200 shadow-sm rounded-xl overflow-hidden">
        {{-- Header --}}
        @php
            $tenant = $certificate->tenant; // relasi tenant pada certificate
            $tenantName = optional($tenant)->name ?? '—';

            // Ambil URL logo secara robust:
            // 1) accessor logo_url jika tersedia
            // 2) fallback dari settings['logo_path'] -> asset('storage/...') jika accessor tidak ada
            $logoUrl = null;
            if ($tenant) {
                $logoUrl = $tenant->logo_url ?? null;

                if (!$logoUrl) {
                    $rawSettings = $tenant->settings ?? [];
                    $settings = is_array($rawSettings) ? $rawSettings : (json_decode($rawSettings, true) ?: []);
                    $path = data_get($settings, 'logo_path');
                    if ($path) {
                        $logoUrl = asset('storage/' . ltrim($path, '/'));
                    }
                }
            }
        @endphp

        <header class="bg-gradient-to-r from-slate-800 to-slate-900 text-white px-6 py-5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="h-12 w-12 rounded-full bg-white flex items-center justify-center overflow-hidden ring-1 ring-white/20">
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="Logo {{ $tenantName }}" class="h-full w-full object-contain p-1" />
                @else
                    <i class="fa-solid fa-shield-check text-white text-lg"></i>
                @endif
            </div>

                <div>
                    <h1 class="headline text-xl font-bold leading-tight">Sertifikat Terverifikasi</h1>
                    <p class="text-xs text-slate-200/90">Dokumen dinyatakan asli dan sah.</p>
                </div>
            </div>
            <div class="hidden sm:block text-right">
                <p class="text-[11px] uppercase tracking-wider text-slate-300">Penerbit</p>
                <p class="text-sm font-semibold">{{ $tenantName }}</p>
            </div>
        </header>

        {{-- Konten --}}
        <section class="px-6 py-7">
            {{-- Ringkasan Data --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-slate-500 mb-1">Nama Siswa</p>
                    <p class="text-slate-900 font-semibold">{{ optional($certificate->student)->name }}</p>
                </div>
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-slate-500 mb-1">Program</p>
                    <p class="text-slate-900">{{ optional($certificate->program)->title }}</p>
                </div>
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-slate-500 mb-1">Tanggal Terbit</p>
                    <p class="text-slate-900">
                        {{ optional($certificate->issued_date ?? $certificate->issue_date ?? $certificate->created_at)->format('d F Y') }}
                    </p>
                </div>
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-slate-500 mb-1">Kode Validasi</p>
                    <p class="font-mono text-slate-900">{{ $certificate->validation_code }}</p>
                </div>
            </div>

            <hr class="my-6 border-slate-200" />

            {{-- Blok Tanda Tangan --}}
            <div class="flex flex-col items-center">
                <div id="signature" class="text-center">
                    @if(!empty($signatureUrl))
                        <img src="{{ $signatureUrl }}" alt="Tanda Tangan"
                             class="h-20 sm:h-24 md:h-28 mx-auto object-contain" />
                    @else
                        <div class="h-16 flex items-center justify-center">
                            <p class="text-slate-400 text-sm italic">(Tanda tangan tidak tersedia)</p>
                        </div>
                    @endif

                    {{-- Garis & Identitas --}}
                    <div class="mt-2 w-52 mx-auto border-t-2 border-slate-700"></div>
                    <p class="mt-1 text-slate-900 font-semibold">
                        {{ optional(optional($certificate->program)->user)->name ?? 'Penerbit Resmi' }}
                    </p>
                    <p class="text-xs text-slate-500">{{ $tenantName }}</p>
                </div>
            </div>

            {{-- Catatan verifikasi --}}
            <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                <div class="text-slate-500">
                    <p class="mb-1">Status Verifikasi:</p>
                    <div class="inline-flex items-center gap-2 rounded-full bg-emerald-50 text-emerald-700 px-3 py-1">
                        <i class="fa-solid fa-circle-check"></i>
                        <span class="text-[13px] font-semibold">VALID</span>
                    </div>
                </div>
                <div class="text-right text-slate-500">
                    <p class="text-xs">Diverifikasi pada:</p>
                    <p class="text-sm font-medium text-slate-700">{{ now()->format('d M Y, H:i') }}</p>
                </div>
            </div>
        </section>

        {{-- Footer/Aksi --}}
        <footer class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between no-print">
            <p class="text-xs text-slate-500">
                Apabila data tidak sesuai, hubungi administrator {{ $tenantName }}.
            </p>
            <div class="flex items-center gap-2">
                <button onclick="window.print()" class="px-3 py-2 rounded-md text-sm bg-slate-800 text-white hover:bg-slate-700">
                    <i class="fa-solid fa-print mr-2"></i>Cetak
                </button>
            </div>
        </footer>
    </main>

</body>
</html>
