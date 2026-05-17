<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;
use App\Models\Category;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil ID kategori berdasarkan nama
        $elektronik  = Category::where('name', 'Elektronik')->first()->id;
        $furnitur    = Category::where('name', 'Furnitur')->first()->id;
        $atk         = Category::where('name', 'Alat Tulis Kantor')->first()->id;
        $kebersihan  = Category::where('name', 'Peralatan Kebersihan')->first()->id;
        $jaringan    = Category::where('name', 'Perlengkapan Jaringan')->first()->id;

        $items = [
            ['name' => 'Laptop ASUS VivoBook',    'category_id' => $elektronik,  'sku' => 'ELK-001', 'unit' => 'unit', 'price' => 8500000],
            ['name' => 'Printer Epson L3250',      'category_id' => $elektronik,  'sku' => 'ELK-002', 'unit' => 'unit', 'price' => 3200000],
            ['name' => 'Proyektor Infocus IN226',  'category_id' => $elektronik,  'sku' => 'ELK-003', 'unit' => 'unit', 'price' => 5750000],
            ['name' => 'Meja Kerja 120x60cm',      'category_id' => $furnitur,    'sku' => 'FRN-001', 'unit' => 'unit', 'price' => 1250000],
            ['name' => 'Kursi Kantor Ergonomis',   'category_id' => $furnitur,    'sku' => 'FRN-002', 'unit' => 'unit', 'price' => 1850000],
            ['name' => 'Kertas HVS A4 70gsm',     'category_id' => $atk,         'sku' => 'ATK-001', 'unit' => 'rim',  'price' => 55000],
            ['name' => 'Pulpen Pilot G-2',         'category_id' => $atk,         'sku' => 'ATK-002', 'unit' => 'lusin','price' => 84000],
            ['name' => 'Cairan Pembersih Lantai',  'category_id' => $kebersihan,  'sku' => 'KBR-001', 'unit' => 'liter','price' => 32000],
            ['name' => 'Kabel UTP Cat6 305m',      'category_id' => $jaringan,    'sku' => 'NET-001', 'unit' => 'box',  'price' => 1450000],
            ['name' => 'Switch TP-Link 8 Port',    'category_id' => $jaringan,    'sku' => 'NET-002', 'unit' => 'unit', 'price' => 385000],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}
