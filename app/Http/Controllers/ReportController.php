<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $todaySales = Transaction::whereDate('transaction_date', today())->sum('total_price');
        $todayProfit = Transaction::whereDate('transaction_date', today())->sum('total_profit');
        $todayTransactions = Transaction::whereDate('transaction_date', today())->count();

        $transactions = Transaction::latest()->limit(10)->get();

        $bestSeller = TransactionItem::selectRaw('product_name, SUM(qty) as total_qty')
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->first();

        return view('reports.index', compact(
            'todaySales',
            'todayProfit',
            'todayTransactions',
            'transactions',
            'bestSeller'
        ));
    }

    public function data()
    {
        $todaySales = Transaction::whereDate('transaction_date', today())->sum('total_price');
        $todayProfit = Transaction::whereDate('transaction_date', today())->sum('total_profit');
        $todayTransactions = Transaction::whereDate('transaction_date', today())->count();

        $bestSeller = TransactionItem::selectRaw('product_name, SUM(qty) as total_qty')
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->first();

        $transactions = Transaction::latest()->limit(10)->get();

        return response()->json([
            'todaySales' => $todaySales,
            'todayProfit' => $todayProfit,
            'todayTransactions' => $todayTransactions,
            'bestSeller' => $bestSeller,
            'transactions' => $transactions,
        ]);
    }

    public function show(Transaction $transaction)
    {
        $transaction->load('items');

        return view('reports.show', compact('transaction'));
    }

    public function closing()
    {
        $todaySales = Transaction::whereDate('transaction_date', today())->sum('total_price');
        $todayProfit = Transaction::whereDate('transaction_date', today())->sum('total_profit');
        $todayTransactions = Transaction::whereDate('transaction_date', today())->count();

        $bestSeller = TransactionItem::selectRaw('product_name, SUM(qty) as total_qty')
            ->whereDate('created_at', today())
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->first();

        return view('reports.closing', compact(
            'todaySales',
            'todayProfit',
            'todayTransactions',
            'bestSeller'
        ));
    }
    public function reset()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        TransactionItem::truncate();
        Transaction::truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        return redirect()->route('reports.index')
            ->with('success', 'Data laporan berhasil direset.');
    }
}
