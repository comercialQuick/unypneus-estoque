<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController, DashboardController, ManufacturerController,
    TireController, SupplierController, CarrierController,
    CustomerController, WarehouseController, NfeController,
    ReceiptController, StockController, SaleController,
    ReportController
};

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Redirect root to dashboard
Route::get('/', fn() => redirect()->route('dashboard'));

// Protected routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Cadastros
    Route::resource('manufacturers', ManufacturerController::class)->except('show');
    Route::resource('tires', TireController::class)->except('show');
    Route::resource('suppliers', SupplierController::class)->except('show');
    Route::resource('carriers', CarrierController::class)->except('show');
    Route::resource('customers', CustomerController::class)->except('show');
    Route::resource('warehouses', WarehouseController::class)->except('show');

    // NF-e
    Route::resource('nfe', NfeController::class);
    Route::post('nfe/{nfe}/items', [NfeController::class, 'storeItem'])->name('nfe.items.store');
    Route::delete('nfe/{nfe}/items/{item}', [NfeController::class, 'destroyItem'])->name('nfe.items.destroy');

    // Recebimentos
    Route::get('receipts', [ReceiptController::class, 'index'])->name('receipts.index');
    Route::get('receipts/create', [ReceiptController::class, 'create'])->name('receipts.create');
    Route::post('receipts', [ReceiptController::class, 'store'])->name('receipts.store');
    Route::get('receipts/{receipt}', [ReceiptController::class, 'show'])->name('receipts.show');
    Route::delete('receipts/{receipt}', [ReceiptController::class, 'destroy'])->name('receipts.destroy');

    // Estoque
    Route::get('stock', [StockController::class, 'index'])->name('stock.index');

    // Vendas
    Route::resource('sales', SaleController::class)->except(['edit', 'update']);

    // Relatórios
    Route::get('reports/movements', [ReportController::class, 'movements'])->name('reports.movements');
});
