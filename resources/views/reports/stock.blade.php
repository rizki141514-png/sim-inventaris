<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Stok Barang') }}
        </h2>
    </x-slot>

    {{-- Print-friendly CSS --}}
    <style>
        @media print {
            /* Hide non-essential UI elements */
            nav, header, .no-print, .print-hide,
            [class*="sm:px-6"], footer {
                /* Keep the main container padding */
            }

            nav,
            header > div > div > div:last-child,
            .no-print {
                display: none !important;
            }

            body {
                background: white !important;
                font-size: 11pt;
                color: #000 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .print-container {
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
            }

            .print-header {
                text-align: center;
                margin-bottom: 20px;
            }

            table {
                width: 100% !important;
                border-collapse: collapse !important;
                page-break-inside: auto;
            }

            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }

            th, td {
                border: 1px solid #333 !important;
                padding: 6px 8px !important;
                font-size: 10pt;
            }

            thead {
                display: table-header-group;
            }

            .summary-cards {
                display: flex !important;
                gap: 10px;
                margin-bottom: 15px;
            }

            .summary-cards > div {
                border: 1px solid #333 !important;
                padding: 8px 12px !important;
                flex: 1;
                text-align: center;
            }

            .bg-green-100, .bg-red-100, .bg-blue-100, .bg-yellow-100,
            .bg-purple-100 {
                background-color: transparent !important;
            }

            @page {
                margin: 1.5cm;
                size: A4 landscape;
            }
        }
    </style>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 print-container">

            {{-- Print Header (only visible when printing) --}}
            <div class="hidden print-header" style="display:none">
                <h1 style="font-size: 18pt; font-weight: bold; margin-bottom: 4px;">LAPORAN STOK BARANG</h1>
                <p style="font-size: 10pt; color: #555;">SIM Inventaris — Dicetak pada: {{ now()->format('d F Y, H:i') }}</p>
                <hr style="margin-top: 10px; border-color: #333;">
            </div>

            {{-- Filter Bar --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 no-print">
                <div class="p-6">
                    <form action="{{ route('reports.stock') }}" method="GET" class="flex flex-col sm:flex-row gap-3 items-end">
                        <div class="w-full sm:w-64">
                            <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Filter Kategori</label>
                            <select name="category_id" id="category_id" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="w-full sm:w-64">
                            <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Cari Item</label>
                            <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Nama atau SKU..." class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        </div>
                        <div class="flex gap-2">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded whitespace-nowrap">
                                Filter
                            </button>
                            @if(request('category_id') || request('search'))
                                <a href="{{ route('reports.stock') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2 px-4 rounded whitespace-nowrap">
                                    Reset
                                </a>
                            @endif
                            <button type="button" onclick="window.print()" class="bg-gray-700 hover:bg-gray-800 text-white font-bold py-2 px-4 rounded whitespace-nowrap">
                                🖨️ Cetak
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Summary Cards --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6 summary-cards">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-blue-500">
                    <div class="p-4">
                        <p class="text-xs text-gray-500 font-semibold uppercase">Total Jenis Barang</p>
                        <p class="text-2xl font-bold text-gray-800">{{ number_format($totalItems) }}</p>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-green-500">
                    <div class="p-4">
                        <p class="text-xs text-gray-500 font-semibold uppercase">Total Stok</p>
                        <p class="text-2xl font-bold text-gray-800">{{ number_format($totalStock) }}</p>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-purple-500">
                    <div class="p-4">
                        <p class="text-xs text-gray-500 font-semibold uppercase">Total Nilai Aset</p>
                        <p class="text-2xl font-bold text-gray-800">Rp {{ number_format($totalAsset, 0, ',', '.') }}</p>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-red-500">
                    <div class="p-4">
                        <p class="text-xs text-gray-500 font-semibold uppercase">Stok Rendah (≤5)</p>
                        <p class="text-2xl font-bold {{ $lowStockCount > 0 ? 'text-red-600' : 'text-gray-800' }}">{{ number_format($lowStockCount) }}</p>
                    </div>
                </div>
            </div>

            {{-- Report Table --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead>
                                <tr class="bg-gray-100 border-b">
                                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SKU</th>
                                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Barang</th>
                                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                                    <th class="py-3 px-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Harga Satuan</th>
                                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Sisa Stok</th>
                                    <th class="py-3 px-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Nilai Aset</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($items as $index => $item)
                                    @php
                                        $assetValue = $item->quantity * $item->price;
                                    @endphp
                                    <tr class="hover:bg-gray-50 {{ $item->quantity <= 5 ? 'bg-red-50' : '' }}">
                                        <td class="py-3 px-4 text-sm text-gray-600">{{ $index + 1 }}</td>
                                        <td class="py-3 px-4 text-sm text-gray-600 font-mono">{{ $item->sku }}</td>
                                        <td class="py-3 px-4 text-sm font-medium text-gray-900">{{ $item->name }}</td>
                                        <td class="py-3 px-4 text-sm">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                                {{ $item->category->name ?? '-' }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-sm text-gray-600 text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                        <td class="py-3 px-4 text-sm text-center font-semibold">
                                            @if($item->quantity <= 0)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800">Habis</span>
                                            @elseif($item->quantity <= 5)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-yellow-100 text-yellow-800">{{ $item->quantity }} {{ $item->unit }}</span>
                                            @else
                                                <span class="text-gray-800">{{ $item->quantity }} {{ $item->unit }}</span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4 text-sm text-right font-semibold text-gray-800">Rp {{ number_format($assetValue, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="py-6 text-center text-gray-500">Tidak ada data barang.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if($items->count() > 0)
                                <tfoot>
                                    <tr class="bg-gray-100 font-bold border-t-2 border-gray-300">
                                        <td colspan="5" class="py-3 px-4 text-sm text-right text-gray-700 uppercase">Grand Total</td>
                                        <td class="py-3 px-4 text-sm text-center text-gray-800">{{ number_format($totalStock) }}</td>
                                        <td class="py-3 px-4 text-sm text-right text-gray-800">Rp {{ number_format($totalAsset, 0, ',', '.') }}</td>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>

            {{-- Print Footer --}}
            <div class="hidden print-footer" style="display:none; margin-top: 30px;">
                <div style="display: flex; justify-content: flex-end;">
                    <div style="text-align: center; width: 200px;">
                        <p style="margin-bottom: 60px;">Mengetahui,</p>
                        <p style="border-top: 1px solid #333; padding-top: 4px;">Penanggung Jawab</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Make print elements visible only during print --}}
    <style>
        @media print {
            .print-header, .print-footer {
                display: block !important;
            }
        }
    </style>
</x-app-layout>
