<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function stock(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        $query = Item::with('category');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        $items = $query->orderBy('name')->get();

        $totalItems    = $items->count();
        $totalStock    = $items->sum('quantity');
        $totalAsset    = $items->sum(fn ($item) => $item->quantity * $item->price);
        $lowStockCount = $items->where('quantity', '<=', 5)->count();

        return view('reports.stock', compact(
            'categories', 'items',
            'totalItems', 'totalStock', 'totalAsset', 'lowStockCount'
        ));
    }
}
