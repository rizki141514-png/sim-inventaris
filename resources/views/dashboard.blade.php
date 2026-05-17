<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- Error Flash Message --}}
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded flex items-center">
                    <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    {{ session('error') }}
                </div>
            @endif

            {{-- ========================================== --}}
            {{-- STATISTIC CARDS (Row 1: 4 cards) --}}
            {{-- ========================================== --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                {{-- Total Item --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-blue-500">
                    <div class="p-5 flex items-center">
                        <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 font-semibold uppercase">Total Item</p>
                            <p class="text-2xl font-bold text-gray-800">{{ number_format($totalItems) }}</p>
                        </div>
                    </div>
                </div>

                {{-- Total Kategori --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-purple-500">
                    <div class="p-5 flex items-center">
                        <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 font-semibold uppercase">Total Kategori</p>
                            <p class="text-2xl font-bold text-gray-800">{{ number_format($totalCategories) }}</p>
                        </div>
                    </div>
                </div>

                {{-- Stok Masuk Hari Ini --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-green-500">
                    <div class="p-5 flex items-center">
                        <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"/></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 font-semibold uppercase">Stok Masuk Hari Ini</p>
                            <p class="text-2xl font-bold text-gray-800">{{ number_format($stockInToday) }}</p>
                        </div>
                    </div>
                </div>

                {{-- Stok Keluar Hari Ini --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-red-500">
                    <div class="p-5 flex items-center">
                        <div class="p-3 rounded-full bg-red-100 text-red-600 mr-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h9m5-4v12m0 0l-4-4m4 4l4-4"/></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 font-semibold uppercase">Stok Keluar Hari Ini</p>
                            <p class="text-2xl font-bold text-gray-800">{{ number_format($stockOutToday) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ========================================== --}}
            {{-- TOTAL ASSET BANNER --}}
            {{-- ========================================== --}}
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 overflow-hidden shadow-lg sm:rounded-lg">
                <div class="p-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="p-3 rounded-full bg-white/20">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-indigo-100 text-sm font-semibold uppercase tracking-wide">Total Nilai Aset Inventaris</p>
                            <p class="text-white text-3xl sm:text-4xl font-bold">Rp {{ number_format($totalAsset, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    <a href="{{ route('reports.stock') }}" class="bg-white/20 hover:bg-white/30 text-white font-semibold py-2 px-5 rounded-lg transition-colors duration-150 whitespace-nowrap">
                        Lihat Laporan →
                    </a>
                </div>
            </div>

            {{-- ========================================== --}}
            {{-- LOW STOCK ALERT --}}
            {{-- ========================================== --}}
            @if($lowStockItems->count() > 0)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-red-200">
                <div class="p-6">
                    {{-- Header --}}
                    <div class="flex items-center gap-3 mb-4">
                        <div class="p-2 rounded-full bg-red-100">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-red-700">Peringatan Stok Rendah</h3>
                            <p class="text-sm text-red-500">{{ $lowStockItems->count() }} barang memiliki stok di bawah 5 unit</p>
                        </div>
                    </div>

                    {{-- Table --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="bg-red-50 border-b border-red-200">
                                    <th class="py-2.5 px-4 text-left text-xs font-medium text-red-600 uppercase tracking-wider">Barang</th>
                                    <th class="py-2.5 px-4 text-left text-xs font-medium text-red-600 uppercase tracking-wider">SKU</th>
                                    <th class="py-2.5 px-4 text-left text-xs font-medium text-red-600 uppercase tracking-wider">Kategori</th>
                                    <th class="py-2.5 px-4 text-center text-xs font-medium text-red-600 uppercase tracking-wider">Sisa Stok</th>
                                    <th class="py-2.5 px-4 text-center text-xs font-medium text-red-600 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-red-100">
                                @foreach($lowStockItems as $item)
                                    <tr class="hover:bg-red-50/50">
                                        <td class="py-2.5 px-4 text-sm font-medium text-gray-900">{{ $item->name }}</td>
                                        <td class="py-2.5 px-4 text-sm text-gray-500 font-mono">{{ $item->sku }}</td>
                                        <td class="py-2.5 px-4 text-sm">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                                {{ $item->category->name ?? '-' }}
                                            </span>
                                        </td>
                                        <td class="py-2.5 px-4 text-center text-sm font-bold {{ $item->quantity <= 0 ? 'text-red-700' : 'text-yellow-600' }}">
                                            {{ $item->quantity }} {{ $item->unit }}
                                        </td>
                                        <td class="py-2.5 px-4 text-center">
                                            @if($item->quantity <= 0)
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-red-600 text-white animate-pulse">
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                                    HABIS
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                                    RENDAH
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            {{-- ========================================== --}}
            {{-- CHART --}}
            {{-- ========================================== --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Grafik Pergerakan Stok (7 Hari Terakhir)</h3>
                    <div class="relative h-72 w-full">
                        <canvas id="stockChart"></canvas>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Script Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const ctx = document.getElementById('stockChart').getContext('2d');
            const chartData = @json($chartData);
            
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: chartData.labels,
                    datasets: [
                        {
                            label: 'Stok Masuk',
                            data: chartData.in,
                            backgroundColor: 'rgba(34, 197, 94, 0.7)',
                            borderColor: 'rgba(34, 197, 94, 1)',
                            borderWidth: 1,
                            borderRadius: 4
                        },
                        {
                            label: 'Stok Keluar',
                            data: chartData.out,
                            backgroundColor: 'rgba(239, 68, 68, 0.7)',
                            borderColor: 'rgba(239, 68, 68, 1)',
                            borderWidth: 1,
                            borderRadius: 4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>
