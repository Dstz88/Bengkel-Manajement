<?php

namespace App\Http\Controllers;

use App\Models\StockLog;

class InventoryController extends Controller
{
    public function index()
    {
        $stockLogs = StockLog::with('product')->latest()->get();

        return view('inventory.index', compact('stockLogs'));
    }
    public function reset()
    {
        \App\Models\StockLog::truncate();

        return redirect()->route('inventory.index')
            ->with('success', 'Data inventory log berhasil direset.');
    }
}
