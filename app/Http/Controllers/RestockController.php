<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockLog;
use Illuminate\Http\Request;

class RestockController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->orderBy('name')->get();

        return view('restock.index', compact('products'));
    }

    public function store(Request $request, Product $product)
    {
        $request->validate([
            'qty'         => 'required|integer|min:1',
            'description' => 'nullable|string|max:255',
        ]);

        $stockBefore = $product->stock;
        $stockAfter  = $stockBefore + $request->qty;

        $product->update(['stock' => $stockAfter]);

        StockLog::create([
            'product_id'   => $product->id,
            'product_name' => $product->name,
            'qty'          => $request->qty,
            'type'         => 'restock',
            'description'  => $request->description ?? 'Restock manual',
            'stock_before' => $stockBefore,
            'stock_after'  => $stockAfter,
        ]);

        return redirect()->route('restock.index')
            ->with('success', "Stok {$product->name} berhasil ditambah {$request->qty} {$product->unit}. Stok sekarang: {$stockAfter} {$product->unit}.");
    }
}
