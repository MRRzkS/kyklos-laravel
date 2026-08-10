<?php

use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SalesOrderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Route;

/*
 | Every route states the permission it requires, so the whole access map can
 | be audited from this one file. Reading and changing are separate
 | permissions because most roles need the first without the second.
 */

// Splitting read from write registers `show` before `create`, and `{purchase_order}`
// would otherwise capture the literal segment `create` as a record key.
Route::pattern('purchase_order', '[0-9]+');
Route::pattern('sales_order', '[0-9]+');
Route::pattern('payment', '[0-9]+');

Route::middleware('guest')->group(function (): void {
    Route::get('login', [AuthenticationController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthenticationController::class, 'login']);
});

Route::middleware('auth')->group(function (): void {
    Route::post('logout', [AuthenticationController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Master data
    Route::resource('items', ItemController::class)->only('index')->middleware('can:item.view');
    Route::resource('items', ItemController::class)->except(['index', 'show'])->middleware('can:item.manage');

    Route::resource('vendors', VendorController::class)->only('index')->middleware('can:vendor.view');
    Route::resource('vendors', VendorController::class)->except(['index', 'show'])->middleware('can:vendor.manage');

    Route::resource('customers', CustomerController::class)->only('index')->middleware('can:customer.view');
    Route::resource('customers', CustomerController::class)->except(['index', 'show'])->middleware('can:customer.manage');

    // Purchasing cycle
    Route::resource('purchase-orders', PurchaseOrderController::class)
        ->only(['index', 'show'])->middleware('can:purchase-order.view');
    Route::resource('purchase-orders', PurchaseOrderController::class)
        ->except(['index', 'show'])->middleware('can:purchase-order.manage');

    // Sales cycle
    Route::resource('sales-orders', SalesOrderController::class)
        ->only(['index', 'show'])->middleware('can:sales-order.view');
    Route::resource('sales-orders', SalesOrderController::class)
        ->except(['index', 'show'])->middleware('can:sales-order.manage');

    Route::get('payments', [PaymentController::class, 'index'])
        ->name('payments.index')->middleware('can:payment.view');
    Route::get('payments/create', [PaymentController::class, 'create'])
        ->name('payments.create')->middleware('can:payment.manage');
    Route::post('payments', [PaymentController::class, 'store'])
        ->name('payments.store')->middleware('can:payment.manage');
    Route::get('payments/{payment}', [PaymentController::class, 'show'])
        ->name('payments.show')->middleware('can:payment.view');
    Route::post('payments/{payment}/refresh', [PaymentController::class, 'refresh'])
        ->name('payments.refresh')->middleware('can:payment.manage');

    // Settings
    Route::resource('users', UserController::class)->only('index')->middleware('can:user.view');
    Route::resource('users', UserController::class)->except(['index', 'show'])->middleware('can:user.manage');

    Route::resource('roles', RoleController::class)->only('index')->middleware('can:role.view');
    Route::resource('roles', RoleController::class)->except(['index', 'show'])->middleware('can:role.manage');
});
