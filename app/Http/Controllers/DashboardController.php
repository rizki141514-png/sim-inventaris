<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Category;
use App\Models\Stock;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalItems = Item::count();
        $totalCategories = Category::count();
        $stockInToday = Stock::where('type', 'in')
            ->whereDate('created_at', Carbon::today())
            ->sum('quantity');

        $stockOutToday = Stock::where('type', 'out')
            ->whereDate('created_at', Carbon::today())
            ->sum('quantity');

        // Data for simple chart (last 7 days stock movement)
        $chartData = [
            'labels' => [],
            'in' => [],
            'out' => [],
        ];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartData['labels'][] = $date->format('d M');
            $chartData['in'][] = Stock::where('type', 'in')->whereDate('created_at', $date)->sum('quantity');
            $chartData['out'][] = Stock::where('type', 'out')->whereDate('created_at', $date)->sum('quantity');
        }

        // Total asset value (quantity * price for all items)
        $totalAsset = Item::selectRaw('SUM(quantity * price) as total')->value('total') ?? 0;

        // Low stock items (quantity < 5)
        $lowStockItems = Item::with('category')->where('quantity', '<', 5)->orderBy('quantity', 'asc')->get();

        return view('dashboard', compact(
            'totalItems', 'totalCategories', 'stockInToday', 'stockOutToday',
            'chartData', 'totalAsset', 'lowStockItems'
        ));
    }
}
