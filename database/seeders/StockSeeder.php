<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Stock;
use App\Models\Item;
use Carbon\Carbon;

class StockSeeder extends Seeder
{
    public function run(): void
    {
        $items = Item::all();

        // Data stok masuk awal (initial stock) — beberapa hari lalu
        $stockData = [
            ['sku' => 'ELK-001', 'in' => 10, 'out' => 2],
            ['sku' => 'ELK-002', 'in' => 8,  'out' => 3],
            ['sku' => 'ELK-003', 'in' => 5,  'out' => 1],
            ['sku' => 'FRN-001', 'in' => 20, 'out' => 5],
            ['sku' => 'FRN-002', 'in' => 15, 'out' => 6],
            ['sku' => 'ATK-001', 'in' => 50, 'out' => 45], // Low stock: 5
            ['sku' => 'ATK-002', 'in' => 12, 'out' => 10], // Low stock: 2
            ['sku' => 'KBR-001', 'in' => 20, 'out' => 17], // Low stock: 3
            ['sku' => 'NET-001', 'in' => 6,  'out' => 2],
            ['sku' => 'NET-002', 'in' => 5,  'out' => 4],  // Low stock: 1
        ];

        foreach ($stockData as $data) {
            $item = $items->where('sku', $data['sku'])->first();
            if (!$item) continue;

            // Stok Masuk — beberapa hari yang lalu (bervariasi)
            Stock::create([
                'item_id'    => $item->id,
                'type'       => 'in',
                'quantity'   => $data['in'],
                'note'       => 'Stok awal pengadaan barang.',
                'created_at' => Carbon::now()->subDays(rand(3, 6)),
                'updated_at' => Carbon::now()->subDays(rand(3, 6)),
            ]);

            // Stok Keluar — lebih baru
            if ($data['out'] > 0) {
                Stock::create([
                    'item_id'    => $item->id,
                    'type'       => 'out',
                    'quantity'   => $data['out'],
                    'note'       => 'Distribusi ke unit kerja.',
                    'created_at' => Carbon::now()->subDays(rand(0, 2)),
                    'updated_at' => Carbon::now()->subDays(rand(0, 2)),
                ]);
            }
        }
    }
}
