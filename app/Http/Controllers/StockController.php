<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use App\Models\Item;
use App\Http\Requests\StoreStockRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    /**
     * Display a listing of stock transactions with search & pagination.
     */
    public function index(Request $request)
    {
        $query = Stock::with('item.category');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('item', function ($q2) use ($search) {
                    $q2->where('name', 'like', "%{$search}%")
                       ->orWhere('sku', 'like', "%{$search}%");
                })
                ->orWhere('note', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $stocks = $query->latest()->paginate(15)->withQueryString();

        return view('stocks.index', compact('stocks'));
    }

    /**
     * Show the form for creating a new stock transaction.
     */
    public function create()
    {
        $items = Item::orderBy('name')->get();
        return view('stocks.create', compact('items'));
    }

    /**
     * Store a new stock transaction using DB Transaction for data integrity.
     */
    public function store(StoreStockRequest $request)
    {
        $validated = $request->validated();

        // If type is 'out', check available stock first
        if ($validated['type'] === 'out') {
            $item = Item::findOrFail($validated['item_id']);

            $totalIn  = $item->stocks()->where('type', 'in')->sum('quantity');
            $totalOut = $item->stocks()->where('type', 'out')->sum('quantity');
            $currentStock = $totalIn - $totalOut;

            if ($validated['quantity'] > $currentStock) {
                return back()->withInput()->withErrors([
                    'quantity' => "Stok tidak mencukupi. Stok tersedia untuk \"{$item->name}\" saat ini adalah {$currentStock} {$item->unit}.",
                ]);
            }
        }

        // Use database transaction to guarantee data integrity
        DB::beginTransaction();

        try {
            Stock::create($validated);

            DB::commit();

            $typeLabel = $validated['type'] === 'in' ? 'Masuk' : 'Keluar';
            return redirect()->route('stocks.index')->with('success', "Transaksi Stok {$typeLabel} berhasil disimpan.");
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()->withErrors([
                'error' => 'Terjadi kesalahan saat menyimpan transaksi. Silakan coba lagi.',
            ]);
        }
    }

    /**
     * Remove the specified stock transaction.
     */
    public function destroy(Stock $stock)
    {
        DB::beginTransaction();

        try {
            // If deleting a stock-in record, verify it won't cause negative stock
            if ($stock->type === 'in') {
                $item = $stock->item;
                $totalIn  = $item->stocks()->where('type', 'in')->sum('quantity');
                $totalOut = $item->stocks()->where('type', 'out')->sum('quantity');
                $stockAfterDelete = ($totalIn - $stock->quantity) - $totalOut;

                if ($stockAfterDelete < 0) {
                    return back()->withErrors([
                        'error' => "Tidak dapat menghapus transaksi ini. Penghapusan akan menyebabkan stok \"{$item->name}\" menjadi negatif.",
                    ]);
                }
            }

            $stock->delete();

            DB::commit();

            return redirect()->route('stocks.index')->with('success', 'Transaksi stok berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors([
                'error' => 'Terjadi kesalahan saat menghapus transaksi.',
            ]);
        }
    }
}
