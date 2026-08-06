<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\RestockController;
use App\Http\Controllers\CategoryController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::get('/pos', [PosController::class, 'index'])
    ->name('pos.index');

Route::post('/pos/add-product', [PosController::class, 'addProduct'])
    ->name('pos.add_product');

Route::delete('/pos/remove-product/{productId}', [PosController::class, 'removeProduct'])
    ->name('pos.remove_product');

Route::post('/pos/increase-product/{productId}', [PosController::class, 'increaseProduct'])
    ->name('pos.increase_product');

Route::post('/pos/decrease-product/{productId}', [PosController::class, 'decreaseProduct'])
    ->name('pos.decrease_product');

Route::post('/pos/checkout', [PosController::class, 'checkout'])
    ->name('pos.checkout');

Route::get('/transactions/{transaction}/receipt', [PosController::class, 'receipt'])
    ->name('transactions.receipt');

Route::get('/transactions/{transaction}', [ReportController::class, 'show'])
    ->name('transactions.show');

Route::get('/reports', [ReportController::class, 'index'])
    ->name('reports.index');

Route::get('/reports/data', [ReportController::class, 'data'])
    ->name('reports.data');

Route::get('/closing', [ReportController::class, 'closing'])
    ->name('reports.closing');

Route::get('/inventory', [InventoryController::class, 'index'])
    ->name('inventory.index');

Route::delete('/reports/reset', [ReportController::class, 'reset'])
    ->name('reports.reset');

Route::delete('/inventory/reset', [InventoryController::class, 'reset'])
    ->name('inventory.reset');

Route::get('/restock', [RestockController::class, 'index'])
    ->name('restock.index');

Route::post('/restock/{product}', [RestockController::class, 'store'])
    ->name('restock.store');

Route::resource('products', ProductController::class);

Route::resource('categories', CategoryController::class);
