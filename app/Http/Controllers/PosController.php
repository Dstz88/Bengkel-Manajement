<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\StockLog;
use Illuminate\Http\Request;

class PosController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('is_active', true);

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->get();
        $categories = Category::all();
        $cart = session()->get('cart', []);

        return view('pos.index', compact('products', 'categories', 'cart'));
    }

    public function addProduct(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stock <= 0) {
            $message = 'Stok produk ' . $product->name . ' sudah habis.';

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return redirect()->route('pos.index')->with('error', $message);
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $newQty = $cart[$product->id]['qty'] + 1;

            if ($newQty > $product->stock) {
                $message = 'Jumlah ' . $product->name . ' tidak boleh melebihi stok yang tersedia (' . $product->stock . ').';

                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['message' => $message], 422);
                }

                return redirect()->route('pos.index')->with('error', $message);
            }

            $cart[$product->id]['qty'] = $newQty;
        } else {
            $cart[$product->id] = [
                'id'         => $product->id,
                'name'       => $product->name,
                'unit'       => $product->unit,
                'price'      => $product->selling_price,
                'cost_price' => $product->cost_price,
                'qty'        => 1,
            ];
        }

        session()->put('cart', $cart);

        if ($request->ajax() || $request->wantsJson()) {
            $cartTotal     = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $cart));
            $cartItemsHtml = view('pos._cart_items', compact('cart'))->render();

            return response()->json([
                'message'         => $product->name . ' berhasil ditambahkan ke keranjang.',
                'cart_items_html' => $cartItemsHtml,
                'cart_count'      => count($cart),
                'cart_total'      => $cartTotal,
            ]);
        }

        return redirect()->route('pos.index');
    }

    public function removeProduct($productId)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('cart', $cart);
        }

        return redirect()->route('pos.index');
    }
    public function increaseProduct($productId)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['qty']++;
            session()->put('cart', $cart);
        }

        return redirect()->route('pos.index');
    }

    public function decreaseProduct($productId)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['qty']--;

            if ($cart[$productId]['qty'] <= 0) {
                unset($cart[$productId]);
            }

            session()->put('cart', $cart);
        }

        return redirect()->route('pos.index');
    }

    public function updateProduct(Request $request, $productId)
    {
        return redirect()->route('pos.index');
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'paid_amount' => 'required|numeric|min:0',
        ]);

        $cart = session()->get('cart', []);

        if (count($cart) == 0) {
            return redirect()->route('pos.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $totalPrice = 0;
        $totalCost = 0;
        $totalProfit = 0;

        foreach ($cart as $item) {
            $totalPrice += $item['price'] * $item['qty'];
            $totalCost += $item['cost_price'] * $item['qty'];
            $totalProfit += ($item['price'] - $item['cost_price']) * $item['qty'];
        }

        if ($request->paid_amount < $totalPrice) {
            return redirect()->route('pos.index')
                ->with('error', 'Uang bayar kurang.');
        }

        $transaction = Transaction::create([
            'invoice_number' => 'INV-' . date('YmdHis'),
            'total_price' => $totalPrice,
            'total_cost' => $totalCost,
            'total_profit' => $totalProfit,
            'paid_amount' => $request->paid_amount,
            'change_amount' => $request->paid_amount - $totalPrice,
            'transaction_date' => now(),
        ]);

        foreach ($cart as $item) {
            TransactionItem::create([
                'transaction_id' => $transaction->id,
                'product_id' => $item['id'],
                'product_name' => $item['name'],
                'product_unit' => $item['unit'] ?? 'pcs',
                'qty' => $item['qty'],
                'cost_price' => $item['cost_price'],
                'selling_price' => $item['price'],
                'subtotal' => $item['price'] * $item['qty'],
                'profit' => ($item['price'] - $item['cost_price']) * $item['qty'],
            ]);

            $product = Product::find($item['id']);

            if ($product) {
                $stockBefore = $product->stock;
                $stockAfter = $product->stock - $item['qty'];

                $product->stock = $stockAfter;
                $product->save();

                StockLog::create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'qty' => $item['qty'],
                    'type' => 'out',
                    'description' => 'Checkout transaksi ' . $transaction->invoice_number,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                ]);
            }
        }

        session()->forget('cart');

        return redirect()->route('transactions.receipt', $transaction->id);
    }

    public function receipt(Transaction $transaction)
    {
        $transaction->load('items');

        return view('pos.receipt', compact('transaction'));
    }
}
