<?php

namespace App\Observers;

use App\Models\Stock;

class StockObserver
{
    /**
     * Handle the Stock "created" event.
     * Otomatis update kolom quantity pada tabel items.
     */
    public function created(Stock $stock): void
    {
        $item = $stock->item;

        if ($stock->type === 'in') {
            $item->increment('quantity', $stock->quantity);
        } elseif ($stock->type === 'out') {
            $item->decrement('quantity', $stock->quantity);
        }
    }

    /**
     * Handle the Stock "deleted" event.
     * Rollback perubahan quantity ketika transaksi stok dihapus.
     */
    public function deleted(Stock $stock): void
    {
        $item = $stock->item;

        if ($stock->type === 'in') {
            $item->decrement('quantity', $stock->quantity);
        } elseif ($stock->type === 'out') {
            $item->increment('quantity', $stock->quantity);
        }
    }
}
