<?php

use App\Http\Controllers\AlertController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Products
    Route::resource('products', ProductController::class);

    // Categories
    Route::resource('categories', CategoryController::class)->except(['show']);

    // Stock Movements
    Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
    Route::get('/stock/{transaction}', [StockController::class, 'show'])->name('stock.show');
    Route::post('/stock/adjust', [StockController::class, 'adjust'])->name('stock.adjust');

    // Suppliers
    Route::resource('suppliers', SupplierController::class);

    // Purchase Orders
    Route::resource('orders', OrderController::class);
    Route::post('/orders/{order}/approve', [OrderController::class, 'approve'])->name('orders.approve');
    Route::get('/orders/{order}/receive', [OrderController::class, 'showReceive'])->name('orders.receive');
    Route::post('/orders/{order}/receive', [OrderController::class, 'processReceive'])->name('orders.receive.process');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    // Alerts
    Route::get('/alerts', [AlertController::class, 'index'])->name('alerts.index');
    Route::post('/alerts/{alert}/resolve', [AlertController::class, 'resolve'])->name('alerts.resolve');
    Route::post('/alerts/read-all', [AlertController::class, 'resolveAll'])->name('alerts.read-all');

    // Reports
    Route::get('/reports/valuation', [ReportController::class, 'valuation'])->name('reports.valuation');
    Route::get('/reports/movement', [ReportController::class, 'movement'])->name('reports.movement');
    Route::get('/reports/suppliers', [ReportController::class, 'suppliers'])->name('reports.suppliers');

    // Users
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});
