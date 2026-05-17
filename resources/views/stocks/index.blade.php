<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Riwayat Transaksi Stok') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- Header: Search + Filter + Add --}}
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                        <h3 class="text-lg font-semibold">Daftar Transaksi Stok</h3>
                        <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                            <form action="{{ route('stocks.index') }}" method="GET" class="flex flex-wrap gap-2 w-full sm:w-auto">
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari item / catatan..." class="block w-full sm:w-48 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <select name="type" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    <option value="">Semua Tipe</option>
                                    <option value="in" {{ request('type') == 'in' ? 'selected' : '' }}>Masuk</option>
                                    <option value="out" {{ request('type') == 'out' ? 'selected' : '' }}>Keluar</option>
                                </select>
                                <button type="submit" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded whitespace-nowrap">
                                    Filter
                                </button>
                                @if(request('search') || request('type'))
                                    <a href="{{ route('stocks.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2 px-4 rounded whitespace-nowrap">
                                        Reset
                                    </a>
                                @endif
                            </form>
                            <a href="{{ route('stocks.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-center whitespace-nowrap">
                                + Tambah Transaksi
                            </a>
                        </div>
                    </div>

                    {{-- Flash Messages --}}
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->has('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            {{ $errors->first('error') }}
                        </div>
                    @endif

                    {{-- Table --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead>
                                <tr class="bg-gray-100 border-b">
                                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item</th>
                                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe</th>
                                    <th class="py-3 px-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Catatan</th>
                                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($stocks as $stock)
                                    <tr class="hover:bg-gray-50">
                                        <td class="py-3 px-4 text-sm text-gray-600">{{ $loop->iteration + ($stocks->currentPage() - 1) * $stocks->perPage() }}</td>
                                        <td class="py-3 px-4 text-sm text-gray-600">{{ $stock->created_at->format('d M Y, H:i') }}</td>
                                        <td class="py-3 px-4 text-sm">
                                            <div class="font-medium text-gray-900">{{ $stock->item->name }}</div>
                                            <div class="text-xs text-gray-500 font-mono">{{ $stock->item->sku }}</div>
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            @if($stock->type === 'in')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                                    ▲ Masuk
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                                                    ▼ Keluar
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4 text-sm text-right font-semibold {{ $stock->type === 'in' ? 'text-green-600' : 'text-red-600' }}">
                                            {{ $stock->type === 'in' ? '+' : '-' }}{{ $stock->quantity }} {{ $stock->item->unit }}
                                        </td>
                                        <td class="py-3 px-4 text-sm text-gray-500 max-w-xs truncate">{{ $stock->note ?? '-' }}</td>
                                        <td class="py-3 px-4 text-center">
                                            <form action="{{ route('stocks.destroy', $stock->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-semibold py-1 px-3 rounded text-xs">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="py-6 text-center text-gray-500">
                                            @if(request('search') || request('type'))
                                                Tidak ada transaksi yang sesuai dengan filter.
                                            @else
                                                Belum ada data transaksi stok.
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-4">
                        {{ $stocks->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
