<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();

        $totalCategories = Category::count();

        $totalStock = Product::sum('stock');

        $totalPotentialProfit = Product::selectRaw('SUM((selling_price - cost_price) * stock) as total')
            ->value('total');

        $lowStockProducts = Product::where('stock', '<=', 10)->get();

        $salesChart = Transaction::selectRaw('DATE(transaction_date) as date, SUM(total_price) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalStock',
            'totalPotentialProfit',
            'lowStockProducts',
            'salesChart'
        ));
    }
}
