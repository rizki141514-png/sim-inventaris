<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Elektronik',       'description' => 'Perangkat elektronik seperti komputer, printer, dan proyektor.'],
            ['name' => 'Furnitur',          'description' => 'Meja, kursi, lemari, dan perabot kantor lainnya.'],
            ['name' => 'Alat Tulis Kantor', 'description' => 'Kertas, pulpen, spidol, dan perlengkapan tulis lainnya.'],
            ['name' => 'Peralatan Kebersihan', 'description' => 'Sapu, pel, cairan pembersih, dan alat kebersihan.'],
            ['name' => 'Perlengkapan Jaringan', 'description' => 'Kabel LAN, switch, router, dan aksesoris jaringan.'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
