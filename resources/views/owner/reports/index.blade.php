@extends('layouts.app')

@section('content')
    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-gray-900">Laporan</h1>
        <p class="text-sm text-gray-500">Filter, tinjau, dan ekspor laporan tenant Anda.</p>
    </div>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('owner.reports.index') }}" class="bg-white rounded-xl border border-gray-200 p-4 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-3 items-end">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal Mulai</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                       class="w-full rounded-lg border-gray-300 focus:border-gray-900 focus:ring-gray-900">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal Selesai</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                       class="w-full rounded-lg border-gray-300 focus:border-gray-900 focus:ring-gray-900">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Jenis Laporan</label>
                <select name="type"
                        class="w-full rounded-lg border-gray-300 focus:border-gray-900 focus:ring-gray-900">
                    @php $type = request('type','transactions'); @endphp
                    <option value="transactions" {{ $type==='transactions'?'selected':'' }}>Keuangan (Transaksi)</option>
                    <option value="students"     {{ $type==='students'?'selected':'' }}>Siswa</option>
                    <option value="programs"     {{ $type==='programs'?'selected':'' }}>Program</option>
                    <option value="attendance"   {{ $type==='attendance'?'selected':'' }}>Kehadiran</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Urutkan</label>
                @php $sort = request('sort','latest'); @endphp
                <select name="sort"
                        class="w-full rounded-lg border-gray-300 focus:border-gray-900 focus:ring-gray-900">
                    <option value="latest"  {{ $sort==='latest'?'selected':'' }}>Terbaru</option>
                    <option value="oldest"  {{ $sort==='oldest'?'selected':'' }}>Terlama</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit"
                        class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-gray-900 text-white hover:bg-black">
                    Terapkan
                </button>
                <a href="{{ route('owner.reports.export', request()->all()) }}"
                   class="inline-flex items-center justify-center px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">
                    Ekspor
                </a>
            </div>
        </div>
    </form>

    {{-- Ringkasan (placeholder aman tanpa query controller) --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="text-xs text-gray-500 mb-1">Periode</div>
            <div class="text-lg font-semibold">
                {{ request('date_from') ? \Carbon\Carbon::parse(request('date_from'))->format('d/m/Y') : '…' }}
                —
                {{ request('date_to') ? \Carbon\Carbon::parse(request('date_to'))->format('d/m/Y') : '…' }}
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="text-xs text-gray-500 mb-1">Jenis</div>
            <div class="text-lg font-semibold capitalize">
                {{ str_replace('_',' ', request('type','transactions')) }}
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="text-xs text-gray-500 mb-1">Urutan</div>
            <div class="text-lg font-semibold">
                {{ request('sort','latest') === 'latest' ? 'Terbaru' : 'Terlama' }}
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="text-xs text-gray-500 mb-1">Status</div>
            <div class="text-lg font-semibold">Siap Ekspor</div>
        </div>
    </div>

    {{-- Tabel Placeholder (kosong tanpa data => tidak error) --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-200 flex items-center justify-between">
            <h2 class="font-medium">Pratinjau</h2>
            <span class="text-xs text-gray-500">Menampilkan struktur kolom sesuai jenis laporan</span>
        </div>

        @php $type = request('type','transactions'); @endphp

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                    @if($type === 'transactions')
                        <tr class="text-left text-gray-600">
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Invoice</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Jumlah</th>
                        </tr>
                    @elseif($type === 'students')
                        <tr class="text-left text-gray-600">
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Bergabung</th>
                        </tr>
                    @elseif($type === 'programs')
                        <tr class="text-left text-gray-600">
                            <th class="px-4 py-3">Program</th>
                            <th class="px-4 py-3">Dibuat Oleh</th>
                            <th class="px-4 py-3">Aktif</th>
                            <th class="px-4 py-3">Dibuat</th>
                        </tr>
                    @else
                        <tr class="text-left text-gray-600">
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Program</th>
                            <th class="px-4 py-3">Siswa</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    @endif
                </thead>
                <tbody>
                    <tr>
                        <td class="px-4 py-6 text-center text-gray-500" colspan="8">
                            Tidak ada data ditampilkan di pratinjau. Gunakan tombol <b>Ekspor</b> untuk mengunduh laporan sesuai filter.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
