@extends('layouts.app')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Keuangan</h1>
        <p class="text-gray-500">Ringkasan pendapatan dan transaksi tenant ini.</p>
    </div>

    {{-- Summary --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white rounded-2xl border border-gray-200 p-5">
            <div class="text-sm text-gray-500">Pendapatan Bulan Ini</div>
            <div class="text-2xl font-semibold">
                Rp {{ number_format($summary['revenue_month'] ?? 0, 0, ',', '.') }}
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-200 p-5">
            <div class="text-sm text-gray-500">Total Pendapatan</div>
            <div class="text-2xl font-semibold">
                Rp {{ number_format($summary['revenue_total'] ?? 0, 0, ',', '.') }}
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-4">
        <form method="GET" action="{{ route('owner.finances.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-3">
            {{-- Date from --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Dari Tanggal</label>
                <input type="date" name="date_from" value="{{ $dateFrom }}"
                       class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            {{-- Date to --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Sampai Tanggal</label>
                <input type="date" name="date_to" value="{{ $dateTo }}"
                       class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            {{-- Status --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Status</label>
                <select name="status" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="all" {{ $status==='all'?'selected':'' }}>Semua</option>
                    <option value="completed" {{ $status==='completed'?'selected':'' }}>Completed</option>
                    <option value="pending" {{ $status==='pending'?'selected':'' }}>Pending</option>
                    <option value="failed" {{ $status==='failed'?'selected':'' }}>Failed</option>
                </select>
            </div>

            {{-- Sort --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Urutkan</label>
                <select name="sort" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="latest" {{ $sort==='latest'?'selected':'' }}>Terbaru → Terlama</option>
                    <option value="oldest" {{ $sort==='oldest'?'selected':'' }}>Terlama → Terbaru</option>
                </select>
            </div>

            {{-- Actions --}}
            <div class="flex items-end gap-2">
                <button type="submit"
                        class="inline-flex items-center px-4 h-10 rounded-lg bg-gray-900 text-white hover:bg-black">
                    Terapkan
                </button>

                {{-- Export: kirim query yang sama --}}
                <a href="{{ route('owner.finances.export', request()->only('date_from','date_to','status','sort')) }}"
                   class="inline-flex items-center px-4 h-10 rounded-lg border border-gray-300 bg-white hover:bg-gray-50">
                    Export CSV
                </a>
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        <div class="px-4 py-3 border-b">
            <h2 class="font-semibold">Transaksi</h2>
        </div>

        @if($latest->count() === 0)
            <div class="p-8 text-center text-sm text-gray-600">Tidak ada transaksi untuk filter/periode ini.</div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 border-b">
                        <tr class="text-left text-gray-600">
                            <th class="py-3 px-4 font-medium">Tanggal</th>
                            <th class="py-3 px-4 font-medium">Invoice</th>
                            <th class="py-3 px-4 font-medium">Status</th>
                            <th class="py-3 px-4 font-medium text-right">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($latest as $tx)
                            <tr class="hover:bg-gray-50">
                                <td class="py-3 px-4">{{ $tx->created_at?->format('d/m/Y H:i') }}</td>
                                <td class="py-3 px-4">#{{ $tx->invoice?->id ?? '-' }}</td>
                                <td class="py-3 px-4">
                                    @php $s = strtolower($tx->status ?? ''); @endphp
                                    @if($s === 'completed')
                                        <span class="inline-flex items-center px-2 py-0.5 text-xs rounded-full bg-green-100 text-green-700">Completed</span>
                                    @elseif($s === 'pending')
                                        <span class="inline-flex items-center px-2 py-0.5 text-xs rounded-full bg-yellow-100 text-yellow-700">Pending</span>
                                    @elseif($s === 'failed')
                                        <span class="inline-flex items-center px-2 py-0.5 text-xs rounded-full bg-red-100 text-red-700">Failed</span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 text-xs rounded-full bg-gray-100 text-gray-600">{{ $tx->status ?? '-' }}</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-right">Rp {{ number_format($tx->amount ?? 0, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-t">
                {{ $latest->onEachSide(1)->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
