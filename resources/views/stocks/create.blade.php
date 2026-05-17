<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Transaksi Stok') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg max-w-2xl mx-auto">
                <div class="p-6 text-gray-900">

                    {{-- Global Error --}}
                    @if($errors->has('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            {{ $errors->first('error') }}
                        </div>
                    @endif

                    <form action="{{ route('stocks.store') }}" method="POST" id="stockForm">
                        @csrf

                        {{-- Item (Dropdown) --}}
                        <div class="mb-4">
                            <label for="item_id" class="block text-sm font-medium text-gray-700">Item <span class="text-red-500">*</span></label>
                            <select name="item_id" id="item_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                <option value="">-- Pilih Item --</option>
                                @foreach($items as $item)
                                    @php
                                        $totalIn  = $item->stocks->where('type', 'in')->sum('quantity');
                                        $totalOut = $item->stocks->where('type', 'out')->sum('quantity');
                                        $currentStock = $totalIn - $totalOut;
                                    @endphp
                                    <option value="{{ $item->id }}"
                                            data-stock="{{ $currentStock }}"
                                            data-unit="{{ $item->unit }}"
                                            {{ old('item_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->name }} ({{ $item->sku }}) — Stok: {{ $currentStock }} {{ $item->unit }}
                                    </option>
                                @endforeach
                            </select>
                            @error('item_id')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Current Stock Info --}}
                        <div id="stockInfo" class="hidden mb-4 p-3 rounded-md bg-blue-50 border border-blue-200 text-blue-800 text-sm">
                            Stok tersedia: <strong id="stockInfoValue">0</strong> <span id="stockInfoUnit"></span>
                        </div>

                        {{-- Tipe Transaksi --}}
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tipe Transaksi <span class="text-red-500">*</span></label>
                            <div class="flex gap-4">
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" name="type" value="in" class="mr-2 text-green-600 focus:ring-green-500" {{ old('type', 'in') == 'in' ? 'checked' : '' }} required>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800">▲ Stok Masuk</span>
                                </label>
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" name="type" value="out" class="mr-2 text-red-600 focus:ring-red-500" {{ old('type') == 'out' ? 'checked' : '' }}>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-800">▼ Stok Keluar</span>
                                </label>
                            </div>
                            @error('type')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Jumlah --}}
                        <div class="mb-4">
                            <label for="quantity" class="block text-sm font-medium text-gray-700">Jumlah <span class="text-red-500">*</span></label>
                            <input type="number" name="quantity" id="quantity" value="{{ old('quantity') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" min="1" placeholder="Masukkan jumlah" required>
                            @error('quantity')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                            <p id="stockWarning" class="hidden text-red-500 text-xs mt-1 font-semibold"></p>
                        </div>

                        {{-- Catatan --}}
                        <div class="mb-4">
                            <label for="note" class="block text-sm font-medium text-gray-700">Catatan</label>
                            <textarea name="note" id="note" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Opsional: alasan, referensi PO, dll.">{{ old('note') }}</textarea>
                            @error('note')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('stocks.index') }}" class="text-gray-500 hover:text-gray-700 mr-4">Batal</a>
                            <button type="submit" id="submitBtn" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Simpan Transaksi
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    {{-- Client-side stock validation --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const itemSelect    = document.getElementById('item_id');
            const typeInputs    = document.querySelectorAll('input[name="type"]');
            const quantityInput = document.getElementById('quantity');
            const stockInfo     = document.getElementById('stockInfo');
            const stockValue    = document.getElementById('stockInfoValue');
            const stockUnit     = document.getElementById('stockInfoUnit');
            const stockWarning  = document.getElementById('stockWarning');
            const submitBtn     = document.getElementById('submitBtn');

            function getSelectedStock() {
                const selected = itemSelect.options[itemSelect.selectedIndex];
                if (!selected || !selected.value) return { stock: 0, unit: '' };
                return {
                    stock: parseInt(selected.dataset.stock) || 0,
                    unit: selected.dataset.unit || ''
                };
            }

            function getSelectedType() {
                const checked = document.querySelector('input[name="type"]:checked');
                return checked ? checked.value : 'in';
            }

            function validate() {
                const { stock, unit } = getSelectedStock();
                const type     = getSelectedType();
                const quantity = parseInt(quantityInput.value) || 0;

                // Show stock info when item is selected
                if (itemSelect.value) {
                    stockInfo.classList.remove('hidden');
                    stockValue.textContent = stock;
                    stockUnit.textContent  = unit;
                } else {
                    stockInfo.classList.add('hidden');
                }

                // Validate stock-out quantity
                if (type === 'out' && quantity > stock && itemSelect.value) {
                    stockWarning.textContent = `Stok tidak mencukupi! Tersedia: ${stock} ${unit}`;
                    stockWarning.classList.remove('hidden');
                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                } else {
                    stockWarning.classList.add('hidden');
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            }

            itemSelect.addEventListener('change', validate);
            quantityInput.addEventListener('input', validate);
            typeInputs.forEach(input => input.addEventListener('change', validate));

            // Run on load for old() values
            validate();
        });
    </script>
</x-app-layout>
