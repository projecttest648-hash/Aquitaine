<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\SaleVoidController;
use App\Http\Controllers\StaffController;
use App\Http\Middleware\ArchiveExpiredProductsMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware(['auth', ArchiveExpiredProductsMiddleware::class])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('cashier')->group(function () {
        Route::get('/cashier/reports', [SalesController::class, 'index'])->name('cashier.reports');
        Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
        Route::post('/pos/initial-balance', [PosController::class, 'storeInitialBalance'])->name('pos.initial-balance');
        Route::post('/pos/checkout', [PosController::class, 'checkout'])->name('pos.checkout');
    });
    Route::get('/pos/receipt/{sale}', [PosController::class, 'receipt'])->name('pos.receipt');

    Route::get('/sales', [SalesController::class, 'index'])->name('sales.index');
    Route::post('/sales/{sale}/void', SaleVoidController::class)->name('sales.void');
    Route::get('/reports/audit-logs', [AuditLogController::class, 'index'])->name('reports.audit-logs');

    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::middleware('can:view-store-reports')->group(function () {
        Route::get('/reports', [ReportsController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [ReportsController::class, 'export'])->name('reports.export');
        Route::get('/reports/export/excel', [ReportsController::class, 'exportExcel'])->name('reports.export.excel');
        Route::get('/reports/export/pdf', [ReportsController::class, 'exportPdf'])->name('reports.export.pdf');
        Route::get('/reports/print', [ReportsController::class, 'print'])->name('reports.print');
    });

    Route::middleware('admin')->group(function () {
        Route::get('/inventory/create', [InventoryController::class, 'create'])->name('inventory.create');
        Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
        Route::get('/inventory/{product}/edit', [InventoryController::class, 'edit'])->name('inventory.edit');
        Route::put('/inventory/{product}', [InventoryController::class, 'update'])->name('inventory.update');
        Route::post('/inventory/{product}/adjust-stock', [InventoryController::class, 'adjustStock'])->name('inventory.adjust-stock');
        Route::post('/inventory/{product}/archive', [InventoryController::class, 'archive'])->name('inventory.archive');
        Route::post('/inventory/{product}/restore', [InventoryController::class, 'restore'])->name('inventory.restore');
        Route::post('/inventory/categories', [InventoryController::class, 'storeCategory'])->name('inventory.categories.store');
        Route::put('/inventory/categories/{category}', [InventoryController::class, 'updateCategory'])->name('inventory.categories.update');
        Route::delete('/inventory/categories/{category}', [InventoryController::class, 'destroyCategory'])->name('inventory.categories.destroy');
        Route::post('/inventory/categories/{category}/restore', [InventoryController::class, 'restoreCategory'])->name('inventory.categories.restore');

        Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
        Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
        Route::post('/staff/{user}/deactivate', [StaffController::class, 'deactivate'])->name('staff.deactivate');
        Route::post('/staff/{user}/reactivate', [StaffController::class, 'reactivate'])->name('staff.reactivate');
    });
});
